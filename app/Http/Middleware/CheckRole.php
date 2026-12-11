<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (! session('sso_authenticated')) {
            return redirect()->route('home')->with('error', 'Silakan login terlebih dahulu.');
        }

        $availableRoles = session('available_roles', []);
        if ($availableRoles === [] && session('user_role')) {
            $availableRoles = [session('user_role')];
        }

        $isSuperAdmin = in_array('super_admin', $availableRoles, true);

        // Super admin dapat mengakses semua halaman, termasuk area admin
        // organisasi dan mahasiswa, tanpa harus memilih role terlebih dahulu.
        if (! $isSuperAdmin && array_intersect($availableRoles, $roles) === []) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        // Area admin organisasi bekerja dalam konteks satu organisasi aktif.
        // Bila konteks itu belum dipilih, arahkan pengguna ke halaman profil
        // untuk memilihnya, bukan ke halaman pemilih saat login.
        if ($request->routeIs('admin.*') && ! session('admin_organization_id')) {
            return redirect()->route('profile.index')
                ->with('error', 'Pilih organisasi aktif pada halaman profil terlebih dahulu untuk membuka halaman admin organisasi.');
        }

        return $next($request);
    }
}
