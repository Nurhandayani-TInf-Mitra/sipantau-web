<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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

    <section class="form-management-section">

        <div class="form-management-heading">
            <h2>Tambah Siswa</h2>
            <p>Masukkan informasi siswa yang akan didaftarkan.</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('admin/siswa/simpan') ?>"
              method="post"
              class="management-form">

            <?= csrf_field() ?>

            <div class="form-group">
                <label for="nis">NIS</label>
                <input
                    type="text"
                    id="nis"
                    name="nis"
                    value="<?= esc(old('nis') ?? '') ?>"
                    placeholder="Masukkan NIS siswa"
                    required
                >
            </div>

            <div class="form-group">
                <label for="nisn">NISN</label>
                <input
                    type="text"
                    id="nisn"
                    name="nisn"
                    value="<?= esc(old('nisn') ?? '') ?>"
                    placeholder="Masukkan NISN siswa"
                    required
                >
            </div>

            <div class="form-group">
                <label for="namaSiswa">Nama Siswa</label>
                <input
                    type="text"
                    id="namaSiswa"
                    name="namaSiswa"
                    value="<?= esc(old('namaSiswa') ?? '') ?>"
                    placeholder="Masukkan nama lengkap siswa"
                    required
                >
            </div>

            <div class="form-group">
                <label for="idKelas">Kelas</label>
                <select id="idKelas" name="idKelas" required>
                    <option value="">-- Pilih Kelas --</option>

                    <?php foreach ($daftarKelas as $kelas): ?>
                        <option
                            value="<?= esc($kelas['idKelas']) ?>"
                            <?= old('idKelas') == $kelas['idKelas'] ? 'selected' : '' ?>
                        >
                            <?= esc($kelas['namaKelas']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="idOrtu">Orang Tua</label>
                <select id="idOrtu" name="idOrtu" required>
                    <option value="">-- Pilih Orang Tua --</option>

                    <?php foreach ($daftarOrtu as $ortu): ?>
                        <option
                            value="<?= esc($ortu['idOrtu']) ?>"
                            <?= old('idOrtu') == $ortu['idOrtu'] ? 'selected' : '' ?>
                        >
                            <?= esc($ortu['namaOrtu']) ?>
                            (<?= esc($ortu['user']['username'] ?? '-') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-management-actions">
                <a href="<?= base_url('admin/siswa') ?>" class="cancel-form-button">
                    Batal
                </a>

                <button type="submit" class="save-form-button">
                    <i class="bi bi-save"></i> Simpan Siswa
                </button>
            </div>

        </form>
    </section>

</main>

<script>
const hamburgerButton = document.getElementById('hamburgerButton');
const adminMenu = document.getElementById('adminMenu');

hamburgerButton.addEventListener('click', function (event) {
    event.stopPropagation();
    adminMenu.classList.toggle('show');
});

document.addEventListener('click', function (event) {
    if (!adminMenu.contains(event.target) &&
        !hamburgerButton.contains(event.target)) {
        adminMenu.classList.remove('show');
    }
});
</script>

</body>
</html>
