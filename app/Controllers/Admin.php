<?php

namespace App\Controllers;

use App\Libraries\ApiService;

class Admin extends RoleController
{
    public function dashboard()
    {
        $akses = $this->periksaRole('Admin');

        if ($akses !== null) {
            return $akses;
        }

        return view('admin/dashboard', [
            'title' => 'Dashboard Admin - SiPantau',
            'username' => session()->get('username')
        ]);
    }

    public function profil()
    {
        $akses = $this->periksaRole('Admin');

        if ($akses !== null) {
            return $akses;
        }

        return view('admin/profil', [
            'title' => 'Profil Admin - SiPantau',
            'username' => session()->get('username')
        ]);
    }

    public function gantiPassword()
    {
        $akses = $this->periksaRole('Admin');

        if ($akses !== null) {
            return $akses;
        }

        return view('shared/ganti_password', [
            'title' => 'Ganti Password - SiPantau',
            'username' => session()->get('username'),
            'prefix' => 'admin'
        ]);
    }

    public function prosesGantiPassword()
    {
        $akses = $this->periksaRole('Admin');

        if ($akses !== null) {
            return $akses;
        }

        $aturan = [
            'passwordLama' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Password lama wajib diisi.'
                ]
            ],
            'passwordBaru' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Password baru wajib diisi.'
                ]
            ],
            'konfirmasiPassword' => [
                'rules' => 'required|matches[passwordBaru]',
                'errors' => [
                    'required' => 'Konfirmasi password baru wajib diisi.',
                    'matches' => 'Konfirmasi password baru tidak sama.'
                ]
            ]
        ];

        if (!$this->validate($aturan)) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->validator->getErrors());
        }

        $apiService = new ApiService();

        $payload = [
            'passwordLama' => $this->request->getPost('passwordLama'),
            'passwordBaru' => $this->request->getPost('passwordBaru')
        ];

        $hasil = $apiService->put(
            'user/change-password',
            session()->get('token'),
            $payload
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->back()
                ->withInput()
                ->with('error', $hasil['message']);
        }

        return redirect()->to('/admin/profil')->with(
            'success',
            'Password berhasil diubah.'
        );
    }

    public function pengguna()
    {
        $akses = $this->periksaRole('Admin');

        if ($akses !== null) {
            return $akses;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Ambil data akun pengguna.
        $hasilUser = $apiService->get('user', $token);

        if ($hasilUser['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilUser['success']) {
            return redirect()->to('/admin/dashboard')->with(
                'error',
                $hasilUser['message']
            );
        }

        // Ambil data profil Guru.
        $hasilGuru = $apiService->get('guru', $token);

        if (!$hasilGuru['success']) {
            return redirect()->to('/admin/dashboard')->with(
                'error',
                $hasilGuru['message']
            );
        }

        // Ambil data profil Orang Tua.
        $hasilOrtu = $apiService->get('ortu', $token);

        if (!$hasilOrtu['success']) {
            return redirect()->to('/admin/dashboard')->with(
                'error',
                $hasilOrtu['message']
            );
        }

        // Buat pemetaan profil berdasarkan idUser.
        $profilGuru = [];

        foreach ($hasilGuru['data'] as $guru) {
            $idUser = $guru['user']['idUser'] ?? null;

            if ($idUser !== null) {
                $profilGuru[$idUser] = $guru;
            }
        }

        $profilOrtu = [];

        foreach ($hasilOrtu['data'] as $ortu) {
            $idUser = $ortu['user']['idUser'] ?? null;

            if ($idUser !== null) {
                $profilOrtu[$idUser] = $ortu;
            }
        }

        // Gabungkan akun dengan profil masing-masing.
        $daftarPengguna = [];

        foreach ($hasilUser['data'] as $user) {
            $idUser = $user['idUser'];
            $role = $user['role'];

            $nama = '-';

            if ($role === 'Admin') {
                $nama = 'Administrator';
            } elseif ($role === 'Guru') {
                $nama = $profilGuru[$idUser]['namaGuru'] ?? '-';
            } elseif ($role === 'OrangTua') {
                $nama = $profilOrtu[$idUser]['namaOrtu'] ?? '-';
            }

            $daftarPengguna[] = [
                'idUser' => $idUser,
                'username' => $user['username'],
                'role' => $role,
                'nama' => $nama
            ];
        }

        return view('admin/pengguna/index', [
            'title' => 'Data Pengguna - SiPantau',
            'username' => session()->get('username'),
            'daftarPengguna' => $daftarPengguna
        ]);
    }

    public function tambahPengguna()
    {
        $akses = $this->periksaRole('Admin');

        if ($akses !== null) {
            return $akses;
        }

        return view('admin/pengguna/tambah', [
            'title' => 'Tambah Pengguna - SiPantau',
            'username' => session()->get('username')
        ]);
    }

    public function simpanPengguna()
    {
        $akses = $this->periksaRole('Admin');

        if ($akses !== null) {
            return $akses;
        }

        $role = $this->request->getPost('role');

        // Aturan validasi dasar.
        $aturan = [
            'role' => [
                'rules' => 'required|in_list[Admin,Guru,OrangTua]',
                'errors' => [
                    'required' => 'Role pengguna wajib dipilih.',
                    'in_list' => 'Role pengguna tidak valid.'
                ]
            ],
            'username' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Username wajib diisi.'
                ]
            ],
            'password' => [
                'rules' => 'required|min_length[6]',
                'errors' => [
                    'required' => 'Password wajib diisi.',
                    'min_length' => 'Password minimal 6 karakter.'
                ]
            ]
        ];

        // Validasi tambahan berdasarkan role.
        if ($role === 'Guru') {
            $aturan['namaGuru'] = [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama Guru wajib diisi.'
                ]
            ];

            $aturan['nip'] = [
                'rules' => 'required',
                'errors' => [
                    'required' => 'NIP wajib diisi.'
                ]
            ];

            $aturan['alamat'] = [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Alamat wajib diisi.'
                ]
            ];

            $aturan['noHp'] = [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nomor HP wajib diisi.'
                ]
            ];
        } elseif ($role === 'OrangTua') {
            $aturan['namaOrtu'] = [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama Orang Tua wajib diisi.'
                ]
            ];

            $aturan['alamat'] = [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Alamat wajib diisi.'
                ]
            ];

            $aturan['noHp'] = [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nomor HP wajib diisi.'
                ]
            ];
        }

        if (!$this->validate($aturan)) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->validator->getErrors());
        }

        // Siapkan data akun.
        $payload = [
            'username' => trim($this->request->getPost('username')),
            'password' => $this->request->getPost('password'),
            'role' => $role
        ];

        // Tambahkan data profil sesuai role.
        if ($role === 'Guru') {
            $payload['namaGuru'] = trim($this->request->getPost('namaGuru'));
            $payload['nip'] = trim($this->request->getPost('nip'));
            $payload['alamat'] = trim($this->request->getPost('alamat'));
            $payload['noHp'] = trim($this->request->getPost('noHp'));
        } elseif ($role === 'OrangTua') {
            $payload['namaOrtu'] = trim($this->request->getPost('namaOrtu'));
            $payload['alamat'] = trim($this->request->getPost('alamat'));
            $payload['noHp'] = trim($this->request->getPost('noHp'));
        }

        $apiService = new ApiService();

        $hasil = $apiService->post(
            'user',
            session()->get('token'),
            $payload
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->back()->withInput()->with(
                'error',
                'Gagal memperbarui profil orang tua: ' . $hasil['message']
            );
        }

        return redirect()->to('/admin/pengguna')->with(
            'success',
            'Pengguna baru berhasil ditambahkan.'
        );
    }

    public function editPengguna($id)
    {
        $akses = $this->periksaRole('Admin');

        if ($akses !== null) {
            return $akses;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Ambil data akun berdasarkan ID.
        $hasilUser = $apiService->get('user/' . $id, $token);

        if ($hasilUser['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilUser['success'] || !is_array($hasilUser['data'])) {
            return redirect()->to('/admin/pengguna')->with(
                'error',
                $hasilUser['message']
            );
        }

        $user = $hasilUser['data'];

        $pengguna = [
            'idUser' => $user['idUser'],
            'username' => $user['username'],
            'role' => $user['role'],
            'nama' => 'Administrator',
            'nip' => '',
            'alamat' => '',
            'noHp' => ''
        ];

        // Ambil profil Guru jika role Guru.
        if ($user['role'] === 'Guru') {
            $hasilGuru = $apiService->get('guru', $token);

            if (!$hasilGuru['success']) {
                return redirect()->to('/admin/pengguna')->with(
                    'error',
                    $hasilGuru['message']
                );
            }

            foreach ($hasilGuru['data'] as $guru) {
                if (($guru['user']['idUser'] ?? null) == $id) {
                    $pengguna['nama'] = $guru['namaGuru'] ?? '';
                    $pengguna['nip'] = $guru['nip'] ?? '';
                    $pengguna['alamat'] = $guru['alamat'] ?? '';
                    $pengguna['noHp'] = $guru['noHp'] ?? '';
                    break;
                }
            }
        }

        // Ambil profil Orang Tua jika role OrangTua.
        elseif ($user['role'] === 'OrangTua') {
            $hasilOrtu = $apiService->get('ortu', $token);

            if (!$hasilOrtu['success']) {
                return redirect()->to('/admin/pengguna')->with(
                    'error',
                    $hasilOrtu['message']
                );
            }

            foreach ($hasilOrtu['data'] as $ortu) {
                if (($ortu['user']['idUser'] ?? null) == $id) {
                    $pengguna['nama'] = $ortu['namaOrtu'] ?? '';
                    $pengguna['alamat'] = $ortu['alamat'] ?? '';
                    $pengguna['noHp'] = $ortu['noHp'] ?? '';
                    break;
                }
            }
        }

        return view('admin/pengguna/edit', [
            'title' => 'Edit Pengguna - SiPantau',
            'username' => session()->get('username'),
            'pengguna' => $pengguna
        ]);
    }

    public function updatePengguna($id)
    {
        $akses = $this->periksaRole('Admin');

        if ($akses !== null) {
            return $akses;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Ambil akun yang akan diperbarui.
        $hasilUser = $apiService->get('user/' . $id, $token);

        if ($hasilUser['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilUser['success'] || !is_array($hasilUser['data'])) {
            return redirect()->to('/admin/pengguna')->with(
                'error',
                $hasilUser['message']
            );
        }

        $role = $hasilUser['data']['role'];

        // Validasi username.
        $aturan = [
            'username' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Username wajib diisi.'
                ]
            ]
        ];

        // Validasi tambahan untuk Guru.
        if ($role === 'Guru') {
            $aturan['namaGuru'] = 'required';
            $aturan['nip'] = 'required';
            $aturan['alamat'] = 'required';
            $aturan['noHp'] = 'required';
        }

        // Validasi tambahan untuk Orang Tua.
        elseif ($role === 'OrangTua') {
            $aturan['namaOrtu'] = 'required';
            $aturan['alamat'] = 'required';
            $aturan['noHp'] = 'required';
        }

        if (!$this->validate($aturan)) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->validator->getErrors());
        }

        // Siapkan data akun.
        $payload = [
            'username' => trim($this->request->getPost('username')),
            'role' => $role
        ];

        // Tambahkan data profil Guru.
        if ($role === 'Guru') {
            $payload['namaGuru'] = trim($this->request->getPost('namaGuru'));
            $payload['nip'] = trim($this->request->getPost('nip'));
            $payload['alamat'] = trim($this->request->getPost('alamat'));
            $payload['noHp'] = trim($this->request->getPost('noHp'));
        }

        // Tambahkan data profil Orang Tua.
        elseif ($role === 'OrangTua') {
            $payload['namaOrtu'] = trim($this->request->getPost('namaOrtu'));
            $payload['alamat'] = trim($this->request->getPost('alamat'));
            $payload['noHp'] = trim($this->request->getPost('noHp'));
        }

        $hasil = $apiService->put(
            'user/' . $id,
            $token,
            $payload
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->back()
                ->withInput()
                ->with('error', $hasil['message']);
        }

        return redirect()->to('/admin/pengguna')->with(
            'success',
            'Data pengguna berhasil diperbarui.'
        );
    }

    // RESET PASSWORD PENGGUNA
    public function resetPassword($id)
    {
        $akses = $this->periksaRole('Admin');

        if ($akses !== null) {
            return $akses;
        }

        // Validasi password baru.
        $aturan = [
            'passwordBaru' => [
                'rules' => 'required|min_length[6]',
                'errors' => [
                    'required' => 'Password baru wajib diisi.',
                    'min_length' => 'Password minimal 6 karakter.'
                ]
            ],
            'konfirmasiPassword' => [
                'rules' => 'required|matches[passwordBaru]',
                'errors' => [
                    'required' => 'Konfirmasi password wajib diisi.',
                    'matches' => 'Konfirmasi password tidak sama.'
                ]
            ]
        ];

        if (!$this->validate($aturan)) {
            $pesanError = implode(
                ' ',
                $this->validator->getErrors()
            );

            return redirect()->back()->with(
                'error',
                $pesanError
            );
        }

        $apiService = new ApiService();

        $payload = [
            'passwordBaru' => $this->request->getPost('passwordBaru')
        ];

        // Kirim permintaan reset password ke API.
        $hasil = $apiService->put(
            'user/' . $id . '/reset-password',
            session()->get('token'),
            $payload
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->back()
                ->withInput()
                ->with('error', $hasil['message']);
        }

        return redirect()->to('/admin/pengguna')->with(
            'success',
            'Password pengguna berhasil direset.'
        );
    }

    // HAPUS PENGGUNA
    public function hapusPengguna($id)
    {
        $akses = $this->periksaRole('Admin');
        if ($akses !== null) return $akses;

        $apiService = new ApiService();

        $hasil = $apiService->delete(
            'user/' . $id,
            session()->get('token')
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->back()->with(
                'error',
                $hasil['message']
            );
        }

        return redirect()->to('/admin/pengguna')->with(
            'success',
            'Pengguna berhasil dihapus.'
        );
    }

    public function siswa()
{
    if ($redirect = $this->periksaRole('Admin')) {
        return $redirect;
    }

    $apiService = new ApiService();
    $token = session()->get('token');

    $hasilSiswa = $apiService->get('siswa', $token);

    if (!$hasilSiswa['success']) {
        if (($hasilSiswa['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi Anda telah berakhir. Silakan login kembali.');
        }

        return redirect()->to('/admin/dashboard')
            ->with('error', $hasilSiswa['message']);
    }

    $hasilKelas = $apiService->get('kelas', $token);
    $hasilOrtu = $apiService->get('ortu', $token);

    return view('admin/siswa/index', [
        'title' => 'Pengelolaan Siswa - SiPantau',
        'daftarSiswa' => $hasilSiswa['data'] ?? [],
        'daftarKelas' => $hasilKelas['data'] ?? [],
        'daftarOrtu' => $hasilOrtu['data'] ?? [],
    ]);
}

    public function tambahSiswa()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasilKelas = $apiService->get('kelas', $token);
        $hasilOrtu = $apiService->get('ortu', $token);

        return view('admin/siswa/tambah', [
            'title' => 'Tambah Siswa - SiPantau',
            'daftarKelas' => $hasilKelas['data'] ?? [],
            'daftarOrtu' => $hasilOrtu['data'] ?? [],
        ]);
    }

    public function simpanSiswa()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $validasi = [
            'nis' => 'required',
            'nisn' => 'required',
            'namaSiswa' => 'required',
            'idKelas' => 'required',
            'idOrtu' => 'required',
        ];

        if (!$this->validate($validasi)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Mohon lengkapi seluruh data siswa.');
        }

        $payload = [
            'nis' => $this->request->getPost('nis'),
            'nisn' => $this->request->getPost('nisn'),
            'namaSiswa' => $this->request->getPost('namaSiswa'),
            'kelas' => [
                'idKelas' => (int) $this->request->getPost('idKelas'),
            ],
            'orangTua' => [
                'idOrtu' => (int) $this->request->getPost('idOrtu'),
            ],
        ];

        $apiService = new ApiService();
        $hasil = $apiService->post(
            'siswa',
            session()->get('token'),
            $payload
        );

        if (!$hasil['success']) {
            return redirect()->back()
                ->withInput()
                ->with('error', $hasil['message']);
        }

        return redirect()->to('/admin/siswa')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

public function detailSiswa($nis)
{
    if ($redirect = $this->periksaRole('Admin')) {
        return $redirect;
    }

    $apiService = new ApiService();
    $token = session()->get('token');

    // Ambil detail siswa.
    $hasilSiswa = $apiService->get(
        'siswa/' . rawurlencode($nis),
        $token
    );

    if (($hasilSiswa['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    if (empty($hasilSiswa['success'])) {
        return redirect()->to('/admin/siswa')
            ->with('error', $hasilSiswa['message'] ?? 'Gagal mengambil data siswa.');
    }

    $siswa = $hasilSiswa['data'];

    // Ambil hasil analisis AI.
    $hasilAi = $apiService->get(
        'ai/analisis/' . rawurlencode($nis),
        $token
    );

    if (($hasilAi['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    $dataAi = null;
    $aiError = null;

    if (!empty($hasilAi['success']) && is_array($hasilAi['data'] ?? null)) {
        $dataAi = $hasilAi['data'];
    } else {
        $aiError = 'Hasil analisis AI belum dapat ditampilkan.';
    }

    return view('admin/siswa/detail', [
        'title' => 'Detail Siswa - SiPantau',
        'siswa' => $siswa,
        'hasilAi' => $dataAi,
        'aiError' => $aiError,
    ]);
}

    public function editSiswa($nis)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasilSiswa = $apiService->get(
            'siswa/' . rawurlencode($nis),
            $token
        );

        if (!$hasilSiswa['success']) {
            return redirect()->to('/admin/siswa')
                ->with('error', $hasilSiswa['message']);
        }

        $hasilKelas = $apiService->get('kelas', $token);
        $hasilOrtu = $apiService->get('ortu', $token);

        return view('admin/siswa/edit', [
            'title' => 'Edit Siswa - SiPantau',
            'siswa' => $hasilSiswa['data'],
            'daftarKelas' => $hasilKelas['data'] ?? [],
            'daftarOrtu' => $hasilOrtu['data'] ?? [],
        ]);
    }

    public function updateSiswa($nis)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $validasi = [
            'nisn' => 'required',
            'namaSiswa' => 'required',
            'idKelas' => 'required',
            'idOrtu' => 'required',
        ];

        if (!$this->validate($validasi)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Mohon lengkapi seluruh data siswa.');
        }

        $payload = [
            'nisn' => $this->request->getPost('nisn'),
            'namaSiswa' => $this->request->getPost('namaSiswa'),
            'kelas' => [
                'idKelas' => (int) $this->request->getPost('idKelas'),
            ],
            'orangTua' => [
                'idOrtu' => (int) $this->request->getPost('idOrtu'),
            ],
        ];

        $apiService = new ApiService();

        $hasil = $apiService->put(
            'siswa/' . rawurlencode($nis),
            session()->get('token'),
            $payload
        );

        if (!$hasil['success']) {
            return redirect()->back()
                ->withInput()
                ->with('error', $hasil['message']);
        }

        return redirect()->to('/admin/siswa')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function hapusSiswa($nis)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();

        $hasil = $apiService->delete(
            'siswa/' . rawurlencode($nis),
            session()->get('token')
        );

        if (!$hasil['success']) {
            return redirect()->to('/admin/siswa')
                ->with('error', $hasil['message']);
        }

        return redirect()->to('/admin/siswa')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    // DATA GURU
    public function guru()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Ambil seluruh data Guru dari API.
        $hasilGuru = $apiService->get('guru', $token);

        // Periksa apakah sesi login telah berakhir.
        if ($hasilGuru['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        // Periksa kegagalan pengambilan data.
        if (!$hasilGuru['success']) {
            return redirect()->to('/admin/dashboard')->with(
                'error',
                $hasilGuru['message']
            );
        }

        return view('admin/guru/index', [
            'title' => 'Data Guru - SiPantau',
            'daftarGuru' => $hasilGuru['data'] ?? [],
        ]);
    }

    // FORM TAMBAH GURU
    public function tambahGuru()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        return view('admin/guru/tambah', [
            'title' => 'Tambah Guru - SiPantau'
        ]);
    }

    // SIMPAN GURU
    public function simpanGuru()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $aturan = [
            'username' => 'required',
            'password' => 'required|min_length[6]',
            'namaGuru' => 'required',
            'nip' => 'required',
            'alamat' => 'required',
            'noHp' => 'required',
        ];

        if (!$this->validate($aturan)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Mohon lengkapi seluruh data guru. Password minimal 6 karakter.');
        }

        $payload = [
            'username' => trim($this->request->getPost('username')),
            'password' => $this->request->getPost('password'),
            'role' => 'Guru',
            'namaGuru' => trim($this->request->getPost('namaGuru')),
            'nip' => trim($this->request->getPost('nip')),
            'alamat' => trim($this->request->getPost('alamat')),
            'noHp' => trim($this->request->getPost('noHp')),
        ];

        $apiService = new ApiService();

        $hasil = $apiService->post(
            'user',
            session()->get('token'),
            $payload
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->back()
                ->withInput()
                ->with('error', $hasil['message']);
        }

        return redirect()->to('/admin/guru')->with(
            'success',
            'Data guru berhasil ditambahkan.'
        );
    }

    // FORM EDIT GURU
    public function editGuru($idGuru)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasil = $apiService->get('guru/' . $idGuru, $token);

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success'] || !is_array($hasil['data'])) {
            return redirect()->to('/admin/guru')->with(
                'error',
                $hasil['message']
            );
        }

        return view('admin/guru/edit', [
            'title' => 'Edit Guru - SiPantau',
            'guru' => $hasil['data']
        ]);
    }

    // UPDATE GURU
    public function updateGuru($idGuru)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $aturan = [
            'username' => 'required',
            'namaGuru' => 'required',
            'nip' => 'required',
            'alamat' => 'required',
            'noHp' => 'required',
        ];

        if (!$this->validate($aturan)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Mohon lengkapi seluruh data guru.');
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Ambil data guru untuk memperoleh idUser.
        $hasilGuru = $apiService->get('guru/' . $idGuru, $token);

        if ($hasilGuru['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilGuru['success']) {
            return redirect()->to('/admin/guru')->with(
                'error',
                $hasilGuru['message']
            );
        }

        $idUser = $hasilGuru['data']['user']['idUser'] ?? null;

        if (!$idUser) {
            return redirect()->to('/admin/guru')->with(
                'error',
                'Akun pengguna yang terhubung dengan guru tidak ditemukan.'
            );
        }

        $payload = [
            'username' => trim($this->request->getPost('username')),
            'role' => 'Guru',
            'namaGuru' => trim($this->request->getPost('namaGuru')),
            'nip' => trim($this->request->getPost('nip')),
            'alamat' => trim($this->request->getPost('alamat')),
            'noHp' => trim($this->request->getPost('noHp')),
        ];

        $hasil = $apiService->put(
            'user/' . $idUser,
            $token,
            $payload
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->back()
                ->withInput()
                ->with('error', $hasil['message']);
        }

        return redirect()->to('/admin/guru')->with(
            'success',
            'Data guru berhasil diperbarui.'
        );
    }

    // HAPUS GURU
    public function hapusGuru($idGuru)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Cari idUser berdasarkan idGuru.
        $hasilGuru = $apiService->get('guru/' . $idGuru, $token);

        if ($hasilGuru['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilGuru['success']) {
            return redirect()->to('/admin/guru')->with(
                'error',
                $hasilGuru['message']
            );
        }

        $idUser = $hasilGuru['data']['user']['idUser'] ?? null;

        if (!$idUser) {
            return redirect()->to('/admin/guru')->with(
                'error',
                'Akun pengguna yang terhubung dengan guru tidak ditemukan.'
            );
        }

        // Hapus akun pengguna beserta profilnya melalui endpoint user.
        $hasil = $apiService->delete(
            'user/' . $idUser,
            $token
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->to('/admin/guru')->with(
                'error',
                $hasil['message']
            );
        }

        return redirect()->to('/admin/guru')->with(
            'success',
            'Data guru berhasil dihapus.'
        );
    }

// ===============================
// DATA ORANG TUA
// ===============================

    // MENAMPILKAN DATA ORANG TUA
    public function orangTua()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasilOrtu = $apiService->get('ortu', $token);

        if ($hasilOrtu['status'] === 401) {
            session()->destroy();
                return redirect()->to('/login')->with(
                    'error',
                    'Sesi login telah berakhir. Silakan login kembali.'
                );
        }

        if (!$hasilOrtu['success']) {
            return redirect()->to('/admin/dashboard')->with(
                'error',
                $hasilOrtu['message']
            );
        }

        return view('admin/orang_tua/index', [
            'title' => 'Data Orang Tua - SiPantau',
            'daftarOrtu' => $hasilOrtu['data'] ?? [],
        ]);
    }

    // DETAIL ORANG TUA BESERTA DATA ANAK
    public function detailOrangTua($idOrtu)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Ambil data orang tua berdasarkan ID.
        $hasilOrtu = $apiService->get(
            'ortu/' . $idOrtu,
            $token
        );

        if (($hasilOrtu['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (
            !$hasilOrtu['success'] ||
            !is_array($hasilOrtu['data'] ?? null)
        ) {
            return redirect()->to('/admin/orang-tua')->with(
                'error',
                $hasilOrtu['message'] ?? 'Data orang tua tidak ditemukan.'
            );
        }

        // Ambil seluruh data siswa.
        $hasilSiswa = $apiService->get('siswa', $token);

        if (($hasilSiswa['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilSiswa['success']) {
            return redirect()->to('/admin/orang-tua')->with(
                'error',
                $hasilSiswa['message'] ?? 'Gagal mengambil data siswa.'
            );
        }

        $dataSiswa = $hasilSiswa['data'] ?? [];

        if (!is_array($dataSiswa)) {
            $dataSiswa = [];
        }

        // Saring siswa berdasarkan ID orang tua.
        $daftarAnak = array_values(array_filter(
            $dataSiswa,
            function ($siswa) use ($idOrtu) {
                return (string) ($siswa['orangTua']['idOrtu'] ?? '') ===
                    (string) $idOrtu;
            }
        ));

        // Urutkan berdasarkan nama siswa.
        usort($daftarAnak, function ($a, $b) {
            return strcasecmp(
                $a['namaSiswa'] ?? '',
                $b['namaSiswa'] ?? ''
            );
        });

        return view('admin/orang_tua/detail', [
            'title' => 'Detail Orang Tua - SiPantau',
            'ortu' => $hasilOrtu['data'],
            'daftarAnak' => $daftarAnak,
        ]);
    }

    // FORM TAMBAH ORANG TUA
    public function tambahOrangTua()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        return view('admin/orang_tua/tambah', [
            'title' => 'Tambah Orang Tua - SiPantau',
        ]);
    }

    // SIMPAN ORANG TUA
    public function simpanOrangTua()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $aturan = [
            'username' => 'required',
            'password' => 'required|min_length[6]',
            'namaOrtu' => 'required',
            'alamat' => 'required',
            'noHp' => 'required',
        ];

        if (!$this->validate($aturan)) {
            return redirect()->back()->withInput()->with(
                'error',
                'Mohon lengkapi seluruh data orang tua. Password minimal 6 karakter.'
            );
        }

        $payload = [
            'username' => trim($this->request->getPost('username')),
            'password' => $this->request->getPost('password'),
            'role' => 'OrangTua',
            'namaOrtu' => trim($this->request->getPost('namaOrtu')),
            'alamat' => trim($this->request->getPost('alamat')),
            'noHp' => trim($this->request->getPost('noHp')),
        ];

        $apiService = new ApiService();

        $hasil = $apiService->post(
            'user',
            session()->get('token'),
            $payload
        );

        if ($hasil['status'] === 401) {
            session()->destroy();
            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->back()->withInput()->with(
                'error',
                $hasil['message']
            );
        }

        return redirect()->to('/admin/orang-tua')->with(
            'success',
            'Data orang tua berhasil ditambahkan.'
        );
    }

    // FORM EDIT ORANG TUA
    public function editOrangTua($idOrtu)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasil = $apiService->get('ortu/' . $idOrtu, $token);

        if ($hasil['status'] === 401) {
            session()->destroy();
            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success'] || !is_array($hasil['data'])) {
            return redirect()->to('/admin/orang-tua')->with(
                'error',
                $hasil['message']
            );
        }

        return view('admin/orang_tua/edit', [
            'title' => 'Edit Orang Tua - SiPantau',
            'ortu' => $hasil['data'],
        ]);
    }

    // UPDATE ORANG TUA
    public function updateOrangTua($idOrtu)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $aturan = [
            'username' => 'required',
            'namaOrtu' => 'required',
            'alamat' => 'required',
            'noHp' => 'required',
        ];

        if (!$this->validate($aturan)) {
            $pesanError = implode(' ', $this->validator->getErrors());

            return redirect()->back()->withInput()->with(
                'error',
                $pesanError
            );
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Ambil detail orang tua untuk mendapatkan idUser
        $hasilOrtu = $apiService->get('ortu/' . $idOrtu, $token);

        if ($hasilOrtu['status'] === 401) {
            session()->destroy();
            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilOrtu['success']) {
            return redirect()->to('/admin/orang-tua')->with(
                'error',
                $hasilOrtu['message']
            );
        }

        $idUser = $hasilOrtu['data']['user']['idUser'] ?? null;

        if (!$idUser) {
            return redirect()->to('/admin/orang-tua')->with(
                'error',
                'Akun pengguna yang terhubung dengan orang tua tidak ditemukan.'
            );
        }

        // Perbarui akun pengguna dan data profil orang tua
        $payloadUser = [
            'username' => trim($this->request->getPost('username')),
            'role' => 'OrangTua',
            'namaOrtu' => trim($this->request->getPost('namaOrtu')),
            'alamat' => trim($this->request->getPost('alamat')),
            'noHp' => trim($this->request->getPost('noHp')),
        ];

        $hasilUser = $apiService->put(
            'user/' . $idUser,
            $token,
            $payloadUser
        );

        if ($hasilUser['status'] === 401) {
            session()->destroy();
            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilUser['success']) {
            return redirect()->back()->withInput()->with(
                'error',
                'Gagal memperbarui akun pengguna: ' . $hasilUser['message']
            );
        }

        // Perbarui profil orang tua
        $payloadOrtu = [
            'user' => [
                'idUser' => $idUser,
            ],
            'namaOrtu' => trim($this->request->getPost('namaOrtu')),
            'alamat' => trim($this->request->getPost('alamat')),
            'noHp' => trim($this->request->getPost('noHp')),
        ];

        $hasil = $apiService->put(
            'ortu/' . $idOrtu,
            $token,
            $payloadOrtu
        );

        if ($hasil['status'] === 401) {
            session()->destroy();
            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->back()->withInput()->with(
                'error',
                $hasil['message']
            );
        }

        return redirect()->to('/admin/orang-tua')->with(
            'success',
            'Data orang tua berhasil diperbarui.'
        );
    }

    // HAPUS ORANG TUA
    public function hapusOrangTua($idOrtu)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Ambil idUser yang terhubung dengan orang tua
        $hasilOrtu = $apiService->get('ortu/' . $idOrtu, $token);

        if ($hasilOrtu['status'] === 401) {
            session()->destroy();
            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilOrtu['success']) {
            return redirect()->to('/admin/orang-tua')->with(
                'error',
                $hasilOrtu['message']
            );
        }

        $idUser = $hasilOrtu['data']['user']['idUser'] ?? null;

        if (!$idUser) {
            return redirect()->to('/admin/orang-tua')->with(
                'error',
                'Akun pengguna yang terhubung dengan orang tua tidak ditemukan.'
            );
        }

        $hasil = $apiService->delete('user/' . $idUser, $token);

        if ($hasil['status'] === 401) {
            session()->destroy();
            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->to('/admin/orang-tua')->with(
                'error',
                $hasil['message']
            );
        }

        return redirect()->to('/admin/orang-tua')->with(
            'success',
            'Data orang tua berhasil dihapus.'
        );
    }

// ===============================
// DATA KELAS
// ===============================

    // MENAMPILKAN DATA KELAS
    public function kelas()
{
    if ($redirect = $this->periksaRole('Admin')) {
        return $redirect;
    }

    $apiService = new ApiService();
    $token = session()->get('token');

    $hasilKelas = $apiService->get('kelas', $token);

    if (($hasilKelas['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')->with(
            'error',
            'Sesi login telah berakhir. Silakan login kembali.'
        );
    }

    if (empty($hasilKelas['success'])) {
        return view('admin/kelas/index', [
            'title' => 'Data Kelas - SiPantau',
            'daftarKelas' => [],
            'apiError' => $hasilKelas['message'] ?? 'Gagal mengambil data kelas.'
        ]);
    }

    $daftarKelas = $hasilKelas['data'] ?? [];

    if (!is_array($daftarKelas)) {
        $daftarKelas = [];
    }

    return view('admin/kelas/index', [
        'title' => 'Data Kelas - SiPantau',
        'daftarKelas' => $daftarKelas,
        'apiError' => null
    ]);
}

// DETAIL KELAS DAN DAFTAR SISWA
public function detailKelas($idKelas)
{
    if ($redirect = $this->periksaRole('Admin')) {
        return $redirect;
    }

    $apiService = new ApiService();
    $token = session()->get('token');

    // Ambil informasi kelas
    $hasilKelas = $apiService->get(
        'kelas/' . $idKelas,
        $token
    );

    if (($hasilKelas['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')->with(
            'error',
            'Sesi login telah berakhir. Silakan login kembali.'
        );
    }

    if (empty($hasilKelas['success'])) {
        return redirect()->to('/admin/kelas')->with(
            'error',
            $hasilKelas['message'] ?? 'Data kelas tidak ditemukan.'
        );
    }

    // Ambil seluruh data siswa
    $hasilSiswa = $apiService->get('siswa', $token);

    if (($hasilSiswa['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')->with(
            'error',
            'Sesi login telah berakhir. Silakan login kembali.'
        );
    }

    if (empty($hasilSiswa['success'])) {
        return redirect()->to('/admin/kelas')->with(
            'error',
            $hasilSiswa['message'] ?? 'Gagal mengambil data siswa.'
        );
    }

    $dataSiswa = $hasilSiswa['data'] ?? [];

    if (!is_array($dataSiswa)) {
        $dataSiswa = [];
    }

    // Saring siswa berdasarkan kelas yang dipilih
    $daftarSiswa = array_values(array_filter(
        $dataSiswa,
        function ($siswa) use ($idKelas) {
            return (string) ($siswa['kelas']['idKelas'] ?? '') === (string) $idKelas;
        }
    ));

    // Urutkan siswa berdasarkan nama
    usort($daftarSiswa, function ($a, $b) {
        return strcasecmp(
            $a['namaSiswa'] ?? '',
            $b['namaSiswa'] ?? ''
        );
    });

    return view('admin/kelas/detail', [
        'title' => 'Detail Kelas - SiPantau',
        'kelas' => $hasilKelas['data'],
        'daftarSiswa' => $daftarSiswa
    ]);
}

    // FORM TAMBAH KELAS
    public function tambahKelas()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        return view('admin/kelas/tambah', [
            'title' => 'Tambah Kelas - SiPantau',
        ]);
    }

    // SIMPAN KELAS
    public function simpanKelas()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        if (!$this->validate([
            'namaKelas' => 'required',
        ])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nama kelas wajib diisi.');
        }

        $payload = [
            'namaKelas' => trim($this->request->getPost('namaKelas')),
        ];

        $apiService = new ApiService();

        $hasil = $apiService->post(
            'kelas',
            session()->get('token'),
            $payload
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->back()
                ->withInput()
                ->with('error', $hasil['message']);
        }

        return redirect()->to('/admin/kelas')->with(
            'success',
            'Data kelas berhasil ditambahkan.'
        );
    }

    // FORM EDIT KELAS
    public function editKelas($idKelas)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();

        $hasil = $apiService->get(
            'kelas/' . $idKelas,
            session()->get('token')
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->to('/admin/kelas')->with(
                'error',
                $hasil['message']
            );
        }

        return view('admin/kelas/edit', [
            'title' => 'Edit Kelas - SiPantau',
            'kelas' => $hasil['data'],
        ]);
    }

    // UPDATE KELAS
    public function updateKelas($idKelas)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        if (!$this->validate([
            'namaKelas' => 'required',
        ])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nama kelas wajib diisi.');
        }

        $payload = [
            'namaKelas' => trim($this->request->getPost('namaKelas')),
        ];

        $apiService = new ApiService();

        $hasil = $apiService->put(
            'kelas/' . $idKelas,
            session()->get('token'),
            $payload
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->back()
                ->withInput()
                ->with('error', $hasil['message']);
        }

        return redirect()->to('/admin/kelas')->with(
            'success',
            'Data kelas berhasil diperbarui.'
        );
    }

    // HAPUS KELAS
    public function hapusKelas($idKelas)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();

        $hasil = $apiService->delete(
            'kelas/' . $idKelas,
            session()->get('token')
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->to('/admin/kelas')->with(
                'error',
                $hasil['message']
            );
        }

        return redirect()->to('/admin/kelas')->with(
            'success',
            'Data kelas berhasil dihapus.'
        );
    }

    // ===============================
    // DATA MATA PELAJARAN
    // ===============================

    // MENAMPILKAN DATA MATA PELAJARAN
    public function mataPelajaran()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasilMapel = $apiService->get('mapel', $token);

        if ($hasilMapel['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilMapel['success']) {
            return redirect()->to('/admin/dashboard')->with(
                'error',
                $hasilMapel['message']
            );
        }

        return view('admin/mata_pelajaran/index', [
            'title' => 'Data Mata Pelajaran - SiPantau',
            'daftarMapel' => $hasilMapel['data'] ?? [],
        ]);
    }

    public function detailMataPelajaran($idMapel)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Ambil detail mata pelajaran.
        $hasilMapel = $apiService->get('mapel/' . $idMapel, $token);

        if ($hasilMapel['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilMapel['success']) {
            return redirect()->to('/admin/mata-pelajaran')->with(
                'error',
                $hasilMapel['message']
            );
        }

        // Ambil seluruh relasi guru dan mata pelajaran.
        $hasilGuruMapel = $apiService->get('gurumapel', $token);

        if ($hasilGuruMapel['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilGuruMapel['success']) {
            return redirect()->to('/admin/mata-pelajaran')->with(
                'error',
                $hasilGuruMapel['message']
            );
        }

        // Ambil seluruh data guru.
        $hasilGuru = $apiService->get('guru', $token);

        if ($hasilGuru['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilGuru['success']) {
            return redirect()->to('/admin/mata-pelajaran')->with(
                'error',
                $hasilGuru['message']
            );
        }

        $daftarGuruMapel = $hasilGuruMapel['data'] ?? [];

        // Saring guru pengampu untuk mata pelajaran yang sedang dibuka.
        $daftarPengampu = array_values(array_filter(
            $daftarGuruMapel,
            function ($item) use ($idMapel) {
                return (string) ($item['mapel']['idMapel'] ?? '') === (string) $idMapel;
            }
        ));

        // Catat ID guru yang sudah mengampu mata pelajaran ini.
        $idGuruTerdaftar = [];

        foreach ($daftarPengampu as $item) {
            $idGuru = $item['guru']['idGuru'] ?? null;

            if ($idGuru !== null) {
                $idGuruTerdaftar[] = (string) $idGuru;
            }
        }

        // Guru yang sudah mengampu tidak dimasukkan ke pilihan tambah.
        $daftarGuruTersedia = array_values(array_filter(
            $hasilGuru['data'] ?? [],
            function ($guru) use ($idGuruTerdaftar) {
                return !in_array(
                    (string) ($guru['idGuru'] ?? ''),
                    $idGuruTerdaftar,
                    true
                );
            }
        ));

        return view('admin/mata_pelajaran/detail', [
            'title' => 'Detail Mata Pelajaran - SiPantau',
            'mapel' => $hasilMapel['data'],
            'daftarPengampu' => $daftarPengampu,
            'daftarGuruTersedia' => $daftarGuruTersedia,
        ]);
    }

    // FORM TAMBAH MATA PELAJARAN
    public function tambahMataPelajaran()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        return view('admin/mata_pelajaran/tambah', [
            'title' => 'Tambah Mata Pelajaran - SiPantau',
        ]);
    }

    // SIMPAN MATA PELAJARAN
    public function simpanMataPelajaran()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        if (!$this->validate([
            'namaMapel' => 'required',
        ])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nama mata pelajaran wajib diisi.');
        }

        $payload = [
            'namaMapel' => trim($this->request->getPost('namaMapel')),
        ];

        $apiService = new ApiService();

        $hasil = $apiService->post(
            'mapel',
            session()->get('token'),
            $payload
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->back()
                ->withInput()
                ->with('error', $hasil['message']);
        }

        return redirect()->to('/admin/mata-pelajaran')->with(
            'success',
            'Data mata pelajaran berhasil ditambahkan.'
        );
    }

    // FORM EDIT MATA PELAJARAN
    public function editMataPelajaran($idMapel)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();

        $hasil = $apiService->get(
            'mapel/' . $idMapel,
            session()->get('token')
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->to('/admin/mata-pelajaran')->with(
                'error',
                $hasil['message']
            );
        }

        return view('admin/mata_pelajaran/edit', [
            'title' => 'Edit Mata Pelajaran - SiPantau',
            'mapel' => $hasil['data'],
        ]);
    }

    // UPDATE MATA PELAJARAN
    public function updateMataPelajaran($idMapel)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        if (!$this->validate([
            'namaMapel' => 'required',
        ])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nama mata pelajaran wajib diisi.');
        }

        $payload = [
            'namaMapel' => trim($this->request->getPost('namaMapel')),
        ];

        $apiService = new ApiService();

        $hasil = $apiService->put(
            'mapel/' . $idMapel,
            session()->get('token'),
            $payload
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->back()
                ->withInput()
                ->with('error', $hasil['message']);
        }

        return redirect()->to('/admin/mata-pelajaran')->with(
            'success',
            'Data mata pelajaran berhasil diperbarui.'
        );
    }

    // HAPUS MATA PELAJARAN
    public function hapusMataPelajaran($idMapel)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();

        $hasil = $apiService->delete(
            'mapel/' . $idMapel,
            session()->get('token')
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->to('/admin/mata-pelajaran')->with(
                'error',
                $hasil['message']
            );
        }

        return redirect()->to('/admin/mata-pelajaran')->with(
            'success',
            'Data mata pelajaran berhasil dihapus.'
        );
    }

        // FORM TAMBAH GURU PENGAMPU
    public function tambahGuruPengampu($idMapel)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Ambil data mata pelajaran.
        $hasilMapel = $apiService->get('mapel/' . $idMapel, $token);

        if ($hasilMapel['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilMapel['success']) {
            return redirect()->to('/admin/mata-pelajaran')->with(
                'error',
                $hasilMapel['message']
            );
        }

        // Ambil seluruh relasi guru dan mata pelajaran.
        $hasilGuruMapel = $apiService->get('gurumapel', $token);

        if ($hasilGuruMapel['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilGuruMapel['success']) {
            return redirect()->to('/admin/mata-pelajaran/detail/' . $idMapel)->with(
                'error',
                $hasilGuruMapel['message']
            );
        }

        // Ambil seluruh data guru.
        $hasilGuru = $apiService->get('guru', $token);

        if ($hasilGuru['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilGuru['success']) {
            return redirect()->to('/admin/mata-pelajaran/detail/' . $idMapel)->with(
                'error',
                $hasilGuru['message']
            );
        }

        // Catat ID guru yang sudah mengampu mata pelajaran ini.
        $idGuruTerdaftar = [];

        foreach ($hasilGuruMapel['data'] ?? [] as $item) {
            if ((string) ($item['mapel']['idMapel'] ?? '') === (string) $idMapel) {
                $idGuru = $item['guru']['idGuru'] ?? null;

                if ($idGuru !== null) {
                    $idGuruTerdaftar[] = (string) $idGuru;
                }
            }
        }

        // Hanya tampilkan guru yang belum menjadi pengampu.
        $daftarGuruTersedia = array_values(array_filter(
            $hasilGuru['data'] ?? [],
            function ($guru) use ($idGuruTerdaftar) {
                return !in_array(
                    (string) ($guru['idGuru'] ?? ''),
                    $idGuruTerdaftar,
                    true
                );
            }
        ));

        return view('admin/mata_pelajaran/form_guru_pengampu', [
            'title' => 'Tambah Guru Pengampu - SiPantau',
            'mode' => 'tambah',
            'mapel' => $hasilMapel['data'],
            'daftarGuruTersedia' => $daftarGuruTersedia,
            'guruTerpilih' => null,
        ]);
    }

    // SIMPAN GURU PENGAMPU
    public function simpanGuruPengampu($idMapel)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $idGuru = $this->request->getPost('idGuru');

        if (empty($idGuru)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Guru pengampu wajib dipilih.');
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Periksa apakah guru sudah mengampu mata pelajaran ini.
        $hasilGuruMapel = $apiService->get('gurumapel', $token);

        if ($hasilGuruMapel['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilGuruMapel['success']) {
            return redirect()->to('/admin/mata-pelajaran/detail/' . $idMapel)->with(
                'error',
                $hasilGuruMapel['message']
            );
        }

        foreach ($hasilGuruMapel['data'] ?? [] as $item) {
            $idMapelTerdaftar = $item['mapel']['idMapel'] ?? null;
            $idGuruTerdaftar = $item['guru']['idGuru'] ?? null;

            if (
                (string) $idMapelTerdaftar === (string) $idMapel &&
                (string) $idGuruTerdaftar === (string) $idGuru
            ) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Guru tersebut sudah mengampu mata pelajaran ini.');
            }
        }

        $payload = [
            'guru' => [
                'idGuru' => (int) $idGuru,
            ],
            'mapel' => [
                'idMapel' => (int) $idMapel,
            ],
        ];

        $hasil = $apiService->post(
            'gurumapel',
            $token,
            $payload
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->back()
                ->withInput()
                ->with('error', $hasil['message']);
        }

        return redirect()->to('/admin/mata-pelajaran/detail/' . $idMapel)->with(
            'success',
            'Guru pengampu berhasil ditambahkan.'
        );
    }

    // FORM EDIT GURU PENGAMPU
    public function editGuruPengampu($idGuruMapel)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Ambil data relasi guru pengampu.
        $hasilGuruMapel = $apiService->get(
            'gurumapel/' . $idGuruMapel,
            $token
        );

        if ($hasilGuruMapel['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilGuruMapel['success']) {
            return redirect()->to('/admin/mata-pelajaran')->with(
                'error',
                $hasilGuruMapel['message']
            );
        }

        $dataGuruMapel = $hasilGuruMapel['data'];
        $idMapel = $dataGuruMapel['mapel']['idMapel'] ?? null;
        $idGuruSaatIni = $dataGuruMapel['guru']['idGuru'] ?? null;

        if ($idMapel === null) {
            return redirect()->to('/admin/mata-pelajaran')->with(
                'error',
                'Data mata pelajaran pada guru pengampu tidak ditemukan.'
            );
        }

        // Ambil detail mata pelajaran.
        $hasilMapel = $apiService->get('mapel/' . $idMapel, $token);

        if ($hasilMapel['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilMapel['success']) {
            return redirect()->to('/admin/mata-pelajaran')->with(
                'error',
                $hasilMapel['message']
            );
        }

        // Ambil seluruh data guru.
        $hasilGuru = $apiService->get('guru', $token);

        if ($hasilGuru['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilGuru['success']) {
            return redirect()->to('/admin/mata-pelajaran/detail/' . $idMapel)->with(
                'error',
                $hasilGuru['message']
            );
        }

        // Ambil seluruh relasi untuk mencegah pilihan guru yang sudah dipakai.
        $hasilSemuaGuruMapel = $apiService->get('gurumapel', $token);

        if ($hasilSemuaGuruMapel['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilSemuaGuruMapel['success']) {
            return redirect()->to('/admin/mata-pelajaran/detail/' . $idMapel)->with(
                'error',
                $hasilSemuaGuruMapel['message']
            );
        }

        $idGuruTerdaftar = [];

        foreach ($hasilSemuaGuruMapel['data'] ?? [] as $item) {
            // Abaikan relasi yang sedang diedit.
            if ((string) ($item['idGuruMapel'] ?? '') === (string) $idGuruMapel) {
                continue;
            }

            if ((string) ($item['mapel']['idMapel'] ?? '') === (string) $idMapel) {
                $idGuru = $item['guru']['idGuru'] ?? null;

                if ($idGuru !== null) {
                    $idGuruTerdaftar[] = (string) $idGuru;
                }
            }
        }

        // Guru yang sedang dipilih tetap ditampilkan.
        $daftarGuruTersedia = array_values(array_filter(
            $hasilGuru['data'] ?? [],
            function ($guru) use ($idGuruTerdaftar, $idGuruSaatIni) {
                return
                    (string) ($guru['idGuru'] ?? '') === (string) $idGuruSaatIni ||
                    !in_array(
                        (string) ($guru['idGuru'] ?? ''),
                        $idGuruTerdaftar,
                        true
                    );
            }
        ));

        return view('admin/mata_pelajaran/form_guru_pengampu', [
            'title' => 'Edit Guru Pengampu - SiPantau',
            'mode' => 'edit',
            'mapel' => $hasilMapel['data'],
            'daftarGuruTersedia' => $daftarGuruTersedia,
            'guruTerpilih' => $idGuruSaatIni,
            'idGuruMapel' => $idGuruMapel,
        ]);
    }

    // UPDATE GURU PENGAMPU
    public function updateGuruPengampu($idGuruMapel)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Ambil data relasi yang akan diperbarui.
        $hasilDataLama = $apiService->get(
            'gurumapel/' . $idGuruMapel,
            $token
        );

        if ($hasilDataLama['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilDataLama['success']) {
            return redirect()->to('/admin/mata-pelajaran')->with(
                'error',
                $hasilDataLama['message']
            );
        }

        $idMapel = $hasilDataLama['data']['mapel']['idMapel'] ?? null;
        $idGuru = $this->request->getPost('idGuru');

        if ($idMapel === null) {
            return redirect()->to('/admin/mata-pelajaran')->with(
                'error',
                'Data mata pelajaran tidak ditemukan.'
            );
        }

        if (empty($idGuru)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Guru pengampu wajib dipilih.');
        }

        // Periksa duplikasi dengan relasi lain.
        $hasilSemuaGuruMapel = $apiService->get('gurumapel', $token);

        if ($hasilSemuaGuruMapel['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilSemuaGuruMapel['success']) {
            return redirect()->to('/admin/mata-pelajaran/detail/' . $idMapel)->with(
                'error',
                $hasilSemuaGuruMapel['message']
            );
        }

        foreach ($hasilSemuaGuruMapel['data'] ?? [] as $item) {
            // Abaikan data yang sedang diedit.
            if ((string) ($item['idGuruMapel'] ?? '') === (string) $idGuruMapel) {
                continue;
            }

            if (
                (string) ($item['mapel']['idMapel'] ?? '') === (string) $idMapel &&
                (string) ($item['guru']['idGuru'] ?? '') === (string) $idGuru
            ) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Guru tersebut sudah mengampu mata pelajaran ini.');
            }
        }

        $payload = [
            'guru' => [
                'idGuru' => (int) $idGuru,
            ],
            'mapel' => [
                'idMapel' => (int) $idMapel,
            ],
        ];

        $hasil = $apiService->put(
            'gurumapel/' . $idGuruMapel,
            $token,
            $payload
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->back()
                ->withInput()
                ->with('error', $hasil['message']);
        }

        return redirect()->to('/admin/mata-pelajaran/detail/' . $idMapel)->with(
            'success',
            'Data guru pengampu berhasil diperbarui.'
        );
    }

    // HAPUS GURU PENGAMPU
    public function hapusGuruPengampu($idGuruMapel)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Ambil data relasi untuk mengetahui mata pelajarannya.
        $hasilGuruMapel = $apiService->get(
            'gurumapel/' . $idGuruMapel,
            $token
        );

        if ($hasilGuruMapel['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilGuruMapel['success']) {
            return redirect()->to('/admin/mata-pelajaran')->with(
                'error',
                $hasilGuruMapel['message']
            );
        }

        $idMapel = $hasilGuruMapel['data']['mapel']['idMapel'] ?? null;

        if ($idMapel === null) {
            return redirect()->to('/admin/mata-pelajaran')->with(
                'error',
                'Data mata pelajaran tidak ditemukan.'
            );
        }

        // Hapus relasi guru dengan mata pelajaran.
        $hasil = $apiService->delete(
            'gurumapel/' . $idGuruMapel,
            $token
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->to('/admin/mata-pelajaran/detail/' . $idMapel)->with(
                'error',
                $hasil['message']
            );
        }

        return redirect()->to('/admin/mata-pelajaran/detail/' . $idMapel)->with(
            'success',
            'Guru pengampu berhasil dihapus.'
        );
    }

    public function detailGuru($idGuru)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Mengambil data detail guru
        $hasilGuru = $apiService->get('guru/' . $idGuru, $token);

        if ($hasilGuru['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (!$hasilGuru['success']) {
            return redirect()->to('/admin/guru')
                ->with('error', $hasilGuru['message']);
        }

        // Mengambil seluruh data jadwal mengajar
        $hasilJadwal = $apiService->get('jadwal', $token);

        if ($hasilJadwal['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (!$hasilJadwal['success']) {
            return redirect()->to('/admin/guru')
                ->with('error', $hasilJadwal['message']);
        }

        // Memfilter jadwal berdasarkan ID guru
        $daftarJadwal = [];

        foreach (($hasilJadwal['data'] ?? []) as $jadwal) {
            if (
                isset($jadwal['guru']['idGuru']) &&
                (int) $jadwal['guru']['idGuru'] === (int) $idGuru
            ) {
                $daftarJadwal[] = $jadwal;
            }
        }

        return view('admin/guru/detail', [
            'title' => 'Detail Guru - SiPantau',
            'guru' => $hasilGuru['data'],
            'daftarJadwal' => $daftarJadwal
        ]);
    }

    // Jadwal
    public function jadwal()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasilJadwal = $apiService->get('jadwal', $token);

        if ($hasilJadwal['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilJadwal['success']) {
            return redirect()->to('/admin/dashboard')->with(
                'error',
                $hasilJadwal['message']
            );
        }

        return view('admin/jadwal/index', [
            'title' => 'Data Jadwal Mengajar - SiPantau',
            'daftarJadwal' => $hasilJadwal['data'] ?? [],
        ]);
    }

    // Mengambil data Guru, Kelas, dan Mata Pelajaran untuk formulir Jadwal
    private function ambilPilihanJadwal(): array
    {
        $apiService = new ApiService();
        $token = session()->get('token');

        return [
            'guruMapel' => $apiService->get('gurumapel', $token),
            'kelas' => $apiService->get('kelas', $token),
            'mapel' => $apiService->get('mapel', $token),
        ];
    }

    // Menampilkan formulir Tambah Jadwal
    public function tambahJadwal()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $pilihan = $this->ambilPilihanJadwal();

        foreach ($pilihan as $hasil) {
            if ($hasil['status'] === 401) {
                session()->destroy();

                return redirect()->to('/login')->with(
                    'error',
                    'Sesi login telah berakhir. Silakan login kembali.'
                );
            }

            if (!$hasil['success']) {
                return redirect()->to('/admin/jadwal')->with(
                    'error',
                    $hasil['message']
                );
            }
        }

        return view('admin/jadwal/form', [
            'title' => 'Tambah Jadwal Mengajar - SiPantau',
            'mode' => 'tambah',
            'jadwal' => [],
            'daftarGuruMapel' => $pilihan['guruMapel']['data'] ?? [],
            'daftarKelas' => $pilihan['kelas']['data'] ?? [],
            'daftarMapel' => $pilihan['mapel']['data'] ?? [],
        ]);
    }

    // Menyimpan Jadwal Baru
    public function simpanJadwal()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $idMapel = $this->request->getPost('idMapel');
        $idGuru = $this->request->getPost('idGuru');
        $idKelas = $this->request->getPost('idKelas');
        $hari = $this->request->getPost('hari');
        $jam = $this->request->getPost('jam');

        $daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

        if (
            empty($idMapel) ||
            empty($idGuru) ||
            empty($idKelas) ||
            !in_array($hari, $daftarHari, true) ||
            empty($jam)
        ) {
            return redirect()->back()->withInput()->with(
                'error',
                'Semua data jadwal wajib diisi dengan benar.'
            );
        }

        $payload = [
            'mapel' => [
                'idMapel' => (int) $idMapel,
            ],
            'guru' => [
                'idGuru' => (int) $idGuru,
            ],
            'kelas' => [
                'idKelas' => (int) $idKelas,
            ],
            'hari' => $hari,
            'jam' => $jam . ':00',
        ];

        $apiService = new ApiService();

        $hasil = $apiService->post(
            'jadwal',
            session()->get('token'),
            $payload
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->back()->withInput()->with(
                'error',
                $hasil['message']
            );
        }

        return redirect()->to('/admin/jadwal')->with(
            'success',
            'Jadwal mengajar berhasil ditambahkan.'
        );
    }

    // Menampilkan formulir Edit Jadwal
    public function editJadwal($idJadwal)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasilJadwal = $apiService->get(
            'jadwal/' . $idJadwal,
            $token
        );

        if ($hasilJadwal['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilJadwal['success']) {
            return redirect()->to('/admin/jadwal')->with(
                'error',
                $hasilJadwal['message']
            );
        }

        $pilihan = $this->ambilPilihanJadwal();

        foreach ($pilihan as $hasil) {
            if ($hasil['status'] === 401) {
                session()->destroy();

                return redirect()->to('/login')->with(
                    'error',
                    'Sesi login telah berakhir. Silakan login kembali.'
                );
            }

            if (!$hasil['success']) {
                return redirect()->to('/admin/jadwal')->with(
                    'error',
                    $hasil['message']
                );
            }
        }

        return view('admin/jadwal/form', [
            'title' => 'Edit Jadwal Mengajar - SiPantau',
            'mode' => 'edit',
            'jadwal' => $hasilJadwal['data'],
            'daftarGuruMapel' => $pilihan['guruMapel']['data'] ?? [],
            'daftarKelas' => $pilihan['kelas']['data'] ?? [],
            'daftarMapel' => $pilihan['mapel']['data'] ?? [],
        ]);
    }

    // Memperbarui Jadwal
    public function updateJadwal($idJadwal)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $idMapel = $this->request->getPost('idMapel');
        $idGuru = $this->request->getPost('idGuru');
        $idKelas = $this->request->getPost('idKelas');
        $hari = $this->request->getPost('hari');
        $jam = $this->request->getPost('jam');

        $daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

        if (
            empty($idMapel) ||
            empty($idGuru) ||
            empty($idKelas) ||
            !in_array($hari, $daftarHari, true) ||
            empty($jam)
        ) {
            return redirect()->back()->withInput()->with(
                'error',
                'Semua data jadwal wajib diisi dengan benar.'
            );
        }

        $payload = [
            'mapel' => [
                'idMapel' => (int) $idMapel,
            ],
            'guru' => [
                'idGuru' => (int) $idGuru,
            ],
            'kelas' => [
                'idKelas' => (int) $idKelas,
            ],
            'hari' => $hari,
            'jam' => $jam . ':00',
        ];

        $apiService = new ApiService();

        $hasil = $apiService->put(
            'jadwal/' . $idJadwal,
            session()->get('token'),
            $payload
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->back()->withInput()->with(
                'error',
                $hasil['message']
            );
        }

        return redirect()->to('/admin/jadwal')->with(
            'success',
            'Jadwal mengajar berhasil diperbarui.'
        );
    }

    // Menghapus Jadwal
    public function hapusJadwal($idJadwal)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();

        $hasil = $apiService->delete(
            'jadwal/' . $idJadwal,
            session()->get('token')
        );

        if ($hasil['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasil['success']) {
            return redirect()->to('/admin/jadwal')->with(
                'error',
                $hasil['message']
            );
        }

        return redirect()->to('/admin/jadwal')->with(
            'success',
            'Jadwal mengajar berhasil dihapus.'
        );
    }

    // ===============================
    // DATA TUGAS
    // ===============================
    private function ambilPilihanTugas()
    {
        $apiService = new ApiService();
        $token = session()->get('token');

        // Mengambil seluruh data pilihan dari API
        $hasilGuruMapel = $apiService->get('gurumapel', $token);
        $hasilKelas = $apiService->get('kelas', $token);
        $hasilMapel = $apiService->get('mapel', $token);
        $hasilGuru = $apiService->get('guru', $token);

        // Periksa sesi login
        $semuaHasil = [
            $hasilGuruMapel,
            $hasilKelas,
            $hasilMapel,
            $hasilGuru
        ];

        foreach ($semuaHasil as $hasil) {
            if (($hasil['status'] ?? 0) === 401) {
                session()->destroy();

                return [
                    'success' => false,
                    'redirect' => true
                ];
            }
        }

        // Periksa keberhasilan pengambilan data
        foreach ($semuaHasil as $hasil) {
            if (!($hasil['success'] ?? false)) {
                return [
                    'success' => false,
                    'message' => 'Gagal mengambil data pilihan tugas.'
                ];
            }
        }

        return [
            'success' => true,
            'daftarGuruMapel' => $hasilGuruMapel['data'] ?? [],
            'daftarKelas' => $hasilKelas['data'] ?? [],
            'daftarMapel' => $hasilMapel['data'] ?? [],
            'daftarGuru' => $hasilGuru['data'] ?? []
        ];
    }

    public function tugas()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Mengambil data tugas
        $hasil = $apiService->get('tugas', $token);

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (!($hasil['success'] ?? false)) {
            return redirect()->to('/admin/dashboard')
                ->with('error', $hasil['message'] ?? 'Gagal mengambil data tugas.');
        }

        // Mengambil seluruh pilihan filter
        $pilihan = $this->ambilPilihanTugas();

        if ($pilihan['redirect'] ?? false) {
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (!($pilihan['success'] ?? false)) {
            return redirect()->to('/admin/dashboard')
                ->with('error', $pilihan['message'] ?? 'Gagal mengambil pilihan tugas.');
        }

        return view('admin/tugas/index', [
            'title' => 'Data Tugas',
            'daftarTugas' => $hasil['data'] ?? [],
            'daftarGuruMapel' => $pilihan['daftarGuruMapel'],
            'daftarKelas' => $pilihan['daftarKelas'],
            'daftarMapel' => $pilihan['daftarMapel'],
            'daftarGuru' => $pilihan['daftarGuru']
        ]);
    }

    public function tambahTugas()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $pilihan = $this->ambilPilihanTugas();

        if (!$pilihan['success']) {
            if ($pilihan['redirect'] ?? false) {
                return redirect()->to('/login')
                    ->with('error', 'Sesi login telah berakhir.');
            }

            return redirect()->to('/admin/tugas')
                ->with('error', $pilihan['message']);
        }

        return view('admin/tugas/tambah', [
            'title' => 'Tambah Tugas',
            'daftarGuruMapel' => $pilihan['daftarGuruMapel'],
            'daftarKelas' => $pilihan['daftarKelas']
        ]);
    }

    public function simpanTugas()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $idMapel = $this->request->getPost('idMapel');
        $idGuru = $this->request->getPost('idGuru');
        $idKelas = $this->request->getPost('idKelas');
        $judulTugas = trim((string) $this->request->getPost('judulTugas'));
        $deskripsi = trim((string) $this->request->getPost('deskripsi'));
        $deadline = $this->request->getPost('deadline');

        if (!$idMapel || !$idGuru || !$idKelas || !$judulTugas || !$deadline) {
            return redirect()->back()->withInput()
                ->with('error', 'Mata pelajaran, guru, kelas, judul, dan deadline wajib diisi.');
        }

        $payload = [
            'mapel' => ['idMapel' => (int) $idMapel],
            'guru' => ['idGuru' => (int) $idGuru],
            'kelas' => ['idKelas' => (int) $idKelas],
            'judulTugas' => $judulTugas,
            'deskripsi' => $deskripsi,
            'deadline' => $deadline
        ];

        $apiService = new ApiService();
        $hasil = $apiService->post(
            'tugas',
            session()->get('token'),
            $payload
        );

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!$hasil['success']) {
            return redirect()->back()->withInput()
                ->with('error', $hasil['message'] ?? 'Gagal menambahkan tugas.');
        }

        return redirect()->to('/admin/tugas')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function detailTugas($idTugas)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $hasil = $apiService->get(
            'tugas/' . $idTugas,
            session()->get('token')
        );

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!$hasil['success']) {
            return redirect()->to('/admin/tugas')
                ->with('error', $hasil['message'] ?? 'Data tugas tidak ditemukan.');
        }

        return view('admin/tugas/detail', [
            'title' => 'Detail Tugas',
            'tugas' => $hasil['data']
        ]);
    }

    public function editTugas($idTugas)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $hasil = $apiService->get(
            'tugas/' . $idTugas,
            session()->get('token')
        );

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!$hasil['success']) {
            return redirect()->to('/admin/tugas')
                ->with('error', $hasil['message'] ?? 'Data tugas tidak ditemukan.');
        }

        $pilihan = $this->ambilPilihanTugas();

        if (!$pilihan['success']) {
            if ($pilihan['redirect'] ?? false) {
                return redirect()->to('/login')
                    ->with('error', 'Sesi login telah berakhir.');
            }

            return redirect()->to('/admin/tugas')
                ->with('error', $pilihan['message']);
        }

        return view('admin/tugas/edit', [
            'title' => 'Edit Tugas',
            'tugas' => $hasil['data'],
            'daftarGuruMapel' => $pilihan['daftarGuruMapel'],
            'daftarKelas' => $pilihan['daftarKelas']
        ]);
    }

    public function updateTugas($idTugas)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $idMapel = $this->request->getPost('idMapel');
        $idGuru = $this->request->getPost('idGuru');
        $idKelas = $this->request->getPost('idKelas');
        $judulTugas = trim((string) $this->request->getPost('judulTugas'));
        $deskripsi = trim((string) $this->request->getPost('deskripsi'));
        $deadline = $this->request->getPost('deadline');

        if (!$idMapel || !$idGuru || !$idKelas || !$judulTugas || !$deadline) {
            return redirect()->back()->withInput()
                ->with('error', 'Mata pelajaran, guru, kelas, judul, dan deadline wajib diisi.');
        }

        $payload = [
            'mapel' => ['idMapel' => (int) $idMapel],
            'guru' => ['idGuru' => (int) $idGuru],
            'kelas' => ['idKelas' => (int) $idKelas],
            'judulTugas' => $judulTugas,
            'deskripsi' => $deskripsi,
            'deadline' => $deadline
        ];

        $apiService = new ApiService();
        $hasil = $apiService->put(
            'tugas/' . $idTugas,
            session()->get('token'),
            $payload
        );

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!$hasil['success']) {
            return redirect()->back()->withInput()
                ->with('error', $hasil['message'] ?? 'Gagal memperbarui tugas.');
        }

        return redirect()->to('/admin/tugas')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function hapusTugas($idTugas)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $hasil = $apiService->delete(
            'tugas/' . $idTugas,
            session()->get('token')
        );

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!$hasil['success']) {
            return redirect()->to('/admin/tugas')
                ->with('error', $hasil['message'] ?? 'Gagal menghapus tugas.');
        }

        return redirect()->to('/admin/tugas')
            ->with('success', 'Tugas berhasil dihapus.');
    }

    // =========================================
    // DATA NILAI
    // =========================================

    private function ambilPilihanNilai()
    {
        $apiService = new ApiService();
        $token = session()->get('token');

        $hasilSiswa = $apiService->get('siswa', $token);
        $hasilTugas = $apiService->get('tugas', $token);
        $hasilKelas = $apiService->get('kelas', $token);
        $hasilMapel = $apiService->get('mapel', $token);
        $hasilGuru = $apiService->get('guru', $token);
        $hasilGuruMapel = $apiService->get('gurumapel', $token);
        $hasilJadwal = $apiService->get('jadwal', $token);

        $semuaHasil = [
            $hasilSiswa,
            $hasilTugas,
            $hasilKelas,
            $hasilMapel,
            $hasilGuru,
            $hasilGuruMapel,
            $hasilJadwal
        ];

        foreach ($semuaHasil as $hasil) {
            if (($hasil['status'] ?? 0) === 401) {
                session()->destroy();

                return [
                    'success' => false,
                    'redirect' => true
                ];
            }

            if (!($hasil['success'] ?? false)) {
                return [
                    'success' => false,
                    'message' => $hasil['message'] ?? 'Gagal mengambil pilihan data nilai.'
                ];
            }
        }

        return [
            'success' => true,
            'daftarSiswa' => $hasilSiswa['data'] ?? [],
            'daftarTugas' => $hasilTugas['data'] ?? [],
            'daftarKelas' => $hasilKelas['data'] ?? [],
            'daftarMapel' => $hasilMapel['data'] ?? [],
            'daftarGuru' => $hasilGuru['data'] ?? [],
            'daftarGuruMapel' => $hasilGuruMapel['data'] ?? [],
            'daftarJadwal' => $hasilJadwal['data'] ?? []
        ];
    }

    public function nilai()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasilNilai = $apiService->get('nilai', $token);

        if (($hasilNilai['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!($hasilNilai['success'] ?? false)) {
            return redirect()->to('/admin/dashboard')
                ->with('error', $hasilNilai['message'] ?? 'Gagal mengambil data nilai.');
        }

        $pilihan = $this->ambilPilihanNilai();

        if ($pilihan['redirect'] ?? false) {
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!($pilihan['success'] ?? false)) {
            return redirect()->to('/admin/dashboard')
                ->with('error', $pilihan['message'] ?? 'Gagal mengambil pilihan data nilai.');
        }

        // Pemetaan nilai yang sudah tersimpan berdasarkan NIS dan ID tugas.
        $petaNilai = [];

        foreach (($hasilNilai['data'] ?? []) as $itemNilai) {
            $nis = (string) ($itemNilai['siswa']['nis'] ?? '');
            $idTugas = (string) ($itemNilai['tugas']['idTugas'] ?? '');

            if ($nis !== '' && $idTugas !== '') {
                $petaNilai[$nis . '|' . $idTugas] = $itemNilai;
            }
        }

        // Bentuk baris berdasarkan seluruh kombinasi tugas dan siswa
        // yang berada pada kelas yang sama.
        $barisNilai = [];

        foreach (($pilihan['daftarTugas'] ?? []) as $tugas) {
            $idTugas = $tugas['idTugas'] ?? '';
            $idKelasTugas = (string) ($tugas['kelas']['idKelas'] ?? '');

            if ($idTugas === '' || $idKelasTugas === '') {
                continue;
            }

            foreach (($pilihan['daftarSiswa'] ?? []) as $siswa) {
                $nis = (string) ($siswa['nis'] ?? '');
                $idKelasSiswa = (string) ($siswa['kelas']['idKelas'] ?? '');

                if ($nis === '' || $idKelasSiswa !== $idKelasTugas) {
                    continue;
                }

                $kunci = $nis . '|' . $idTugas;
                $nilaiTersimpan = $petaNilai[$kunci] ?? null;

                $barisNilai[] = [
                    'idNilai' => $nilaiTersimpan['idNilai'] ?? null,
                    'nis' => $nis,
                    'namaSiswa' => $siswa['namaSiswa'] ?? '-',
                    'idKelas' => $idKelasSiswa,
                    'namaKelas' => $siswa['kelas']['namaKelas'] ?? '-',
                    'idMapel' => $tugas['mapel']['idMapel'] ?? '',
                    'namaMapel' => $tugas['mapel']['namaMapel'] ?? '-',
                    'idGuru' => $tugas['guru']['idGuru'] ?? '',
                    'namaGuru' => $tugas['guru']['namaGuru'] ?? '-',
                    'idTugas' => $idTugas,
                    'judulTugas' => $tugas['judulTugas'] ?? '-',
                    'nilai' => $nilaiTersimpan['nilai'] ?? null,
                    'sudahDinilai' => $nilaiTersimpan !== null
                ];
            }
        }

        return view('admin/nilai/index', [
            'title' => 'Data Nilai - SiPantau',
            'daftarNilai' => $hasilNilai['data'] ?? [],
            'barisNilai' => $barisNilai,
            'daftarSiswa' => $pilihan['daftarSiswa'],
            'daftarTugas' => $pilihan['daftarTugas'],
            'daftarKelas' => $pilihan['daftarKelas'],
            'daftarMapel' => $pilihan['daftarMapel'],
            'daftarGuru' => $pilihan['daftarGuru'],
            'daftarGuruMapel' => $pilihan['daftarGuruMapel'],
            'daftarJadwal' => $pilihan['daftarJadwal']
        ]);
    }

    public function tambahNilai()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $pilihan = $this->ambilPilihanNilai();

        if ($pilihan['redirect'] ?? false) {
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!($pilihan['success'] ?? false)) {
            return redirect()->to('/admin/nilai')
                ->with('error', $pilihan['message'] ?? 'Gagal mengambil pilihan data nilai.');
        }

        $mode = $this->request->getGet('mode') ?? 'massal';
        $idTugas = $this->request->getGet('tugas') ?? '';
        $nisTerpilih = $this->request->getGet('nis') ?? '';

        if (!in_array($mode, ['massal', 'tunggal'], true)) {
            $mode = 'massal';
        }

        $siswaTerpilih = null;

        if ($mode === 'tunggal') {
            foreach ($pilihan['daftarSiswa'] as $siswa) {
                if ((string) ($siswa['nis'] ?? '') === (string) $nisTerpilih) {
                    $siswaTerpilih = $siswa;
                    break;
                }
            }

            if (!$siswaTerpilih) {
                return redirect()->to('/admin/nilai')
                    ->with('error', 'Data siswa tidak ditemukan.');
            }
        }

        return view('admin/nilai/tambah', [
            'title' => 'Tambah Nilai - SiPantau',
            'mode' => $mode,
            'idTugasTerpilih' => $idTugas,
            'nisTerpilih' => $nisTerpilih,
            'siswaTerpilih' => $siswaTerpilih,
            'daftarSiswa' => $pilihan['daftarSiswa'],
            'daftarTugas' => $pilihan['daftarTugas']
        ]);
    }

    public function simpanNilai()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $mode = $this->request->getPost('mode') ?? 'tunggal';
        $idTugas = $this->request->getPost('idTugas');

        if (empty($idTugas) || !is_numeric($idTugas)) {
            return redirect()->back()->withInput()
                ->with('error', 'Tugas wajib dipilih.');
        }

        // =====================================
        // SIMPAN NILAI MASSAL
        // =====================================
        if ($mode === 'massal') {
            $daftarNilai = $this->request->getPost('nilai');

            if (!is_array($daftarNilai) || empty($daftarNilai)) {
                return redirect()->back()->withInput()
                    ->with('error', 'Masukkan minimal satu nilai siswa.');
            }

            $berhasil = 0;
            $gagal = 0;
            $pesanGagal = [];

            foreach ($daftarNilai as $nis => $nilai) {
                if ($nilai === '' || $nilai === null) {
                    continue;
                }

                if (!is_numeric($nilai) || (int) $nilai < 0 || (int) $nilai > 100) {
                    $gagal++;
                    $pesanGagal[] = 'Nilai NIS ' . $nis . ' tidak valid.';
                    continue;
                }

                $payload = [
                    'siswa' => [
                        'nis' => (string) $nis
                    ],
                    'tugas' => [
                        'idTugas' => (int) $idTugas
                    ],
                    'nilai' => (int) $nilai
                ];

                $hasil = $apiService->post('nilai', $token, $payload);

                if (($hasil['status'] ?? 0) === 401) {
                    session()->destroy();

                    return redirect()->to('/login')
                        ->with('error', 'Sesi login telah berakhir.');
                }

                if ($hasil['success'] ?? false) {
                    $berhasil++;
                } else {
                    $gagal++;
                    $pesanGagal[] = 'NIS ' . $nis . ': ' . ($hasil['message'] ?? 'Gagal menyimpan.');
                }
            }

            if ($berhasil === 0) {
                return redirect()->back()->withInput()
                    ->with('error', 'Tidak ada nilai yang berhasil disimpan. ' . implode(' ', $pesanGagal));
            }

            $pesan = $berhasil . ' nilai berhasil disimpan.';

            if ($gagal > 0) {
                $pesan .= ' ' . $gagal . ' data gagal disimpan.';
            }

            return redirect()->to('/admin/nilai')
                ->with('success', $pesan);
        }

        // =====================================
        // SIMPAN NILAI SATU SISWA
        // =====================================
        $nis = trim((string) $this->request->getPost('nis'));
        $nilai = $this->request->getPost('nilai');

        if (
            $nis === '' ||
            $nilai === null ||
            $nilai === '' ||
            !is_numeric($nilai) ||
            (int) $nilai < 0 ||
            (int) $nilai > 100
        ) {
            return redirect()->back()->withInput()
                ->with('error', 'Siswa dan nilai 0–100 wajib diisi dengan benar.');
        }

        $payload = [
            'siswa' => [
                'nis' => $nis
            ],
            'tugas' => [
                'idTugas' => (int) $idTugas
            ],
            'nilai' => (int) $nilai
        ];

        $hasil = $apiService->post('nilai', $token, $payload);

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!($hasil['success'] ?? false)) {
            return redirect()->back()->withInput()
                ->with('error', $hasil['message'] ?? 'Gagal menambahkan nilai.');
        }

        return redirect()->to('/admin/nilai')
            ->with('success', 'Nilai siswa berhasil ditambahkan.');
    }

    public function detailNilai($idNilai)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();

        $hasil = $apiService->get(
            'nilai/' . $idNilai,
            session()->get('token')
        );

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!($hasil['success'] ?? false)) {
            return redirect()->to('/admin/nilai')
                ->with('error', $hasil['message'] ?? 'Data nilai tidak ditemukan.');
        }

        return view('admin/nilai/detail', [
            'title' => 'Detail Nilai',
            'nilai' => $hasil['data']
        ]);
    }

    public function editNilai($idNilai)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }
        $apiService = new ApiService();

        $hasil = $apiService->get(
            'nilai/' . $idNilai,
            session()->get('token')
        );

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!($hasil['success'] ?? false)) {
            return redirect()->to('/admin/nilai')
                ->with('error', $hasil['message'] ?? 'Data nilai tidak ditemukan.');
        }

        $pilihan = $this->ambilPilihanNilai();

        if ($pilihan['redirect'] ?? false) {
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!($pilihan['success'] ?? false)) {
            return redirect()->to('/admin/nilai')
                ->with('error', $pilihan['message'] ?? 'Gagal mengambil pilihan data nilai.');
        }

        return view('admin/nilai/edit', [
            'title' => 'Edit Nilai',
            'nilai' => $hasil['data'],
            'daftarSiswa' => $pilihan['daftarSiswa'],
            'daftarTugas' => $pilihan['daftarTugas']
        ]);
    }

    public function updateNilai($idNilai)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $nis = trim((string) $this->request->getPost('nis'));
        $idTugas = $this->request->getPost('idTugas');
        $nilai = $this->request->getPost('nilai');

        if (
            !$nis ||
            !$idTugas ||
            $nilai === null ||
            $nilai === '' ||
            !is_numeric($nilai) ||
            (int) $nilai < 0 ||
            (int) $nilai > 100
        ) {
            return redirect()->back()->withInput()
                ->with('error', 'Siswa, tugas, dan nilai 0–100 wajib diisi dengan benar.');
        }

        $payload = [
            'siswa' => [
                'nis' => $nis
            ],
            'tugas' => [
                'idTugas' => (int) $idTugas
            ],
            'nilai' => (int) $nilai
        ];

        $apiService = new ApiService();

        $hasil = $apiService->put(
            'nilai/' . $idNilai,
            session()->get('token'),
            $payload
        );

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!($hasil['success'] ?? false)) {
            return redirect()->back()->withInput()
                ->with('error', $hasil['message'] ?? 'Gagal memperbarui nilai.');
        }

        return redirect()->to('/admin/nilai')
            ->with('success', 'Nilai berhasil diperbarui.');
    }

    public function hapusNilai($idNilai)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();

        $hasil = $apiService->delete(
            'nilai/' . $idNilai,
            session()->get('token')
        );

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!($hasil['success'] ?? false)) {
            return redirect()->to('/admin/nilai')
                ->with('error', $hasil['message'] ?? 'Gagal menghapus nilai.');
        }

        return redirect()->to('/admin/nilai')
            ->with('success', 'Nilai berhasil dihapus.');
    }

    // =====================================================
// DATA ABSENSI
// =====================================================

private function ambilPilihanAbsensi()
{
    $apiService = new \App\Libraries\ApiService();
    $token = session()->get('token');

    $hasilKelas = $apiService->get('kelas', $token);
    $hasilSiswa = $apiService->get('siswa', $token);
    $hasilJadwal = $apiService->get('jadwal', $token);
    $hasilGuru = $apiService->get('guru', $token);
    $hasilGuruMapel = $apiService->get('gurumapel', $token);

    $semuaHasil = [
        $hasilKelas,
        $hasilSiswa,
        $hasilJadwal,
        $hasilGuru,
        $hasilGuruMapel
    ];

    foreach ($semuaHasil as $hasil) {
        if (($hasil['status'] ?? 0) == 401) {
            return [
                'redirect' => redirect()->to(site_url('login'))
            ];
        }
    }

    return [
        'daftarKelas' => $hasilKelas['data'] ?? [],
        'daftarSiswa' => $hasilSiswa['data'] ?? [],
        'daftarJadwal' => $hasilJadwal['data'] ?? [],
        'daftarGuru' => $hasilGuru['data'] ?? [],
        'daftarGuruMapel' => $hasilGuruMapel['data'] ?? []
    ];
}

public function absensi()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasilAbsensi = $apiService->get('absensi', $token);

        if (($hasilAbsensi['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!($hasilAbsensi['success'] ?? false)) {
            return redirect()->to('/admin/dashboard')->with(
                'error',
                $hasilAbsensi['message'] ?? 'Gagal mengambil data absensi.'
            );
        }

        $pilihan = $this->ambilPilihanAbsensi();

        if (isset($pilihan['redirect'])) {
            return $pilihan['redirect'];
        }

        $hasilMapel = $apiService->get('mapel', $token);

        if (($hasilMapel['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        return view('admin/absensi/index', [
            'title' => 'Data Absensi - SiPantau',
            'daftarAbsensi' => $hasilAbsensi['data'] ?? [],
            'daftarKelas' => $pilihan['daftarKelas'] ?? [],
            'daftarSiswa' => $pilihan['daftarSiswa'] ?? [],
            'daftarJadwal' => $pilihan['daftarJadwal'] ?? [],
            'daftarGuru' => $pilihan['daftarGuru'] ?? [],
            'daftarGuruMapel' => $pilihan['daftarGuruMapel'] ?? [],
            'daftarMapel' => $hasilMapel['data'] ?? []
        ]);
    }

public function tambahAbsensi()
{
    if ($redirect = $this->periksaRole('Admin')) {
        return $redirect;
    }

    $pilihan = $this->ambilPilihanAbsensi();

    if (isset($pilihan['redirect'])) {
        return $pilihan['redirect'];
    }

    $mode = $this->request->getGet('mode') === 'massal'
        ? 'massal'
        : 'tunggal';

    $nisTerpilih = (string) ($this->request->getGet('nis') ?? '');
    $kelasTerpilih = (string) ($this->request->getGet('kelas') ?? '');
    $idJadwalTerpilih = (string) ($this->request->getGet('idJadwal') ?? '');
    $tanggalTerpilih = (string) ($this->request->getGet('tanggal') ?? '');

    // Jika NIS dipilih, pastikan siswa memang terdaftar.
    if ($nisTerpilih !== '') {
        $siswaTerpilih = null;

        foreach ($pilihan['daftarSiswa'] as $siswa) {
            if ((string) ($siswa['nis'] ?? '') === $nisTerpilih) {
                $siswaTerpilih = $siswa;
                break;
            }
        }

        if ($siswaTerpilih === null) {
            return redirect()->to(site_url('admin/absensi'))
                ->with('error', 'Data siswa tidak ditemukan.');
        }

        $kelasSiswa = (string) ($siswaTerpilih['kelas']['idKelas'] ?? '');

        if ($kelasTerpilih !== '' && $kelasTerpilih !== $kelasSiswa) {
            return redirect()->to(site_url('admin/absensi'))
                ->with('error', 'Kelas siswa tidak sesuai.');
        }

        $kelasTerpilih = $kelasSiswa;
    }

    // Jika jadwal dipilih dari halaman daftar absensi,
    // pastikan jadwal tersebut tersedia.
    if ($idJadwalTerpilih !== '') {
        $jadwalTerpilih = null;

        foreach ($pilihan['daftarJadwal'] as $jadwal) {
            if ((string) ($jadwal['idJadwal'] ?? '') === $idJadwalTerpilih) {
                $jadwalTerpilih = $jadwal;
                break;
            }
        }

        if ($jadwalTerpilih === null) {
            return redirect()->to(site_url('admin/absensi'))
                ->with('error', 'Jadwal pelajaran tidak ditemukan.');
        }

        $kelasJadwal = (string) ($jadwalTerpilih['kelas']['idKelas'] ?? '');

        if ($kelasTerpilih !== '' && $kelasTerpilih !== $kelasJadwal) {
            return redirect()->to(site_url('admin/absensi'))
                ->with('error', 'Jadwal tidak sesuai dengan kelas yang dipilih.');
        }

        $kelasTerpilih = $kelasJadwal;
    }

    // Jika tanggal dikirim melalui URL, pastikan formatnya benar.
    if ($tanggalTerpilih !== '') {
        $tanggalObj = \DateTime::createFromFormat('Y-m-d', $tanggalTerpilih);

        if (!$tanggalObj || $tanggalObj->format('Y-m-d') !== $tanggalTerpilih) {
            return redirect()->to(site_url('admin/absensi'))
                ->with('error', 'Format tanggal absensi tidak valid.');
        }
    }

    return view('admin/absensi/tambah', [
        'title' => 'Tambah Absensi - SiPantau',
        'mode' => $mode,
        'nisTerpilih' => $nisTerpilih,
        'kelasTerpilih' => $kelasTerpilih,
        'idJadwalTerpilih' => $idJadwalTerpilih,
        'tanggalTerpilih' => $tanggalTerpilih,
        'daftarKelas' => $pilihan['daftarKelas'],
        'daftarSiswa' => $pilihan['daftarSiswa'],
        'daftarJadwal' => $pilihan['daftarJadwal']
    ]);
}

public function simpanAbsensi()
{
    if ($redirect = $this->periksaRole('Admin')) {
        return $redirect;
    }

    // Inisialisasi API Service dan token login.
    $apiService = new \App\Libraries\ApiService();
    $token = session()->get('token');

    $mode = $this->request->getPost('mode') ?? 'tunggal';

    $nisList = $this->request->getPost('nis');
    $statusList = $this->request->getPost('status') ?? [];
    $keteranganList = $this->request->getPost('keterangan') ?? [];

    $idJadwal = $this->request->getPost('idJadwal');
    $tanggal = $this->request->getPost('tanggal');

    $statusValid = ['Hadir', 'Alpa', 'Izin', 'Sakit'];

    if (!is_array($nisList)) {
        $nisList = ($nisList !== null && $nisList !== '')
            ? [$nisList]
            : [];
    }

    if (empty($nisList)) {
        return redirect()->back()->withInput()
            ->with('error', 'Tidak ada siswa yang dipilih.');
    }

    if (empty($idJadwal) || empty($tanggal)) {
        return redirect()->back()->withInput()
            ->with('error', 'Jadwal dan tanggal absensi wajib diisi.');
    }

    // Ambil data jadwal untuk memvalidasi hari dan tanggal.
    $pilihan = $this->ambilPilihanAbsensi();

    if (isset($pilihan['redirect'])) {
        return $pilihan['redirect'];
    }

    $jadwal = null;

    foreach (($pilihan['daftarJadwal'] ?? []) as $itemJadwal) {
        if (
            (string) ($itemJadwal['idJadwal'] ?? '') ===
            (string) $idJadwal
        ) {
            $jadwal = $itemJadwal;
            break;
        }
    }

    if (!$jadwal) {
        return redirect()->back()->withInput()
            ->with('error', 'Jadwal pelajaran tidak ditemukan.');
    }

    $hariJadwal = $jadwal['hari'] ?? '';

    $namaHari = [
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu',
        'Sunday' => 'Minggu'
    ];

    $timestampTanggal = strtotime($tanggal);

    if ($timestampTanggal === false) {
        return redirect()->back()->withInput()
            ->with('error', 'Format tanggal tidak valid.');
    }

    $hariTanggal = $namaHari[date('l', $timestampTanggal)] ?? '';

    if ($hariJadwal === '' || $hariTanggal !== $hariJadwal) {
        return redirect()->back()->withInput()
            ->with(
                'error',
                'Tanggal yang dipilih tidak sesuai dengan hari jadwal pelajaran.'
            );
    }

    $berhasil = 0;
    $gagal = 0;
    $daftarGagal = [];

    foreach ($nisList as $nis) {
        $nis = trim((string) $nis);

        if ($nis === '') {
            continue;
        }

        $status = $statusList[$nis] ?? '';

        // Status kosong berarti siswa dilewati.
        if ($status === '') {
            continue;
        }

        if (!in_array($status, $statusValid, true)) {
            $gagal++;
            $daftarGagal[] = $nis . ': status tidak valid';
            continue;
        }

        $keterangan = trim(
            (string) ($keteranganList[$nis] ?? '')
        );

        $data = [
            'siswa' => [
                'nis' => $nis
            ],
            'jadwal' => [
                'idJadwal' => (int) $idJadwal
            ],
            'tanggal' => $tanggal,
            'status' => $status,
            'keterangan' => $keterangan !== ''
                ? $keterangan
                : null
        ];

        $hasil = $apiService->post(
            'absensi',
            $token,
            $data
        );

        if (($hasil['status'] ?? 0) == 401) {
            session()->destroy();

            return redirect()->to(site_url('login'))
                ->with(
                    'error',
                    'Sesi login telah berakhir. Silakan login kembali.'
                );
        }

        if ($hasil['success'] ?? false) {
            $berhasil++;
        } else {
            $gagal++;

            $pesanGagal = $hasil['message']
                ?? 'Gagal menyimpan data';

            $daftarGagal[] = $nis . ': ' . $pesanGagal;
        }
    }

    if ($berhasil === 0 && $gagal === 0) {
        return redirect()->back()->withInput()
            ->with(
                'error',
                'Pilih status kehadiran minimal untuk satu siswa.'
            );
    }

    if ($gagal > 0) {
        $pesan = $berhasil . ' data berhasil disimpan dan '
            . $gagal . ' data gagal disimpan.';

        if (!empty($daftarGagal)) {
            $pesan .= ' Rincian: '
                . implode('; ', array_slice($daftarGagal, 0, 5));
        }

        if ($berhasil > 0) {
            return redirect()->to(site_url('admin/absensi'))
                ->with('success', $pesan);
        }

        return redirect()->back()->withInput()
            ->with('error', $pesan);
    }

    $pesanSukses = $mode === 'massal'
        ? $berhasil . ' data absensi siswa berhasil ditambahkan.'
        : 'Data absensi berhasil ditambahkan.';

    return redirect()->to(site_url('admin/absensi'))
        ->with('success', $pesanSukses);
}

public function detailAbsensi($idAbsen)
{
    if ($redirect = $this->periksaRole('Admin')) {
        return $redirect;
    }

    $apiService = new \App\Libraries\ApiService();
    $hasil = $apiService->get(
        'absensi/' . $idAbsen,
        session()->get('token')
    );

    if (($hasil['status'] ?? 0) == 401) {
        return redirect()->to(site_url('login'));
    }

    if (!($hasil['success'] ?? false)) {
        return redirect()->to(site_url('admin/absensi'))
            ->with('error', 'Data absensi tidak ditemukan.');
    }

    return view('admin/absensi/detail', [
        'title' => 'Detail Absensi - SiPantau',
        'absensi' => $hasil['data']
    ]);
}

public function editAbsensi($idAbsen)
{
    if ($redirect = $this->periksaRole('Admin')) {
        return $redirect;
    }

    $apiService = new \App\Libraries\ApiService();
    $hasil = $apiService->get(
        'absensi/' . $idAbsen,
        session()->get('token')
    );

    if (($hasil['status'] ?? 0) == 401) {
        return redirect()->to(site_url('login'));
    }

    if (!($hasil['success'] ?? false)) {
        return redirect()->to(site_url('admin/absensi'))
            ->with('error', 'Data absensi tidak ditemukan.');
    }

    $pilihan = $this->ambilPilihanAbsensi();

    if (isset($pilihan['redirect'])) {
        return $pilihan['redirect'];
    }

    return view('admin/absensi/edit', [
        'title' => 'Edit Absensi - SiPantau',
        'absensi' => $hasil['data'],
        'daftarSiswa' => $pilihan['daftarSiswa'],
        'daftarJadwal' => $pilihan['daftarJadwal']
    ]);
}

public function updateAbsensi($idAbsen)
{
    if ($redirect = $this->periksaRole('Admin')) {
        return $redirect;
    }

    $nis = $this->request->getPost('nis');
    $idJadwal = $this->request->getPost('idJadwal');
    $tanggal = $this->request->getPost('tanggal');
    $status = $this->request->getPost('status');
    $keterangan = $this->request->getPost('keterangan');

    $statusValid = ['Hadir', 'Alpa', 'Izin', 'Sakit'];

    if (!in_array($status, $statusValid, true)) {
        return redirect()->back()->withInput()
            ->with('error', 'Status absensi tidak valid.');
    }

    $data = [
        'siswa' => [
            'nis' => $nis
        ],
        'jadwal' => [
            'idJadwal' => (int) $idJadwal
        ],
        'tanggal' => $tanggal,
        'status' => $status,
        'keterangan' => $keterangan !== '' ? $keterangan : null
    ];

    $apiService = new \App\Libraries\ApiService();
    $hasil = $apiService->put(
        'absensi/' . $idAbsen,
        session()->get('token'),
        $data
    );

    if (($hasil['status'] ?? 0) == 401) {
        return redirect()->to(site_url('login'));
    }

    if (!($hasil['success'] ?? false)) {
        return redirect()->back()->withInput()
            ->with('error', $hasil['message'] ?? 'Gagal memperbarui absensi.');
    }

    return redirect()->to(site_url('admin/absensi'))
        ->with('success', 'Data absensi berhasil diperbarui.');
}

public function hapusAbsensi($idAbsen)
{
    if ($redirect = $this->periksaRole('Admin')) {
        return $redirect;
    }

    $apiService = new \App\Libraries\ApiService();
    $hasil = $apiService->delete(
        'absensi/' . $idAbsen,
        session()->get('token')
    );

    if (($hasil['status'] ?? 0) == 401) {
        return redirect()->to(site_url('login'));
    }

    if (!($hasil['success'] ?? false)) {
        return redirect()->to(site_url('admin/absensi'))
            ->with('error', $hasil['message'] ?? 'Gagal menghapus absensi.');
    }

    return redirect()->to(site_url('admin/absensi'))
        ->with('success', 'Data absensi berhasil dihapus.');
}

    // =====================================================
    // DATA PERILAKU
    // =====================================================

    private function ambilPilihanPerilaku()
    {
        $apiService = new ApiService();
        $token = session()->get('token');

        $hasilGuru = $apiService->get('guru', $token);
        $hasilKelas = $apiService->get('kelas', $token);
        $hasilSiswa = $apiService->get('siswa', $token);

        if (
            ($hasilGuru['status'] ?? 0) == 401 ||
            ($hasilKelas['status'] ?? 0) == 401 ||
            ($hasilSiswa['status'] ?? 0) == 401
        ) {
            session()->destroy();

            return [
                'redirect' => redirect()->to('/login')
                    ->with('error', 'Sesi login telah berakhir.')
            ];
        }

        return [
            'daftarGuru' => $hasilGuru['data'] ?? [],
            'daftarKelas' => $hasilKelas['data'] ?? [],
            'daftarSiswa' => $hasilSiswa['data'] ?? []
        ];
    }

    public function perilaku()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasil = $apiService->get('perilaku', $token);

        if (($hasil['status'] ?? 0) == 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!($hasil['success'] ?? false)) {
            return redirect()->to('/admin/dashboard')
                ->with('error', $hasil['message'] ?? 'Gagal mengambil data perilaku.');
        }

        $pilihan = $this->ambilPilihanPerilaku();

        if (isset($pilihan['redirect'])) {
            return $pilihan['redirect'];
        }

        return view('admin/perilaku/index', [
            'title' => 'Data Perilaku - SiPantau',
            'daftarPerilaku' => $hasil['data'] ?? [],
            'daftarGuru' => $pilihan['daftarGuru'],
            'daftarKelas' => $pilihan['daftarKelas'],
            'daftarSiswa' => $pilihan['daftarSiswa']
        ]);
    }

    public function tambahPerilaku()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $pilihan = $this->ambilPilihanPerilaku();

        if (isset($pilihan['redirect'])) {
            return $pilihan['redirect'];
        }

        return view('admin/perilaku/tambah', [
            'title' => 'Tambah Perilaku - SiPantau',
            'daftarGuru' => $pilihan['daftarGuru'],
            'daftarKelas' => $pilihan['daftarKelas'],
            'daftarSiswa' => $pilihan['daftarSiswa']
        ]);
    }

    public function simpanPerilaku()
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $idGuru = $this->request->getPost('idGuru');
        $nis = trim((string) $this->request->getPost('nis'));
        $jenis = $this->request->getPost('jenis');
        $tanggal = $this->request->getPost('tanggal');
        $keterangan = trim((string) $this->request->getPost('keterangan'));

        $jenisValid = ['Prestasi', 'Pelanggaran'];

        if (
            !$idGuru ||
            !$nis ||
            !in_array($jenis, $jenisValid, true) ||
            !$tanggal ||
            !$keterangan
        ) {
            return redirect()->back()->withInput()
                ->with('error', 'Mohon lengkapi seluruh data perilaku dengan benar.');
        }

        $payload = [
            'guru' => [
                'idGuru' => (int) $idGuru
            ],
            'siswa' => [
                'nis' => $nis
            ],
            'jenis' => $jenis,
            'tanggal' => $tanggal,
            'keterangan' => $keterangan
        ];

        $apiService = new ApiService();

        $hasil = $apiService->post(
            'perilaku',
            session()->get('token'),
            $payload
        );

        if (($hasil['status'] ?? 0) == 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!($hasil['success'] ?? false)) {
            return redirect()->back()->withInput()
                ->with('error', $hasil['message'] ?? 'Gagal menambahkan data perilaku.');
        }

        return redirect()->to('/admin/perilaku')
            ->with('success', 'Data perilaku berhasil ditambahkan.');
    }

    public function detailPerilaku($idPerilaku)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();

        $hasil = $apiService->get(
            'perilaku/' . $idPerilaku,
            session()->get('token')
        );

        if (($hasil['status'] ?? 0) == 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!($hasil['success'] ?? false)) {
            return redirect()->to('/admin/perilaku')
                ->with('error', $hasil['message'] ?? 'Data perilaku tidak ditemukan.');
        }

        return view('admin/perilaku/detail', [
            'title' => 'Detail Perilaku - SiPantau',
            'perilaku' => $hasil['data']
        ]);
    }

    public function editPerilaku($idPerilaku)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();

        $hasil = $apiService->get(
            'perilaku/' . $idPerilaku,
            session()->get('token')
        );

        if (($hasil['status'] ?? 0) == 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!($hasil['success'] ?? false)) {
            return redirect()->to('/admin/perilaku')
                ->with('error', $hasil['message'] ?? 'Data perilaku tidak ditemukan.');
        }

        $pilihan = $this->ambilPilihanPerilaku();

        if (isset($pilihan['redirect'])) {
            return $pilihan['redirect'];
        }

        return view('admin/perilaku/edit', [
            'title' => 'Edit Perilaku - SiPantau',
            'perilaku' => $hasil['data'],
            'daftarGuru' => $pilihan['daftarGuru'],
            'daftarKelas' => $pilihan['daftarKelas'],
            'daftarSiswa' => $pilihan['daftarSiswa']
        ]);
    }

    public function updatePerilaku($idPerilaku)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $idGuru = $this->request->getPost('idGuru');
        $nis = trim((string) $this->request->getPost('nis'));
        $jenis = $this->request->getPost('jenis');
        $tanggal = $this->request->getPost('tanggal');
        $keterangan = trim((string) $this->request->getPost('keterangan'));

        $jenisValid = ['Prestasi', 'Pelanggaran'];

        if (
            !$idGuru ||
            !$nis ||
            !in_array($jenis, $jenisValid, true) ||
            !$tanggal ||
            !$keterangan
        ) {
            return redirect()->back()->withInput()
                ->with('error', 'Mohon lengkapi seluruh data perilaku dengan benar.');
        }

        $payload = [
            'guru' => [
                'idGuru' => (int) $idGuru
            ],
            'siswa' => [
                'nis' => $nis
            ],
            'jenis' => $jenis,
            'tanggal' => $tanggal,
            'keterangan' => $keterangan
        ];

        $apiService = new ApiService();

        $hasil = $apiService->put(
            'perilaku/' . $idPerilaku,
            session()->get('token'),
            $payload
        );

        if (($hasil['status'] ?? 0) == 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!($hasil['success'] ?? false)) {
            return redirect()->back()->withInput()
                ->with('error', $hasil['message'] ?? 'Gagal memperbarui data perilaku.');
        }

        return redirect()->to('/admin/perilaku')
            ->with('success', 'Data perilaku berhasil diperbarui.');
    }

    public function hapusPerilaku($idPerilaku)
    {
        if ($redirect = $this->periksaRole('Admin')) {
            return $redirect;
        }

        $apiService = new ApiService();

        $hasil = $apiService->delete(
            'perilaku/' . $idPerilaku,
            session()->get('token')
        );

        if (($hasil['status'] ?? 0) == 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir.');
        }

        if (!($hasil['success'] ?? false)) {
            return redirect()->to('/admin/perilaku')
                ->with('error', $hasil['message'] ?? 'Gagal menghapus data perilaku.');
        }

        return redirect()->to('/admin/perilaku')
            ->with('success', 'Data perilaku berhasil dihapus.');
    }

}