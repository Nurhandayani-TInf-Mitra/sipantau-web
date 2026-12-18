<?php

namespace App\Controllers;

use App\Libraries\ApiService;

class OrangTua extends BaseController
{
    private function ambilDataOrangTua(): array
    {
        $token = session()->get('token');
        $apiService = new ApiService();

        $hasilOrangTua = $apiService->get('ortu', $token);
        $hasilSiswa = $apiService->get('siswa', $token);

        // Periksa token kedaluwarsa
        if (
            (!$hasilOrangTua['success'] && $hasilOrangTua['status'] === 401) ||
            (!$hasilSiswa['success'] && $hasilSiswa['status'] === 401)
        ) {
            session()->destroy();

            return [
                'expired' => true,
                'data' => []
            ];
        }

        $orangTua = null;
        if ($hasilOrangTua['success'] && !empty($hasilOrangTua['data'])) {
            $orangTua = $hasilOrangTua['data'][0] ?? null;
        }

        $daftarSiswa = $hasilSiswa['success']
            ? $hasilSiswa['data']
            : [];

        $apiError = null;

        if (!$hasilOrangTua['success']) {
            $apiError = 'Gagal mengambil informasi Orang Tua: '
                . $hasilOrangTua['message'];
        } elseif (!$hasilSiswa['success']) {
            $apiError = 'Gagal mengambil daftar Siswa: '
                . $hasilSiswa['message'];
        }

        return [
            'expired' => false,
            'data' => [
                'orangTua' => $orangTua,
                'daftarSiswa' => $daftarSiswa,
                'apiError' => $apiError
            ]
        ];
    }

    private function periksaAkses()
    {
        if (!session()->has('token')) {
            return redirect()->to('/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        if (session()->get('role') !== 'OrangTua') {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        return null;
    }

public function dashboard()
{
    $akses = $this->periksaAkses();

    if ($akses !== null) {
        return $akses;
    }

    $hasil = $this->ambilDataOrangTua();

    if ($hasil['expired']) {
        return redirect()->to('/login')->with(
            'error',
            'Sesi login telah berakhir. Silakan login kembali.'
        );
    }

    $daftarSiswa = $hasil['data']['daftarSiswa'] ?? [];
    $jumlahSiswa = count($daftarSiswa);

    // Mengambil NIS dari URL jika orang tua memilih anak.
    $nisDiminta = $this->request->getGet('nis');

    $siswaTerpilih = null;

    // Jika hanya memiliki satu anak, pilih otomatis.
    if ($jumlahSiswa === 1) {
        $siswaTerpilih = $daftarSiswa[0];
    }

    // Jika memiliki lebih dari satu anak, validasi pilihan.
    elseif ($jumlahSiswa > 1 && !empty($nisDiminta)) {
        foreach ($daftarSiswa as $siswa) {
            if (($siswa['nis'] ?? '') === $nisDiminta) {
                $siswaTerpilih = $siswa;
                break;
            }
        }
    }

    // Data hasil analisis AI.
    $hasilAi = null;
    $aiError = null;

    // AI hanya dijalankan setelah anak dipilih.
    if ($siswaTerpilih !== null) {
        $apiService = new ApiService();

        $hasilAnalisis = $apiService->get(
            'ai/analisis/' . rawurlencode(
                (string) $siswaTerpilih['nis']
            ),
            session()->get('token')
        );

        // Periksa token kedaluwarsa.
        if ($hasilAnalisis['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (!$hasilAnalisis['success']) {
            $aiError = 'Analisis AI belum dapat ditampilkan: '
                . $hasilAnalisis['message'];
        } elseif (is_array($hasilAnalisis['data'])) {
            $hasilAi = $hasilAnalisis['data'];
        } else {
            $aiError = 'Format hasil analisis AI tidak valid.';
        }
    }

    return view('orang_tua/dashboard', array_merge(
        [
            'title' => 'Beranda - SiPantau',
            'username' => session()->get('username'),
            'halamanAktif' => 'beranda',
            'jumlahSiswa' => $jumlahSiswa,
            'siswaTerpilih' => $siswaTerpilih,
            'hasilAi' => $hasilAi,
            'aiError' => $aiError
        ],
        $hasil['data']
    ));
}

    public function tugas() {
        $akses = $this->periksaAkses();
        if ($akses !== null) {
            return $akses;
        }

        // Ambil data orang tua dan daftar anak dari API.
        $hasil = $this->ambilDataOrangTua();

        if ($hasil['expired']) {
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        $daftarSiswa = $hasil['data']['daftarSiswa'] ?? [];
        $jumlahSiswa = count($daftarSiswa);
        $nisDiminta = $this->request->getGet('nis');
        $siswaTerpilih = null;

        // Jika hanya memiliki satu anak, pilih otomatis.
        if ($jumlahSiswa === 1) {
            $siswaTerpilih = $daftarSiswa[0];
        } elseif ($jumlahSiswa > 1 && !empty($nisDiminta)) {
            // Pastikan NIS yang diminta benar-benar milik orang tua.
            foreach ($daftarSiswa as $siswa) {
                if (($siswa['nis'] ?? '') === $nisDiminta) {
                    $siswaTerpilih = $siswa;
                    break;
                }
            }
        }

        // Jika belum memilih anak, kembali ke dashboard.
        if ($siswaTerpilih === null) {
            return redirect()->to('/orang-tua/dashboard')
                ->with('error', 'Silakan pilih anak terlebih dahulu.');
        }

        $daftarTugas = [];
        $apiError = $hasil['data']['apiError'] ?? null;

        // Ambil daftar tugas dari Spring Boot API.
        $apiService = new ApiService();
        $hasilTugas = $apiService->get(
            'tugas',
            session()->get('token')
        );

        if ($hasilTugas['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (!$hasilTugas['success']) {
            $apiError = 'Gagal mengambil data tugas: ' . $hasilTugas['message'];
        } else {
            // Filter tugas berdasarkan kelas anak yang dipilih.
            $namaKelasAnak = $siswaTerpilih['kelas']['namaKelas'] ?? '';

            foreach ($hasilTugas['data'] as $tugas) {
                $namaKelasTugas = $tugas['kelas']['namaKelas'] ?? '';

                if (
                    !empty($namaKelasAnak) &&
                    $namaKelasTugas === $namaKelasAnak
                ) {
                    $daftarTugas[] = $tugas;
                }
            }
        }

        return view('orang_tua/tugas', [
            'title' => 'Tugas - SiPantau',
            'username' => session()->get('username'),
            'halamanAktif' => 'tugas',
            'jumlahSiswa' => $jumlahSiswa,
            'siswaTerpilih' => $siswaTerpilih,
            'daftarTugas' => $daftarTugas,
            'apiError' => $apiError
        ]);
    }

    public function nilai() {
        $akses = $this->periksaAkses();

        if ($akses !== null) {
            return $akses;
        }

        // Ambil data orang tua dan daftar anak.
        $hasil = $this->ambilDataOrangTua();

        if ($hasil['expired']) {
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        $daftarSiswa = $hasil['data']['daftarSiswa'] ?? [];
        $jumlahSiswa = count($daftarSiswa);
        $nisDiminta = $this->request->getGet('nis');
        $siswaTerpilih = null;

        // Jika hanya memiliki satu anak, pilih otomatis.
        if ($jumlahSiswa === 1) {
            $siswaTerpilih = $daftarSiswa[0];
        } elseif ($jumlahSiswa > 1 && !empty($nisDiminta)) {
            // Pastikan NIS benar-benar milik orang tua.
            foreach ($daftarSiswa as $siswa) {
                if ((string) ($siswa['nis'] ?? '') === (string) $nisDiminta) {
                    $siswaTerpilih = $siswa;
                    break;
                }
            }
        }

        if ($siswaTerpilih === null) {
            return redirect()->to('/orang-tua/dashboard')
                ->with('error', 'Silakan pilih anak terlebih dahulu.');
        }

        $daftarMapel = [];
        $apiError = $hasil['data']['apiError'] ?? null;

        // Ambil daftar mata pelajaran berdasarkan NIS siswa.
        $apiService = new ApiService();

        $hasilMapel = $apiService->get(
            'nilai/mapel/' . rawurlencode((string) $siswaTerpilih['nis']),
            session()->get('token')
        );

        if ($hasilMapel['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (!$hasilMapel['success']) {
            $apiError = 'Gagal mengambil mata pelajaran: '
            . $hasilMapel['message'];
        } elseif (is_array($hasilMapel['data'])) {
            $daftarMapel = $hasilMapel['data'];
        }

        return view('orang_tua/nilai', [
            'title' => 'Nilai - SiPantau',
            'username' => session()->get('username'),
            'halamanAktif' => 'nilai',
            'jumlahSiswa' => $jumlahSiswa,
            'siswaTerpilih' => $siswaTerpilih,
            'daftarMapel' => $daftarMapel,
            'apiError' => $apiError
        ]);
    }

    public function nilaiDetail($idMapel)
    {
        $akses = $this->periksaAkses();

        if ($akses !== null) {
            return $akses;
        }

        // Pastikan ID mata pelajaran valid.
        $idMapel = (int) $idMapel;

        if ($idMapel <= 0) {
            return redirect()->to('/orang-tua/dashboard')
                ->with('error', 'Mata pelajaran tidak valid.');
        }

        // Ambil data orang tua dan daftar anak.
        $hasil = $this->ambilDataOrangTua();

        if ($hasil['expired']) {
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        $daftarSiswa = $hasil['data']['daftarSiswa'] ?? [];
        $jumlahSiswa = count($daftarSiswa);
        $nisDiminta = $this->request->getGet('nis');
        $siswaTerpilih = null;

        // Jika hanya memiliki satu anak, pilih otomatis.
        if ($jumlahSiswa === 1) {
            $siswaTerpilih = $daftarSiswa[0];
        } elseif ($jumlahSiswa > 1 && !empty($nisDiminta)) {
            foreach ($daftarSiswa as $siswa) {
                if ((string) ($siswa['nis'] ?? '') === (string) $nisDiminta) {
                    $siswaTerpilih = $siswa;
                    break;
                }
            }
        }

        if ($siswaTerpilih === null) {
            return redirect()->to('/orang-tua/dashboard')
                ->with('error', 'Silakan pilih anak terlebih dahulu.');
        }

        $apiService = new ApiService();
        $token = session()->get('token');
        $nis = (string) $siswaTerpilih['nis'];

        // Ambil daftar mata pelajaran untuk memvalidasi pilihan.
        $hasilMapel = $apiService->get(
            'nilai/mapel/' . rawurlencode($nis),
        $token
        );

        if ($hasilMapel['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (!$hasilMapel['success']) {
            return redirect()->to('/orang-tua/nilai?nis=' . rawurlencode($nis))
                ->with('error', 'Gagal memeriksa mata pelajaran: '
                    . $hasilMapel['message']);
        }

        // Pastikan mata pelajaran memang tersedia untuk siswa tersebut.
        $mapelTerpilih = null;

        if (is_array($hasilMapel['data'])) {
            foreach ($hasilMapel['data'] as $mapel) {
                if ((int) ($mapel['idMapel'] ?? 0) === $idMapel) {
                    $mapelTerpilih = $mapel;
                    break;
                }
            }
        }

        if ($mapelTerpilih === null) {
            return redirect()->to('/orang-tua/nilai?nis=' . rawurlencode($nis))
                ->with('error', 'Mata pelajaran tidak ditemukan untuk siswa ini.');
        }

        // Ambil daftar tugas dan nilai berdasarkan mata pelajaran serta siswa.
        $hasilNilai = $apiService->get(
            'nilai/mapel/' . $idMapel . '/siswa/' . rawurlencode($nis),
            $token
        );

        if ($hasilNilai['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        $daftarNilai = [];
        $apiError = null;

if (!$hasilNilai['success']) {
    $apiError = 'Gagal mengambil data nilai: '
        . $hasilNilai['message'];
} elseif (is_array($hasilNilai['data'])) {
    $daftarNilai = $hasilNilai['data'];

    // Urutkan deadline dari terbaru ke terlama.
    usort($daftarNilai, function ($a, $b) {
        $deadlineA = strtotime($a['deadline'] ?? '');
        $deadlineB = strtotime($b['deadline'] ?? '');

        // Deadline tidak valid ditempatkan paling bawah.
        if ($deadlineA === false && $deadlineB === false) {
            return 0;
        }

        if ($deadlineA === false) {
            return 1;
        }

        if ($deadlineB === false) {
            return -1;
        }

        return $deadlineB <=> $deadlineA;
    });
}

        return view('orang_tua/nilai_detail', [
            'title' => 'Detail Nilai - SiPantau',
            'username' => session()->get('username'),
            'halamanAktif' => 'nilai',
            'jumlahSiswa' => $jumlahSiswa,
            'siswaTerpilih' => $siswaTerpilih,
            'mapelTerpilih' => $mapelTerpilih,
            'daftarNilai' => $daftarNilai,
            'apiError' => $apiError
        ]);
    }
    public function absensi() {
        $akses = $this->periksaAkses();

        if ($akses !== null) {
            return $akses;
        }

        // Ambil data orang tua dan daftar anak.
        $hasil = $this->ambilDataOrangTua();

        if ($hasil['expired']) {
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        $daftarSiswa = $hasil['data']['daftarSiswa'] ?? [];
        $jumlahSiswa = count($daftarSiswa);
        $nisDiminta = $this->request->getGet('nis');
        $siswaTerpilih = null;

        // Jika hanya memiliki satu anak, pilih otomatis.
        if ($jumlahSiswa === 1) {
            $siswaTerpilih = $daftarSiswa[0];
        } elseif ($jumlahSiswa > 1 && !empty($nisDiminta)) {
            // Pastikan NIS yang diminta benar-benar milik orang tua.
            foreach ($daftarSiswa as $siswa) {
                if ((string) ($siswa['nis'] ?? '') === (string) $nisDiminta) {
                    $siswaTerpilih = $siswa;
                    break;
                }
            }
        }

        // Jika belum memilih anak, kembali ke dashboard.
        if ($siswaTerpilih === null) {
            return redirect()->to('/orang-tua/dashboard')
                ->with('error', 'Silakan pilih anak terlebih dahulu.');
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $daftarAbsensi = [];
        $daftarJadwal = [];
        $apiError = $hasil['data']['apiError'] ?? null;

        // Ambil data absensi dari API.
        $hasilAbsensi = $apiService->get('absensi', $token);

        if ($hasilAbsensi['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (!$hasilAbsensi['success']) {
            $apiError = 'Gagal mengambil data absensi: '
                . $hasilAbsensi['message'];
        } elseif (is_array($hasilAbsensi['data'])) {
            // Hanya ambil absensi milik siswa yang dipilih.
            foreach ($hasilAbsensi['data'] as $absensi) {
                $nisAbsensi = (string) ($absensi['siswa']['nis'] ?? '');

                if ($nisAbsensi === (string) $siswaTerpilih['nis']) {
                    $daftarAbsensi[] = $absensi;
                }
            }
        }

        // Ambil data jadwal dari API.
        $hasilJadwal = $apiService->get('jadwal', $token);

        if ($hasilJadwal['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (!$hasilJadwal['success']) {
            $pesanJadwal = 'Gagal mengambil data jadwal: '
                . $hasilJadwal['message'];

            $apiError = $apiError
                ? $apiError . ' | ' . $pesanJadwal
                : $pesanJadwal;
        } elseif (is_array($hasilJadwal['data'])) {
            // Hanya ambil jadwal yang sesuai dengan kelas siswa.
            $idKelasSiswa = (int) ($siswaTerpilih['kelas']['idKelas'] ?? 0);

            foreach ($hasilJadwal['data'] as $jadwal) {
                $idKelasJadwal = (int) ($jadwal['kelas']['idKelas'] ?? 0);

                if (
                    $idKelasSiswa > 0 &&
                    $idKelasJadwal === $idKelasSiswa
                ) {
                    $daftarJadwal[] = $jadwal;
                }
            }
        }

        return view('orang_tua/absensi', [
            'title' => 'Absensi - SiPantau',
            'username' => session()->get('username'),
            'halamanAktif' => 'absensi',
            'jumlahSiswa' => $jumlahSiswa,
            'siswaTerpilih' => $siswaTerpilih,
            'daftarAbsensi' => $daftarAbsensi,
            'daftarJadwal' => $daftarJadwal,
            'apiError' => $apiError
        ]);
    }

    public function perilaku() {
        $akses = $this->periksaAkses();

        if ($akses !== null) {
            return $akses;
        }

        // Ambil data orang tua dan daftar anak.
        $hasil = $this->ambilDataOrangTua();

        if ($hasil['expired']) {
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        $daftarSiswa = $hasil['data']['daftarSiswa'] ?? [];
        $jumlahSiswa = count($daftarSiswa);
        $nisDiminta = $this->request->getGet('nis');
        $siswaTerpilih = null;

        // Jika hanya memiliki satu anak, pilih otomatis.
        if ($jumlahSiswa === 1) {
            $siswaTerpilih = $daftarSiswa[0];
        } elseif ($jumlahSiswa > 1 && !empty($nisDiminta)) {
            // Pastikan NIS yang diminta benar-benar milik orang tua.
            foreach ($daftarSiswa as $siswa) {
                if (
                    (string) ($siswa['nis'] ?? '') ===
                    (string) $nisDiminta
                ) {
                    $siswaTerpilih = $siswa;
                    break;
                }
            }
        }

        // Jika belum memilih anak, kembali ke dashboard.
        if ($siswaTerpilih === null) {
            return redirect()->to('/orang-tua/dashboard')
                ->with('error', 'Silakan pilih anak terlebih dahulu.');
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $daftarPerilaku = [];
        $apiError = $hasil['data']['apiError'] ?? null;

        // Ambil data perilaku dari Spring Boot API.
        $hasilPerilaku = $apiService->get('perilaku', $token);

        if ($hasilPerilaku['status'] === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (!$hasilPerilaku['success']) {
            $apiError = 'Gagal mengambil data perilaku: '
                . $hasilPerilaku['message'];
        } elseif (is_array($hasilPerilaku['data'])) {
            // Hanya ambil catatan perilaku milik siswa yang dipilih.
            foreach ($hasilPerilaku['data'] as $perilaku) {
                $nisPerilaku = (string) (
                $perilaku['siswa']['nis'] ?? ''
                );

                if ($nisPerilaku === (string) $siswaTerpilih['nis']) {
                    $daftarPerilaku[] = $perilaku;
                }
            }
        }

        return view('orang_tua/perilaku', [
            'title' => 'Perilaku - SiPantau',
            'username' => session()->get('username'),
            'halamanAktif' => 'perilaku',
            'jumlahSiswa' => $jumlahSiswa,
            'siswaTerpilih' => $siswaTerpilih,
            'daftarPerilaku' => $daftarPerilaku,
            'apiError' => $apiError
        ]);
    }

    public function profil()
    {
        $akses = $this->periksaAkses();
        if ($akses !== null) {
            return $akses;
        }

        $hasil = $this->ambilDataOrangTua();

        if ($hasil['expired']) {
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        return view('orang_tua/profil', array_merge(
            [
                'title' => 'Profil - SiPantau',
                'username' => session()->get('username'),
                'halamanAktif' => 'profil'
            ],
            $hasil['data']
        ));
    }

    public function gantiPassword()
{
    $akses = $this->periksaAkses();

    if ($akses !== null) {
        return $akses;
    }

    return view('orang_tua/ganti_password', [
        'title' => 'Ganti Password - SiPantau',
        'username' => session()->get('username'),
        'halamanAktif' => 'profil'
    ]);
}

public function prosesGantiPassword()
{
    $akses = $this->periksaAkses();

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

    return redirect()->to('/orang-tua/profil')->with(
        'success',
        'Password berhasil diubah.'
        );
    }
}