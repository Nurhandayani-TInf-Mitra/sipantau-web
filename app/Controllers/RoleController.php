<?php

namespace App\Controllers;

class RoleController extends BaseController
{
    /**
     * Memeriksa apakah pengguna sudah login
     * dan memiliki role yang sesuai.
     */
    protected function periksaRole(string $roleDiizinkan)
    {
        // Periksa session login.
        if (!session()->has('token')) {
            return redirect()->to('/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $rolePengguna = session()->get('role');

        // Jika role tidak sesuai, arahkan ke dashboard role sebenarnya.
        if ($rolePengguna !== $roleDiizinkan) {

            $dashboard = [
                'Admin'    => '/admin/dashboard',
                'Guru'     => '/guru/dashboard',
                'OrangTua' => '/orang-tua/dashboard'
            ];

            if (isset($dashboard[$rolePengguna])) {
                return redirect()->to($dashboard[$rolePengguna])
                    ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            }

            // Jika role tidak dikenali, hapus session.
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Role pengguna tidak dikenali.');
        }

        return null;
    }
}
