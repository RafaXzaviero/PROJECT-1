<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Require the authenticated user to hold one of the specified roles.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if ($user === null) {
            abort(403, 'Akses ditolak.');
        }

        $allowed = [];
        foreach ($roles as $role) {
            $enum = UserRole::tryFrom($role);
            if ($enum !== null) {
                $allowed[] = $enum;
            }
        }

        if ($allowed === [] || ! $user->hasRole(...$allowed)) {
            abort(403, 'Anda tidak memiliki hak akses untuk fitur ini.');
        }

        return $next($request);
    }
}
