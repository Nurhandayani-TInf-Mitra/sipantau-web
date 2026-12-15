<?php
$nis = (string) ($siswaTerpilih['nis'] ?? '');

// Format tanggal ke bahasa Indonesia.
$formatTanggal = function ($tanggal) {
    if (empty($tanggal)) {
        return 'Tidak ditentukan';
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal);

    if ($date === false) {
        return 'Tidak ditentukan';
    }

    $errors = DateTimeImmutable::getLastErrors();

    if (
        $errors !== false &&
        ($errors['warning_count'] > 0 || $errors['error_count'] > 0)
    ) {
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
    <link rel="stylesheet" href="<?= base_url('assets/css/nilai.css') ?>">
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

    <a
        href="<?= site_url('orang-tua/nilai') . '?nis=' . rawurlencode($nis) ?>"
        class="nilai-kembali"
    >
        ← Kembali
    </a>
</header>

<main class="dashboard-container nilai-container">

    <?php if (!empty($apiError)): ?>
        <div class="alert-error"><?= esc($apiError) ?></div>
    <?php endif; ?>

    <!-- Identitas siswa -->
    <div class="nilai-identitas">
        <span class="nilai-avatar">👤</span>
        <span>
            <?= esc($siswaTerpilih['namaSiswa'] ?? '-') ?>
            -
            <?= esc($siswaTerpilih['kelas']['namaKelas'] ?? '-') ?>
        </span>
    </div>

    <!-- Judul halaman -->
    <section class="nilai-heading">
        <h2>
            <?= esc(
                trim($mapelTerpilih['namaMapel'] ?? '') !== ''
                    ? $mapelTerpilih['namaMapel']
                    : 'Mata Pelajaran'
            ) ?>
        </h2>

        <p>Daftar tugas dan nilai siswa.</p>
    </section>

    <!-- Panel daftar nilai -->
    <section class="nilai-panel">

        <?php if (empty($daftarNilai)): ?>

            <div class="nilai-kosong">
                <div class="nilai-kosong-icon">📋</div>
                <p>Belum ada tugas untuk mata pelajaran ini.</p>
                <small>
                    Daftar tugas dan nilai akan ditampilkan di sini.
                </small>
            </div>

        <?php else: ?>

            <div class="daftar-nilai">

                <?php foreach ($daftarNilai as $tugas): ?>

                    <?php
                    $judul = trim($tugas['judulTugas'] ?? '');
                    $deskripsi = trim($tugas['deskripsi'] ?? '');
                    $nilai = $tugas['nilai'] ?? null;
                    ?>

                    <article class="nilai-card">

                        <h3>
                            <?= esc(
                                $judul !== ''
                                    ? $judul
                                    : 'Tanpa judul'
                            ) ?>
                        </h3>

                        <div class="nilai-info">
                            <span class="nilai-label">Deskripsi Tugas</span>
                            <span class="nilai-titik">:</span>
                            <span class="nilai-value">
                                <?= esc(
                                    $deskripsi !== ''
                                        ? $deskripsi
                                        : 'Tidak ada deskripsi'
                                ) ?>
                            </span>
                        </div>

                        <div class="nilai-info">
                            <span class="nilai-label">Deadline</span>
                            <span class="nilai-titik">:</span>
                            <span class="nilai-value">
                                <?= esc($formatTanggal($tugas['deadline'] ?? '')) ?>
                            </span>
                        </div>

                        <div class="nilai-info nilai-hasil">
                            <span class="nilai-label">Nilai</span>
                            <span class="nilai-titik">:</span>
                            <span class="nilai-value">
                                <?= $nilai !== null && $nilai !== ''
                                    ? esc((string) $nilai)
                                    : '-' ?>
                            </span>
                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

</main>

<nav class="bottom-nav">
    <a
        href="<?= site_url('orang-tua/dashboard') . '?nis=' . rawurlencode($nis) ?>"
        class="nav-item"
    >
        <span>⌂</span>
        <small>Beranda</small>
    </a>
</nav>

</body>
</html>
