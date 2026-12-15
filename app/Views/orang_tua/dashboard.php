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

<main class="dashboard-container">

    <?php if (!empty($apiError)): ?>
        <div class="alert-error"><?= esc($apiError) ?></div>
    <?php endif; ?>

    <!-- Informasi Orang Tua -->
    <div class="parent-info">
        <div class="parent-avatar">👤</div>

        <div class="parent-text">
            <?php if ($orangTua !== null): ?>
                <p class="parent-name">
                    <?= esc($orangTua['namaOrtu'] ?? '-') ?>
                </p>

                <p class="parent-id">
                    ID Orang Tua: <?= esc($orangTua['idOrtu'] ?? '-') ?>
                </p>
            <?php else: ?>
                <p>Data orang tua tidak ditemukan.</p>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($daftarSiswa)): ?>

        <!-- Jika belum ada anak yang terhubung -->
        <section class="student-section">
            <h3>Informasi Anak</h3>
            <p>Belum ada data anak yang terhubung dengan akun Anda.</p>
        </section>

    <?php elseif ($siswaTerpilih === null): ?>

        <!-- Jika memiliki lebih dari satu anak dan belum memilih -->
        <section class="student-section">
            <h3>Pilih Anak</h3>
            <p>Silakan pilih anak yang ingin Anda pantau.</p>

            <div class="student-grid">
                <?php foreach ($daftarSiswa as $siswa): ?>

                    <a
                        href="<?= site_url('orang-tua/dashboard') . '?nis=' . rawurlencode($siswa['nis']) ?>"
                        class="student-card student-select-card"
                    >
                        <div class="student-avatar">👤</div>

                        <div class="student-card-info">
                            <h4><?= esc($siswa['namaSiswa'] ?? '-') ?></h4>
                            <p>Kelas: <?= esc($siswa['kelas']['namaKelas'] ?? '-') ?></p>
                            <p>NIS: <?= esc($siswa['nis'] ?? '-') ?></p>
                        </div>

                        <span class="student-arrow">›</span>
                    </a>

                <?php endforeach; ?>
            </div>
        </section>

    <?php else: ?>

        <!-- Informasi anak yang sedang dipantau -->
        <section class="student-section">

            <div class="selected-student-heading">
                <div>
                    <h3>Informasi Anak</h3>
                    <p>Anak yang sedang Anda pantau.</p>
                </div>

                <?php if ($jumlahSiswa > 1): ?>
                    <a
                        href="<?= site_url('orang-tua/dashboard') ?>"
                        class="change-student-button"
                    >
                        <span>↻</span> Pilih Anak
                    </a>
                <?php endif; ?>
            </div>

            <div class="selected-student-card">
                <div class="student-avatar">👤</div>

                <div class="student-card-info">
                    <h4><?= esc($siswaTerpilih['namaSiswa'] ?? '-') ?></h4>
                    <p>Kelas: <?= esc($siswaTerpilih['kelas']['namaKelas'] ?? '-') ?></p>
                    <p>NIS: <?= esc($siswaTerpilih['nis'] ?? '-') ?></p>
                </div>
            </div>

        </section>

        <!-- Menu pemantauan hanya muncul setelah anak terpilih -->
        <section class="menu-section">
            <h3>Menu Pemantauan</h3>

            <div class="menu-grid">
                <a
                    href="<?= site_url('orang-tua/tugas') . '?nis=' . rawurlencode($siswaTerpilih['nis']) ?>"
                    class="menu-card menu-tugas"
                >
                    <span>📋</span>
                    <strong>Tugas</strong>
                </a>

                <a
                    href="<?= site_url('orang-tua/nilai') . '?nis=' . rawurlencode($siswaTerpilih['nis']) ?>"
                    class="menu-card menu-nilai">
                    <span>📊</span>
                    <strong>Nilai</strong>
                </a>

                <a
                    href="<?= site_url('orang-tua/absensi') . '?nis=' . rawurlencode($siswaTerpilih['nis']) ?>"
                    class="menu-card menu-absensi">
                    <span>📅</span>
                    <strong>Absensi</strong>
                </a>

                <a
                    href="<?= site_url('orang-tua/perilaku') . '?nis=' . rawurlencode($siswaTerpilih['nis']) ?>"
                    class="menu-card menu-perilaku">
                    <span>🧠</span>
                    <strong>Perilaku</strong>
                </a>
            </div>
        </section>

    <?php endif; ?>

</main>

<nav class="bottom-nav">
    <a href="<?= site_url('orang-tua/dashboard') ?>" class="nav-item active">
        <span>⌂</span>
        <small>Beranda</small>
    </a>

    <a href="<?= site_url('orang-tua/profil') ?>" class="nav-item">
        <span>👤</span>
        <small>Profil</small>
    </a>
</nav>

</body>
</html>