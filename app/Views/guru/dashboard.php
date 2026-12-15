<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="guru-dashboard-page">

<header class="header admin-header guru-header">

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
        id="guruMenuButton"
        aria-label="Buka menu navigasi"
        aria-expanded="false"
        aria-controls="guruMenu">
        <i class="bi bi-list"></i>
    </button>

    <nav class="admin-menu guru-menu" id="guruMenu">

        <a href="<?= site_url('guru/dashboard') ?>" class="active">
            <i class="bi bi-house"></i> Dashboard
        </a>

        <a href="<?= site_url('guru/siswa') ?>">
            <i class="bi bi-mortarboard"></i> Siswa
        </a>

        <a href="<?= site_url('guru/kelas') ?>">
            <i class="bi bi-building"></i> Kelas
        </a>

        <a href="<?= site_url('guru/jadwal') ?>">
            <i class="bi bi-calendar-week"></i> Jadwal Mengajar
        </a>

        <a href="<?= site_url('guru/tugas') ?>">
            <i class="bi bi-journal-text"></i> Tugas
        </a>

        <a href="<?= site_url('guru/nilai') ?>">
            <i class="bi bi-bar-chart"></i> Nilai
        </a>

        <a href="<?= site_url('guru/absensi') ?>">
            <i class="bi bi-calendar-check"></i> Absensi
        </a>

        <a href="<?= site_url('guru/perilaku') ?>">
            <i class="bi bi-clipboard2-check"></i> Perilaku
        </a>

        <a href="<?= site_url('guru/profil') ?>">
            <i class="bi bi-person-circle"></i> Profil
        </a>

        <a href="<?= site_url('logout') ?>"
           onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>

    </nav>

</header>

<main class="dashboard-container">

    <div class="parent-info">
        <div class="parent-avatar">👤</div>

        <div class="parent-text">
            <p class="parent-name">
                <?= esc($username ?? 'Guru') ?>
            </p>
            <p class="parent-id">Guru</p>
        </div>
    </div>

    <section class="menu-section">

        <h3>Menu Pengelolaan</h3>

        <div class="menu-grid">

            <a href="<?= site_url('guru/jadwal') ?>" class="menu-card menu-perilaku">
                <span>🗓️</span>
                <strong>Jadwal Mengajar</strong>
            </a>

            <a href="<?= site_url('guru/kelas') ?>" class="menu-card menu-nilai">
                <span>🏫</span>
                <strong>Data Kelas</strong>
            </a>

            <a href="<?= site_url('guru/siswa') ?>" class="menu-card menu-nilai">
                <span>👨‍🎓</span>
                <strong>Data Siswa</strong>
            </a>

            <a href="<?= site_url('guru/tugas') ?>" class="menu-card menu-tugas">
                <span>📋</span>
                <strong>Data Tugas</strong>
            </a>

            <a href="<?= site_url('guru/nilai') ?>" class="menu-card menu-nilai">
                <span>📊</span>
                <strong>Data Nilai</strong>
            </a>

            <a href="<?= site_url('guru/absensi') ?>" class="menu-card menu-absensi">
                <span>📅</span>
                <strong>Data Absensi</strong>
            </a>

            <a href="<?= site_url('guru/perilaku') ?>" class="menu-card menu-perilaku">
                <span>🧠</span>
                <strong>Data Perilaku</strong>
            </a>

            <a href="<?= site_url('guru/profil') ?>" class="menu-card menu-nilai">
                <span>👤</span>
                <strong>Profil Guru</strong>
            </a>

        </div>

    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const hamburgerButton = document.getElementById('guruMenuButton');
    const guruMenu = document.getElementById('guruMenu');

    // Memastikan elemen navigasi tersedia.
    if (!hamburgerButton || !guruMenu) {
        return;
    }

    const icon = hamburgerButton.querySelector('i');

    // Fungsi membuka dan menutup hamburger.
    function aturMenu(status) {

        guruMenu.classList.toggle('show', status);

        hamburgerButton.setAttribute('aria-expanded', String(status));

        hamburgerButton.setAttribute(
            'aria-label',
            status ? 'Tutup menu navigasi' : 'Buka menu navigasi'
        );

        if (icon) {
            icon.className = status ? 'bi bi-x-lg' : 'bi bi-list';
        }
    }

    // Klik tombol hamburger.
    hamburgerButton.addEventListener('click', function (event) {

        event.stopPropagation();

        const menuTerbuka =
            guruMenu.classList.contains('show');

        aturMenu(!menuTerbuka);
    });

    // Klik salah satu tautan di hamburger.
    guruMenu.querySelectorAll('a').forEach(function (link) {

        link.addEventListener('click', function () {
            aturMenu(false);
        });

    });

    // Klik area di luar hamburger.
    document.addEventListener('click', function (event) {

        if (
            !guruMenu.contains(event.target) &&
            !hamburgerButton.contains(event.target)
        ) {
            aturMenu(false);
        }

    });

    // Menekan tombol Escape.
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            aturMenu(false);
        }

    });

});
</script>

</body>
</html>
