<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
</head>
<body>

<header class="header">
    <div class="brand">
        <img src="<?= base_url('assets/images/sipantau-logo.png') ?>" alt="Logo SiPantau">
        <div>
            <h1>SiPantau</h1>
            <p>Sistem Pemantauan Akademik dan Perilaku Siswa</p>
        </div>
    </div>
</header>

<!-- Tombol Ganti Password berada di luar kontainer utama -->
<div class="profile-action">
    <a href="<?= site_url('orang-tua/ganti-password') ?>" class="password-button">
        <span class="password-icon">🔒</span>
        Ganti Password
    </a>
</div>

<main class="dashboard-container">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($apiError)): ?>
        <div class="alert-error"><?= esc($apiError) ?></div>
    <?php endif; ?>

    <section class="profile-section">

        <!-- FOTO PROFIL DAN USERNAME -->
        <div class="profile-header">
            <div class="profile-avatar">
                <span>👤</span>
            </div>

            <h2><?= esc($username ?? '-') ?></h2>
        </div>

        <!-- DATA ORANG TUA -->
        <div class="profile-data-section">
            <h3>Data Orang Tua</h3>
            <div class="profile-divider"></div>

            <?php if ($orangTua !== null): ?>

                <div class="profile-info-row">
                    <div class="profile-label">Nama Lengkap</div>
                    <div class="profile-value">
                        : <?= esc($orangTua['namaOrtu'] ?? '-') ?>
                    </div>
                </div>

                <div class="profile-info-row">
                    <div class="profile-label">ID Orang Tua</div>
                    <div class="profile-value">
                        : <?= esc($orangTua['idOrtu'] ?? '-') ?>
                    </div>
                </div>

                <div class="profile-info-row">
                    <div class="profile-label">Alamat</div>
                    <div class="profile-value">
                        : <?= esc($orangTua['alamat'] ?? '-') ?>
                    </div>
                </div>

                <div class="profile-info-row">
                    <div class="profile-label">No. HP</div>
                    <div class="profile-value">
                        : <?= esc($orangTua['noHp'] ?? '-') ?>
                    </div>
                </div>

            <?php else: ?>
                <p>Data orang tua tidak ditemukan.</p>
            <?php endif; ?>
        </div>

        <!-- DATA ANAK -->
        <div class="profile-data-section">
            <h3>Data Anak</h3>
            <div class="profile-divider"></div>

            <?php if (empty($daftarSiswa)): ?>

                <p>Belum ada data anak yang terhubung.</p>

            <?php else: ?>

                <?php foreach ($daftarSiswa as $siswa): ?>
                    <article class="profile-child-card">

                        <h4><?= esc($siswa['namaSiswa'] ?? '-') ?></h4>

                        <p>NIS : <?= esc($siswa['nis'] ?? '-') ?></p>

                        <p>NISN : <?= esc($siswa['nisn'] ?? '-') ?></p>

                        <p>Kelas : <?= esc($siswa['kelas']['namaKelas'] ?? '-') ?></p>

                    </article>
                <?php endforeach; ?>

            <?php endif; ?>
        </div>

    </section>

</main>

<nav class="bottom-nav">
    <a href="<?= site_url('orang-tua/dashboard') ?>" class="nav-item">
        <span>⌂</span>
        <small>Beranda</small>
    </a>

    <a href="<?= site_url('orang-tua/profil') ?>" class="nav-item active">
        <span>👤</span>
        <small>Profil</small>
    </a>

    <a href="<?= site_url('logout') ?>" class="nav-item nav-logout"
       onclick="return confirm('Apakah Anda yakin ingin logout?')">
        <span>↪</span>
        <small>Logout</small>
    </a>
</nav>

</body>
</html>