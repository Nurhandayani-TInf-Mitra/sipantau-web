<?php
// Mengubah string tanggal YYYY-MM-DD menjadi objek tanggal.
$parseTanggal = function ($tanggal) {
    if (empty($tanggal)) {
        return null;
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal);

    if ($date === false) {
        return null;
    }

    $errors = DateTimeImmutable::getLastErrors();

    if (
        $errors !== false &&
        ($errors['warning_count'] > 0 || $errors['error_count'] > 0)
    ) {
        return null;
    }

    return $date;
};

$hariIni = new DateTimeImmutable('today');

// Pisahkan tugas aktif dan riwayat.
$tugasAktif = [];
$riwayatTugas = [];

foreach ($daftarTugas as $tugas) {
    $deadline = $parseTanggal($tugas['deadline'] ?? '');

    // Deadline tidak valid dianggap sebagai riwayat,
    // mengikuti perilaku halaman Flutter.
    if ($deadline === null || $deadline <= $hariIni) {
        $riwayatTugas[] = $tugas;
    } else {
        $tugasAktif[] = $tugas;
    }
}

// Tugas aktif: deadline terdekat lebih dahulu.
usort($tugasAktif, function ($a, $b) use ($parseTanggal) {
    $tanggalA = $parseTanggal($a['deadline'] ?? '');
    $tanggalB = $parseTanggal($b['deadline'] ?? '');

    if ($tanggalA === null && $tanggalB === null) return 0;
    if ($tanggalA === null) return 1;
    if ($tanggalB === null) return -1;

    return $tanggalA <=> $tanggalB;
});

// Riwayat: deadline terbaru lebih dahulu.
usort($riwayatTugas, function ($a, $b) use ($parseTanggal) {
    $tanggalA = $parseTanggal($a['deadline'] ?? '');
    $tanggalB = $parseTanggal($b['deadline'] ?? '');

    if ($tanggalA === null && $tanggalB === null) return 0;
    if ($tanggalA === null) return 1;
    if ($tanggalB === null) return -1;

    return $tanggalB <=> $tanggalA;
});

// Format tanggal ke bahasa Indonesia.
$formatTanggal = function ($tanggal) use ($parseTanggal) {
    $date = $parseTanggal($tanggal);

    if ($date === null) {
        return 'Tidak ditentukan';
    }

    $namaBulan = [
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

    return $date->format('j') . ' ' .
        $namaBulan[(int) $date->format('n')] . ' ' .
        $date->format('Y');
};
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/tugas.css') ?>">
</head>
<body>

<header class="header">
    <div class="brand">
        <img
            src="<?= base_url('assets/images/sipantau-logo.png') ?>"
            alt="Logo SiPantau"
        >
        <div>
            <h1>SiPantau</h1>
            <p>Sistem Pemantauan Akademik dan Perilaku Siswa</p>
        </div>
    </div>
</header>

<main class="dashboard-container tugas-container">

    <?php if (!empty($apiError)): ?>
        <div class="alert-error"><?= esc($apiError) ?></div>
    <?php endif; ?>

    <!-- Identitas anak yang sedang dipantau -->
    <div class="tugas-identitas">
        <span class="tugas-avatar">👤</span>
        <span>
            <?= esc($siswaTerpilih['namaSiswa'] ?? '-') ?>
            -
            <?= esc($siswaTerpilih['kelas']['namaKelas'] ?? '-') ?>
        </span>
    </div>

    <!-- Judul halaman -->
    <section class="tugas-heading">
        <h2>Daftar Tugas Siswa</h2>
        <p>Cek dan pantau tugas anak Anda di sini.</p>
    </section>

    <!-- Panel utama -->
    <section class="tugas-panel">

        <!-- Tombol kategori -->
        <div class="tugas-kategori">
            <button
                type="button"
                class="kategori-button aktif kategori-aktif"
                id="btnAktif"
                onclick="tampilkanKategori('aktif')"
            >
                <span>◷</span>
                <strong>Belum Lewat<br>Batas Waktu</strong>
            </button>

            <button
                type="button"
                class="kategori-button kategori-riwayat"
                id="btnRiwayat"
                onclick="tampilkanKategori('riwayat')"
            >
                <span>◷</span>
                <strong>Riwayat<br>Tugas</strong>
            </button>
        </div>

        <!-- Daftar tugas yang belum lewat deadline -->
        <div class="daftar-tugas" id="panelAktif">

            <?php if (empty($tugasAktif)): ?>

                <div class="tugas-kosong">
                    <div class="tugas-kosong-icon">📋</div>
                    <p>Tidak ada tugas dengan deadline mulai besok.</p>
                    <small>Belum ada tugas yang perlu dipantau pada kategori ini.</small>
                </div>

            <?php else: ?>

                <?php foreach ($tugasAktif as $tugas): ?>
                    <article class="tugas-card">

                        <h3>
                            <?= esc(
                                trim($tugas['mapel']['namaMapel'] ?? '') !== ''
                                    ? $tugas['mapel']['namaMapel']
                                    : 'Mata Pelajaran Tidak Diketahui'
                            ) ?>
                        </h3>

                        <div class="tugas-info">
                            <span class="tugas-label">Judul Tugas</span>
                            <span class="tugas-titik">:</span>
                            <span class="tugas-value">
                                <?= esc(
                                    trim($tugas['judulTugas'] ?? '') !== ''
                                        ? $tugas['judulTugas']
                                        : 'Tanpa judul'
                                ) ?>
                            </span>
                        </div>

                        <div class="tugas-info">
                            <span class="tugas-label">Deskripsi Tugas</span>
                            <span class="tugas-titik">:</span>
                            <span class="tugas-value">
                                <?= esc(
                                    trim($tugas['deskripsi'] ?? '') !== ''
                                        ? $tugas['deskripsi']
                                        : 'Tidak ada deskripsi'
                                ) ?>
                            </span>
                        </div>

                        <div class="tugas-deadline">
                            <strong>Batas Waktu :</strong>
                            <span class="deadline-aktif">
                                <?= esc($formatTanggal($tugas['deadline'] ?? '')) ?>
                            </span>
                        </div>

                    </article>
                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <!-- Daftar riwayat tugas -->
        <div class="daftar-tugas" id="panelRiwayat" hidden>

            <?php if (empty($riwayatTugas)): ?>

                <div class="tugas-kosong">
                    <div class="tugas-kosong-icon">◷</div>
                    <p>Belum ada riwayat tugas.</p>
                    <small>Riwayat tugas akan ditampilkan di sini.</small>
                </div>

            <?php else: ?>

                <?php foreach ($riwayatTugas as $tugas): ?>
                    <article class="tugas-card">

                        <h3>
                            <?= esc(
                                trim($tugas['mapel']['namaMapel'] ?? '') !== ''
                                    ? $tugas['mapel']['namaMapel']
                                    : 'Mata Pelajaran Tidak Diketahui'
                            ) ?>
                        </h3>

                        <div class="tugas-info">
                            <span class="tugas-label">Judul Tugas</span>
                            <span class="tugas-titik">:</span>
                            <span class="tugas-value">
                                <?= esc(
                                    trim($tugas['judulTugas'] ?? '') !== ''
                                        ? $tugas['judulTugas']
                                        : 'Tanpa judul'
                                ) ?>
                            </span>
                        </div>

                        <div class="tugas-info">
                            <span class="tugas-label">Deskripsi Tugas</span>
                            <span class="tugas-titik">:</span>
                            <span class="tugas-value">
                                <?= esc(
                                    trim($tugas['deskripsi'] ?? '') !== ''
                                        ? $tugas['deskripsi']
                                        : 'Tidak ada deskripsi'
                                ) ?>
                            </span>
                        </div>

                        <div class="tugas-deadline">
                            <strong>Batas Waktu :</strong>
                            <span class="deadline-riwayat">
                                <?= esc($formatTanggal($tugas['deadline'] ?? '')) ?>
                            </span>
                        </div>

                        <div class="tugas-status">
                            Lewat Batas Waktu
                        </div>

                    </article>
                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </section>

</main>

<nav class="bottom-nav">
    <a
        href="<?= site_url('orang-tua/dashboard') . '?nis=' . rawurlencode($siswaTerpilih['nis']) ?>"
        class="nav-item"
    >
        <span>⌂</span>
        <small>Beranda</small>
    </a>
</nav>

<script>
function tampilkanKategori(kategori) {
    const panelAktif = document.getElementById('panelAktif');
    const panelRiwayat = document.getElementById('panelRiwayat');

    const btnAktif = document.getElementById('btnAktif');
    const btnRiwayat = document.getElementById('btnRiwayat');

    if (kategori === 'aktif') {
        panelAktif.hidden = false;
        panelRiwayat.hidden = true;

        btnAktif.classList.add('aktif');
        btnRiwayat.classList.remove('aktif');
    } else {
        panelAktif.hidden = true;
        panelRiwayat.hidden = false;

        btnAktif.classList.remove('aktif');
        btnRiwayat.classList.add('aktif');
    }
}
</script>

</body>
</html>
