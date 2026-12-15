<?php

namespace App\Controllers;

use App\Libraries\AuthService;

class Login extends BaseController
{
    // Menentukan alamat dashboard berdasarkan role
    private function getDashboardUrl(string $role): ?string
    {
        switch ($role) {
            case 'Admin':
                return '/admin/dashboard';

            case 'Guru':
                return '/guru/dashboard';

            case 'OrangTua':
                return '/orang-tua/dashboard';

            default:
                return null;
        }
    }

    public function index()
    {
        helper('url');

        // Jika sudah login, arahkan sesuai role
        if (session()->has('token')) {
            $role = (string) session()->get('role');
            $dashboard = $this->getDashboardUrl($role);

            if ($dashboard !== null) {
                return redirect()->to($dashboard);
            }

            // Hapus session jika role tidak valid
            session()->destroy();
        }

        return view('auth/login', [
            'title' => 'Login - SiPantau'
        ]);
    }

    public function authenticate()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return redirect()->to('/login')
                ->with('error', 'Username dan password wajib diisi.');
        }

        $authService = new AuthService();

        $result = $authService->login($username, $password);

        if (!$result['success']) {
            return redirect()->to('/login')
                ->with('error', $result['message']);
        }

        $user = $result['data'];

        // Ambil role pengguna
        $role = $user['role'] ?? '';

        // Tentukan dashboard berdasarkan role
        $dashboard = $this->getDashboardUrl($role);

        if ($dashboard === null) {
            return redirect()->to('/login')
                ->with('error', 'Role akun tidak dikenali.');
        }

        // Pastikan token tersedia
        if (empty($user['token'])) {
            return redirect()->to('/login')
                ->with('error', 'Token autentikasi tidak ditemukan.');
        }

        // Perbarui ID session untuk keamanan
        session()->regenerate(true);

        // Simpan informasi autentikasi dalam session
        session()->set([
            'token'    => $user['token'],
            'idUser'   => $user['idUser'] ?? null,
            'username' => $user['username'] ?? $username,
            'role'     => $role
        ]);

        // Arahkan pengguna ke dashboard sesuai role
        return redirect()->to($dashboard);
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')
            ->with('success', 'Anda berhasil logout.');
    }
}
