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

        <a href="<?= site_url('logout') ?>"
           onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>
    </nav>
</header>

<main class="dashboard-container">

    <section class="user-management-section">

        <div class="user-management-heading">
            <div>
                <h2>Detail Mata Pelajaran</h2>
                <p>Informasi mata pelajaran dan guru yang mengampunya.</p>
            </div>

            <a href="<?= base_url('admin/mata-pelajaran') ?>" class="add-user-button">
                <i class="bi bi-arrow-left-circle"></i> Kembali
            </a>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <h3>1. Informasi Mata Pelajaran</h3>

        <div class="user-table-wrapper">
            <table class="user-table">
                <tbody>
                    <tr>
                        <th>ID Mata Pelajaran</th>
                        <td><?= esc($mapel['idMapel'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Nama Mata Pelajaran</th>
                        <td><?= esc($mapel['namaMapel'] ?? '-') ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <br>

        <div class="user-management-heading">
            <div>
                <h3>2. Guru Pengampu</h3>
                <p>Daftar guru yang ditugaskan mengampu mata pelajaran ini.</p>
            </div>

            <a href="<?= base_url('admin/mata-pelajaran/guru-pengampu/tambah/' . $mapel['idMapel']) ?>"
               class="add-user-button">
                <i class="bi bi-plus-circle"></i> Tambah Guru Pengampu
            </a>
        </div>

        <div class="user-table-wrapper">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($daftarPengampu)): ?>
                        <?php foreach ($daftarPengampu as $index => $item): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= esc($item['guru']['nip'] ?? '-') ?></td>
                                <td><?= esc($item['guru']['namaGuru'] ?? '-') ?></td>
                                <td>
                                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">

                                        <a href="<?= base_url('admin/mata-pelajaran/guru-pengampu/edit/' . $item['idGuruMapel']) ?>"
                                           class="add-user-button"
                                           style="background-color: #F4B400;">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <form action="<?= base_url('admin/mata-pelajaran/guru-pengampu/hapus/' . $item['idGuruMapel']) ?>"
                                              method="post"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus guru pengampu ini?');">

                                            <?= csrf_field() ?>

                                            <button type="submit"
                                                    class="add-user-button"
                                                    style="background-color: #dc3545; border: none; cursor: pointer;">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">
                                Belum ada guru yang mengampu mata pelajaran ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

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
