<?php

namespace App\Http\Middleware;

use App\Models\Kelola_Asset;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Periksa apakah pengguna sudah login
        if (!Auth::check()) {
            session()->flash('error', 'Anda harus login terlebih dahulu.');
            Log::warning('User not logged in, redirecting to login page');
            return redirect('/Login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil pengguna yang sedang login
        $user = Auth::user();

        // Periksa apakah pengguna memiliki salah satu role yang diperbolehkan
        if (!in_array($user->Role, $roles)) {
            session()->flash('error', 'Anda tidak memiliki izin untuk mengakses halaman ini.');
            Log::warning('Role mismatch for user: ' . $user->Email_Karyawan . '. Required role: ' . implode(', ', $roles));
            return redirect()->back()->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        Kelola_Asset::moveAssetsToMaintenance();

        // Role sesuai, lanjutkan request
        Log::info('Role verified for user: ' . $user->Email_Karyawan . '. Allowed access.');
        return $next($request);
    }
}

