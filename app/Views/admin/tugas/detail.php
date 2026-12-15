<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tugas - SiPantau</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* =====================================
           TOMBOL AKSI DETAIL TUGAS
        ===================================== */

        .detail-tugas-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .detail-tugas-actions a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-width: 130px;
            min-height: 42px;
            padding: 10px 18px;
            box-sizing: border-box;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.2;
            white-space: nowrap;
        }

        .detail-tugas-actions a i {
            font-size: 15px;
        }

        @media (max-width: 480px) {
            .detail-tugas-actions {
                justify-content: stretch;
                gap: 10px;
            }

            .detail-tugas-actions a {
                flex: 1;
                min-width: 0;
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
            <h2>Detail Tugas</h2>
        </div>

        <div class="profile-section">
            <p>
                <strong>Judul Tugas:</strong>
                <?= esc($tugas['judulTugas'] ?? '-') ?>
            </p>

            <p>
                <strong>Mata Pelajaran:</strong>
                <?= esc($tugas['mapel']['namaMapel'] ?? '-') ?>
            </p>

            <p>
                <strong>Kelas:</strong>
                <?= esc($tugas['kelas']['namaKelas'] ?? '-') ?>
            </p>

            <p>
                <strong>Guru:</strong>
                <?= esc($tugas['guru']['namaGuru'] ?? '-') ?>
            </p>

            <p>
                <strong>Deskripsi:</strong><br>
                <?= nl2br(esc($tugas['deskripsi'] ?? '-')) ?>
            </p>

            <p>
                <strong>Deadline:</strong>
                <?= esc($tugas['deadline'] ?? '-') ?>
            </p>
        </div>

        <!-- TOMBOL AKSI -->
        <div class="detail-tugas-actions">

            <a href="<?= base_url('admin/tugas') ?>"
               class="edit-user-button">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

            <a href="<?= base_url('admin/tugas/edit/' . ($tugas['idTugas'] ?? '')) ?>"
               class="add-user-button">
                <i class="bi bi-pencil-square"></i>
                Edit Tugas
            </a>

        </div>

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
