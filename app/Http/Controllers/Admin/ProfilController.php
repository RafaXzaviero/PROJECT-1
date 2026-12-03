<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use App\Services\ProfilService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(ProfilService $profilService): View
    {
        return view('admin.profil.edit', [
            'profil' => $profilService->all(),
        ]);
    }

    public function update(Request $request, ProfilService $profilService): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:200'],
            'tentang' => ['required', 'string', 'max:3000'],
            'visi' => ['required', 'string', 'max:1500'],
            'dasar_hukum_text' => ['required', 'string', 'max:5000'],
            'misi_text' => ['required', 'string', 'max:5000'],
            'tugas_text' => ['required', 'string', 'max:5000'],
            'struktur_jabatan' => ['required', 'array', 'min:1'],
            'struktur_jabatan.*' => ['required', 'string', 'max:150'],
            'struktur_nama' => ['required', 'array', 'min:1'],
            'struktur_nama.*' => ['required', 'string', 'max:150'],
            'kontak_alamat' => ['required', 'string', 'max:500'],
            'kontak_email' => ['required', 'string', 'max:150'],
            'kontak_telepon' => ['required', 'string', 'max:100'],
            'kontak_jam' => ['required', 'string', 'max:150'],
        ]);

        $splitLines = fn (string $text): array => array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $text) ?: []),
            fn (string $line): bool => $line !== ''
        ));

        $struktur = [];
        foreach ($data['struktur_jabatan'] as $idx => $jabatan) {
            $namaPejabat = trim((string) ($data['struktur_nama'][$idx] ?? ''));
            if ($jabatan !== '' && $namaPejabat !== '') {
                $struktur[] = ['jabatan' => trim($jabatan), 'nama' => $namaPejabat];
            }
        }

        $userId = Auth::id();
        $profilService->updateKey('nama', 'Nama Instansi / PPID', 'text', $data['nama'], $userId);
        $profilService->updateKey('tentang', 'Tentang PPID', 'textarea', $data['tentang'], $userId);
        $profilService->updateKey('visi', 'Visi', 'textarea', $data['visi'], $userId);
        $profilService->updateKey('dasar_hukum', 'Dasar Hukum', 'list', $splitLines($data['dasar_hukum_text']), $userId);
        $profilService->updateKey('misi', 'Misi', 'list', $splitLines($data['misi_text']), $userId);
        $profilService->updateKey('tugas', 'Tugas & Fungsi', 'list', $splitLines($data['tugas_text']), $userId);
        $profilService->updateKey('struktur', 'Struktur PPID', 'struktur', $struktur, $userId);
        $profilService->updateKey('kontak', 'Kontak & Alamat', 'kontak', [
            'alamat' => $data['kontak_alamat'],
            'email' => $data['kontak_email'],
            'telepon' => $data['kontak_telepon'],
            'jam' => $data['kontak_jam'],
        ], $userId);

        AuditLogger::log('updated', 'Memperbarui konten Profil PPID dinamis');

        return redirect()->route('admin.profil.edit')
            ->with('success', 'Profil PPID berhasil diperbarui dan langsung tampil di situs publik.');
    }
}
