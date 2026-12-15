<?php
$nis = (string) ($siswaTerpilih['nis'] ?? '');
$namaSiswa = $siswaTerpilih['namaSiswa'] ?? 'Siswa';
$namaKelas = $siswaTerpilih['kelas']['namaKelas'] ?? '-';

// Mengubah teks menjadi aman untuk ditampilkan pada HTML.
$aman = static function ($teks): string {
    return esc((string) ($teks ?? ''));
};

// Format tanggal ke bahasa Indonesia.
$formatTanggal = static function ($tanggal): string {
    $timestamp = strtotime($tanggal);

    if ($timestamp === false) {
        return $tanggal;
    }

    $bulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];

    return date('j', $timestamp) . ' '
        . $bulan[(int) date('n', $timestamp)] . ' '
        . date('Y', $timestamp);
};

// Mengubah nama hari menjadi bahasa Indonesia.
$daftarHari = [
    1 => 'Senin',
    2 => 'Selasa',
    3 => 'Rabu',
    4 => 'Kamis',
    5 => 'Jumat',
    6 => 'Sabtu',
    7 => 'Minggu'
];

$normalStatus = static function ($status): string {
    return strtolower(trim((string) $status));
};

$statusTidakHadir = ['alpa', 'izin', 'sakit'];

// Kelompokkan catatan absensi berdasarkan tanggal.
$kelompokAbsensi = [];

foreach ($daftarAbsensi as $absensi) {
    $tanggal = (string) ($absensi['tanggal'] ?? '');
    $status = $normalStatus($absensi['status'] ?? '');

    if ($tanggal === '' || !in_array($status, $statusTidakHadir, true)) {
        continue;
    }

    $kelompokAbsensi[$tanggal][] = $absensi;
}

// Olah riwayat ketidakhadiran per tanggal.
$riwayatAbsensi = [];

foreach ($kelompokAbsensi as $tanggal => $absensiPadaTanggal) {
    $timestamp = strtotime($tanggal);

    if ($timestamp === false) {
        continue;
    }

    $nomorHari = (int) date('N', $timestamp);
    $namaHari = $daftarHari[$nomorHari];

    // Ambil jadwal kelas pada hari tersebut.
    $jadwalHari = array_values(array_filter(
        $daftarJadwal,
        static function ($jadwal) use ($namaHari) {
            return strtolower(trim((string) ($jadwal['hari'] ?? '')))
                === strtolower($namaHari);
        }
    ));

    // Gabungkan seluruh catatan absensi pada tanggal tersebut.
    $semuaAbsensiTanggal = array_values(array_filter(
        $daftarAbsensi,
        static function ($absensi) use ($tanggal) {
            return (string) ($absensi['tanggal'] ?? '') === $tanggal;
        }
    ));

    // Petakan absensi berdasarkan ID jadwal.
    $absensiPerJadwal = [];

    foreach ($semuaAbsensiTanggal as $absensi) {
        $idJadwal = (int) ($absensi['jadwal']['idJadwal'] ?? 0);

        if ($idJadwal > 0) {
            $absensiPerJadwal[$idJadwal] = $absensi;
        }
    }

    // Periksa apakah seluruh jadwal pada hari tersebut sudah tercatat.
    $jadwalTersedia = count($jadwalHari) > 0;
    $dataLengkap = $jadwalTersedia;

    foreach ($jadwalHari as $jadwal) {
        $idJadwal = (int) ($jadwal['idJadwal'] ?? 0);

        if (
            $idJadwal <= 0 ||
            !array_key_exists($idJadwal, $absensiPerJadwal)
        ) {
            $dataLengkap = false;
            break;
        }
    }

    // Rincian hanya menampilkan catatan ketidakhadiran
    // yang sesuai dengan jadwal kelas pada hari tersebut.
    $rincian = [];

    foreach ($semuaAbsensiTanggal as $absensi) {
        $idJadwal = (int) ($absensi['jadwal']['idJadwal'] ?? 0);
        $status = $normalStatus($absensi['status'] ?? '');

        $jadwalSesuai = false;

        foreach ($jadwalHari as $jadwal) {
            if ((int) ($jadwal['idJadwal'] ?? 0) === $idJadwal) {
                $jadwalSesuai = true;
                break;
            }
        }

        if (
            $jadwalSesuai &&
            in_array($status, $statusTidakHadir, true)
        ) {
            $rincian[] = $absensi;
        }
    }

    // Urutkan rincian berdasarkan jam pelajaran.
    usort($rincian, static function ($a, $b) {
        return strcmp(
            (string) ($a['jadwal']['jam'] ?? ''),
            (string) ($b['jadwal']['jam'] ?? '')
        );
    });

    $jumlahHadir = 0;
    $jumlahTidakHadir = 0;

    if ($dataLengkap) {
        foreach ($jadwalHari as $jadwal) {
            $idJadwal = (int) $jadwal['idJadwal'];
            $absensi = $absensiPerJadwal[$idJadwal];
            $status = $normalStatus($absensi['status'] ?? '');

            if ($status === 'hadir') {
                $jumlahHadir++;
            } elseif (in_array($status, $statusTidakHadir, true)) {
                $jumlahTidakHadir++;
            }
        }
    }

    $tidakHadirPenuh = $dataLengkap
        && $jumlahTidakHadir === count($jadwalHari);

    $tidakHadirSebagian = $dataLengkap
        && $jumlahHadir > 0
        && $jumlahTidakHadir > 0;

    $riwayatAbsensi[] = [
        'tanggal' => $tanggal,
        'rincian' => $rincian,
        'dataLengkap' => $dataLengkap,
        'tidakHadirPenuh' => $tidakHadirPenuh,
        'tidakHadirSebagian' => $tidakHadirSebagian,
        'jumlahJamTidakHadir' => $tidakHadirSebagian
            ? $jumlahTidakHadir
            : 0
    ];
}

// Urutkan tanggal dari terbaru ke terlama.
usort($riwayatAbsensi, static function ($a, $b) {
    return strcmp($b['tanggal'], $a['tanggal']);
});

// Hitung ringkasan.
$totalHariTidakHadir = 0;
$totalJamTidakHadir = 0;

foreach ($riwayatAbsensi as $item) {
    if ($item['tidakHadirPenuh']) {
        $totalHariTidakHadir++;
    }

    $totalJamTidakHadir += $item['jumlahJamTidakHadir'];
}

// Baca filter kategori dari URL.
$filterRiwayat = service('request')->getGet('kategori');

if (!in_array($filterRiwayat, ['penuh', 'sebagian'], true)) {
    $filterRiwayat = null;
}

// Ambil riwayat berdasarkan kategori yang dipilih.
$riwayatTerpilih = [];

if ($filterRiwayat === 'penuh') {
    $riwayatTerpilih = array_values(array_filter(
        $riwayatAbsensi,
        static fn ($item) => $item['dataLengkap']
            && $item['tidakHadirPenuh']
    ));
} elseif ($filterRiwayat === 'sebagian') {
    $riwayatTerpilih = array_values(array_filter(
        $riwayatAbsensi,
        static fn ($item) => $item['dataLengkap']
            && $item['tidakHadirSebagian']
    ));
}

$urlDasar = site_url('orang-tua/absensi');
$queryNis = '?nis=' . rawurlencode($nis);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Absensi - SiPantau') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/absensi.css') ?>">
</head>
<body>

    <header class="absensi-header">
        <div class="absensi-brand">
            <img
                src="<?= base_url('assets/images/sipantau-logo.png') ?>"
                alt="Logo SiPantau"
            >

            <div class="absensi-brand-text">
                <h1>SiPantau</h1>
                <p>Sistem Pemantauan Akademik dan Perilaku Siswa</p>
            </div>
        </div>
    </header>

    <main class="absensi-container">

        <div class="absensi-identitas">
            <span class="identitas-ikon">👤</span>
            <span><?= $aman($namaSiswa) ?> - <?= $aman($namaKelas) ?></span>
        </div>

        <section class="absensi-heading">
            <h2>Riwayat Absensi Siswa</h2>
            <p>
                Pantau kehadiran dan riwayat ketidakhadiran anak di sekolah.
            </p>
        </section>

        <?php if (!empty($apiError)): ?>
            <div class="absensi-alert">
                <?= $aman($apiError) ?>
            </div>
        <?php endif; ?>

        <section class="absensi-ringkasan">
            <h3>Ringkasan Ketidakhadiran</h3>

            <div class="ringkasan-grid">

                <a
                    href="<?= $urlDasar . $queryNis . '&kategori=penuh' ?>"
                    class="ringkasan-card <?= $filterRiwayat === 'penuh' ? 'terpilih' : '' ?>"
                >
                    <span class="ringkasan-judul">
                        Hari Tidak Hadir Penuh
                    </span>

                    <div class="ringkasan-angka">
                        <span class="ringkasan-ikon">📅</span>
                        <strong><?= $totalHariTidakHadir ?></strong>
                        <span>hari</span>
                    </div>

                    <span class="ringkasan-petunjuk">
                        <?= $filterRiwayat === 'penuh'
                            ? 'Ketuk untuk menutup filter'
                            : 'Ketuk untuk melihat riwayat' ?>
                    </span>
                </a>

                <a
                    href="<?= $urlDasar . $queryNis . '&kategori=sebagian' ?>"
                    class="ringkasan-card <?= $filterRiwayat === 'sebagian' ? 'terpilih' : '' ?>"
                >
                    <span class="ringkasan-judul">
                        Jam Pelajaran Tidak Hadir
                    </span>

                    <div class="ringkasan-angka">
                        <span class="ringkasan-ikon">📚</span>
                        <strong><?= $totalJamTidakHadir ?></strong>
                        <span>jam</span>
                    </div>

                    <span class="ringkasan-petunjuk">
                        <?= $filterRiwayat === 'sebagian'
                            ? 'Ketuk untuk menutup filter'
                            : 'Ketuk untuk melihat riwayat' ?>
                    </span>
                </a>

            </div>

            <p class="absensi-catatan">
                * Data yang belum lengkap tidak dimasukkan ke dalam ringkasan.
            </p>
        </section>

        <section class="absensi-riwayat">
            <h3>Riwayat Ketidakhadiran</h3>

            <?php if ($filterRiwayat === null): ?>

                <div class="absensi-petunjuk">
                    <div class="petunjuk-ikon">☝️</div>
                    <strong>Pilih kategori ketidakhadiran</strong>
                    <p>
                        Ketuk kartu Hari Tidak Hadir Penuh atau Jam Pelajaran
                        Tidak Hadir untuk melihat riwayat sesuai kategori.
                    </p>
                </div>

            <?php elseif (empty($riwayatTerpilih)): ?>

                <div class="absensi-kosong">
                    <div class="kosong-ikon">📅</div>
                    <p>Belum ada riwayat ketidakhadiran.</p>
                </div>

            <?php else: ?>

                <div class="riwayat-daftar">

                    <?php foreach ($riwayatTerpilih as $index => $item): ?>

                        <?php
                        $tanggalModal = 'rincian-absensi-' . $index;

                        if ($item['tidakHadirPenuh']) {
                            $keterangan = 'Tidak hadir penuh';
                            $kelasStatus = 'status-merah';
                        } else {
                            $keterangan = $item['jumlahJamTidakHadir']
                                . ' jam pelajaran tidak hadir';
                            $kelasStatus = 'status-biru';
                        }
                        ?>

                        <button
                            type="button"
                            class="riwayat-card"
                            onclick="bukaRincian('<?= $tanggalModal ?>')"
                        >
                            <span class="riwayat-ikon">📅</span>

                            <span class="riwayat-informasi">
                                <strong>
                                    <?= $aman($formatTanggal($item['tanggal'])) ?>
                                </strong>

                                <span class="<?= $kelasStatus ?>">
                                    <?= $aman($keterangan) ?>
                                </span>
                            </span>

                            <span class="riwayat-panah">›</span>
                        </button>

                        <div
                            class="modal-overlay"
                            id="<?= $tanggalModal ?>"
                            onclick="tutupRincianJikaLatar(event, '<?= $tanggalModal ?>')"
                        >
                            <div class="modal-konten">

                                <button
                                    type="button"
                                    class="modal-tutup"
                                    onclick="tutupRincian('<?= $tanggalModal ?>')"
                                    aria-label="Tutup"
                                >
                                    &times;
                                </button>

                                <div class="modal-handle"></div>

                                <h3>Rincian Ketidakhadiran</h3>

                                <p class="modal-tanggal">
                                    <?= $aman($formatTanggal($item['tanggal'])) ?>
                                </p>

                                <?php if (empty($item['rincian'])): ?>

                                    <div class="modal-kosong">
                                        Tidak ada rincian jadwal yang dapat ditampilkan.
                                    </div>

                                <?php else: ?>

                                    <div class="modal-daftar">

                                        <?php foreach ($item['rincian'] as $rincian): ?>

                                            <?php
                                            $status = (string) ($rincian['status'] ?? '');
                                            $statusNormal = $normalStatus($status);

                                            $kelasStatusRincian = match ($statusNormal) {
                                                'sakit' => 'status-oranye',
                                                'izin' => 'status-biru',
                                                'alpa' => 'status-merah',
                                                default => ''
                                            };

                                            $namaMapel = $rincian['jadwal']['mapel']['namaMapel']
                                                ?? 'Mata pelajaran tidak tersedia';

                                            $jam = $rincian['jadwal']['jam'] ?? '-';
                                            $keteranganRincian = $rincian['keterangan'] ?? '';
                                            ?>

                                            <div class="modal-item">

                                                <div class="modal-item-ikon">
                                                    <?php if ($statusNormal === 'sakit'): ?>
                                                        ✚
                                                    <?php elseif ($statusNormal === 'izin'): ?>
                                                        ✓
                                                    <?php else: ?>
                                                        !
                                                    <?php endif; ?>
                                                </div>

                                                <div class="modal-item-info">
                                                    <strong><?= $aman($namaMapel) ?></strong>

                                                    <span>Jam: <?= $aman($jam) ?></span>

                                                    <span class="<?= $kelasStatusRincian ?>">
                                                        Status: <?= $aman($status) ?>
                                                    </span>

                                                    <?php if (trim((string) $keteranganRincian) !== ''): ?>
                                                        <span>
                                                            Keterangan:
                                                            <?= $aman($keteranganRincian) ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>

                                            </div>

                                        <?php endforeach; ?>

                                    </div>

                                <?php endif; ?>

                                <button
                                    type="button"
                                    class="modal-tombol-tutup"
                                    onclick="tutupRincian('<?= $tanggalModal ?>')"
                                >
                                    Tutup
                                </button>

                            </div>
                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>
        </section>

    </main>

   <nav class="bottom-nav">
        <a
            href="<?= site_url('orang-tua/dashboard') . $queryNis ?>"
            class="nav-item"
        >
            <span>⌂</span>
            <small>Beranda</small>
        </a>
    </nav>

    <script>
        function bukaRincian(id) {
            const modal = document.getElementById(id);

            if (modal) {
                modal.classList.add('aktif');
                document.body.classList.add('modal-terbuka');
            }
        }

        function tutupRincian(id) {
            const modal = document.getElementById(id);

            if (modal) {
                modal.classList.remove('aktif');
                document.body.classList.remove('modal-terbuka');
            }
        }

        function tutupRincianJikaLatar(event, id) {
            if (event.target.id === id) {
                tutupRincian(id);
            }
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.modal-overlay.aktif')
                    .forEach(function(modal) {
                        modal.classList.remove('aktif');
                    });

                document.body.classList.remove('modal-terbuka');
            }
        });
    </script>

</body>
</html>
