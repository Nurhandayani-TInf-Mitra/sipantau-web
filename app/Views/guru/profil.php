<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Profil Guru - SiPantau') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="guru-profile-page">

<?php
    // Mengambil pesan notifikasi
    $pesanSuccess = session()->getFlashdata('success');
    $pesanError = session()->getFlashdata('error');

    // Menyiapkan data guru
    $dataGuru = $guru ?? [];

    // Menyiapkan daftar mata pelajaran
    $daftarMapel = $mataPelajaran ?? [];
?>

<!-- ===================================== -->
<!-- HEADER DAN HAMBURGER MENU -->
<!-- ===================================== -->

<header class="header admin-header guru-header">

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

    <button
        type="button"
        class="hamburger-button"
        id="guruMenuButton"
        aria-label="Buka menu navigasi"
        aria-expanded="false"
        aria-controls="guruMenu">

        <i class="bi bi-list"></i>

    </button>

    <nav class="admin-menu guru-menu" id="guruMenu">

        <a href="<?= site_url('guru/dashboard') ?>">
            <i class="bi bi-house"></i>
            Dashboard
        </a>

        <a href="<?= site_url('guru/siswa') ?>">
            <i class="bi bi-mortarboard"></i>
            Siswa
        </a>

        <a href="<?= site_url('guru/kelas') ?>">
            <i class="bi bi-building"></i>
            Kelas
        </a>

        <a href="<?= site_url('guru/jadwal') ?>">
            <i class="bi bi-calendar-week"></i>
            Jadwal Mengajar
        </a>

        <a href="<?= site_url('guru/tugas') ?>">
            <i class="bi bi-journal-text"></i>
            Tugas
        </a>

        <a href="<?= site_url('guru/nilai') ?>">
            <i class="bi bi-bar-chart"></i>
            Nilai
        </a>

        <a href="<?= site_url('guru/absensi') ?>">
            <i class="bi bi-calendar-check"></i>
            Absensi
        </a>

        <a href="<?= site_url('guru/perilaku') ?>">
            <i class="bi bi-clipboard2-check"></i>
            Perilaku
        </a>

        <a href="<?= site_url('guru/profil') ?>" class="active">
            <i class="bi bi-person-circle"></i>
            Profil
        </a>

        <a
            href="<?= site_url('logout') ?>"
            onclick="return confirm('Apakah Anda yakin ingin keluar?')">

            <i class="bi bi-box-arrow-right"></i>
            Logout

        </a>

    </nav>

</header>


<!-- ===================================== -->
<!-- TOMBOL GANTI PASSWORD -->
<!-- ===================================== -->

<div class="profile-action">

    <a
        href="<?= site_url('guru/ganti-password') ?>"
        class="password-button">

        <span class="password-icon">🔒</span>
        Ganti Password

    </a>

</div>


<!-- ===================================== -->
<!-- KONTEN PROFIL -->
<!-- ===================================== -->

<main class="dashboard-container">

    <!-- Notifikasi Berhasil -->
    <?php if (!empty($pesanSuccess)): ?>

        <div class="alert-success">
            <?= esc($pesanSuccess) ?>
        </div>

    <?php endif; ?>


    <!-- Notifikasi Error -->
    <?php if (!empty($pesanError)): ?>

        <div class="alert-error">
            <?= esc($pesanError) ?>
        </div>

    <?php endif; ?>


    <!-- Error dari API -->
    <?php if (!empty($apiError)): ?>

        <div class="alert-error">
            <?= esc($apiError) ?>
        </div>

    <?php endif; ?>


    <section class="profile-section">

        <!-- ===================================== -->
        <!-- FOTO PROFIL DAN USERNAME -->
        <!-- ===================================== -->

        <div class="profile-header">

            <div class="profile-avatar">
                <span>👤</span>
            </div>

            <h2>
                <?= esc($dataGuru['user']['username'] ?? $username ?? '-') ?>
            </h2>

        </div>


        <!-- ===================================== -->
        <!-- DATA GURU -->
        <!-- ===================================== -->

        <div class="profile-data-section">

            <h3>Data Guru</h3>

            <div class="profile-divider"></div>


            <?php if (!empty($dataGuru)): ?>

                <div class="profile-info-row">

                    <div class="profile-label">
                        Nama Lengkap
                    </div>

                    <div class="profile-value">
                        : <?= esc($dataGuru['namaGuru'] ?? '-') ?>
                    </div>

                </div>


                <div class="profile-info-row">

                    <div class="profile-label">
                        ID Guru
                    </div>

                    <div class="profile-value">
                        : <?= esc($dataGuru['idGuru'] ?? '-') ?>
                    </div>

                </div>


                <div class="profile-info-row">

                    <div class="profile-label">
                        NIP
                    </div>

                    <div class="profile-value">
                        : <?= esc($dataGuru['nip'] ?? '-') ?>
                    </div>

                </div>


                <div class="profile-info-row">

                    <div class="profile-label">
                        Alamat
                    </div>

                    <div class="profile-value">
                        : <?= esc($dataGuru['alamat'] ?? '-') ?>
                    </div>

                </div>


                <div class="profile-info-row">

                    <div class="profile-label">
                        No. HP
                    </div>

                    <div class="profile-value">
                        : <?= esc($dataGuru['noHp'] ?? '-') ?>
                    </div>

                </div>


                <div class="profile-info-row">

                    <div class="profile-label">
                        Username
                    </div>

                    <div class="profile-value">
                        : <?= esc($dataGuru['user']['username'] ?? '-') ?>
                    </div>

                </div>


                <div class="profile-info-row">

                    <div class="profile-label">
                        Role
                    </div>

                    <div class="profile-value">
                        : <?= esc($dataGuru['user']['role'] ?? 'Guru') ?>
                    </div>

                </div>

            <?php else: ?>

                <p>Data Guru tidak ditemukan.</p>

            <?php endif; ?>

        </div>


        <!-- ===================================== -->
        <!-- MATA PELAJARAN YANG DIAMPU -->
        <!-- ===================================== -->

        <div class="profile-data-section">

            <h3>Mata Pelajaran yang Diampu</h3>

            <div class="profile-divider"></div>


            <?php if (!empty($daftarMapel)): ?>

                <div class="profile-subject-list">

                    <?php foreach ($daftarMapel as $mapel): ?>

                        <div class="profile-subject-item">

                            <span>📚</span>

                            <?= esc($mapel) ?>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <p>Belum ada mata pelajaran yang ditugaskan.</p>

            <?php endif; ?>

        </div>

    </section>

</main>


<!-- ===================================== -->
<!-- JAVASCRIPT HAMBURGER MENU -->
<!-- ===================================== -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const hamburgerButton = document.getElementById('guruMenuButton');
    const guruMenu = document.getElementById('guruMenu');

    // Pastikan elemen tersedia
    if (!hamburgerButton || !guruMenu) {
        return;
    }

    // Fungsi membuka dan menutup menu
    hamburgerButton.addEventListener('click', function (event) {

        event.stopPropagation();

        const menuTerbuka = guruMenu.classList.toggle('show');

        hamburgerButton.setAttribute('aria-expanded', menuTerbuka);

        hamburgerButton.setAttribute(
            'aria-label',
            menuTerbuka ? 'Tutup menu navigasi' : 'Buka menu navigasi'
        );

        const icon = hamburgerButton.querySelector('i');

        icon.className = menuTerbuka
            ? 'bi bi-x-lg'
            : 'bi bi-list';

    });


    // Menutup menu ketika mengeklik area di luar menu
    document.addEventListener('click', function (event) {

        if (
            !guruMenu.contains(event.target) &&
            !hamburgerButton.contains(event.target)
        ) {

            guruMenu.classList.remove('show');

            hamburgerButton.setAttribute('aria-expanded', 'false');

            hamburgerButton.setAttribute(
                'aria-label',
                'Buka menu navigasi'
            );

            hamburgerButton.querySelector('i').className = 'bi bi-list';

        }

    });


    // Menutup menu menggunakan tombol Escape
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            guruMenu.classList.remove('show');

            hamburgerButton.setAttribute('aria-expanded', 'false');

            hamburgerButton.setAttribute(
                'aria-label',
                'Buka menu navigasi'
            );

            hamburgerButton.querySelector('i').className = 'bi bi-list';

        }

    });

});

</script>

</body>
</html>
