<?php

namespace App\Controllers;

use App\Libraries\ApiService;

class Guru extends RoleController
{
    // ===============================
    // DASHBOARD GURU
    // ===============================
    public function dashboard()
    {
        $akses = $this->periksaRole('Guru');

        if ($akses !== null) {
            return $akses;
        }

        return view('guru/dashboard', [
            'title' => 'Dashboard Guru - SiPantau',
            'username' => session()->get('username')
        ]);
    }

    // ===============================
    // PROFIL GURU
    // ===============================

public function profil()
{
    $akses = $this->periksaRole('Guru');
    if ($akses !== null) return $akses;

    $apiService = new ApiService();
    $token = session()->get('token');

    // Mengambil data profil Guru.
    $hasil = $apiService->get('guru', $token);

    if ($hasil['status'] === 401) {
        session()->destroy();
        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    if (!$hasil['success']) {
        return view('guru/profil', [
            'title' => 'Profil Guru - SiPantau',
            'username' => session()->get('username'),
            'guru' => null,
            'mataPelajaran' => [],
            'apiError' => $hasil['message']
        ]);
    }

    // Data Guru berada pada indeks pertama.
    $guru = $hasil['data'][0] ?? null;

    if (!is_array($guru) || !isset($guru['idGuru'])) {
        $guru = null;
    }

    // Mengambil mata pelajaran yang diampu.
    $mataPelajaran = [];

    if ($guru !== null) {
        $hasilMapel = $apiService->get('gurumapel', $token);

        if ($hasilMapel['status'] === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if ($hasilMapel['success'] && is_array($hasilMapel['data'])) {
            foreach ($hasilMapel['data'] as $item) {
                if (
                    isset($item['guru']['idGuru']) &&
                    (int) $item['guru']['idGuru'] === (int) $guru['idGuru'] &&
                    !empty($item['mapel']['namaMapel'])
                ) {
                    $mataPelajaran[] = $item['mapel']['namaMapel'];
                }
            }
        }
    }

    // Menghindari nama mata pelajaran ganda.
    $mataPelajaran = array_values(array_unique($mataPelajaran));

    return view('guru/profil', [
        'title' => 'Profil Guru - SiPantau',
        'username' => session()->get('username'),
        'guru' => $guru,
        'mataPelajaran' => $mataPelajaran,
        'apiError' => $guru === null
            ? 'Data profil Guru tidak ditemukan.'
            : null
    ]);
}

    // ===============================
    // DATA KELAS GURU
    // ===============================
    public function kelas()
    {
        $akses = $this->periksaRole('Guru');

        if ($akses !== null) {
            return $akses;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Mengambil profil Guru yang sedang login.
        $hasilGuru = $apiService->get('guru', $token);

        if (($hasilGuru['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasilGuru['success'])) {
            return view('guru/kelas', [
                'title' => 'Data Kelas - SiPantau',
                'username' => session()->get('username'),
                'daftarKelas' => [],
                'apiError' => 'Gagal mengambil profil Guru: '
                    . ($hasilGuru['message'] ?? 'Terjadi kesalahan.')
            ]);
        }

        $guru = $hasilGuru['data'][0] ?? null;

        if (!is_array($guru) || empty($guru['idGuru'])) {
            return view('guru/kelas', [
                'title' => 'Data Kelas - SiPantau',
                'username' => session()->get('username'),
                'daftarKelas' => [],
                'apiError' => 'Data Guru tidak ditemukan.'
            ]);
        }

        // Mengambil jadwal mengajar dari API.
        $hasilJadwal = $apiService->get('jadwal', $token);

        if (($hasilJadwal['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasilJadwal['success'])) {
            return view('guru/kelas', [
                'title' => 'Data Kelas - SiPantau',
                'username' => session()->get('username'),
                'daftarKelas' => [],
                'apiError' => 'Gagal mengambil data kelas: '
                    . ($hasilJadwal['message'] ?? 'Terjadi kesalahan.')
            ]);
        }

        // Menormalkan data jadwal menjadi array.
        $dataJadwal = $hasilJadwal['data'] ?? [];

        if (isset($dataJadwal['idJadwal'])) {
            $dataJadwal = [$dataJadwal];
        }

        if (!is_array($dataJadwal)) {
            $dataJadwal = [];
        }

        // Mengambil kelas berdasarkan jadwal Guru yang login.
        $daftarKelas = [];

        foreach ($dataJadwal as $jadwal) {

            $idGuruJadwal = (int) (
                $jadwal['guru']['idGuru'] ?? 0
            );

            // Hanya mengambil jadwal milik Guru yang login.
            if ($idGuruJadwal !== (int) $guru['idGuru']) {
                continue;
            }

            $idKelas = $jadwal['kelas']['idKelas'] ?? null;
            $namaKelas = $jadwal['kelas']['namaKelas'] ?? '';

            if ($idKelas === null || $namaKelas === '') {
                continue;
            }

            // Membuat satu entri untuk setiap kelas.
            if (!isset($daftarKelas[$idKelas])) {
                $daftarKelas[$idKelas] = [
                    'idKelas' => $idKelas,
                    'namaKelas' => $namaKelas,
                    'mataPelajaran' => [],
                    'jumlahJadwal' => 0
                ];
            }

            // Menghitung jumlah jadwal Guru pada kelas tersebut.
            $daftarKelas[$idKelas]['jumlahJadwal']++;

            // Mengumpulkan mata pelajaran tanpa duplikasi.
            $namaMapel = $jadwal['mapel']['namaMapel'] ?? '';

            if (
                $namaMapel !== '' &&
                !in_array(
                    $namaMapel,
                    $daftarKelas[$idKelas]['mataPelajaran'],
                    true
                )
            ) {
                $daftarKelas[$idKelas]['mataPelajaran'][] = $namaMapel;
            }
        }

        // Mengurutkan kelas berdasarkan nama kelas.
        $daftarKelas = array_values($daftarKelas);

        usort($daftarKelas, function ($a, $b) {
            return strnatcasecmp(
                $a['namaKelas'],
                $b['namaKelas']
            );
        });

        return view('guru/kelas', [
            'title' => 'Data Kelas - SiPantau',
            'username' => session()->get('username'),
            'daftarKelas' => $daftarKelas,
            'apiError' => null
        ]);
    }

    // ===============================
    // DETAIL KELAS DAN DAFTAR SISWA
    // ===============================
    public function detailKelas($idKelas)
    {
        $akses = $this->periksaRole('Guru');

        if ($akses !== null) {
            return $akses;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Memastikan ID kelas berupa angka positif.
        if (!ctype_digit((string) $idKelas) || (int) $idKelas <= 0) {
            return redirect()->to('/guru/kelas')
                ->with('error', 'ID kelas tidak valid.');
        }

        $idKelas = (int) $idKelas;

        // Mengambil profil Guru yang sedang login.
        $hasilGuru = $apiService->get('guru', $token);

        if (($hasilGuru['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasilGuru['success'])) {
            return view('guru/detail_kelas', [
                'title' => 'Detail Kelas - SiPantau',
                'username' => session()->get('username'),
                'namaKelas' => '',
                'daftarSiswa' => [],
                'apiError' => 'Gagal mengambil profil Guru: '
                    . ($hasilGuru['message'] ?? 'Terjadi kesalahan.')
            ]);
        }

        $guru = $hasilGuru['data'][0] ?? null;

        if (!is_array($guru) || empty($guru['idGuru'])) {
            return view('guru/detail_kelas', [
                'title' => 'Detail Kelas - SiPantau',
                'username' => session()->get('username'),
                'namaKelas' => '',
                'daftarSiswa' => [],
                'apiError' => 'Data Guru tidak ditemukan.'
            ]);
        }

        // Mengambil jadwal mengajar Guru.
        $hasilJadwal = $apiService->get('jadwal', $token);

        if (($hasilJadwal['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasilJadwal['success'])) {
            return view('guru/detail_kelas', [
                'title' => 'Detail Kelas - SiPantau',
                'username' => session()->get('username'),
                'namaKelas' => '',
                'daftarSiswa' => [],
                'apiError' => 'Gagal mengambil jadwal mengajar: '
                    . ($hasilJadwal['message'] ?? 'Terjadi kesalahan.')
            ]);
        }

        $dataJadwal = $hasilJadwal['data'] ?? [];

        if (isset($dataJadwal['idJadwal'])) {
            $dataJadwal = [$dataJadwal];
        }

        if (!is_array($dataJadwal)) {
            $dataJadwal = [];
        }

        // Memastikan kelas dipilih dari jadwal Guru yang login.
        $namaKelas = '';

        foreach ($dataJadwal as $jadwal) {
            $idGuruJadwal = (int) ($jadwal['guru']['idGuru'] ?? 0);
            $idKelasJadwal = (int) ($jadwal['kelas']['idKelas'] ?? 0);

            if (
                $idGuruJadwal === (int) $guru['idGuru'] &&
                $idKelasJadwal === $idKelas
            ) {
                $namaKelas = $jadwal['kelas']['namaKelas'] ?? '';
                break;
            }
        }

        // Guru tidak boleh membuka kelas yang tidak diajarnya.
        if ($namaKelas === '') {
            return redirect()->to('/guru/kelas')
                ->with('error', 'Anda tidak memiliki akses ke kelas tersebut.');
        }

        // Mengambil seluruh data siswa dari API.
        $hasilSiswa = $apiService->get('siswa', $token);

        if (($hasilSiswa['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasilSiswa['success'])) {
            return view('guru/detail_kelas', [
                'title' => 'Detail Kelas - SiPantau',
                'username' => session()->get('username'),
                'namaKelas' => $namaKelas,
                'daftarSiswa' => [],
                'apiError' => 'Gagal mengambil data siswa: '
                    . ($hasilSiswa['message'] ?? 'Terjadi kesalahan.')
            ]);
        }

        $dataSiswa = $hasilSiswa['data'] ?? [];

        if (!is_array($dataSiswa)) {
            $dataSiswa = [];
        }

        // Mengambil siswa yang berada di kelas terpilih.
        $daftarSiswa = [];

        foreach ($dataSiswa as $siswa) {
            $idKelasSiswa = (int) ($siswa['kelas']['idKelas'] ?? 0);

            if ($idKelasSiswa === $idKelas) {
                $daftarSiswa[] = $siswa;
            }
        }

        // Mengurutkan siswa berdasarkan nama.
        usort($daftarSiswa, function ($a, $b) {
            return strnatcasecmp(
                $a['namaSiswa'] ?? '',
                $b['namaSiswa'] ?? ''
            );
        });

        return view('guru/detail_kelas', [
            'title' => 'Detail Kelas - SiPantau',
            'username' => session()->get('username'),
            'namaKelas' => $namaKelas,
            'daftarSiswa' => $daftarSiswa,
            'apiError' => null
        ]);
    }

// ===============================
// DATA SISWA GURU
// ===============================
public function siswa()
{
    $akses = $this->periksaRole('Guru');

    if ($akses !== null) {
        return $akses;
    }

    $apiService = new ApiService();
    $token = session()->get('token');

    // Mengambil profil Guru yang sedang login.
    $hasilGuru = $apiService->get('guru', $token);

    if (($hasilGuru['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    if (empty($hasilGuru['success'])) {
        return $this->tampilkanDataSiswa([], [], [], '', '',
            'Gagal mengambil profil Guru: ' .
            ($hasilGuru['message'] ?? 'Terjadi kesalahan.')
        );
    }

    $guru = $hasilGuru['data'][0] ?? null;

    if (!is_array($guru) || empty($guru['idGuru'])) {
        return $this->tampilkanDataSiswa(
            [], [], [], '', '', 'Data Guru tidak ditemukan.'
        );
    }

    // Mengambil jadwal mengajar Guru.
    $hasilJadwal = $apiService->get('jadwal', $token);

    if (($hasilJadwal['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    if (empty($hasilJadwal['success'])) {
        return $this->tampilkanDataSiswa(
            [], [], [], '', '',
            'Gagal mengambil jadwal mengajar: ' .
            ($hasilJadwal['message'] ?? 'Terjadi kesalahan.')
        );
    }

    $dataJadwal = $hasilJadwal['data'] ?? [];

    if (isset($dataJadwal['idJadwal'])) {
        $dataJadwal = [$dataJadwal];
    }

    if (!is_array($dataJadwal)) {
        $dataJadwal = [];
    }

    // Menyusun daftar kelas dan mata pelajaran
    // berdasarkan jadwal Guru yang sedang login.
    $daftarKelas = [];
    $daftarMapel = [];
    $kombinasiKelasMapel = [];

    foreach ($dataJadwal as $jadwal) {
        $idGuruJadwal = (int) ($jadwal['guru']['idGuru'] ?? 0);

        if ($idGuruJadwal !== (int) $guru['idGuru']) {
            continue;
        }

        $idKelas = $jadwal['kelas']['idKelas'] ?? null;
        $namaKelas = $jadwal['kelas']['namaKelas'] ?? '';

        $idMapel = $jadwal['mapel']['idMapel'] ?? null;
        $namaMapel = $jadwal['mapel']['namaMapel'] ?? '';

        if (
            $idKelas === null ||
            $namaKelas === '' ||
            $idMapel === null ||
            $namaMapel === ''
        ) {
            continue;
        }

        $idKelas = (string) $idKelas;
        $idMapel = (string) $idMapel;

        $daftarKelas[$idKelas] = $namaKelas;
        $daftarMapel[$idMapel] = $namaMapel;

        // Menyimpan pasangan kelas dan mata pelajaran
        // yang benar-benar diajar oleh Guru.
        $kombinasiKelasMapel[$idKelas][$idMapel] = true;
    }

    asort($daftarKelas, SORT_NATURAL | SORT_FLAG_CASE);
    asort($daftarMapel, SORT_NATURAL | SORT_FLAG_CASE);

    // Mengambil pilihan filter dari URL.
    $kelasTerpilih = (string) ($this->request->getGet('kelas') ?? '');
    $mapelTerpilih = (string) ($this->request->getGet('mapel') ?? '');

    // Memastikan filter kelas valid.
    if (
        $kelasTerpilih !== '' &&
        !array_key_exists($kelasTerpilih, $daftarKelas)
    ) {
        $kelasTerpilih = '';
    }

    // Memastikan filter mata pelajaran valid.
    if (
        $mapelTerpilih !== '' &&
        !array_key_exists($mapelTerpilih, $daftarMapel)
    ) {
        $mapelTerpilih = '';
    }

    // Mengambil seluruh data siswa dari API.
    $hasilSiswa = $apiService->get('siswa', $token);

    if (($hasilSiswa['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    if (empty($hasilSiswa['success'])) {
        return $this->tampilkanDataSiswa(
            [], $daftarKelas, $daftarMapel,
            $kelasTerpilih, $mapelTerpilih,
            'Gagal mengambil data siswa: ' .
            ($hasilSiswa['message'] ?? 'Terjadi kesalahan.')
        );
    }

    $dataSiswa = $hasilSiswa['data'] ?? [];

    if (!is_array($dataSiswa)) {
        $dataSiswa = [];
    }

    // Menampilkan siswa yang berada di kelas yang diajar Guru.
    $daftarSiswa = [];

    foreach ($dataSiswa as $siswa) {
        $idKelasSiswa = (string) ($siswa['kelas']['idKelas'] ?? '');

        // Siswa harus berasal dari kelas yang diajar Guru.
        if (
            $idKelasSiswa === '' ||
            !isset($daftarKelas[$idKelasSiswa])
        ) {
            continue;
        }

        // Terapkan filter kelas.
        if (
            $kelasTerpilih !== '' &&
            $idKelasSiswa !== $kelasTerpilih
        ) {
            continue;
        }

        // Terapkan filter mata pelajaran.
        // Guru harus mengajar mapel tersebut di kelas siswa.
        if (
            $mapelTerpilih !== '' &&
            !isset(
                $kombinasiKelasMapel[$idKelasSiswa][$mapelTerpilih]
            )
        ) {
            continue;
        }

        $siswa['namaKelas'] = $siswa['kelas']['namaKelas']
            ?? $daftarKelas[$idKelasSiswa];

        $daftarSiswa[] = $siswa;
    }

    // Mengurutkan siswa berdasarkan nama.
    usort($daftarSiswa, function ($a, $b) {
        return strnatcasecmp(
            $a['namaSiswa'] ?? '',
            $b['namaSiswa'] ?? ''
        );
    });

    return view('guru/siswa', [
        'title' => 'Data Siswa - SiPantau',
        'username' => session()->get('username'),
        'daftarSiswa' => $daftarSiswa,
        'daftarKelas' => $daftarKelas,
        'daftarMapel' => $daftarMapel,
        'kombinasiKelasMapel' => $kombinasiKelasMapel,
        'kelasTerpilih' => $kelasTerpilih,
        'mapelTerpilih' => $mapelTerpilih,
        'apiError' => null
    ]);
}

public function detailSiswa($nis)
{
    $akses = $this->periksaRole('Guru');

    if ($akses !== null) {
        return $akses;
    }

    $apiService = new ApiService();
    $token = session()->get('token');

    // Ambil profil Guru yang sedang login.
    $hasilGuru = $apiService->get('guru', $token);

    if (($hasilGuru['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    if (empty($hasilGuru['success'])) {
        return redirect()->to('/guru/siswa')
            ->with('error', 'Gagal mengambil profil Guru.');
    }

    $guru = $hasilGuru['data'][0] ?? null;

    if (!is_array($guru) || empty($guru['idGuru'])) {
        return redirect()->to('/guru/siswa')
            ->with('error', 'Data Guru tidak ditemukan.');
    }

    // Ambil jadwal mengajar Guru.
    $hasilJadwal = $apiService->get('jadwal', $token);

    if (($hasilJadwal['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    if (empty($hasilJadwal['success'])) {
        return redirect()->to('/guru/siswa')
            ->with('error', 'Gagal mengambil jadwal mengajar.');
    }

    $dataJadwal = $hasilJadwal['data'] ?? [];

    if (!is_array($dataJadwal)) {
        $dataJadwal = [];
    }

    if (isset($dataJadwal['idJadwal'])) {
        $dataJadwal = [$dataJadwal];
    }

    // Ambil detail siswa dari API.
    $hasilSiswa = $apiService->get(
        'siswa/' . rawurlencode($nis),
        $token
    );

    if (($hasilSiswa['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    if (empty($hasilSiswa['success']) || !is_array($hasilSiswa['data'] ?? null)) {
        return redirect()->to('/guru/siswa')
            ->with('error', 'Data siswa tidak ditemukan.');
    }

    $siswa = $hasilSiswa['data'];

    $idKelasSiswa = (int) ($siswa['kelas']['idKelas'] ?? 0);
    $idGuruLogin = (int) $guru['idGuru'];

    // Pastikan kelas siswa benar-benar diajar Guru tersebut.
    $memilikiAkses = false;

    foreach ($dataJadwal as $jadwal) {
        if (!is_array($jadwal)) {
            continue;
        }

        $idGuruJadwal = (int) ($jadwal['guru']['idGuru'] ?? 0);
        $idKelasJadwal = (int) ($jadwal['kelas']['idKelas'] ?? 0);

        if (
            $idGuruJadwal === $idGuruLogin &&
            $idKelasJadwal === $idKelasSiswa
        ) {
            $memilikiAkses = true;
            break;
        }
    }

    if (!$memilikiAkses) {
        return redirect()->to('/guru/siswa')
            ->with('error', 'Anda tidak memiliki akses untuk melihat detail siswa tersebut.');
    }

// Ambil hasil analisis AI siswa.
$hasilAi = $apiService->get(
    'ai/analisis/' . rawurlencode($nis),
    $token
);

// Periksa masa berlaku token.
if (($hasilAi['status'] ?? 0) === 401) {
    session()->destroy();

    return redirect()->to('/login')
        ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
}

// Siapkan hasil analisis.
$dataAi = null;
$aiError = null;

if (!empty($hasilAi['success']) && is_array($hasilAi['data'] ?? null)) {
    $dataAi = $hasilAi['data'];
} else {
    $aiError = 'Hasil analisis AI belum dapat ditampilkan.';
}

    return view('guru/siswa/detail', [
        'title' => 'Detail Siswa - SiPantau',
        'siswa' => $siswa,
        'hasilAi' => $dataAi,
        'aiError' => $aiError
    ]);
}

// Menampilkan halaman Data Siswa ketika terjadi kesalahan API.
private function tampilkanDataSiswa(
    $daftarSiswa,
    $daftarKelas,
    $daftarMapel,
    $kelasTerpilih,
    $mapelTerpilih,
    $apiError
) {
    return view('guru/siswa', [
        'title' => 'Data Siswa - SiPantau',
        'username' => session()->get('username'),
        'daftarSiswa' => $daftarSiswa,
        'daftarKelas' => $daftarKelas,
        'daftarMapel' => $daftarMapel,
        'kombinasiKelasMapel' => [],
        'kelasTerpilih' => $kelasTerpilih,
        'mapelTerpilih' => $mapelTerpilih,
        'apiError' => $apiError
    ]);
}

    // ===============================
    // JADWAL MENGAJAR GURU
    // ===============================
    public function jadwal()
    {
        $akses = $this->periksaRole('Guru');

        if ($akses !== null) {
            return $akses;
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Mengambil profil Guru yang sedang login.
        $hasilGuru = $apiService->get('guru', $token);

        if (($hasilGuru['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasilGuru['success'])) {
            return view('guru/jadwal', [
                'title' => 'Jadwal Mengajar - SiPantau',
                'username' => session()->get('username'),
                'daftarJadwal' => [],
                'daftarHari' => [],
                'daftarMapel' => [],
                'hariTerpilih' => '',
                'mapelTerpilih' => '',
                'apiError' => 'Gagal mengambil profil Guru: '
                    . ($hasilGuru['message'] ?? 'Terjadi kesalahan.')
            ]);
        }

        $guru = $hasilGuru['data'][0] ?? null;

        if (!is_array($guru) || empty($guru['idGuru'])) {
            return view('guru/jadwal', [
                'title' => 'Jadwal Mengajar - SiPantau',
                'username' => session()->get('username'),
                'daftarJadwal' => [],
                'daftarHari' => [],
                'daftarMapel' => [],
                'hariTerpilih' => '',
                'mapelTerpilih' => '',
                'apiError' => 'Data Guru tidak ditemukan.'
            ]);
        }

        // Mengambil jadwal dari API.
        $hasilJadwal = $apiService->get('jadwal', $token);

        if (($hasilJadwal['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasilJadwal['success'])) {
            return view('guru/jadwal', [
                'title' => 'Jadwal Mengajar - SiPantau',
                'username' => session()->get('username'),
                'daftarJadwal' => [],
                'daftarHari' => [],
                'daftarMapel' => [],
                'hariTerpilih' => '',
                'mapelTerpilih' => '',
                'apiError' => 'Gagal mengambil jadwal mengajar: '
                    . ($hasilJadwal['message'] ?? 'Terjadi kesalahan.')
            ]);
        }

        // Menormalkan data jadwal menjadi array daftar.
        $dataJadwal = $hasilJadwal['data'] ?? [];

        if (isset($dataJadwal['idJadwal'])) {
            $dataJadwal = [$dataJadwal];
        }

        if (!is_array($dataJadwal)) {
            $dataJadwal = [];
        }

        // Mengambil hanya jadwal milik Guru yang sedang login.
        $daftarJadwalGuru = [];

        foreach ($dataJadwal as $jadwal) {
            $idGuruJadwal = (int) (
                $jadwal['guru']['idGuru'] ?? 0
            );

            if ($idGuruJadwal === (int) $guru['idGuru']) {
                $daftarJadwalGuru[] = $jadwal;
            }
        }

        // Daftar hari untuk filter.
        $urutanHari = [
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu'
        ];

        // Mengambil hari yang tersedia pada jadwal Guru.
        $daftarHari = [];

        foreach ($daftarJadwalGuru as $jadwal) {
            $hari = $jadwal['hari'] ?? '';

            if (
                $hari !== '' &&
                in_array($hari, $urutanHari, true) &&
                !in_array($hari, $daftarHari, true)
            ) {
                $daftarHari[] = $hari;
            }
        }

        // Mengurutkan hari sesuai urutan Senin sampai Sabtu.
        usort($daftarHari, function ($a, $b) use ($urutanHari) {
            return array_search($a, $urutanHari, true)
                <=> array_search($b, $urutanHari, true);
        });

        // Mengambil daftar mata pelajaran yang diampu Guru.
        $daftarMapel = [];

        $hasilMapel = $apiService->get('gurumapel', $token);

        if (($hasilMapel['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (
            !empty($hasilMapel['success']) &&
            is_array($hasilMapel['data'])
        ) {
            foreach ($hasilMapel['data'] as $item) {
                $idGuruMapel = (int) (
                    $item['guru']['idGuru'] ?? 0
                );

                $idMapel = $item['mapel']['idMapel'] ?? null;
                $namaMapel = $item['mapel']['namaMapel'] ?? '';

                if (
                    $idGuruMapel === (int) $guru['idGuru'] &&
                    $idMapel !== null &&
                    $namaMapel !== ''
                ) {
                    $daftarMapel[(string) $idMapel] = $namaMapel;
                }
            }
        }

        // Mengurutkan nama mata pelajaran.
        asort($daftarMapel);

        // Mengambil pilihan filter dari URL.
        $hariTerpilih = $this->request->getGet('hari') ?? '';
        $mapelTerpilih = $this->request->getGet('mapel') ?? '';

        // Memastikan pilihan filter hari valid.
        if (
            $hariTerpilih !== '' &&
            !in_array($hariTerpilih, $daftarHari, true)
        ) {
            $hariTerpilih = '';
        }

        // Memastikan pilihan mata pelajaran valid.
        if (
            $mapelTerpilih !== '' &&
            !array_key_exists($mapelTerpilih, $daftarMapel)
        ) {
            $mapelTerpilih = '';
        }

        // Menerapkan kedua filter secara bersamaan.
        $daftarJadwal = [];

        foreach ($daftarJadwalGuru as $jadwal) {
            $hariJadwal = $jadwal['hari'] ?? '';
            $idMapelJadwal = (string) (
                $jadwal['mapel']['idMapel'] ?? ''
            );

            if (
                $hariTerpilih !== '' &&
                $hariJadwal !== $hariTerpilih
            ) {
                continue;
            }

            if (
                $mapelTerpilih !== '' &&
                $idMapelJadwal !== $mapelTerpilih
            ) {
                continue;
            }

            $daftarJadwal[] = $jadwal;
        }

        // Mengurutkan jadwal berdasarkan hari dan jam.
        usort($daftarJadwal, function ($a, $b) use ($urutanHari) {
            $urutanA = array_search(
                $a['hari'] ?? '',
                $urutanHari,
                true
            );

            $urutanB = array_search(
                $b['hari'] ?? '',
                $urutanHari,
                true
            );

            $urutanA = $urutanA === false ? 99 : $urutanA;
            $urutanB = $urutanB === false ? 99 : $urutanB;

            if ($urutanA !== $urutanB) {
                return $urutanA <=> $urutanB;
            }

            return strcmp(
                $a['jam'] ?? '',
                $b['jam'] ?? ''
            );
        });

        return view('guru/jadwal', [
            'title' => 'Jadwal Mengajar - SiPantau',
            'username' => session()->get('username'),
            'daftarJadwal' => $daftarJadwal,
            'daftarHari' => $daftarHari,
            'daftarMapel' => $daftarMapel,
            'hariTerpilih' => $hariTerpilih,
            'mapelTerpilih' => $mapelTerpilih,
            'apiError' => null
        ]);
    }

    // ===============================
    // DATA TUGAS GURU
    // ===============================

    public function tugas()
    {
        $akses = $this->periksaRole('Guru');
        if ($akses !== null) return $akses;

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasilTugas = $apiService->get('tugas', $token);

        if (($hasilTugas['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        $daftarTugas = $hasilTugas['success']
            ? ($hasilTugas['data'] ?? [])
            : [];

        if (isset($daftarTugas['idTugas'])) {
            $daftarTugas = [$daftarTugas];
        }

        $hasilJadwal = $this->ambilKombinasiMengajar($apiService, $token);

        if (($hasilJadwal['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        $daftarKelas = $hasilJadwal['daftarKelas'] ?? [];
        $daftarMapel = $hasilJadwal['daftarMapel'] ?? [];

        $statusTerpilih = $this->request->getGet('status') ?? '';
        $kelasTerpilih = (string) ($this->request->getGet('kelas') ?? '');
        $mapelTerpilih = (string) ($this->request->getGet('mapel') ?? '');

        if (!in_array($statusTerpilih, ['', 'belum_lewat', 'sudah_lewat'], true)) {
            $statusTerpilih = '';
        }

        if ($kelasTerpilih !== '' && !isset($daftarKelas[$kelasTerpilih])) {
            $kelasTerpilih = '';
        }

        if ($mapelTerpilih !== '' && !isset($daftarMapel[$mapelTerpilih])) {
            $mapelTerpilih = '';
        }

        $hariIni = date('Y-m-d');
        $hasilFilter = [];

        foreach ($daftarTugas as $tugas) {
            $idKelas = (string) ($tugas['kelas']['idKelas'] ?? '');
            $idMapel = (string) ($tugas['mapel']['idMapel'] ?? '');
            $deadline = $tugas['deadline'] ?? '';

            $sudahLewat = $deadline !== '' && $deadline < $hariIni;

            if ($kelasTerpilih !== '' && $idKelas !== $kelasTerpilih) {
                continue;
            }

            if ($mapelTerpilih !== '' && $idMapel !== $mapelTerpilih) {
                continue;
            }

            if ($statusTerpilih === 'belum_lewat' && $sudahLewat) {
                continue;
            }

            if ($statusTerpilih === 'sudah_lewat' && !$sudahLewat) {
                continue;
            }

            $hasilFilter[] = $tugas;
        }

        // Deadline terbaru ditampilkan terlebih dahulu.
        usort($hasilFilter, function ($a, $b) {
            $deadlineA = $a['deadline'] ?? '';
            $deadlineB = $b['deadline'] ?? '';

            $urutan = strcmp($deadlineB, $deadlineA);

            if ($urutan !== 0) {
                return $urutan;
            }

            return (int) ($b['idTugas'] ?? 0)
                <=> (int) ($a['idTugas'] ?? 0);
        });

        return view('guru/tugas', [
            'title' => 'Data Tugas - SiPantau',
            'username' => session()->get('username'),
            'daftarTugas' => $hasilFilter,
            'daftarKelas' => $daftarKelas,
            'daftarMapel' => $daftarMapel,
            'statusTerpilih' => $statusTerpilih,
            'kelasTerpilih' => $kelasTerpilih,
            'mapelTerpilih' => $mapelTerpilih,
            'apiError' => !$hasilTugas['success']
                ? $hasilTugas['message']
                : (($hasilJadwal['success'] ?? false)
                    ? null
                    : ($hasilJadwal['message'] ?? 'Gagal mengambil jadwal mengajar.'))
        ]);
    }

    // ===============================
    // TAMBAH TUGAS
    // ===============================

    public function tambahTugas()
    {
        $akses = $this->periksaRole('Guru');
        if ($akses !== null) return $akses;

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasil = $this->ambilKombinasiMengajar($apiService, $token);

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        return view('guru/tambah_tugas', [
            'title' => 'Tambah Tugas - SiPantau',
            'daftarKelas' => $hasil['daftarKelas'] ?? [],
            'daftarMapel' => $hasil['daftarMapel'] ?? [],
            'kombinasi' => $hasil['kombinasi'] ?? [],
            'apiError' => $hasil['success'] ? null : $hasil['message']
        ]);
    }

    public function simpanTugas()
    {
        $akses = $this->periksaRole('Guru');
        if ($akses !== null) return $akses;

        $aturan = [
            'judulTugas' => 'required|max_length[255]',
            'deskripsi' => 'required',
            'deadline' => 'required|valid_date[Y-m-d]',
            'idKelas' => 'required|integer',
            'idMapel' => 'required|integer'
        ];

        if (!$this->validate($aturan)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasilJadwal = $this->ambilKombinasiMengajar($apiService, $token);

        if (($hasilJadwal['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        $idKelas = (string) $this->request->getPost('idKelas');
        $idMapel = (string) $this->request->getPost('idMapel');

        if (!isset($hasilJadwal['kombinasi'][$idKelas][$idMapel])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Kombinasi kelas dan mata pelajaran tidak sesuai jadwal mengajar Anda.');
        }

        $payload = [
            'judulTugas' => trim($this->request->getPost('judulTugas')),
            'deskripsi' => trim($this->request->getPost('deskripsi')),
            'deadline' => $this->request->getPost('deadline'),
            'kelas' => ['idKelas' => (int) $idKelas],
            'mapel' => ['idMapel' => (int) $idMapel]
        ];

        $hasil = $apiService->post('tugas', $token, $payload);

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasil['success'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', $hasil['message'] ?? 'Gagal menambahkan tugas.');
        }

        return redirect()->to('/guru/tugas')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    // ===============================
    // DETAIL TUGAS
    // ===============================

    public function detailTugas($id)
    {
        $akses = $this->periksaRole('Guru');
        if ($akses !== null) return $akses;

        if (!ctype_digit((string) $id) || (int) $id <= 0) {
            return redirect()->to('/guru/tugas')
                ->with('error', 'ID tugas tidak valid.');
        }

        $apiService = new ApiService();
        $hasil = $apiService->get('tugas/' . (int) $id, session()->get('token'));

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasil['success'])) {
            return redirect()->to('/guru/tugas')
                ->with('error', $hasil['message'] ?? 'Tugas tidak ditemukan atau Anda tidak memiliki akses.');
        }

        return view('guru/detail_tugas', [
            'title' => 'Detail Tugas - SiPantau',
            'tugas' => $hasil['data']
        ]);
    }

    // ===============================
    // EDIT TUGAS
    // ===============================

    public function editTugas($id)
    {
        $akses = $this->periksaRole('Guru');
        if ($akses !== null) return $akses;

        if (!ctype_digit((string) $id) || (int) $id <= 0) {
            return redirect()->to('/guru/tugas')
                ->with('error', 'ID tugas tidak valid.');
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasilTugas = $apiService->get('tugas/' . (int) $id, $token);

        if (($hasilTugas['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasilTugas['success'])) {
            return redirect()->to('/guru/tugas')
                ->with('error', $hasilTugas['message'] ?? 'Tugas tidak ditemukan atau Anda tidak memiliki akses.');
        }

        $hasilJadwal = $this->ambilKombinasiMengajar($apiService, $token);

        if (($hasilJadwal['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        return view('guru/edit_tugas', [
            'title' => 'Edit Tugas - SiPantau',
            'tugas' => $hasilTugas['data'],
            'daftarKelas' => $hasilJadwal['daftarKelas'] ?? [],
            'daftarMapel' => $hasilJadwal['daftarMapel'] ?? [],
            'kombinasi' => $hasilJadwal['kombinasi'] ?? [],
            'apiError' => $hasilJadwal['success'] ? null : $hasilJadwal['message']
        ]);
    }

    public function updateTugas($id)
    {
        $akses = $this->periksaRole('Guru');
        if ($akses !== null) return $akses;

        if (!ctype_digit((string) $id) || (int) $id <= 0) {
            return redirect()->to('/guru/tugas')
                ->with('error', 'ID tugas tidak valid.');
        }

        $aturan = [
            'judulTugas' => 'required|max_length[255]',
            'deskripsi' => 'required',
            'deadline' => 'required|valid_date[Y-m-d]',
            'idKelas' => 'required|integer',
            'idMapel' => 'required|integer'
        ];

        if (!$this->validate($aturan)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasilJadwal = $this->ambilKombinasiMengajar($apiService, $token);

        if (($hasilJadwal['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        $idKelas = (string) $this->request->getPost('idKelas');
        $idMapel = (string) $this->request->getPost('idMapel');

        if (!isset($hasilJadwal['kombinasi'][$idKelas][$idMapel])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Kombinasi kelas dan mata pelajaran tidak sesuai jadwal mengajar Anda.');
        }

        $payload = [
            'judulTugas' => trim($this->request->getPost('judulTugas')),
            'deskripsi' => trim($this->request->getPost('deskripsi')),
            'deadline' => $this->request->getPost('deadline'),
            'kelas' => ['idKelas' => (int) $idKelas],
            'mapel' => ['idMapel' => (int) $idMapel]
        ];

        $hasil = $apiService->put('tugas/' . (int) $id, $token, $payload);

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasil['success'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', $hasil['message'] ?? 'Gagal mengubah tugas.');
        }

        return redirect()->to('/guru/tugas')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    // ===============================
    // HAPUS TUGAS
    // ===============================

    public function hapusTugas($id)
    {
        $akses = $this->periksaRole('Guru');
        if ($akses !== null) return $akses;

        if (!ctype_digit((string) $id) || (int) $id <= 0) {
            return redirect()->to('/guru/tugas')
                ->with('error', 'ID tugas tidak valid.');
        }

        $apiService = new ApiService();
        $hasil = $apiService->delete(
            'tugas/' . (int) $id,
            session()->get('token')
        );

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasil['success'])) {
            return redirect()->to('/guru/tugas')
                ->with('error', $hasil['message'] ?? 'Gagal menghapus tugas.');
        }

        return redirect()->to('/guru/tugas')
            ->with('success', 'Tugas berhasil dihapus.');
    }

    // ===============================
    // DATA NILAI GURU
    // ===============================

public function nilai()
{
    $akses = $this->periksaRole('Guru');
    if ($akses !== null) return $akses;

    $apiService = new ApiService();
    $token = session()->get('token');

    // 1. Mengambil data tugas dan siswa milik Guru.
    $hasilData = $this->ambilDataFormNilai($apiService, $token);

    if (($hasilData['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    if (empty($hasilData['success'])) {
        return view('guru/nilai', [
            'title' => 'Data Nilai - SiPantau',
            'daftarNilai' => [],
            'daftarTugas' => [],
            'daftarTugasFilter' => [],
            'daftarSiswa' => [],
            'daftarKelas' => [],
            'daftarMapel' => [],
            'nilaiPerSiswa' => [],
            'tugasTerpilih' => null,
            'kelasTerpilih' => '',
            'mapelTerpilih' => '',
            'tugasTerpilihId' => '',
            'kataKunci' => '',
            'jumlahSiswa' => 0,
            'jumlahSudahDinilai' => 0,
            'jumlahBelumDinilai' => 0,
            'apiError' => $hasilData['message'] ?? 'Gagal mengambil data.'
        ]);
    }

    $daftarTugas = $hasilData['daftarTugas'] ?? [];
    $seluruhSiswa = $hasilData['daftarSiswa'] ?? [];

    // 2. Mengambil data nilai.
    $hasilNilai = $apiService->get('nilai', $token);

    if (($hasilNilai['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    $daftarNilai = [];

    if (!empty($hasilNilai['success'])) {
        $daftarNilai = $hasilNilai['data'] ?? [];

        if (isset($daftarNilai['idNilai'])) {
            $daftarNilai = [$daftarNilai];
        }

        if (!is_array($daftarNilai)) {
            $daftarNilai = [];
        }
    }

    // 3. Menyusun daftar kelas dan mata pelajaran berdasarkan tugas Guru.
    $daftarKelas = [];
    $daftarMapel = [];

    foreach ($daftarTugas as $tugas) {
        $idKelas = (string) ($tugas['kelas']['idKelas'] ?? '');
        $namaKelas = $tugas['kelas']['namaKelas'] ?? '';
        $idMapel = (string) ($tugas['mapel']['idMapel'] ?? '');
        $namaMapel = $tugas['mapel']['namaMapel'] ?? '';

        if ($idKelas !== '' && $namaKelas !== '') {
            $daftarKelas[$idKelas] = $namaKelas;
        }

        if ($idMapel !== '' && $namaMapel !== '') {
            $daftarMapel[$idMapel] = $namaMapel;
        }
    }

    asort($daftarKelas, SORT_NATURAL | SORT_FLAG_CASE);
    asort($daftarMapel, SORT_NATURAL | SORT_FLAG_CASE);

    // 4. Membaca filter dari URL.
    $kelasTerpilih = (string) ($this->request->getGet('kelas') ?? '');
    $mapelTerpilih = (string) ($this->request->getGet('mapel') ?? '');
    $tugasTerpilihId = (string) ($this->request->getGet('tugas') ?? '');
    $kataKunci = trim((string) ($this->request->getGet('siswa') ?? ''));

    // Memastikan kelas dan mata pelajaran yang dipilih valid.
    if ($kelasTerpilih !== '' && !isset($daftarKelas[$kelasTerpilih])) {
        $kelasTerpilih = '';
    }

    if ($mapelTerpilih !== '' && !isset($daftarMapel[$mapelTerpilih])) {
        $mapelTerpilih = '';
    }

    // 5. Memvalidasi tugas berdasarkan kelas dan mata pelajaran.
    $tugasTerpilih = null;

    if ($tugasTerpilihId !== '') {
        foreach ($daftarTugas as $tugas) {
            if ((string) ($tugas['idTugas'] ?? '') !== $tugasTerpilihId) {
                continue;
            }

            $idKelasTugas = (string) ($tugas['kelas']['idKelas'] ?? '');
            $idMapelTugas = (string) ($tugas['mapel']['idMapel'] ?? '');

            $kelasSesuai = ($kelasTerpilih === '' || $kelasTerpilih === $idKelasTugas);
            $mapelSesuai = ($mapelTerpilih === '' || $mapelTerpilih === $idMapelTugas);

            if (!$kelasSesuai || !$mapelSesuai) {
                $tugasTerpilihId = '';
                break;
            }

            $tugasTerpilih = $tugas;
            $kelasTerpilih = $idKelasTugas;
            $mapelTerpilih = $idMapelTugas;
            break;
        }
    }

    // Jika tugas tidak ditemukan, kosongkan ID tugas.
    if ($tugasTerpilih === null) {
        $tugasTerpilihId = '';
    }

    // 6. Menyaring daftar tugas berdasarkan kelas dan mata pelajaran.
    $daftarTugasFilter = [];

    foreach ($daftarTugas as $tugas) {
        $idKelasTugas = (string) ($tugas['kelas']['idKelas'] ?? '');
        $idMapelTugas = (string) ($tugas['mapel']['idMapel'] ?? '');

        if ($kelasTerpilih !== '' && $idKelasTugas !== $kelasTerpilih) {
            continue;
        }

        if ($mapelTerpilih !== '' && $idMapelTugas !== $mapelTerpilih) {
            continue;
        }

        $daftarTugasFilter[] = $tugas;
    }

    // 7. Mengambil nilai siswa berdasarkan tugas yang dipilih.
    $nilaiPerSiswa = [];

    if ($tugasTerpilih !== null) {
        foreach ($daftarNilai as $item) {
            $idTugasNilai = (string) ($item['tugas']['idTugas'] ?? '');

            if ($idTugasNilai !== $tugasTerpilihId) {
                continue;
            }

            $nis = (string) ($item['siswa']['nis'] ?? '');

            if ($nis !== '') {
                $nilaiPerSiswa[$nis] = $item;
            }
        }
    }

    // 8. Menampilkan siswa berdasarkan kelas yang dipilih.
    $daftarSiswa = [];

    if ($kelasTerpilih !== '') {
        foreach ($seluruhSiswa as $siswa) {
            $idKelasSiswa = (string) ($siswa['kelas']['idKelas'] ?? '');

            if ($idKelasSiswa !== $kelasTerpilih) {
                continue;
            }

            if ($kataKunci !== '') {
                $nis = (string) ($siswa['nis'] ?? '');
                $nama = (string) ($siswa['namaSiswa'] ?? '');

                if (
                    stripos($nis, $kataKunci) === false &&
                    stripos($nama, $kataKunci) === false
                ) {
                    continue;
                }
            }

            $daftarSiswa[] = $siswa;
        }
    }

    usort($daftarSiswa, function ($a, $b) {
        return strnatcasecmp(
            $a['namaSiswa'] ?? '',
            $b['namaSiswa'] ?? ''
        );
    });

    // 9. Menghitung ringkasan nilai.
    $jumlahSiswa = count($daftarSiswa);
    $jumlahSudahDinilai = 0;

    if ($tugasTerpilih !== null) {
        foreach ($daftarSiswa as $siswa) {
            $nis = (string) ($siswa['nis'] ?? '');

            if (isset($nilaiPerSiswa[$nis])) {
                $jumlahSudahDinilai++;
            }
        }
    }

    $jumlahBelumDinilai = $jumlahSiswa - $jumlahSudahDinilai;

    // 10. Mengirim data ke halaman.
    return view('guru/nilai', [
        'title' => 'Data Nilai - SiPantau',
        'daftarNilai' => $daftarNilai,
        'daftarTugas' => $daftarTugas,
        'daftarTugasFilter' => $daftarTugasFilter,
        'daftarSiswa' => $daftarSiswa,
        'daftarKelas' => $daftarKelas,
        'daftarMapel' => $daftarMapel,
        'nilaiPerSiswa' => $nilaiPerSiswa,
        'tugasTerpilih' => $tugasTerpilih,
        'kelasTerpilih' => $kelasTerpilih,
        'mapelTerpilih' => $mapelTerpilih,
        'tugasTerpilihId' => $tugasTerpilihId,
        'kataKunci' => $kataKunci,
        'jumlahSiswa' => $jumlahSiswa,
        'jumlahSudahDinilai' => $jumlahSudahDinilai,
        'jumlahBelumDinilai' => $jumlahBelumDinilai,
        'apiError' => empty($hasilNilai['success'])
            ? ($hasilNilai['message'] ?? 'Gagal mengambil data nilai.')
            : null
    ]);
}

// TAMBAH NILAI
    // ===============================

public function tambahNilai()
{
    $akses = $this->periksaRole('Guru');
    if ($akses !== null) return $akses;

    $apiService = new ApiService();
    $token = session()->get('token');

    // Mengambil tugas dan siswa yang boleh diakses Guru.
    $hasilData = $this->ambilDataFormNilai($apiService, $token);

    if (($hasilData['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    if (empty($hasilData['success'])) {
        return view('guru/tambah_nilai', [
            'title' => 'Tambah Nilai - SiPantau',
            'mode' => 'tunggal',
            'daftarTugas' => [],
            'daftarSiswa' => [],
            'daftarKelas' => [],
            'nilaiPerSiswa' => [],
            'kelasTerpilih' => '',
            'tugasTerpilihId' => '',
            'tugasTerpilih' => null,
            'siswaTerpilih' => null,
            'apiError' => $hasilData['message'] ?? 'Gagal mengambil data tugas dan siswa.'
        ]);
    }

    // Mengambil seluruh data nilai untuk pemeriksaan duplikat.
    $hasilNilai = $apiService->get('nilai', $token);

    if (($hasilNilai['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    if (empty($hasilNilai['success'])) {
        return view('guru/tambah_nilai', [
            'title' => 'Tambah Nilai - SiPantau',
            'mode' => 'tunggal',
            'daftarTugas' => $hasilData['daftarTugas'] ?? [],
            'daftarSiswa' => $hasilData['daftarSiswa'] ?? [],
            'daftarKelas' => $hasilData['daftarKelas'] ?? [],
            'nilaiPerSiswa' => [],
            'kelasTerpilih' => '',
            'tugasTerpilihId' => '',
            'tugasTerpilih' => null,
            'siswaTerpilih' => null,
            'apiError' => $hasilNilai['message'] ?? 'Gagal mengambil data nilai.'
        ]);
    }

    $daftarTugas = $hasilData['daftarTugas'] ?? [];
    $seluruhSiswa = $hasilData['daftarSiswa'] ?? [];
    $daftarKelas = $hasilData['daftarKelas'] ?? [];

    $daftarNilai = $hasilNilai['data'] ?? [];

    if (isset($daftarNilai['idNilai'])) {
        $daftarNilai = [$daftarNilai];
    }

    if (!is_array($daftarNilai)) {
        $daftarNilai = [];
    }

    // Membuat daftar nilai berdasarkan tugas dan NIS.
    $nilaiPerSiswa = [];

    foreach ($daftarNilai as $item) {
        $idTugasNilai = (int) ($item['tugas']['idTugas'] ?? 0);
        $nisNilai = (string) ($item['siswa']['nis'] ?? '');

        if ($idTugasNilai > 0 && $nisNilai !== '') {
            $nilaiPerSiswa[$idTugasNilai][$nisNilai] = $item;
        }
    }

    // Membaca parameter mode dan pilihan dari halaman sebelumnya.
    $mode = $this->request->getGet('mode') === 'massal'
        ? 'massal'
        : 'tunggal';

    $kelasTerpilih = (string) (
        $this->request->getGet('kelas') ?? ''
    );

    $tugasTerpilihId = (string) (
        $this->request->getGet('tugas') ?? ''
    );

    $nisTerpilih = (string) (
        $this->request->getGet('nis') ?? ''
    );

    $tugasTerpilih = null;

    // Memastikan tugas memang milik Guru.
    foreach ($daftarTugas as $tugas) {
        if ((string) ($tugas['idTugas'] ?? '') === $tugasTerpilihId) {
            $tugasTerpilih = $tugas;
            break;
        }
    }

    if ($tugasTerpilih === null) {
        $tugasTerpilihId = '';
        $nisTerpilih = '';
    } else {
        $idKelasTugas = (string) (
            $tugasTerpilih['kelas']['idKelas'] ?? ''
        );

        // Kelas harus sesuai dengan kelas tugas.
        if ($kelasTerpilih !== '' && $kelasTerpilih !== $idKelasTugas) {
            $tugasTerpilih = null;
            $tugasTerpilihId = '';
            $nisTerpilih = '';
        } else {
            $kelasTerpilih = $idKelasTugas;
        }
    }

    // Menyaring siswa sesuai kelas yang dipilih.
    $daftarSiswa = [];

    if ($kelasTerpilih !== '') {
        foreach ($seluruhSiswa as $siswa) {
            if (
                (string) ($siswa['kelas']['idKelas'] ?? '') ===
                $kelasTerpilih
            ) {
                $daftarSiswa[] = $siswa;
            }
        }
    }

    // Mode tunggal hanya menampilkan siswa yang dipilih.
    $siswaTerpilih = null;

    if ($mode === 'tunggal' && $nisTerpilih !== '') {
        foreach ($daftarSiswa as $siswa) {
            if ((string) ($siswa['nis'] ?? '') === $nisTerpilih) {
                $siswaTerpilih = $siswa;
                break;
            }
        }

        if ($siswaTerpilih === null) {
            $nisTerpilih = '';
        } elseif (
            $tugasTerpilih !== null &&
            isset($nilaiPerSiswa[(int) $tugasTerpilihId][$nisTerpilih])
        ) {
            // Jangan izinkan membuka form tambah untuk nilai yang sudah ada.
            return redirect()->to(
                site_url('guru/nilai') . '?' . http_build_query([
                    'kelas' => $kelasTerpilih,
                    'tugas' => $tugasTerpilihId
                ])
            )->with('error', 'Siswa tersebut sudah memiliki nilai untuk tugas ini.');
        }
    }

    return view('guru/tambah_nilai', [
        'title' => 'Tambah Nilai - SiPantau',
        'mode' => $mode,
        'daftarTugas' => $daftarTugas,
        'daftarSiswa' => $daftarSiswa,
        'daftarKelas' => $daftarKelas,
        'nilaiPerSiswa' => $nilaiPerSiswa,
        'kelasTerpilih' => $kelasTerpilih,
        'tugasTerpilihId' => $tugasTerpilihId,
        'tugasTerpilih' => $tugasTerpilih,
        'nisTerpilih' => $nisTerpilih,
        'siswaTerpilih' => $siswaTerpilih,
        'apiError' => null
    ]);
}

public function simpanNilai()
{
    $akses = $this->periksaRole('Guru');
    if ($akses !== null) return $akses;

    $apiService = new ApiService();
    $token = session()->get('token');

    $mode = $this->request->getPost('mode') === 'massal'
        ? 'massal'
        : 'tunggal';

    $idTugas = (int) $this->request->getPost('idTugas');

    if ($idTugas <= 0) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Tugas harus dipilih.');
    }

    // Mengambil tugas dan siswa yang boleh diakses Guru.
    $hasilData = $this->ambilDataFormNilai($apiService, $token);

    if (($hasilData['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    if (empty($hasilData['success'])) {
        return redirect()->back()
            ->withInput()
            ->with('error', $hasilData['message'] ?? 'Gagal memvalidasi data tugas dan siswa.');
    }

    // Memastikan tugas merupakan tugas milik Guru.
    $tugasTerpilih = null;

    foreach ($hasilData['daftarTugas'] ?? [] as $tugas) {
        if ((int) ($tugas['idTugas'] ?? 0) === $idTugas) {
            $tugasTerpilih = $tugas;
            break;
        }
    }

    if ($tugasTerpilih === null) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Tugas tidak ditemukan atau bukan milik Anda.');
    }

    $idKelasTugas = (int) ($tugasTerpilih['kelas']['idKelas'] ?? 0);

    // Mengambil data nilai yang sudah tersimpan.
    $hasilNilai = $apiService->get('nilai', $token);

    if (($hasilNilai['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    if (empty($hasilNilai['success'])) {
        return redirect()->back()
            ->withInput()
            ->with('error', $hasilNilai['message'] ?? 'Gagal memeriksa nilai yang sudah tersimpan.');
    }

    $daftarNilai = $hasilNilai['data'] ?? [];

    if (isset($daftarNilai['idNilai'])) {
        $daftarNilai = [$daftarNilai];
    }

    if (!is_array($daftarNilai)) {
        $daftarNilai = [];
    }

    // Mencatat siswa yang sudah mempunyai nilai untuk tugas ini.
    $nisSudahDinilai = [];

    foreach ($daftarNilai as $item) {
        if ((int) ($item['tugas']['idTugas'] ?? 0) === $idTugas) {
            $nisNilai = (string) ($item['siswa']['nis'] ?? '');

            if ($nisNilai !== '') {
                $nisSudahDinilai[$nisNilai] = true;
            }
        }
    }

    // Membuat daftar siswa yang sah untuk kelas tugas.
    $siswaValid = [];

    foreach ($hasilData['daftarSiswa'] ?? [] as $siswa) {
        if (
            (int) ($siswa['kelas']['idKelas'] ?? 0) ===
            $idKelasTugas
        ) {
            $nis = (string) ($siswa['nis'] ?? '');

            if ($nis !== '') {
                $siswaValid[$nis] = $siswa;
            }
        }
    }

    // Menyiapkan data nilai berdasarkan mode.
    $dataUntukDisimpan = [];

    if ($mode === 'tunggal') {
        $nis = trim((string) $this->request->getPost('nis'));
        $nilai = $this->request->getPost('nilai');

        if (!isset($siswaValid[$nis])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Siswa tidak ditemukan atau tidak sesuai dengan kelas tugas.');
        }

        if (isset($nisSudahDinilai[$nis])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Siswa tersebut sudah memiliki nilai untuk tugas ini.');
        }

        if (
            $nilai === null ||
            $nilai === '' ||
            filter_var($nilai, FILTER_VALIDATE_INT) === false ||
            (int) $nilai < 0 ||
            (int) $nilai > 100
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nilai harus berupa angka bulat antara 0 sampai 100.');
        }

        $dataUntukDisimpan[$nis] = (int) $nilai;

    } else {
        $nilaiMassal = $this->request->getPost('nilai');

        if (!is_array($nilaiMassal) || empty($nilaiMassal)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data nilai siswa belum diisi.');
        }

        foreach ($nilaiMassal as $nis => $nilai) {
            $nis = trim((string) $nis);

            // Input kosong dilewati.
            if ($nilai === null || $nilai === '') {
                continue;
            }

            if (!isset($siswaValid[$nis])) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Terdapat siswa yang tidak sesuai dengan kelas tugas.');
            }

            if (isset($nisSudahDinilai[$nis])) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Salah satu siswa sudah memiliki nilai untuk tugas ini. Muat ulang halaman sebelum menyimpan.');
            }

            if (
                filter_var($nilai, FILTER_VALIDATE_INT) === false ||
                (int) $nilai < 0 ||
                (int) $nilai > 100
            ) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Semua nilai harus berupa angka bulat antara 0 sampai 100.');
            }

            $dataUntukDisimpan[$nis] = (int) $nilai;
        }

        if (empty($dataUntukDisimpan)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Masukkan setidaknya satu nilai siswa.');
        }
    }

    // Mengirim nilai satu per satu ke API.
    $jumlahBerhasil = 0;

    foreach ($dataUntukDisimpan as $nis => $nilai) {
        $payload = [
            'siswa' => ['nis' => $nis],
            'tugas' => ['idTugas' => $idTugas],
            'nilai' => $nilai
        ];

        $hasil = $apiService->post('nilai', $token, $payload);

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasil['success'])) {
            $pesanGagal = $hasil['message'] ?? 'Terjadi kesalahan saat menyimpan nilai.';

            if ($jumlahBerhasil > 0) {
                return redirect()->to(
                    site_url('guru/nilai') . '?' . http_build_query([
                        'kelas' => $idKelasTugas,
                        'tugas' => $idTugas
                    ])
                )->with(
                    'error',
                    $jumlahBerhasil . ' nilai berhasil disimpan, tetapi penyimpanan berikutnya gagal: ' . $pesanGagal
                );
            }

            return redirect()->back()
                ->withInput()
                ->with('error', $pesanGagal);
        }

        $jumlahBerhasil++;
    }

    $pesanSukses = $mode === 'massal'
        ? $jumlahBerhasil . ' nilai siswa berhasil ditambahkan.'
        : 'Nilai siswa berhasil ditambahkan.';

    return redirect()->to(
        site_url('guru/nilai') . '?' . http_build_query([
            'kelas' => $idKelasTugas,
            'tugas' => $idTugas
        ])
    )->with('success', $pesanSukses);
}

    // ===============================
    // DETAIL NILAI
    // ===============================

    public function detailNilai($id)
    {
        $akses = $this->periksaRole('Guru');
        if ($akses !== null) return $akses;

        if (!ctype_digit((string) $id) || (int) $id <= 0) {
            return redirect()->to('/guru/nilai')
                ->with('error', 'ID nilai tidak valid.');
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasil = $apiService->get('nilai/' . (int) $id, $token);

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasil['success'])) {
            return redirect()->to('/guru/nilai')
                ->with('error', $hasil['message'] ?? 'Nilai tidak ditemukan.');
        }

        $nilai = $hasil['data'];

        // Memastikan nilai berasal dari tugas milik Guru.
        $hasilData = $this->ambilDataFormNilai($apiService, $token);

        $idTugasNilai = (int) ($nilai['tugas']['idTugas'] ?? 0);
        $aksesTugas = false;

        foreach ($hasilData['daftarTugas'] ?? [] as $tugas) {
            if ((int) ($tugas['idTugas'] ?? 0) === $idTugasNilai) {
                $aksesTugas = true;
                break;
            }
        }

        if (!$aksesTugas) {
            return redirect()->to('/guru/nilai')
                ->with('error', 'Anda tidak memiliki akses ke nilai tersebut.');
        }

        return view('guru/detail_nilai', [
            'title' => 'Detail Nilai - SiPantau',
            'nilai' => $nilai
        ]);
    }

    // ===============================
    // EDIT NILAI
    // ===============================

    public function editNilai($id)
    {
        $akses = $this->periksaRole('Guru');
        if ($akses !== null) return $akses;

        if (!ctype_digit((string) $id) || (int) $id <= 0) {
            return redirect()->to('/guru/nilai')
                ->with('error', 'ID nilai tidak valid.');
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasil = $apiService->get('nilai/' . (int) $id, $token);

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasil['success'])) {
            return redirect()->to('/guru/nilai')
                ->with('error', $hasil['message'] ?? 'Nilai tidak ditemukan.');
        }

        $hasilData = $this->ambilDataFormNilai($apiService, $token);
        $nilai = $hasil['data'];

        $idTugasNilai = (int) ($nilai['tugas']['idTugas'] ?? 0);
        $tugasValid = false;

        foreach ($hasilData['daftarTugas'] ?? [] as $tugas) {
            if ((int) ($tugas['idTugas'] ?? 0) === $idTugasNilai) {
                $tugasValid = true;
                break;
            }
        }

        if (!$tugasValid) {
            return redirect()->to('/guru/nilai')
                ->with('error', 'Anda tidak memiliki akses untuk mengubah nilai tersebut.');
        }

        return view('guru/edit_nilai', [
            'title' => 'Edit Nilai - SiPantau',
            'nilai' => $nilai,
            'daftarTugas' => $hasilData['daftarTugas'] ?? [],
            'daftarSiswa' => $hasilData['daftarSiswa'] ?? [],
            'apiError' => $hasilData['success']
                ? null
                : ($hasilData['message'] ?? 'Gagal mengambil data.')
        ]);
    }

    public function updateNilai($id)
    {
        $akses = $this->periksaRole('Guru');
        if ($akses !== null) return $akses;

        if (!ctype_digit((string) $id) || (int) $id <= 0) {
            return redirect()->to('/guru/nilai')
                ->with('error', 'ID nilai tidak valid.');
        }

        $aturan = [
            'idTugas' => 'required|integer',
            'nis' => 'required',
            'nilai' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]'
        ];

        if (!$this->validate($aturan)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        $hasilData = $this->ambilDataFormNilai($apiService, $token);
        $idTugas = (int) $this->request->getPost('idTugas');
        $nis = trim($this->request->getPost('nis'));

        $tugasTerpilih = null;

        foreach ($hasilData['daftarTugas'] ?? [] as $tugas) {
            if ((int) ($tugas['idTugas'] ?? 0) === $idTugas) {
                $tugasTerpilih = $tugas;
                break;
            }
        }

        if ($tugasTerpilih === null) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Tugas tidak ditemukan atau bukan milik Anda.');
        }

        $idKelasTugas = (int) ($tugasTerpilih['kelas']['idKelas'] ?? 0);
        $siswaValid = false;

        foreach ($hasilData['daftarSiswa'] ?? [] as $siswa) {
            if (
                (string) ($siswa['nis'] ?? '') === $nis &&
                (int) ($siswa['kelas']['idKelas'] ?? 0) === $idKelasTugas
            ) {
                $siswaValid = true;
                break;
            }
        }

        if (!$siswaValid) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Siswa tidak sesuai dengan kelas tugas.');
        }

        $payload = [
            'siswa' => ['nis' => $nis],
            'tugas' => ['idTugas' => $idTugas],
            'nilai' => (int) $this->request->getPost('nilai')
        ];

        $hasil = $apiService->put(
            'nilai/' . (int) $id,
            $token,
            $payload
        );

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasil['success'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', $hasil['message'] ?? 'Gagal mengubah nilai.');
        }

        return redirect()->to('/guru/nilai')
            ->with('success', 'Nilai berhasil diperbarui.');
    }

    // ===============================
    // HAPUS NILAI
    // ===============================

    public function hapusNilai($id)
    {
        $akses = $this->periksaRole('Guru');
        if ($akses !== null) return $akses;

        if (!ctype_digit((string) $id) || (int) $id <= 0) {
            return redirect()->to('/guru/nilai')
                ->with('error', 'ID nilai tidak valid.');
        }

        $apiService = new ApiService();
        $token = session()->get('token');

        // Periksa kepemilikan nilai sebelum menghapus.
        $hasil = $apiService->get('nilai/' . (int) $id, $token);

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasil['success'])) {
            return redirect()->to('/guru/nilai')
                ->with('error', 'Nilai tidak ditemukan atau Anda tidak memiliki akses.');
        }

        $hasilData = $this->ambilDataFormNilai($apiService, $token);
        $idTugasNilai = (int) ($hasil['data']['tugas']['idTugas'] ?? 0);
        $tugasValid = false;

        foreach ($hasilData['daftarTugas'] ?? [] as $tugas) {
            if ((int) ($tugas['idTugas'] ?? 0) === $idTugasNilai) {
                $tugasValid = true;
                break;
            }
        }

        if (!$tugasValid) {
            return redirect()->to('/guru/nilai')
                ->with('error', 'Anda tidak memiliki akses untuk menghapus nilai tersebut.');
        }

        $hasilHapus = $apiService->delete('nilai/' . (int) $id, $token);

        if (($hasilHapus['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasilHapus['success'])) {
            return redirect()->to('/guru/nilai')
                ->with('error', $hasilHapus['message'] ?? 'Gagal menghapus nilai.');
        }

        return redirect()->to('/guru/nilai')
            ->with('success', 'Nilai berhasil dihapus.');
    }

    // ===============================
    // HELPER DATA FORM NILAI
    // ===============================

private function ambilDataFormNilai($apiService, $token)
{
    // Nilai awal agar selalu tersedia, termasuk jika API gagal.
    $daftarTugas = [];
    $daftarSiswa = [];
    $daftarKelas = [];
    $kelasTugas = [];

    // ==========================================
    // 1. MENGAMBIL DATA TUGAS MILIK GURU
    // ==========================================
    $hasilTugas = $apiService->get('tugas', $token);

    if (empty($hasilTugas['success'])) {
        return [
            'success' => false,
            'status' => $hasilTugas['status'] ?? 0,
            'message' => $hasilTugas['message'] ?? 'Gagal mengambil data tugas.',
            'daftarTugas' => [],
            'daftarSiswa' => [],
            'daftarKelas' => []
        ];
    }

    $daftarTugas = $hasilTugas['data'] ?? [];

    // Jika API hanya mengembalikan satu objek tugas.
    if (isset($daftarTugas['idTugas'])) {
        $daftarTugas = [$daftarTugas];
    }

    if (!is_array($daftarTugas)) {
        $daftarTugas = [];
    }

    // ==========================================
    // 2. MENGAMBIL KELAS DARI DATA TUGAS
    // ==========================================
    foreach ($daftarTugas as $tugas) {
        $idKelas = (string) ($tugas['kelas']['idKelas'] ?? '');
        $namaKelas = $tugas['kelas']['namaKelas'] ?? '';

        if ($idKelas !== '' && $namaKelas !== '') {
            $kelasTugas[$idKelas] = true;
            $daftarKelas[$idKelas] = $namaKelas;
        }
    }

    // Mengurutkan nama kelas secara natural.
    asort($daftarKelas, SORT_NATURAL | SORT_FLAG_CASE);

    // ==========================================
    // 3. MENGAMBIL DATA SISWA
    // ==========================================
    $hasilSiswa = $apiService->get('siswa', $token);

    if (empty($hasilSiswa['success'])) {
        return [
            'success' => false,
            'status' => $hasilSiswa['status'] ?? 0,
            'message' => $hasilSiswa['message'] ?? 'Gagal mengambil data siswa.',
            'daftarTugas' => $daftarTugas,
            'daftarSiswa' => [],
            'daftarKelas' => $daftarKelas
        ];
    }

    $dataSiswa = $hasilSiswa['data'] ?? [];

    // Jika API hanya mengembalikan satu objek siswa.
    if (isset($dataSiswa['nis'])) {
        $dataSiswa = [$dataSiswa];
    }

    if (!is_array($dataSiswa)) {
        $dataSiswa = [];
    }

    // ==========================================
    // 4. FILTER SISWA BERDASARKAN KELAS TUGAS
    // ==========================================
    foreach ($dataSiswa as $siswa) {
        $idKelasSiswa = (string) ($siswa['kelas']['idKelas'] ?? '');

        if (isset($kelasTugas[$idKelasSiswa])) {
            $daftarSiswa[] = $siswa;
        }
    }

    // Mengurutkan siswa berdasarkan nama.
    usort($daftarSiswa, function ($a, $b) {
        return strnatcasecmp(
            $a['namaSiswa'] ?? '',
            $b['namaSiswa'] ?? ''
        );
    });

    // ==========================================
    // 5. MENGEMBALIKAN SELURUH DATA
    // ==========================================
    return [
        'success' => true,
        'status' => 200,
        'message' => null,
        'daftarTugas' => $daftarTugas,
        'daftarSiswa' => $daftarSiswa,
        'daftarKelas' => $daftarKelas
    ];
}

    // ===============================
    // HELPER JADWAL MENGAJAR
    // ===============================

    private function ambilKombinasiMengajar($apiService, $token)
    {
        $hasilGuru = $apiService->get('guru', $token);

        if (empty($hasilGuru['success'])) {
            return [
                'success' => false,
                'status' => $hasilGuru['status'] ?? 0,
                'message' => $hasilGuru['message'] ?? 'Gagal mengambil profil Guru.',
                'daftarKelas' => [],
                'daftarMapel' => [],
                'kombinasi' => []
            ];
        }

        $guru = $hasilGuru['data'][0] ?? null;

        if (!is_array($guru) || empty($guru['idGuru'])) {
            return [
                'success' => false,
                'status' => 0,
                'message' => 'Data Guru tidak ditemukan.',
                'daftarKelas' => [],
                'daftarMapel' => [],
                'kombinasi' => []
            ];
        }

        $hasilJadwal = $apiService->get('jadwal', $token);

        if (empty($hasilJadwal['success'])) {
            return [
                'success' => false,
                'status' => $hasilJadwal['status'] ?? 0,
                'message' => $hasilJadwal['message'] ?? 'Gagal mengambil jadwal mengajar.',
                'daftarKelas' => [],
                'daftarMapel' => [],
                'kombinasi' => []
            ];
        }

        $dataJadwal = $hasilJadwal['data'] ?? [];

        if (isset($dataJadwal['idJadwal'])) {
            $dataJadwal = [$dataJadwal];
        }

        $daftarKelas = [];
        $daftarMapel = [];
        $kombinasi = [];

        foreach ($dataJadwal as $jadwal) {
            if ((int) ($jadwal['guru']['idGuru'] ?? 0) !== (int) $guru['idGuru']) {
                continue;
            }

            $idKelas = (string) ($jadwal['kelas']['idKelas'] ?? '');
            $namaKelas = $jadwal['kelas']['namaKelas'] ?? '';
            $idMapel = (string) ($jadwal['mapel']['idMapel'] ?? '');
            $namaMapel = $jadwal['mapel']['namaMapel'] ?? '';

            if ($idKelas === '' || $namaKelas === '' || $idMapel === '' || $namaMapel === '') {
                continue;
            }

            $daftarKelas[$idKelas] = $namaKelas;
            $daftarMapel[$idMapel] = $namaMapel;

            $kombinasi[$idKelas][$idMapel] = true;
        }

        asort($daftarKelas, SORT_NATURAL | SORT_FLAG_CASE);
        asort($daftarMapel, SORT_NATURAL | SORT_FLAG_CASE);

        return [
            'success' => true,
            'status' => 200,
            'message' => null,
            'daftarKelas' => $daftarKelas,
            'daftarMapel' => $daftarMapel,
            'kombinasi' => $kombinasi
        ];
    }

// ===============================
// DATA ABSENSI GURU
// ===============================
public function absensi()
{
    $akses = $this->periksaRole('Guru');

    if ($akses !== null) {
        return $akses;
    }

    $apiService = new ApiService();
    $token = session()->get('token');

    // Mengambil profil Guru.
    $hasilGuru = $apiService->get('guru', $token);

    if (($hasilGuru['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    if (empty($hasilGuru['success'])) {
        return $this->tampilkanDataAbsensi(
            [], [], [], [], [], '', '', '', '', '',
            'Gagal mengambil profil Guru: ' .
            ($hasilGuru['message'] ?? 'Terjadi kesalahan.')
        );
    }

    $guru = $hasilGuru['data'][0] ?? null;

    if (!is_array($guru) || empty($guru['idGuru'])) {
        return $this->tampilkanDataAbsensi(
            [], [], [], [], [], '', '', '', '', '',
            'Data Guru tidak ditemukan.'
        );
    }

    // Mengambil jadwal mengajar.
    $hasilJadwal = $apiService->get('jadwal', $token);

    if (($hasilJadwal['status'] ?? 0) === 401) {
        session()->destroy();

        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    if (empty($hasilJadwal['success'])) {
        return $this->tampilkanDataAbsensi(
            [], [], [], [], [], '', '', '', '', '',
            'Gagal mengambil jadwal mengajar: ' .
            ($hasilJadwal['message'] ?? 'Terjadi kesalahan.')
        );
    }

    $dataJadwal = $hasilJadwal['data'] ?? [];

    if (isset($dataJadwal['idJadwal'])) {
        $dataJadwal = [$dataJadwal];
    }

    if (!is_array($dataJadwal)) {
        $dataJadwal = [];
    }

    // Hanya mengambil jadwal milik Guru yang login.
    $jadwalGuru = [];

    $daftarKelas = [];
    $daftarMapel = [];
    $daftarHari = [];

    $urutanHari = [
        'Senin', 'Selasa', 'Rabu',
        'Kamis', 'Jumat', 'Sabtu'
    ];

    foreach ($dataJadwal as $jadwal) {
        if (
            (int) ($jadwal['guru']['idGuru'] ?? 0)
            !== (int) $guru['idGuru']
        ) {
            continue;
        }

        $idJadwal = (string) ($jadwal['idJadwal'] ?? '');
        $idKelas = (string) ($jadwal['kelas']['idKelas'] ?? '');
        $namaKelas = $jadwal['kelas']['namaKelas'] ?? '';
        $idMapel = (string) ($jadwal['mapel']['idMapel'] ?? '');
        $namaMapel = $jadwal['mapel']['namaMapel'] ?? '';
        $hari = $jadwal['hari'] ?? '';

        if (
            $idJadwal === '' ||
            $idKelas === '' ||
            $namaKelas === '' ||
            $idMapel === '' ||
            $namaMapel === '' ||
            $hari === ''
        ) {
            continue;
        }

        $jadwalGuru[] = $jadwal;

        $daftarKelas[$idKelas] = $namaKelas;
    }

    asort($daftarKelas, SORT_NATURAL | SORT_FLAG_CASE);
    asort($daftarMapel, SORT_NATURAL | SORT_FLAG_CASE);

    $daftarHari = array_values($daftarHari);

    usort($daftarHari, function ($a, $b) use ($urutanHari) {
        return array_search($a, $urutanHari, true)
            <=> array_search($b, $urutanHari, true);
    });

    // Mengambil filter dari URL.
    $kelasTerpilih = (string) ($this->request->getGet('kelas') ?? '');
    $hariTerpilih = (string) ($this->request->getGet('hari') ?? '');
    $tanggalTerpilih = (string) ($this->request->getGet('tanggal') ?? '');
    $mapelTerpilih = (string) ($this->request->getGet('mapel') ?? '');
    $jadwalTerpilih = (string) ($this->request->getGet('jadwal') ?? '');
    $kataKunci = trim((string) ($this->request->getGet('siswa') ?? ''));

// ==========================================
// VALIDASI DAN FILTER BERTINGKAT
// ==========================================

// Mengambil filter dari URL.
$kelasTerpilih = (string) ($this->request->getGet('kelas') ?? '');
$hariTerpilih = (string) ($this->request->getGet('hari') ?? '');
$tanggalTerpilih = (string) ($this->request->getGet('tanggal') ?? '');
$mapelTerpilih = (string) ($this->request->getGet('mapel') ?? '');
$jadwalTerpilih = (string) ($this->request->getGet('jadwal') ?? '');
$kataKunci = trim((string) ($this->request->getGet('siswa') ?? ''));

$daftarHari = [];
$daftarMapel = [];

$filterHariTanggalTidakSesuai = false;

// 1. Validasi kelas.
if (
    $kelasTerpilih !== '' &&
    !isset($daftarKelas[$kelasTerpilih])
) {
    $kelasTerpilih = '';
}

// 2. Mengambil hari berdasarkan kelas terpilih.
if ($kelasTerpilih !== '') {
    foreach ($jadwalGuru as $jadwal) {
        $idKelasJadwal = (string) ($jadwal['kelas']['idKelas'] ?? '');
        $hariJadwal = $jadwal['hari'] ?? '';

        if (
            $idKelasJadwal === $kelasTerpilih &&
            in_array($hariJadwal, $urutanHari, true)
        ) {
            $daftarHari[$hariJadwal] = $hariJadwal;
        }
    }
}

// Mengurutkan hari.
$daftarHari = array_values($daftarHari);

usort($daftarHari, function ($a, $b) use ($urutanHari) {
    return array_search($a, $urutanHari, true)
        <=> array_search($b, $urutanHari, true);
});

// 3. Validasi hari.
if (
    $hariTerpilih !== '' &&
    !in_array($hariTerpilih, $daftarHari, true)
) {
    $hariTerpilih = '';
}

// 4. Mengambil mapel berdasarkan kelas dan hari.
if ($kelasTerpilih !== '' && $hariTerpilih !== '') {
    foreach ($jadwalGuru as $jadwal) {
        $idKelasJadwal = (string) ($jadwal['kelas']['idKelas'] ?? '');
        $idMapelJadwal = (string) ($jadwal['mapel']['idMapel'] ?? '');
        $namaMapelJadwal = $jadwal['mapel']['namaMapel'] ?? '';
        $hariJadwal = $jadwal['hari'] ?? '';

        if (
            $idKelasJadwal === $kelasTerpilih &&
            $hariJadwal === $hariTerpilih &&
            $idMapelJadwal !== '' &&
            $namaMapelJadwal !== ''
        ) {
            $daftarMapel[$idMapelJadwal] = $namaMapelJadwal;
        }
    }

    asort($daftarMapel, SORT_NATURAL | SORT_FLAG_CASE);
}

// 5. Validasi mapel.
if (
    $mapelTerpilih !== '' &&
    !isset($daftarMapel[$mapelTerpilih])
) {
    $mapelTerpilih = '';
}

// 6. Validasi tanggal berdasarkan hari.
$hariBerdasarkanTanggal = '';

if ($tanggalTerpilih !== '') {
    $objekTanggal = \DateTime::createFromFormat(
        '!Y-m-d',
        $tanggalTerpilih
    );

    if (
        $objekTanggal === false ||
        $objekTanggal->format('Y-m-d') !== $tanggalTerpilih
    ) {
        $tanggalTerpilih = '';
    } else {
        $namaHari = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu'
        ];

        $hariBerdasarkanTanggal = $namaHari[
            (int) $objekTanggal->format('N')
        ];

        if (
            $hariTerpilih === '' ||
            $hariTerpilih !== $hariBerdasarkanTanggal
        ) {
            $filterHariTanggalTidakSesuai = true;
            $tanggalTerpilih = '';
        }
    }
}

// 7. Mengambil jadwal berdasarkan kelas, hari, dan mapel.
$daftarJadwalTerpilih = [];

if (
    $kelasTerpilih !== '' &&
    $hariTerpilih !== '' &&
    $mapelTerpilih !== '' &&
    !$filterHariTanggalTidakSesuai
) {
    foreach ($jadwalGuru as $jadwal) {
        $idKelasJadwal = (string) ($jadwal['kelas']['idKelas'] ?? '');
        $idMapelJadwal = (string) ($jadwal['mapel']['idMapel'] ?? '');
        $hariJadwal = $jadwal['hari'] ?? '';

        if (
            $idKelasJadwal !== $kelasTerpilih ||
            $hariJadwal !== $hariTerpilih ||
            $idMapelJadwal !== $mapelTerpilih
        ) {
            continue;
        }

        $daftarJadwalTerpilih[] = $jadwal;
    }
}

// 8. Mengurutkan jadwal berdasarkan jam.

    usort($daftarJadwalTerpilih, function ($a, $b) {
        return strcmp($a['jam'] ?? '', $b['jam'] ?? '');
    });

    // Memvalidasi jadwal yang dipilih.
    $jadwalAktif = null;

    if ($jadwalTerpilih !== '') {
        foreach ($daftarJadwalTerpilih as $jadwal) {
            if ((string) ($jadwal['idJadwal'] ?? '') === $jadwalTerpilih) {
                $jadwalAktif = $jadwal;
                break;
            }
        }

        if ($jadwalAktif === null) {
            $jadwalTerpilih = '';
        }
    }

    // Jika hanya ada satu jadwal, pilih otomatis.
    if ($jadwalAktif === null && count($daftarJadwalTerpilih) === 1) {
        $jadwalAktif = $daftarJadwalTerpilih[0];
        $jadwalTerpilih = (string) $jadwalAktif['idJadwal'];
    }

    // Mengambil data siswa.
    $daftarSiswa = [];

    if ($jadwalAktif !== null) {
        $hasilSiswa = $apiService->get('siswa', $token);

        if (($hasilSiswa['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (empty($hasilSiswa['success'])) {
            return $this->tampilkanDataAbsensi(
                [], $daftarKelas, $daftarHari, $daftarMapel,
                $daftarJadwalTerpilih,
                $kelasTerpilih, $hariTerpilih, $tanggalTerpilih,
                $mapelTerpilih, $jadwalTerpilih,
                'Gagal mengambil data siswa: ' .
                ($hasilSiswa['message'] ?? 'Terjadi kesalahan.')
            );
        }

        $dataSiswa = $hasilSiswa['data'] ?? [];

        if (isset($dataSiswa['nis'])) {
            $dataSiswa = [$dataSiswa];
        }

        if (!is_array($dataSiswa)) {
            $dataSiswa = [];
        }

        $idKelasAktif = (string) ($jadwalAktif['kelas']['idKelas'] ?? '');

        foreach ($dataSiswa as $siswa) {
            $idKelasSiswa = (string) ($siswa['kelas']['idKelas'] ?? '');

            if ($idKelasSiswa !== $idKelasAktif) {
                continue;
            }

            $nis = (string) ($siswa['nis'] ?? '');
            $nama = (string) ($siswa['namaSiswa'] ?? '');

            if (
                $kataKunci !== '' &&
                stripos($nama, $kataKunci) === false &&
                stripos($nis, $kataKunci) === false
            ) {
                continue;
            }

            $daftarSiswa[] = $siswa;
        }

        usort($daftarSiswa, function ($a, $b) {
            return strnatcasecmp(
                $a['namaSiswa'] ?? '',
                $b['namaSiswa'] ?? ''
            );
        });
    }

    // Mengambil data absensi.
    $daftarAbsensi = [];

    if ($jadwalAktif !== null && $tanggalTerpilih !== '') {
        $hasilAbsensi = $apiService->get('absensi', $token);

        if (($hasilAbsensi['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        if (!empty($hasilAbsensi['success'])) {
            $dataAbsensi = $hasilAbsensi['data'] ?? [];

            if (isset($dataAbsensi['idAbsen'])) {
                $dataAbsensi = [$dataAbsensi];
            }

            if (is_array($dataAbsensi)) {
                foreach ($dataAbsensi as $absensi) {
                    $idJadwalAbsensi = (string) (
                        $absensi['jadwal']['idJadwal'] ?? ''
                    );

                    $tanggalAbsensi = $absensi['tanggal'] ?? '';

                    if (
                        $idJadwalAbsensi === $jadwalTerpilih &&
                        $tanggalAbsensi === $tanggalTerpilih
                    ) {
                        $nisAbsensi = (string) (
                            $absensi['siswa']['nis'] ?? ''
                        );

                        if ($nisAbsensi !== '') {
                            $daftarAbsensi[$nisAbsensi] = $absensi;
                        }
                    }
                }
            }
        }
    }

    return view('guru/absensi', [
        'title' => 'Data Absensi - SiPantau',
        'username' => session()->get('username'),
        'daftarSiswa' => $daftarSiswa,
        'daftarAbsensi' => $daftarAbsensi,
        'daftarKelas' => $daftarKelas,
        'daftarHari' => $daftarHari,
        'daftarMapel' => $daftarMapel,
        'daftarJadwal' => $daftarJadwalTerpilih,
        'jadwalAktif' => $jadwalAktif,
        'kelasTerpilih' => $kelasTerpilih,
        'hariTerpilih' => $hariTerpilih,
        'tanggalTerpilih' => $tanggalTerpilih,
        'mapelTerpilih' => $mapelTerpilih,
        'jadwalTerpilih' => $jadwalTerpilih,
        'kataKunci' => $kataKunci,
        'apiError' => null,
        'filterHariTanggalTidakSesuai' => $filterHariTanggalTidakSesuai
    ]);
}

// Simpan Absen

public function simpanAbsensi()
{
    $this->periksaRole('Guru');

    $token = session()->get('token');
    $apiService = new \App\Libraries\ApiService();

    // ==========================================
    // DATA DARI FORM
    // ==========================================

    $idJadwal = (int) $this->request->getPost('idJadwal');
    $tanggal = trim((string) $this->request->getPost('tanggal'));

    $statusInput = $this->request->getPost('status');
    $keteranganInput = $this->request->getPost('keterangan');

    $statusInput = is_array($statusInput) ? $statusInput : [];
    $keteranganInput = is_array($keteranganInput) ? $keteranganInput : [];

    // Filter untuk mempertahankan tampilan setelah penyimpanan.
    $filter = [
        'kelas'  => trim((string) $this->request->getPost('kelas')),
        'hari'   => trim((string) $this->request->getPost('hari')),
        'tanggal' => $tanggal,
        'mapel'  => trim((string) $this->request->getPost('mapel')),
        'jadwal' => trim((string) $this->request->getPost('jadwal')),
        'siswa'  => trim((string) $this->request->getPost('siswa')),
    ];

    $urlKembali = site_url('guru/absensi') . '?' .
        http_build_query($filter);

    $gagal = static function (string $pesan) use ($urlKembali) {
        return redirect()->to($urlKembali)->with('error', $pesan);
    };

    // ==========================================
    // VALIDASI INPUT DASAR
    // ==========================================

    if ($idJadwal <= 0) {
        return $gagal('Jadwal yang dipilih tidak valid.');
    }

    if (empty($statusInput)) {
        return $gagal('Tidak ada data absensi yang dikirim.');
    }

    $tanggalObj = \DateTime::createFromFormat('!Y-m-d', $tanggal);

    if (
        !$tanggalObj ||
        $tanggalObj->format('Y-m-d') !== $tanggal
    ) {
        return $gagal('Format tanggal absensi tidak valid.');
    }

    $daftarStatusValid = ['Hadir', 'Alpa', 'Izin', 'Sakit'];

    // ==========================================
    // AMBIL DATA GURU LOGIN
    // ==========================================

    $hasilGuru = $apiService->get('guru', $token);

    if (($hasilGuru['status'] ?? 0) === 401) {
        session()->destroy();
        return redirect()->to(site_url('login'));
    }

    if (
        !($hasilGuru['success'] ?? false) ||
        !is_array($hasilGuru['data'] ?? null) ||
        empty($hasilGuru['data'][0])
    ) {
        return $gagal('Data Guru tidak dapat diverifikasi.');
    }

    $dataGuru = $hasilGuru['data'][0];
    $idGuruLogin = (int) ($dataGuru['idGuru'] ?? 0);

    if ($idGuruLogin <= 0) {
        return $gagal('Identitas Guru tidak valid.');
    }

    // ==========================================
    // VERIFIKASI KEPEMILIKAN JADWAL
    // ==========================================

    $hasilJadwal = $apiService->get('jadwal', $token);

    if (($hasilJadwal['status'] ?? 0) === 401) {
        session()->destroy();
        return redirect()->to(site_url('login'));
    }

    if (
        !($hasilJadwal['success'] ?? false) ||
        !is_array($hasilJadwal['data'] ?? null)
    ) {
        return $gagal('Jadwal tidak dapat diverifikasi. Silakan coba lagi.');
    }

    $jadwalTerpilih = null;

    foreach ($hasilJadwal['data'] as $jadwal) {
        if ((int) ($jadwal['idJadwal'] ?? 0) === $idJadwal) {
            $jadwalTerpilih = $jadwal;
            break;
        }
    }

    if ($jadwalTerpilih === null) {
        return $gagal('Jadwal tidak ditemukan.');
    }

    $idGuruJadwal = (int) (
        $jadwalTerpilih['guru']['idGuru'] ?? 0
    );

    if ($idGuruJadwal !== $idGuruLogin) {
        return $gagal('Anda tidak memiliki akses ke jadwal tersebut.');
    }

    $idKelasJadwal = (int) (
        $jadwalTerpilih['kelas']['idKelas'] ?? 0
    );

    $hariJadwal = (string) ($jadwalTerpilih['hari'] ?? '');

    if ($idKelasJadwal <= 0 || $hariJadwal === '') {
        return $gagal('Informasi kelas atau hari pada jadwal tidak valid.');
    }

    // ==========================================
    // VERIFIKASI KESESUAIAN HARI DAN TANGGAL
    // ==========================================

    $daftarHari = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    $hariTanggal = $daftarHari[
        (int) $tanggalObj->format('N')
    ] ?? '';

    if ($hariTanggal !== $hariJadwal) {
        return $gagal(
            'Tanggal tidak sesuai dengan hari jadwal mengajar.'
        );
    }

    // ==========================================
    // VERIFIKASI SISWA DALAM KELAS
    // ==========================================

    $hasilSiswa = $apiService->get('siswa', $token);

    if (($hasilSiswa['status'] ?? 0) === 401) {
        session()->destroy();
        return redirect()->to(site_url('login'));
    }

    if (
        !($hasilSiswa['success'] ?? false) ||
        !is_array($hasilSiswa['data'] ?? null)
    ) {
        return $gagal('Data siswa tidak dapat diverifikasi.');
    }

    $siswaDalamKelas = [];

    foreach ($hasilSiswa['data'] as $siswa) {
        $nis = (string) ($siswa['nis'] ?? '');
        $idKelasSiswa = (int) (
            $siswa['kelas']['idKelas'] ?? 0
        );

        if (
            $nis !== '' &&
            $idKelasSiswa === $idKelasJadwal
        ) {
            $siswaDalamKelas[$nis] = $siswa;
        }
    }

    // ==========================================
    // VALIDASI STATUS DAN NIS YANG DIKIRIM
    // ==========================================

    foreach ($statusInput as $nis => $status) {
        $nis = (string) $nis;
        $status = trim((string) $status);

        if (!isset($siswaDalamKelas[$nis])) {
            return $gagal(
                'Terdapat siswa yang bukan berasal dari kelas jadwal ini.'
            );
        }

        if (!in_array($status, $daftarStatusValid, true)) {
            return $gagal(
                'Status absensi untuk NIS ' . $nis . ' tidak valid.'
            );
        }
    }

    // ==========================================
    // AMBIL DATA ABSENSI LAMA
    // JANGAN POST JIKA DATA LAMA GAGAL DIAMBIL
    // ==========================================

    $hasilAbsensi = $apiService->get('absensi', $token);

    if (($hasilAbsensi['status'] ?? 0) === 401) {
        session()->destroy();
        return redirect()->to(site_url('login'));
    }

    if (
        !($hasilAbsensi['success'] ?? false) ||
        !is_array($hasilAbsensi['data'] ?? null)
    ) {
        return $gagal(
            'Data absensi lama gagal diambil. Penyimpanan dibatalkan untuk mencegah duplikasi.'
        );
    }

    // Kunci pencarian menggunakan:
    // NIS + ID Jadwal + Tanggal.
    $absensiLama = [];

    foreach ($hasilAbsensi['data'] as $absensi) {
        $nisLama = (string) (
            $absensi['siswa']['nis'] ?? ''
        );

        $idJadwalLama = (int) (
            $absensi['jadwal']['idJadwal'] ?? 0
        );

        $tanggalLama = (string) (
            $absensi['tanggal'] ?? ''
        );

        if (
            $nisLama === '' ||
            $idJadwalLama !== $idJadwal ||
            $tanggalLama !== $tanggal
        ) {
            continue;
        }

        $kunci = $nisLama . '|' . $idJadwalLama . '|' . $tanggalLama;

        // Jika ditemukan duplikasi lama, jangan menebak
        // record mana yang harus diperbarui.
        if (isset($absensiLama[$kunci])) {
            return $gagal(
                'Ditemukan data absensi ganda untuk NIS ' .
                $nisLama . '. Periksa data absensi terlebih dahulu.'
            );
        }

        $absensiLama[$kunci] = $absensi;
    }

    // ==========================================
    // SIMPAN / PERBARUI ABSENSI
    // ==========================================

    $jumlahBerhasil = 0;
    $daftarGagal = [];

    foreach ($statusInput as $nis => $status) {
        $nis = (string) $nis;

        $keterangan = trim(
            (string) ($keteranganInput[$nis] ?? '')
        );

        $payload = [
            'siswa' => [
                'nis' => $nis
            ],
            'jadwal' => [
                'idJadwal' => $idJadwal
            ],
            'tanggal' => $tanggal,
            'status' => trim((string) $status),
            'keterangan' => $keterangan !== ''
                ? $keterangan
                : null
        ];

        $kunci = $nis . '|' . $idJadwal . '|' . $tanggal;

        if (isset($absensiLama[$kunci])) {
            // Data sudah ada: UPDATE.
            $idAbsen = (int) (
                $absensiLama[$kunci]['idAbsen'] ?? 0
            );

            if ($idAbsen <= 0) {
                $daftarGagal[] = $nis . ' (ID absensi tidak valid)';
                continue;
            }

            $hasilSimpan = $apiService->put(
                'absensi/' . $idAbsen,
                $token,
                $payload
            );
        } else {
            // Data belum ada: INSERT.
            $hasilSimpan = $apiService->post(
                'absensi',
                $token,
                $payload
            );
        }

        if (($hasilSimpan['status'] ?? 0) === 401) {
            session()->destroy();
            return redirect()->to(site_url('login'));
        }

        if ($hasilSimpan['success'] ?? false) {
            $jumlahBerhasil++;
        } else {
            $daftarGagal[] = $nis . ' (' .
                ($hasilSimpan['message'] ?? 'Gagal menyimpan') .
                ')';
        }
    }

    // ==========================================
    // HASIL PENYIMPANAN
    // ==========================================

    if (empty($daftarGagal)) {
        return redirect()->to($urlKembali)->with(
            'success',
            $jumlahBerhasil . ' data absensi berhasil disimpan.'
        );
    }

    if ($jumlahBerhasil > 0) {
        return redirect()->to($urlKembali)->with(
            'error',
            $jumlahBerhasil . ' data berhasil disimpan, tetapi ' .
            count($daftarGagal) . ' data gagal: ' .
            implode(', ', $daftarGagal)
        );
    }

    return redirect()->to($urlKembali)->with(
        'error',
        'Tidak ada data yang berhasil disimpan. ' .
        implode(', ', $daftarGagal)
    );
}

// Tampilan halaman Absensi ketika terjadi kesalahan.
private function tampilkanDataAbsensi(
    $daftarSiswa,
    $daftarKelas,
    $daftarHari,
    $daftarMapel,
    $daftarJadwal,
    $kelasTerpilih,
    $hariTerpilih,
    $tanggalTerpilih,
    $mapelTerpilih,
    $jadwalTerpilih,
    $apiError
) {
    return view('guru/absensi', [
        'title' => 'Data Absensi - SiPantau',
        'username' => session()->get('username'),
        'daftarSiswa' => $daftarSiswa,
        'daftarAbsensi' => [],
        'daftarKelas' => $daftarKelas,
        'daftarHari' => $daftarHari,
        'daftarMapel' => $daftarMapel,
        'daftarJadwal' => $daftarJadwal,
        'jadwalAktif' => null,
        'kelasTerpilih' => $kelasTerpilih,
        'hariTerpilih' => $hariTerpilih,
        'tanggalTerpilih' => $tanggalTerpilih,
        'mapelTerpilih' => $mapelTerpilih,
        'jadwalTerpilih' => $jadwalTerpilih,
        'kataKunci' => '',
        'apiError' => $apiError,
        'filterHariTanggalTidakSesuai' => false,
    ]);
}

// ==========================================
// DATA PERILAKU GURU
// ==========================================

public function perilaku()
{
    $akses = $this->periksaRole('Guru');
    if ($akses !== null) return $akses;

    $apiService = new ApiService();
    $token = session()->get('token');

    $konteks = $this->ambilKonteksPerilaku($apiService, $token);

    if (($konteks['status'] ?? 0) === 401) {
        session()->destroy();
        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    if (empty($konteks['success'])) {
        return view('guru/perilaku', [
            'title' => 'Data Perilaku - SiPantau',
            'username' => session()->get('username'),
            'daftarKelas' => [],
            'daftarSiswa' => [],
            'daftarPerilaku' => [],
            'kelasTerpilih' => '',
            'jenisTerpilih' => '',
            'tanggalTerpilih' => '',
            'kataKunci' => '',
            'idGuruLogin' => 0,
            'apiError' => $konteks['message']
        ]);
    }

    // Mengambil seluruh catatan Perilaku.
    $hasilPerilaku = $apiService->get('perilaku', $token);

    if (($hasilPerilaku['status'] ?? 0) === 401) {
        session()->destroy();
        return redirect()->to('/login')
            ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
    }

    if (
        empty($hasilPerilaku['success']) ||
        !is_array($hasilPerilaku['data'] ?? null)
    ) {
        return view('guru/perilaku', [
            'title' => 'Data Perilaku - SiPantau',
            'username' => session()->get('username'),
            'daftarKelas' => $konteks['daftarKelas'],
            'daftarSiswa' => array_values($konteks['siswaDalamKelas']),
            'daftarPerilaku' => [],
            'kelasTerpilih' => '',
            'jenisTerpilih' => '',
            'tanggalTerpilih' => '',
            'kataKunci' => '',
            'idGuruLogin' => $konteks['idGuru'],
            'apiError' => 'Gagal mengambil data Perilaku: ' .
                ($hasilPerilaku['message'] ?? 'Terjadi kesalahan.')
        ]);
    }

    $dataPerilaku = $hasilPerilaku['data'];

    // Mengambil filter dari URL.
    $kelasTerpilih = trim((string) $this->request->getGet('kelas'));
    $jenisTerpilih = trim((string) $this->request->getGet('jenis'));
    $tanggalTerpilih = trim((string) $this->request->getGet('tanggal'));
    $kataKunci = trim((string) $this->request->getGet('siswa'));

    // Validasi filter kelas.
    if (
        $kelasTerpilih !== '' &&
        !isset($konteks['daftarKelas'][$kelasTerpilih])
    ) {
        $kelasTerpilih = '';
    }

    // Validasi filter jenis.
    if (!in_array($jenisTerpilih, ['', 'Prestasi', 'Pelanggaran'], true)) {
        $jenisTerpilih = '';
    }

    // Validasi filter tanggal.
    if ($tanggalTerpilih !== '') {
        $objekTanggal = \DateTime::createFromFormat(
            '!Y-m-d',
            $tanggalTerpilih
        );

        if (
            !$objekTanggal ||
            $objekTanggal->format('Y-m-d') !== $tanggalTerpilih
        ) {
            $tanggalTerpilih = '';
        }
    }

    $daftarPerilaku = [];

    foreach ($dataPerilaku as $perilaku) {
        if (!is_array($perilaku)) {
            continue;
        }

        $nis = (string) ($perilaku['siswa']['nis'] ?? '');

        // Hanya menampilkan catatan siswa dari kelas yang diajar Guru.
        if ($nis === '' || !isset($konteks['siswaDalamKelas'][$nis])) {
            continue;
        }

        $dataSiswa = $konteks['siswaDalamKelas'][$nis];
        $idKelas = (string) ($dataSiswa['kelas']['idKelas'] ?? '');

        if (
            $kelasTerpilih !== '' &&
            $idKelas !== $kelasTerpilih
        ) {
            continue;
        }

        if (
            $jenisTerpilih !== '' &&
            ($perilaku['jenis'] ?? '') !== $jenisTerpilih
        ) {
            continue;
        }

        if (
            $tanggalTerpilih !== '' &&
            ($perilaku['tanggal'] ?? '') !== $tanggalTerpilih
        ) {
            continue;
        }

        $namaSiswa = (string) ($dataSiswa['namaSiswa'] ?? '');
        $namaKelas = (string) ($dataSiswa['kelas']['namaKelas'] ?? '');

        if ($kataKunci !== '') {
            $cocokNama = stripos($namaSiswa, $kataKunci) !== false;
            $cocokNis = stripos($nis, $kataKunci) !== false;

            if (!$cocokNama && !$cocokNis) {
                continue;
            }
        }

        $idGuruPencatat = (int) ($perilaku['guru']['idGuru'] ?? 0);

        // Tambahan informasi untuk kebutuhan tampilan.
        $perilaku['namaSiswa'] = $namaSiswa;
        $perilaku['namaKelas'] = $namaKelas;
        $perilaku['nisSiswa'] = $nis;
        $perilaku['bolehEdit'] =
            $idGuruPencatat === (int) $konteks['idGuru'];
        $perilaku['namaGuruPencatat'] =
            $perilaku['guru']['namaGuru'] ?? '-';

        $daftarPerilaku[] = $perilaku;
    }

    // Mengurutkan catatan dari tanggal terbaru.
    usort($daftarPerilaku, static function ($a, $b) {
        return strcmp(
            (string) ($b['tanggal'] ?? ''),
            (string) ($a['tanggal'] ?? '')
        );
    });

    return view('guru/perilaku', [
        'title' => 'Data Perilaku - SiPantau',
        'username' => session()->get('username'),
        'daftarKelas' => $konteks['daftarKelas'],
        'daftarSiswa' => array_values($konteks['siswaDalamKelas']),
        'daftarPerilaku' => $daftarPerilaku,
        'kelasTerpilih' => $kelasTerpilih,
        'jenisTerpilih' => $jenisTerpilih,
        'tanggalTerpilih' => $tanggalTerpilih,
        'kataKunci' => $kataKunci,
        'idGuruLogin' => $konteks['idGuru'],
        'apiError' => null
    ]);
}

// TAmbah perilaku ==================
public function tambahPerilaku()
{
    $this->periksaRole('Guru');

    $apiService = new \App\Libraries\ApiService();
    $token = session()->get('token');

    $konteks = $this->ambilKonteksPerilaku($apiService, $token);

    if (empty($konteks['success'])) {
        return redirect()->to(site_url('guru/perilaku'))
            ->with('error', $konteks['message'] ?? 'Gagal mengambil data kelas dan siswa.');
    }

    $daftarKelas = $konteks['daftarKelas'] ?? [];
    $daftarSiswa = array_values($konteks['siswaDalamKelas'] ?? []);

    return view('guru/tambah_perilaku', [
        'title'       => 'Tambah Perilaku - SiPantau',
        'username'    => session()->get('username'),
        'daftarKelas' => $daftarKelas,
        'daftarSiswa' => $daftarSiswa,
        'apiError'    => null
    ]);
}

// ==========================================
// SIMPAN PERILAKU
// ==========================================

public function simpanPerilaku()
{
    $akses = $this->periksaRole('Guru');
    if ($akses !== null) return $akses;

    $apiService = new ApiService();
    $token = session()->get('token');

    $filter = [
        'kelas' => trim((string) $this->request->getPost('filterKelas')),
        'jenis' => trim((string) $this->request->getPost('filterJenis')),
        'tanggal' => trim((string) $this->request->getPost('filterTanggal')),
        'siswa' => trim((string) $this->request->getPost('filterSiswa'))
    ];

    $urlKembali = site_url('guru/perilaku') . '?' .
        http_build_query($filter);

    $gagal = static function ($pesan) use ($urlKembali) {
        return redirect()->to($urlKembali)->with('error', $pesan);
    };

    $nis = trim((string) $this->request->getPost('nis'));
    $jenis = trim((string) $this->request->getPost('jenis'));
    $tanggal = trim((string) $this->request->getPost('tanggal'));
    $keterangan = trim((string) $this->request->getPost('keterangan'));

    if ($nis === '' || !ctype_digit($nis)) {
        return $gagal('Siswa yang dipilih tidak valid.');
    }

    if (!in_array($jenis, ['Prestasi', 'Pelanggaran'], true)) {
        return $gagal('Jenis Perilaku tidak valid.');
    }

    $objekTanggal = \DateTime::createFromFormat('!Y-m-d', $tanggal);

    if (
        !$objekTanggal ||
        $objekTanggal->format('Y-m-d') !== $tanggal
    ) {
        return $gagal('Tanggal Perilaku tidak valid.');
    }

    if ($keterangan === '') {
        return $gagal('Keterangan Perilaku wajib diisi.');
    }

    $konteks = $this->ambilKonteksPerilaku($apiService, $token);

    if (($konteks['status'] ?? 0) === 401) {
        session()->destroy();
        return redirect()->to('/login');
    }

    if (empty($konteks['success'])) {
        return $gagal($konteks['message']);
    }

    // Pastikan siswa berasal dari kelas yang diajar Guru.
    if (!isset($konteks['siswaDalamKelas'][$nis])) {
        return $gagal('Anda tidak memiliki akses untuk mencatat Perilaku siswa tersebut.');
    }

    $payload = [
        'guru' => ['idGuru' => $konteks['idGuru']],
        'siswa' => ['nis' => $nis],
        'jenis' => $jenis,
        'tanggal' => $tanggal,
        'keterangan' => $keterangan
    ];

    $hasil = $apiService->post('perilaku', $token, $payload);

    if (($hasil['status'] ?? 0) === 401) {
        session()->destroy();
        return redirect()->to('/login');
    }

    if (empty($hasil['success'])) {
        return $gagal($hasil['message'] ?? 'Gagal menambahkan Perilaku.');
    }

    return redirect()->to($urlKembali)
        ->with('success', 'Catatan Perilaku berhasil ditambahkan.');
}


// ==========================================
// UPDATE PERILAKU
// ==========================================

public function updatePerilaku($id)
{
    $akses = $this->periksaRole('Guru');
    if ($akses !== null) return $akses;

    if (!ctype_digit((string) $id) || (int) $id <= 0) {
        return redirect()->to('/guru/perilaku')
            ->with('error', 'ID Perilaku tidak valid.');
    }

    $apiService = new ApiService();
    $token = session()->get('token');

    $filter = [
        'kelas' => trim((string) $this->request->getPost('filterKelas')),
        'jenis' => trim((string) $this->request->getPost('filterJenis')),
        'tanggal' => trim((string) $this->request->getPost('filterTanggal')),
        'siswa' => trim((string) $this->request->getPost('filterSiswa'))
    ];

    $urlKembali = site_url('guru/perilaku') . '?' .
        http_build_query($filter);

    $gagal = static function ($pesan) use ($urlKembali) {
        return redirect()->to($urlKembali)->with('error', $pesan);
    };

    $konteks = $this->ambilKonteksPerilaku($apiService, $token);

    if (($konteks['status'] ?? 0) === 401) {
        session()->destroy();
        return redirect()->to('/login');
    }

    if (empty($konteks['success'])) {
        return $gagal($konteks['message']);
    }

    // Mengambil daftar Perilaku untuk memeriksa kepemilikan catatan.
    $hasilPerilaku = $apiService->get('perilaku', $token);

    if (($hasilPerilaku['status'] ?? 0) === 401) {
        session()->destroy();
        return redirect()->to('/login');
    }

    if (
        empty($hasilPerilaku['success']) ||
        !is_array($hasilPerilaku['data'] ?? null)
    ) {
        return $gagal('Data Perilaku tidak dapat diverifikasi.');
    }

    $catatan = null;

    foreach ($hasilPerilaku['data'] as $item) {
        if ((int) ($item['idPerilaku'] ?? 0) === (int) $id) {
            $catatan = $item;
            break;
        }
    }

    if ($catatan === null) {
        return $gagal('Catatan Perilaku tidak ditemukan.');
    }

    if (
        (int) ($catatan['guru']['idGuru'] ?? 0) !==
        (int) $konteks['idGuru']
    ) {
        return $gagal('Anda hanya dapat mengedit catatan Perilaku milik sendiri.');
    }

    $nis = trim((string) $this->request->getPost('nis'));
    $jenis = trim((string) $this->request->getPost('jenis'));
    $tanggal = trim((string) $this->request->getPost('tanggal'));
    $keterangan = trim((string) $this->request->getPost('keterangan'));

    if (
        $nis === '' ||
        !ctype_digit($nis) ||
        !isset($konteks['siswaDalamKelas'][$nis])
    ) {
        return $gagal('Siswa yang dipilih tidak valid atau bukan dari kelas yang Anda ajar.');
    }

    if (!in_array($jenis, ['Prestasi', 'Pelanggaran'], true)) {
        return $gagal('Jenis Perilaku tidak valid.');
    }

    $objekTanggal = \DateTime::createFromFormat('!Y-m-d', $tanggal);

    if (
        !$objekTanggal ||
        $objekTanggal->format('Y-m-d') !== $tanggal
    ) {
        return $gagal('Tanggal Perilaku tidak valid.');
    }

    if ($keterangan === '') {
        return $gagal('Keterangan Perilaku wajib diisi.');
    }

    $payload = [
        'guru' => ['idGuru' => $konteks['idGuru']],
        'siswa' => ['nis' => $nis],
        'jenis' => $jenis,
        'tanggal' => $tanggal,
        'keterangan' => $keterangan
    ];

    $hasil = $apiService->put(
        'perilaku/' . (int) $id,
        $token,
        $payload
    );

    if (($hasil['status'] ?? 0) === 401) {
        session()->destroy();
        return redirect()->to('/login');
    }

    if (empty($hasil['success'])) {
        return $gagal($hasil['message'] ?? 'Gagal memperbarui Perilaku.');
    }

    return redirect()->to($urlKembali)
        ->with('success', 'Catatan Perilaku berhasil diperbarui.');
}


// ==========================================
// HAPUS PERILAKU
// ==========================================

public function hapusPerilaku($id)
{
    $akses = $this->periksaRole('Guru');
    if ($akses !== null) return $akses;

    if (!ctype_digit((string) $id) || (int) $id <= 0) {
        return redirect()->to('/guru/perilaku')
            ->with('error', 'ID Perilaku tidak valid.');
    }

    $apiService = new ApiService();
    $token = session()->get('token');

    $filter = [
        'kelas' => trim((string) $this->request->getPost('filterKelas')),
        'jenis' => trim((string) $this->request->getPost('filterJenis')),
        'tanggal' => trim((string) $this->request->getPost('filterTanggal')),
        'siswa' => trim((string) $this->request->getPost('filterSiswa'))
    ];

    $urlKembali = site_url('guru/perilaku') . '?' .
        http_build_query($filter);

    $konteks = $this->ambilKonteksPerilaku($apiService, $token);

    if (($konteks['status'] ?? 0) === 401) {
        session()->destroy();
        return redirect()->to('/login');
    }

    if (empty($konteks['success'])) {
        return redirect()->to($urlKembali)
            ->with('error', $konteks['message']);
    }

    $hasilPerilaku = $apiService->get('perilaku', $token);

    if (($hasilPerilaku['status'] ?? 0) === 401) {
        session()->destroy();
        return redirect()->to('/login');
    }

    if (
        empty($hasilPerilaku['success']) ||
        !is_array($hasilPerilaku['data'] ?? null)
    ) {
        return redirect()->to($urlKembali)
            ->with('error', 'Data Perilaku tidak dapat diverifikasi.');
    }

    $catatan = null;

    foreach ($hasilPerilaku['data'] as $item) {
        if ((int) ($item['idPerilaku'] ?? 0) === (int) $id) {
            $catatan = $item;
            break;
        }
    }

    if ($catatan === null) {
        return redirect()->to($urlKembali)
            ->with('error', 'Catatan Perilaku tidak ditemukan.');
    }

    if (
        (int) ($catatan['guru']['idGuru'] ?? 0) !==
        (int) $konteks['idGuru']
    ) {
        return redirect()->to($urlKembali)
            ->with('error', 'Anda hanya dapat menghapus catatan Perilaku milik sendiri.');
    }

    $hasil = $apiService->delete('perilaku/' . (int) $id, $token);

    if (($hasil['status'] ?? 0) === 401) {
        session()->destroy();
        return redirect()->to('/login');
    }

    if (empty($hasil['success'])) {
        return redirect()->to($urlKembali)
            ->with('error', $hasil['message'] ?? 'Gagal menghapus Perilaku.');
    }

    return redirect()->to($urlKembali)
        ->with('success', 'Catatan Perilaku berhasil dihapus.');
}


// ==========================================
// HELPER DATA AKSES PERILAKU
// ==========================================

private function ambilKonteksPerilaku($apiService, $token)
{
    // Mengambil profil Guru yang sedang login.
    $hasilGuru = $apiService->get('guru', $token);

    if (($hasilGuru['status'] ?? 0) === 401) {
        return [
            'success' => false,
            'status' => 401,
            'message' => 'Sesi login telah berakhir.'
        ];
    }

    if (
        empty($hasilGuru['success']) ||
        !is_array($hasilGuru['data'] ?? null)
    ) {
        return [
            'success' => false,
            'status' => $hasilGuru['status'] ?? 0,
            'message' => 'Data Guru tidak dapat diambil.'
        ];
    }

    $dataGuru = $hasilGuru['data'];

    if (isset($dataGuru['idGuru'])) {
        $guru = $dataGuru;
    } else {
        $guru = $dataGuru[0] ?? null;
    }

    $idGuru = (int) ($guru['idGuru'] ?? 0);

    if ($idGuru <= 0) {
        return [
            'success' => false,
            'status' => 0,
            'message' => 'Identitas Guru tidak ditemukan.'
        ];
    }

    // Mengambil jadwal mengajar.
    $hasilJadwal = $apiService->get('jadwal', $token);

    if (($hasilJadwal['status'] ?? 0) === 401) {
        return [
            'success' => false,
            'status' => 401,
            'message' => 'Sesi login telah berakhir.'
        ];
    }

    if (
        empty($hasilJadwal['success']) ||
        !is_array($hasilJadwal['data'] ?? null)
    ) {
        return [
            'success' => false,
            'status' => $hasilJadwal['status'] ?? 0,
            'message' => 'Jadwal mengajar tidak dapat diverifikasi.'
        ];
    }

    $dataJadwal = $hasilJadwal['data'];

    if (isset($dataJadwal['idJadwal'])) {
        $dataJadwal = [$dataJadwal];
    }

    $daftarKelas = [];

    foreach ($dataJadwal as $jadwal) {
        if (
            (int) ($jadwal['guru']['idGuru'] ?? 0) !== $idGuru
        ) {
            continue;
        }

        $idKelas = (string) ($jadwal['kelas']['idKelas'] ?? '');
        $namaKelas = (string) ($jadwal['kelas']['namaKelas'] ?? '');

        if ($idKelas !== '' && $namaKelas !== '') {
            $daftarKelas[$idKelas] = $namaKelas;
        }
    }

    asort($daftarKelas, SORT_NATURAL | SORT_FLAG_CASE);

    // Mengambil data siswa dan membatasi pada kelas yang diajar.
    $hasilSiswa = $apiService->get('siswa', $token);

    if (($hasilSiswa['status'] ?? 0) === 401) {
        return [
            'success' => false,
            'status' => 401,
            'message' => 'Sesi login telah berakhir.'
        ];
    }

    if (
        empty($hasilSiswa['success']) ||
        !is_array($hasilSiswa['data'] ?? null)
    ) {
        return [
            'success' => false,
            'status' => $hasilSiswa['status'] ?? 0,
            'message' => 'Data siswa tidak dapat diverifikasi.'
        ];
    }

    $dataSiswa = $hasilSiswa['data'];

    if (isset($dataSiswa['nis'])) {
        $dataSiswa = [$dataSiswa];
    }

    $siswaDalamKelas = [];

    foreach ($dataSiswa as $siswa) {
        $nis = (string) ($siswa['nis'] ?? '');
        $idKelasSiswa = (string) ($siswa['kelas']['idKelas'] ?? '');

        if (
            $nis !== '' &&
            $idKelasSiswa !== '' &&
            isset($daftarKelas[$idKelasSiswa])
        ) {
            $siswaDalamKelas[$nis] = $siswa;
        }
    }

    return [
        'success' => true,
        'status' => 200,
        'message' => '',
        'idGuru' => $idGuru,
        'daftarKelas' => $daftarKelas,
        'siswaDalamKelas' => $siswaDalamKelas
    ];
}

    // ===============================
    // HALAMAN GANTI PASSWORD
    // ===============================
    public function gantiPassword()
    {
        $akses = $this->periksaRole('Guru');

        if ($akses !== null) {
            return $akses;
        }

        return view('shared/ganti_password', [
            'title' => 'Ganti Password - SiPantau',
            'username' => session()->get('username'),
            'prefix' => 'guru'
        ]);
    }

    // ===============================
    // PROSES GANTI PASSWORD
    // ===============================
    public function prosesGantiPassword()
    {
        $akses = $this->periksaRole('Guru');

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

        if (($hasil['status'] ?? 0) === 401) {
            session()->destroy();

            return redirect()->to('/login')->with(
                'error',
                'Sesi login telah berakhir. Silakan login kembali.'
            );
        }

        if (empty($hasil['success'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', $hasil['message'] ?? 'Gagal mengubah password.');
        }

        return redirect()->to('/guru/profil')->with(
            'success',
            'Password berhasil diubah.'
        );
    }
}
