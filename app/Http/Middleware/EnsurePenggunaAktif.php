<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePenggunaAktif
{
    /**
     * Pastikan pengguna yang sedang masuk masih berstatus aktif.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $pengguna = $request->user();

        if ($pengguna !== null) {
            $pengguna->loadMissing('jabatan');

            if (! $pengguna->aktif) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()
                    ->route('login')
                    ->withErrors(['email' => 'Akun Anda telah dinonaktifkan. Silakan hubungi HR.']);
            }
        }

        return $next($request);
    }
}
