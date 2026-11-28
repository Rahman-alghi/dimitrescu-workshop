<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        foreach ($roles as $role) {
            if ($user->role === 'owner' && $role !== 'owner') {
                continue;
            }

            if ($user->role === $role) {
                if ($role === 'owner' && !$user->is_verified) {
                    abort(403, 'Akun owner belum diverifikasi.');
                }
                return $next($request);
            }
        }

        abort(403);
    }
}
