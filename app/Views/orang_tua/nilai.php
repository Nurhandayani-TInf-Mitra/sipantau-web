<?php
$nis = (string) ($siswaTerpilih['nis'] ?? '');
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
        <h2>Daftar Mata Pelajaran</h2>
        <p>Pilih mata pelajaran untuk melihat nilai tugas anak.</p>
    </section>

    <!-- Panel daftar mata pelajaran -->
    <section class="nilai-panel">

        <?php if (empty($daftarMapel)): ?>

            <div class="nilai-kosong">
                <div class="nilai-kosong-icon">📚</div>
                <p>Belum ada mata pelajaran pada jadwal kelas siswa.</p>
                <small>
                    Daftar mata pelajaran akan ditampilkan di sini.
                </small>
            </div>

        <?php else: ?>

            <div class="daftar-mapel">

                <?php foreach ($daftarMapel as $mapel): ?>

                    <?php
                    $idMapel = (int) ($mapel['idMapel'] ?? 0);
                    $namaMapel = trim($mapel['namaMapel'] ?? '');
                    ?>

                    <?php if ($idMapel > 0): ?>

                        <a
                            href="<?= site_url('orang-tua/nilai/' . $idMapel) . '?nis=' . rawurlencode($nis) ?>"
                            class="mapel-card"
                        >
                            <span class="mapel-icon">📖</span>

                            <span class="mapel-informasi">
                                <strong>
                                    <?= esc(
                                        $namaMapel !== ''
                                            ? $namaMapel
                                            : 'Mata Pelajaran Tidak Diketahui'
                                    ) ?>
                                </strong>

                                <small>
                                    Ketuk untuk melihat nilai tugas
                                </small>
                            </span>

                            <span class="mapel-panah">›</span>
                        </a>

                    <?php endif; ?>

                <?php endforeach; ?>

            </div>

            <?php
            // Periksa apakah ada mata pelajaran dengan ID valid.
            $adaMapelValid = false;

            foreach ($daftarMapel as $mapel) {
                if ((int) ($mapel['idMapel'] ?? 0) > 0) {
                    $adaMapelValid = true;
                    break;
                }
            }
            ?>

            <?php if (!$adaMapelValid): ?>
                <div class="nilai-kosong">
                    <div class="nilai-kosong-icon">📚</div>
                    <p>Belum ada mata pelajaran yang dapat ditampilkan.</p>
                </div>
            <?php endif; ?>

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
