<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body.menu-open {
            overflow: hidden;
        }
    </style>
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

    <button type="button"
            class="hamburger-button"
            id="hamburgerButton"
            aria-label="Buka menu navigasi"
            aria-expanded="false"
            aria-controls="adminMenu">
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

        <a href="<?= site_url('admin/kelas') ?>" class="active">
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

        <a href="<?= site_url('logout') ?>"
           onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>
    </nav>
</header>

<main class="dashboard-container">

    <section class="form-management-section">

        <div class="form-management-heading">
            <h2>Edit Kelas</h2>
            <p>Perbarui informasi kelas yang telah terdaftar.</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('admin/kelas/update/' . $kelas['idKelas']) ?>"
              method="post"
              class="management-form">

            <?= csrf_field() ?>

            <div class="form-group">
                <label for="idKelas">ID Kelas</label>
                <input
                    type="text"
                    id="idKelas"
                    value="<?= esc($kelas['idKelas'] ?? '') ?>"
                    readonly
                >
                <small>ID Kelas merupakan identitas utama dan tidak dapat diubah.</small>
            </div>

            <div class="form-group">
                <label for="namaKelas">Nama Kelas</label>
                <input
                    type="text"
                    id="namaKelas"
                    name="namaKelas"
                    value="<?= esc(old('namaKelas') ?? $kelas['namaKelas'] ?? '') ?>"
                    placeholder="Masukkan nama kelas"
                    required
                >
            </div>

            <div class="form-management-actions">
                <a href="<?= base_url('admin/kelas') ?>" class="cancel-form-button">
                    Batal
                </a>

                <button type="submit" class="save-form-button">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
            </div>

        </form>
    </section>

</main>

<script>
const hamburgerButton = document.getElementById('hamburgerButton');
const adminMenu = document.getElementById('adminMenu');
const hamburgerIcon = hamburgerButton ? hamburgerButton.querySelector('i') : null;

function setMenuState(isOpen) {
    if (!hamburgerButton || !adminMenu) {
        return;
    }

    adminMenu.classList.toggle('show', isOpen);
    document.body.classList.toggle('menu-open', isOpen);

    hamburgerButton.setAttribute('aria-expanded', String(isOpen));
    hamburgerButton.setAttribute(
        'aria-label',
        isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'
    );

    if (hamburgerIcon) {
        hamburgerIcon.className = isOpen ? 'bi bi-x-lg' : 'bi bi-list';
    }
}

if (hamburgerButton && adminMenu) {
    hamburgerButton.addEventListener('click', function (event) {
        event.stopPropagation();
        setMenuState(!adminMenu.classList.contains('show'));
    });

    document.addEventListener('click', function (event) {
        if (
            adminMenu.classList.contains('show') &&
            !adminMenu.contains(event.target) &&
            !hamburgerButton.contains(event.target)
        ) {
            setMenuState(false);
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 768 && adminMenu.classList.contains('show')) {
            setMenuState(false);
        }
    });
}
</script>

</body>
</html>