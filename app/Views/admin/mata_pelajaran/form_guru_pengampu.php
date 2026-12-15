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

    <button type="button" class="hamburger-button" id="hamburgerButton">
        <i class="bi bi-list"></i>
    </button>

    <nav class="admin-menu" id="adminMenu">
        <a href="<?= base_url('admin/dashboard') ?>">
            <i class="bi bi-house"></i> Dashboard
        </a>
        <a href="<?= base_url('admin/pengguna') ?>">
            <i class="bi bi-people"></i> Pengelolaan Pengguna
        </a>
        <a href="<?= base_url('admin/siswa') ?>">
            <i class="bi bi-mortarboard"></i> Pengelolaan Siswa
        </a>
        <a href="<?= base_url('admin/orang-tua') ?>">
            <i class="bi bi-person-hearts"></i> Pengelolaan Orang Tua
        </a>
        <a href="<?= base_url('admin/guru') ?>">
            <i class="bi bi-person-workspace"></i> Pengelolaan Guru
        </a>
        <a href="<?= base_url('admin/kelas') ?>">
            <i class="bi bi-building"></i> Pengelolaan Kelas
        </a>
        <a href="<?= base_url('admin/mata-pelajaran') ?>" class="active">
            <i class="bi bi-book"></i> Pengelolaan Mata Pelajaran
        </a>
        <a href="<?= base_url('admin/profil') ?>">
            <i class="bi bi-person-circle"></i> Profil
        </a>
        <a href="<?= base_url('logout') ?>"
           onclick="return confirm('Apakah Anda yakin ingin logout?');">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
</header>

<main class="dashboard-container">

    <section class="user-management-section">

        <div class="user-management-heading">
            <div>
                <h2>
                    <?= $mode === 'edit' ? 'Edit Guru Pengampu' : 'Tambah Guru Pengampu' ?>
                </h2>
                <p>
                    <?= $mode === 'edit'
                        ? 'Perbarui guru yang mengampu mata pelajaran.'
                        : 'Tambahkan guru untuk mengampu mata pelajaran.' ?>
                </p>
            </div>

            <a href="<?= base_url('admin/mata-pelajaran/detail/' . $mapel['idMapel']) ?>"
               class="add-user-button">
                <i class="bi bi-arrow-left-circle"></i> Kembali
            </a>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <div class="user-form-container">

            <form action="<?= $mode === 'edit'
                ? base_url('admin/mata-pelajaran/guru-pengampu/update/' . $idGuruMapel)
                : base_url('admin/mata-pelajaran/guru-pengampu/simpan/' . $mapel['idMapel']) ?>"
                  method="post">

                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="namaMapel">Mata Pelajaran</label>
                    <input type="text"
                           id="namaMapel"
                           value="<?= esc($mapel['namaMapel'] ?? '-') ?>"
                           readonly>
                </div>

                <div class="form-group">
                    <label for="idGuru">Guru Pengampu</label>

                    <select name="idGuru" id="idGuru" required>
                        <option value="">-- Pilih Guru --</option>

                        <?php foreach ($daftarGuruTersedia as $guru): ?>
                            <option value="<?= esc($guru['idGuru']) ?>"
                                <?= (string) old('idGuru', $guruTerpilih ?? '') === (string) $guru['idGuru']
                                    ? 'selected'
                                    : '' ?>>

                                <?= esc($guru['nip'] ?? '-') ?>
                                -
                                <?= esc($guru['namaGuru'] ?? '-') ?>

                            </option>
                        <?php endforeach; ?>
                    </select>

                    <?php if (empty($daftarGuruTersedia)): ?>
                        <small style="display: block; margin-top: 8px; color: #dc3545;">
                            Belum ada guru yang tersedia untuk dipilih.
                        </small>
                    <?php endif; ?>
                </div>

                <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 20px;">

                    <button type="submit"
                            class="add-user-button"
                            <?= empty($daftarGuruTersedia) ? 'disabled' : '' ?>>
                        <i class="bi bi-save"></i>
                        <?= $mode === 'edit' ? 'Simpan Perubahan' : 'Simpan' ?>
                    </button>

                    <a href="<?= base_url('admin/mata-pelajaran/detail/' . $mapel['idMapel']) ?>"
                       class="add-user-button"
                       style="background-color: #6c757d;">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>

                </div>

            </form>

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
