<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="admin-page user-form-page">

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

        <a href="<?= site_url('admin/profil') ?>">
            <i class="bi bi-person-circle"></i>
            Profil
        </a>

        <a
            href="<?= site_url('logout') ?>"
            onclick="return confirm('Apakah Anda yakin ingin keluar?')"
        >
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>

    </nav>

</header>

<main class="dashboard-container">

    <section class="user-management-section">

        <div class="user-management-heading">
            <div>
                <h2>Tambah Pengguna</h2>
                <p>Masukkan informasi akun pengguna baru.</p>
            </div>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert-error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('validation')): ?>
            <div class="alert-error">
                <?php foreach (session()->getFlashdata('validation') as $pesan): ?>
                    <p><?= esc($pesan) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form
            action="<?= site_url('admin/pengguna/simpan') ?>"
            method="post"
            class="user-form"
        >

            <?= csrf_field() ?>

            <div class="form-group">
                <label for="role">Role Pengguna</label>

                <select name="role" id="role" required>
                    <option value="">Pilih Role</option>

                    <option value="Admin" <?= old('role') === 'Admin' ? 'selected' : '' ?>>
                        Admin
                    </option>

                    <option value="Guru" <?= old('role') === 'Guru' ? 'selected' : '' ?>>
                        Guru
                    </option>

                    <option value="OrangTua" <?= old('role') === 'OrangTua' ? 'selected' : '' ?>>
                        Orang Tua
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="username">Username</label>

                <input
                    type="text"
                    name="username"
                    id="username"
                    value="<?= esc(old('username')) ?>"
                    placeholder="Masukkan username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Minimal 6 karakter"
                    required
                >
            </div>

            <!-- FORM GURU -->
            <div id="fieldGuru" style="display: none;">

                <div class="form-group">
                    <label for="namaGuru">Nama Guru</label>

                    <input
                        type="text"
                        name="namaGuru"
                        id="namaGuru"
                        value="<?= esc(old('namaGuru')) ?>"
                        placeholder="Masukkan nama guru"
                    >
                </div>

                <div class="form-group">
                    <label for="nip">NIP</label>

                    <input
                        type="text"
                        name="nip"
                        id="nip"
                        value="<?= esc(old('nip')) ?>"
                        placeholder="Masukkan NIP"
                    >
                </div>

                <div class="form-group">
                    <label for="alamatGuru">Alamat</label>

                    <textarea
                        name="alamat"
                        id="alamatGuru"
                        rows="3"
                        placeholder="Masukkan alamat"
                    ><?= esc(old('alamat')) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="noHpGuru">Nomor HP</label>

                    <input
                        type="text"
                        name="noHp"
                        id="noHpGuru"
                        value="<?= esc(old('noHp')) ?>"
                        placeholder="Masukkan nomor HP"
                    >
                </div>

            </div>

            <!-- FORM ORANG TUA -->
            <div id="fieldOrtu" style="display: none;">

                <div class="form-group">
                    <label for="namaOrtu">Nama Orang Tua</label>

                    <input
                        type="text"
                        name="namaOrtu"
                        id="namaOrtu"
                        value="<?= esc(old('namaOrtu')) ?>"
                        placeholder="Masukkan nama orang tua"
                    >
                </div>

                <div class="form-group">
                    <label for="alamatOrtu">Alamat</label>

                    <textarea
                        name="alamat"
                        id="alamatOrtu"
                        rows="3"
                        placeholder="Masukkan alamat"
                    ><?= esc(old('alamat')) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="noHpOrtu">Nomor HP</label>

                    <input
                        type="text"
                        name="noHp"
                        id="noHpOrtu"
                        value="<?= esc(old('noHp')) ?>"
                        placeholder="Masukkan nomor HP"
                    >
                </div>

            </div>

            <div class="user-form-actions">

                <a href="<?= site_url('admin/pengguna') ?>" class="cancel-button">
                    Batal
                </a>

                <button type="submit" class="save-user-button">
                    Simpan Pengguna
                </button>

            </div>

        </form>

    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // FORM BERDASARKAN ROLE PENGGUNA
    // ==========================================

    const roleSelect = document.getElementById('role');
    const fieldGuru = document.getElementById('fieldGuru');
    const fieldOrtu = document.getElementById('fieldOrtu');

    function aturFormRole() {

        const role = roleSelect.value;

        fieldGuru.style.display = role === 'Guru' ? 'block' : 'none';
        fieldOrtu.style.display = role === 'OrangTua' ? 'block' : 'none';

        fieldGuru.querySelectorAll('input, textarea').forEach(function (field) {
            field.disabled = role !== 'Guru';
            field.required = role === 'Guru';
        });

        fieldOrtu.querySelectorAll('input, textarea').forEach(function (field) {
            field.disabled = role !== 'OrangTua';
            field.required = role === 'OrangTua';
        });
    }

    roleSelect.addEventListener('change', aturFormRole);

    aturFormRole();


    // ==========================================
    // MENU HAMBURGER ADMIN
    // ==========================================

    const hamburgerButton = document.getElementById('hamburgerButton');
    const adminMenu = document.getElementById('adminMenu');

    if (!hamburgerButton || !adminMenu) {
        return;
    }

    function bukaMenuAdmin() {
        adminMenu.classList.add('show');

        hamburgerButton.setAttribute('aria-expanded', 'true');
        hamburgerButton.setAttribute('aria-label', 'Tutup menu navigasi');

        const icon = hamburgerButton.querySelector('i');

        if (icon) {
            icon.className = 'bi bi-x-lg';
        }
    }

    function tutupMenuAdmin() {
        adminMenu.classList.remove('show');

        hamburgerButton.setAttribute('aria-expanded', 'false');
        hamburgerButton.setAttribute('aria-label', 'Buka menu navigasi');

        const icon = hamburgerButton.querySelector('i');

        if (icon) {
            icon.className = 'bi bi-list';
        }
    }

    hamburgerButton.addEventListener('click', function (event) {
        event.stopPropagation();

        if (adminMenu.classList.contains('show')) {
            tutupMenuAdmin();
        } else {
            bukaMenuAdmin();
        }
    });

    document.addEventListener('click', function (event) {
        if (
            !adminMenu.contains(event.target) &&
            !hamburgerButton.contains(event.target)
        ) {
            tutupMenuAdmin();
        }
    });

    adminMenu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', tutupMenuAdmin);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            tutupMenuAdmin();
        }
    });

});
</script>

</body>
</html>
