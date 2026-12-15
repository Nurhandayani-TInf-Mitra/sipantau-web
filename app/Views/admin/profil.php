<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<header class="header admin-header">
    <div class="brand">
        <img src="<?= base_url('assets/images/sipantau-logo.png') ?>" alt="Logo SiPantau">
        <div>
            <h1>SiPantau</h1>
            <p>Sistem Pemantauan Akademik dan Perilaku Siswa</p>
        </div>
    </div>

    <button
        type="button"
        class="hamburger-button"
        id="hamburgerButton"
        aria-label="Buka menu navigasi"
        aria-expanded="false"
        aria-controls="adminMenu"
    >
        <i class="bi bi-list"></i>
    </button>

<nav class="admin-menu" id="adminMenu">
    <a href="<?= site_url('admin/dashboard') ?>">
            <i class="bi bi-house"></i>
            Dashboard
        </a>

        <a href="<?= site_url('admin/pengguna') ?>">
            <i class="bi bi-people"></i>
            Pengguna
        </a>

        <a href="<?= site_url('admin/siswa') ?>">
            <i class="bi bi-mortarboard"></i>
            Siswa
        </a>

        <a href="<?= site_url('admin/orang-tua') ?>">
            <i class="bi bi-person-hearts"></i>
            Orang Tua
        </a>

        <a href="<?= site_url('admin/guru') ?>">
            <i class="bi bi-person-workspace"></i>
            Guru
        </a>

        <a href="<?= site_url('admin/kelas') ?>">
            <i class="bi bi-building"></i>
            Kelas
        </a>

        <a href="<?= site_url('admin/mata-pelajaran') ?>">
            <i class="bi bi-book"></i>
            Mata Pelajaran
        </a>

        <a href="<?= site_url('admin/jadwal') ?>">
            <i class="bi bi-calendar-week"></i>
            Jadwal Mengajar
        </a>

        <a href="<?= site_url('admin/tugas') ?>">
            <i class="bi bi-journal-text"></i>
            Tugas
        </a>

        <a href="<?= site_url('admin/nilai') ?>">
            <i class="bi bi-bar-chart"></i>
            Nilai
        </a>

        <a href="<?= site_url('admin/absensi') ?>">
            <i class="bi bi-calendar-check"></i>
            Absensi
        </a>

        <a href="<?= site_url('admin/perilaku') ?>">
            <i class="bi bi-clipboard2-check"></i>
            Perilaku
        </a>

        <a href="<?= site_url('admin/profil') ?>" class="active">
            <i class="bi bi-person-circle"></i>
            Profil
        </a>

        <a href="<?= site_url('logout') ?>"
           onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>
</nav>
</header>

<!-- Tombol Ganti Password -->
<div class="profile-action">
    <a href="<?= site_url('admin/ganti-password') ?>" class="password-button">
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

    <section class="profile-section">

        <div class="profile-header">
            <div class="profile-avatar">
                <span>👤</span>
            </div>

            <h2><?= esc($username ?? '-') ?></h2>
        </div>

        <div class="profile-data-section">
            <h3>Informasi Akun</h3>
            <div class="profile-divider"></div>

            <div class="profile-info-row">
                <div class="profile-label">Username</div>
                <div class="profile-value">
                    : <?= esc($username ?? '-') ?>
                </div>
            </div>

            <div class="profile-info-row">
                <div class="profile-label">Role</div>
                <div class="profile-value">
                    : Administrator
                </div>
            </div>
        </div>

    </section>

</main>

<script>

// Hamburger Menu
const hamburgerButton = document.getElementById('hamburgerButton');
    const adminMenu = document.getElementById('adminMenu');

    hamburgerButton.addEventListener('click', function () {
        const menuTerbuka = adminMenu.classList.toggle('show');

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

    // Tutup menu ketika pengguna mengeklik area di luar menu
    document.addEventListener('click', function (event) {
        if (
            !adminMenu.contains(event.target) &&
            !hamburgerButton.contains(event.target)
        ) {
            adminMenu.classList.remove('show');
            hamburgerButton.setAttribute('aria-expanded', 'false');
            hamburgerButton.setAttribute('aria-label', 'Buka menu navigasi');

            hamburgerButton.querySelector('i').className = 'bi bi-list';
        }
    });
</script>

</body>
</html>
