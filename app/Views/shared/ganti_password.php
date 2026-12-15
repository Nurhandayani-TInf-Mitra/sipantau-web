<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Ganti Password - SiPantau') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >
</head>

<body class="change-password-page">

<?php
    $prefix = $prefix ?? '';

    $pesanError = session()->getFlashdata('error');
    $pesanValidation = session()->getFlashdata('validation');
?>

<!-- ===================================== -->
<!-- HEADER -->
<!-- ===================================== -->

<header class="header admin-header">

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
        id="sharedMenuButton"
        aria-label="Buka menu navigasi"
        aria-expanded="false"
        aria-controls="sharedMenu">
        <i class="bi bi-list"></i>
    </button>

    <nav class="admin-menu" id="sharedMenu">

        <?php if ($prefix === 'guru'): ?>

            <a href="<?= site_url('guru/dashboard') ?>">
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

        <?php elseif ($prefix === 'admin'): ?>

            <a href="<?= site_url('admin/dashboard') ?>">
                <i class="bi bi-house"></i> Dashboard
            </a>
            <a href="<?= site_url('admin/profil') ?>">
                <i class="bi bi-person-circle"></i> Profil
            </a>

        <?php endif; ?>

        <a href="<?= site_url('logout') ?>"
           onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>

    </nav>

</header>

<!-- ===================================== -->
<!-- KONTEN GANTI PASSWORD -->
<!-- ===================================== -->

<main class="dashboard-container">

    <section class="change-password-section">

        <!-- Judul -->
        <div class="change-password-heading">

            <h2>Ganti Password</h2>

            <p>
                Silakan masukkan password lama dan password baru Anda.
            </p>

        </div>


        <!-- Pesan Error dari API -->
        <?php if (!empty($pesanError)): ?>

            <div class="alert-error">
                <?= esc($pesanError) ?>
            </div>

        <?php endif; ?>


        <!-- Pesan Validasi -->
        <?php if (!empty($pesanValidation) && is_array($pesanValidation)): ?>

            <div class="alert-error">

                <?php foreach ($pesanValidation as $pesan): ?>

                    <p><?= esc($pesan) ?></p>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>


        <!-- Form Ganti Password -->
        <form
            action="<?= site_url($prefix . '/ganti-password/proses') ?>"
            method="post"
            class="change-password-form"
        >

            <?= csrf_field() ?>


            <!-- PASSWORD LAMA -->
            <div class="password-field">

                <label for="passwordLama">
                    Password Lama
                </label>

                <div class="password-input-wrapper">

                    <input
                        type="password"
                        id="passwordLama"
                        name="passwordLama"
                        placeholder="Masukkan password lama"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="passwordLama"
                        aria-label="Tampilkan password lama"
                    >
                        <i class="bi bi-eye-slash-fill"></i>
                    </button>

                </div>

            </div>


            <!-- PASSWORD BARU -->
            <div class="password-field">

                <label for="passwordBaru">
                    Password Baru
                </label>

                <div class="password-input-wrapper">

                    <input
                        type="password"
                        id="passwordBaru"
                        name="passwordBaru"
                        placeholder="Masukkan password baru"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="passwordBaru"
                        aria-label="Tampilkan password baru"
                    >
                        <i class="bi bi-eye-slash-fill"></i>
                    </button>

                </div>

            </div>


            <!-- KONFIRMASI PASSWORD -->
            <div class="password-field">

                <label for="konfirmasiPassword">
                    Konfirmasi Password Baru
                </label>

                <div class="password-input-wrapper">

                    <input
                        type="password"
                        id="konfirmasiPassword"
                        name="konfirmasiPassword"
                        placeholder="Masukkan kembali password baru"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="konfirmasiPassword"
                        aria-label="Tampilkan konfirmasi password"
                    >
                        <i class="bi bi-eye-slash-fill"></i>
                    </button>

                </div>

            </div>


            <!-- TOMBOL AKSI -->
            <div class="change-password-actions">

                <a
                    href="<?= site_url($prefix . '/profil') ?>"
                    class="cancel-button"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="save-password-button"
                >
                    Ganti Password
                </button>

            </div>

        </form>

    </section>

</main>


<!-- ===================================== -->
<!-- JAVASCRIPT TAMPILKAN PASSWORD -->
<!-- ===================================== -->

<script>

    // =====================================
// HAMBURGER MENU GURU
// =====================================


document.addEventListener('DOMContentLoaded', function () {

    const hamburgerButton =
        document.getElementById('sharedMenuButton');

    const menu =
        document.getElementById('sharedMenu');

    if (!hamburgerButton || !menu) {
        return;
    }

    function tutupMenu() {
        menu.classList.remove('show');

        hamburgerButton.setAttribute('aria-expanded', 'false');
        hamburgerButton.setAttribute(
            'aria-label',
            'Buka menu navigasi'
        );

        hamburgerButton.querySelector('i').className =
            'bi bi-list';
    }

    hamburgerButton.addEventListener('click', function (event) {
        event.stopPropagation();

        const menuTerbuka = menu.classList.toggle('show');

        hamburgerButton.setAttribute(
            'aria-expanded',
            menuTerbuka
        );

        hamburgerButton.setAttribute(
            'aria-label',
            menuTerbuka
                ? 'Tutup menu navigasi'
                : 'Buka menu navigasi'
        );

        hamburgerButton.querySelector('i').className =
            menuTerbuka ? 'bi bi-x-lg' : 'bi bi-list';
    });

    document.addEventListener('click', function (event) {
        if (
            !menu.contains(event.target) &&
            !hamburgerButton.contains(event.target)
        ) {
            tutupMenu();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            tutupMenu();
        }
    });

});

document.addEventListener('DOMContentLoaded', function () {

    const tombolPassword = document.querySelectorAll('.toggle-password');

    tombolPassword.forEach(function (button) {

        button.addEventListener('click', function () {

            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');

            if (!input || !icon) {
                return;
            }

            if (input.type === 'password') {

                input.type = 'text';

                icon.classList.remove('bi-eye-slash-fill');
                icon.classList.add('bi-eye-fill');

                this.setAttribute(
                    'aria-label',
                    'Sembunyikan password'
                );

            } else {

                input.type = 'password';

                icon.classList.remove('bi-eye-fill');
                icon.classList.add('bi-eye-slash-fill');

                this.setAttribute(
                    'aria-label',
                    'Tampilkan password'
                );

            }

        });

    });

});

</script>

</body>
</html>