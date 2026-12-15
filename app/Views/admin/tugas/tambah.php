<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tugas - SiPantau</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* Tombol aksi form */
        .user-form .form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .user-form .form-actions .add-user-button,
        .user-form .form-actions .edit-user-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            min-width: 150px;
            min-height: 42px;
            padding: 10px 20px;
            margin: 0;

            box-sizing: border-box;
            border: 1px solid rgba(0, 0, 0, 0.15);
            border-radius: 8px;

            text-decoration: none;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.4;

            cursor: pointer;
            white-space: nowrap;
            outline: none;
        }

        .user-form .form-actions .add-user-button i,
        .user-form .form-actions .edit-user-button i {
            font-size: 14px;
            line-height: 1;
        }

        .user-form .form-actions .add-user-button:focus-visible,
        .user-form .form-actions .edit-user-button:focus-visible {
            outline: 2px solid #555;
            outline-offset: 2px;
        }

        @media (max-width: 480px) {
            .user-form .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .user-form .form-actions .add-user-button,
            .user-form .form-actions .edit-user-button {
                width: 100%;
            }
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
            <h2>Tambah Tugas</h2>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('admin/tugas/simpan') ?>" method="post" class="user-form">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="idMapel">Mata Pelajaran</label>
                <select name="idMapel" id="idMapel" required>
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    <?php
                    $mapelDitampilkan = [];
                    foreach ($daftarGuruMapel as $gm):
                        $mapel = $gm['mapel'] ?? [];
                        $id = $mapel['idMapel'] ?? '';
                        if ($id === '' || isset($mapelDitampilkan[$id])) continue;
                        $mapelDitampilkan[$id] = true;
                    ?>
                        <option value="<?= esc($id) ?>" <?= old('idMapel') == $id ? 'selected' : '' ?>>
                            <?= esc($mapel['namaMapel'] ?? '-') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="idGuru">Guru Pengampu</label>
                <select name="idGuru" id="idGuru" required>
                    <option value="">-- Pilih Guru --</option>
                    <?php foreach ($daftarGuruMapel as $gm): ?>
                        <?php
                        $guru = $gm['guru'] ?? [];
                        $mapel = $gm['mapel'] ?? [];
                        ?>
                        <option
                            value="<?= esc($guru['idGuru'] ?? '') ?>"
                            data-mapel="<?= esc($mapel['idMapel'] ?? '') ?>"
                            <?= old('idGuru') == ($guru['idGuru'] ?? '') ? 'selected' : '' ?>
                        >
                            <?= esc($guru['namaGuru'] ?? '-') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="idKelas">Kelas</label>
                <select name="idKelas" id="idKelas" required>
                    <option value="">-- Pilih Kelas --</option>
                    <?php foreach ($daftarKelas as $kelas): ?>
                        <option value="<?= esc($kelas['idKelas'] ?? '') ?>" <?= old('idKelas') == ($kelas['idKelas'] ?? '') ? 'selected' : '' ?>>
                            <?= esc($kelas['namaKelas'] ?? '-') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="judulTugas">Judul Tugas</label>
                <input type="text" name="judulTugas" id="judulTugas" value="<?= esc(old('judulTugas') ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4"><?= esc(old('deskripsi') ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="deadline">Deadline</label>
                <input type="date" name="deadline" id="deadline" value="<?= esc(old('deadline') ?? '') ?>" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="add-user-button">
                    <i class="bi bi-save"></i>
                    Simpan
                </button>

                <a href="<?= base_url('admin/tugas') ?>" class="edit-user-button">
                    <i class="bi bi-x-circle"></i>
                    Batal
                </a>
            </div>
        </form>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const hamburgerButton = document.getElementById('hamburgerButton');
    const adminMenu = document.getElementById('adminMenu');

    if (hamburgerButton && adminMenu) {
        const icon = hamburgerButton.querySelector('i');

        function aturMenu(status) {
            adminMenu.classList.toggle('show', status);

            hamburgerButton.setAttribute('aria-expanded', String(status));
            hamburgerButton.setAttribute(
                'aria-label',
                status ? 'Tutup menu navigasi' : 'Buka menu navigasi'
            );

            if (icon) {
                icon.className = status ? 'bi bi-x-lg' : 'bi bi-list';
            }
        }

        hamburgerButton.addEventListener('click', function (event) {
            event.stopPropagation();
            aturMenu(!adminMenu.classList.contains('show'));
        });

        document.addEventListener('click', function (event) {
            if (
                !adminMenu.contains(event.target) &&
                !hamburgerButton.contains(event.target)
            ) {
                aturMenu(false);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                aturMenu(false);
            }
        });
    }
});
</script>

</body>
</html>
