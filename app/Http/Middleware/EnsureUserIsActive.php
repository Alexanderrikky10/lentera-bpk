<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /**
     * Cabut sesi akun yang sudah dinonaktifkan oleh Superuser.
     *
     * Middleware ini dipasang pada grup web sehingga akun yang dinonaktifkan
     * langsung kehilangan akses pada request berikutnya, termasuk bila masih
     * memegang cookie "remember me".
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null && ! $user->is_active) {
            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                abort(403, 'Akun ini sedang dinonaktifkan.');
            }

            return redirect()
                ->route('login')
                ->withErrors([
                    'username' => 'Akun ini sedang dinonaktifkan. Hubungi Superuser.',
                ]);
        }

        return $next($request);
    }
}
