<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Memastikan user yang login memiliki salah satu role yang diizinkan.
     * Contoh pemakaian di route: ->middleware('role:owner') atau ->middleware('role:staff,owner')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->is('owner*')) {
                return redirect()->route('owner.login');
            }
            if ($request->is('staff*')) {
                return redirect()->route('staff.login');
            }

            return redirect('/');
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Akses ditolak. Anda tidak memiliki hak akses untuk halaman ini.');
        }

        return $next($request);
    }
}

