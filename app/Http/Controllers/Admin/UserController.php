<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()->orderBy('role')->orderBy('name')->paginate(20);

        return view('admin.users.index', ['users' => $users]);
    }

    public function create(): View
    {
        return view('admin.users.form', [
            'user' => new User(['role' => UserRole::Operator, 'is_active' => true]),
            'roles' => UserRole::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', Rule::enum(UserRole::class)],
            'is_active' => ['nullable', 'boolean'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'is_active' => $request->boolean('is_active', true),
            'password' => Hash::make($data['password']),
            'password_changed_at' => now(),
        ]);

        AuditLogger::log('created', "Menambahkan akun admin: {$user->email} ({$user->role->label()})", $user, null, [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role->value,
            'is_active' => $user->is_active,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna {$user->name} berhasil ditambahkan.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', [
            'user' => $user,
            'roles' => UserRole::cases(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::enum(UserRole::class)],
            'is_active' => ['nullable', 'boolean'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $newIsActive = $request->boolean('is_active', false);
        $newRole = UserRole::from($data['role']);

        if ($user->id === Auth::id() && ! $newIsActive) {
            return back()->withErrors(['is_active' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.'])->withInput();
        }

        if ($this->wouldLeaveNoActiveSuperAdmin($user, $newRole, $newIsActive)) {
            return back()->withErrors(['role' => 'Sistem harus memiliki minimal satu Super Admin yang aktif.'])->withInput();
        }

        $old = [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role?->value,
            'is_active' => $user->is_active,
        ];

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $newRole,
            'is_active' => $newIsActive,
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
            $payload['password_changed_at'] = now();
        }

        $user->update($payload);

        AuditLogger::log('updated', "Memperbarui akun admin: {$user->email}", $user, $old, [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role->value,
            'is_active' => $user->is_active,
            'password_reset' => ! empty($data['password']),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    public function unlock(User $user): RedirectResponse
    {
        $user->update([
            'failed_login_attempts' => 0,
            'locked_until' => null,
        ]);

        AuditLogger::log('updated', "Membuka kunci login akun: {$user->email}", $user);

        return redirect()->route('admin.users.index')
            ->with('success', "Kunci login akun {$user->email} telah dibuka.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        if ($this->wouldLeaveNoActiveSuperAdmin($user, UserRole::Operator, false)) {
            return back()->withErrors(['user' => 'Tidak dapat menghapus satu-satunya Super Admin aktif.']);
        }

        $email = $user->email;
        AuditLogger::log('deleted', "Menghapus akun admin: {$email}", $user, ['email' => $email, 'role' => $user->role?->value]);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', "Akun {$email} berhasil dihapus.");
    }

    private function wouldLeaveNoActiveSuperAdmin(User $target, UserRole $newRole, bool $newIsActive): bool
    {
        $wasActiveSuperAdmin = $target->role === UserRole::SuperAdmin && $target->is_active;
        $remainsActiveSuperAdmin = $newRole === UserRole::SuperAdmin && $newIsActive;

        if (! $wasActiveSuperAdmin || $remainsActiveSuperAdmin) {
            return false;
        }

        return User::query()
            ->where('role', UserRole::SuperAdmin->value)
            ->where('is_active', true)
            ->where('id', '!=', $target->id)
            ->count() === 0;
    }
}
