<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Perilaku - SiPantau</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<header class="header admin-header tugas-page-header">
    <div class="brand">
        <img src="<?= base_url('assets/images/sipantau-logo.png') ?>" alt="Logo SiPantau">
        <div>
            <h1>SiPantau</h1>
            <p>Sistem Pemantauan Akademik dan Perilaku Siswa</p>
        </div>
    </div>

    <button type="button" class="hamburger-button" id="hamburgerButton">
        <i class="bi bi-list"></i>
    </button>

    <nav class="admin-menu" id="adminMenu">
        <a href="<?= site_url('admin/dashboard') ?>"><i class="bi bi-house"></i> Dashboard</a>
        <a href="<?= site_url('admin/pengguna') ?>"><i class="bi bi-people"></i> Pengguna</a>
        <a href="<?= site_url('admin/siswa') ?>"><i class="bi bi-mortarboard"></i> Siswa</a>
        <a href="<?= site_url('admin/orang-tua') ?>"><i class="bi bi-person-hearts"></i> Orang Tua</a>
        <a href="<?= site_url('admin/guru') ?>"><i class="bi bi-person-workspace"></i> Guru</a>
        <a href="<?= site_url('admin/kelas') ?>"><i class="bi bi-building"></i> Kelas</a>
        <a href="<?= site_url('admin/mata-pelajaran') ?>"><i class="bi bi-book"></i> Mata Pelajaran</a>
        <a href="<?= site_url('admin/jadwal') ?>"><i class="bi bi-calendar-week"></i> Jadwal Mengajar</a>
        <a href="<?= site_url('admin/tugas') ?>"><i class="bi bi-journal-text"></i> Tugas</a>
        <a href="<?= site_url('admin/nilai') ?>"><i class="bi bi-bar-chart"></i> Nilai</a>
        <a href="<?= site_url('admin/absensi') ?>"><i class="bi bi-calendar-check"></i> Absensi</a>
        <a href="<?= site_url('admin/perilaku') ?>" class="active"><i class="bi bi-clipboard2-check"></i> Perilaku</a>
        <a href="<?= site_url('admin/profil') ?>"><i class="bi bi-person-circle"></i> Profil</a>
        <a href="<?= site_url('logout') ?>" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
</header>

<main class="dashboard-container tugas-page-container">

    <?php
    $id = $perilaku['idPerilaku'] ?? '';
    $guru = $perilaku['guru'] ?? [];
    $siswa = $perilaku['siswa'] ?? [];

    $jenis = $perilaku['jenis'] ?? '';
    $tanggal = !empty($perilaku['tanggal'])
        ? substr((string) $perilaku['tanggal'], 0, 10)
        : '';
    ?>

    <section class="form-management-section">

        <div class="form-management-heading">
            <h2>Detail Perilaku Siswa</h2>
            <p>Informasi lengkap catatan prestasi atau pelanggaran siswa.</p>
        </div>

        <div class="management-form">

            <div class="form-group">
                <label>ID Perilaku</label>
                <input type="text" value="<?= esc($id) ?>" readonly>
            </div>

            <div class="form-group">
                <label>Nama Siswa</label>
                <input
                    type="text"
                    value="<?= esc($siswa['namaSiswa'] ?? '-') ?>"
                    readonly
                >
            </div>

            <div class="form-group">
                <label>NIS</label>
                <input
                    type="text"
                    value="<?= esc($siswa['nis'] ?? '-') ?>"
                    readonly
                >
            </div>

            <div class="form-group">
                <label>Kelas</label>
                <input
                    type="text"
                    value="<?= esc($siswa['kelas']['namaKelas'] ?? '-') ?>"
                    readonly
                >
            </div>

            <div class="form-group">
                <label>Guru</label>
                <input
                    type="text"
                    value="<?= esc($guru['namaGuru'] ?? '-') ?>"
                    readonly
                >
            </div>

            <div class="form-group">
                <label>Jenis Perilaku</label>
                <input type="text" value="<?= esc($jenis ?: '-') ?>" readonly>
            </div>

            <div class="form-group">
                <label>Tanggal</label>
                <input type="text" value="<?= esc($tanggal ?: '-') ?>" readonly>
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea rows="5" readonly><?= esc($perilaku['keterangan'] ?? '-') ?></textarea>
            </div>

            <div class="form-management-actions">
                <a href="<?= site_url('admin/perilaku') ?>" class="cancel-form-button">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>

                <a
                    href="<?= site_url('admin/perilaku/edit/' . $id) ?>"
                    class="save-form-button"
                >
                    <i class="bi bi-pencil-square"></i>
                    Edit Data
                </a>
            </div>

        </div>
    </section>
</main>

<script>
const hamburgerButton = document.getElementById('hamburgerButton');
const adminMenu = document.getElementById('adminMenu');

hamburgerButton.addEventListener('click', function () {
    const terbuka = adminMenu.classList.toggle('show');

    hamburgerButton.setAttribute('aria-expanded', terbuka);
    hamburgerButton.querySelector('i').className =
        terbuka ? 'bi bi-x-lg' : 'bi bi-list';
});

document.addEventListener('click', function (event) {
    if (!adminMenu.contains(event.target) && !hamburgerButton.contains(event.target)) {
        adminMenu.classList.remove('show');
        hamburgerButton.setAttribute('aria-expanded', 'false');
        hamburgerButton.querySelector('i').className = 'bi bi-list';
    }
});
</script>

</body>
</html>
