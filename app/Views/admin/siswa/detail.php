<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .detail-container {
            width: 90%;
            max-width: 900px;
            margin: 30px auto;
        }

        .detail-heading {
            margin-bottom: 22px;
        }

        .detail-heading h2 {
            margin: 0 0 7px;
            color: #333;
        }

        .detail-heading p {
            margin: 0;
            color: #777;
        }

        .detail-card {
            background: #fff5fc;
            padding: 24px;
            border: 1px solid #efc1e8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(180, 100, 160, 0.06);
            margin-bottom: 20px;
        }

        .detail-card h3 {
            margin: 0 0 18px;
            color: #704568;
            font-size: 17px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .detail-item {
            padding: 13px;
            background: #fff;
            border: 1px solid #f0dfed;
            border-radius: 9px;
        }

        .detail-item label {
            display: block;
            margin-bottom: 6px;
            color: #888;
            font-size: 12px;
        }

        .detail-item strong {
            color: #444;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .detail-actions {
            display: flex;
            justify-content: flex-start;
            gap: 10px;
        }

        .btn-kembali {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 16px;
            background: #d9f5df;
            color: #287a3d;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-kembali:hover {
            background: #bce9c6;
        }

        @media (max-width: 600px) {
            .detail-container {
                width: 94%;
                margin: 22px auto;
            }

            .detail-card {
                padding: 16px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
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

<main class="detail-container">

    <div class="detail-heading">
        <h2><i class="bi bi-person-vcard"></i> Detail Siswa</h2>
        <p>Informasi lengkap siswa dan orang tua yang terdaftar.</p>
    </div>

    <section class="detail-card">
        <h3><i class="bi bi-mortarboard"></i> Informasi Siswa</h3>

        <div class="detail-grid">
            <div class="detail-item">
                <label>NIS</label>
                <strong><?= esc($siswa['nis'] ?? '-') ?></strong>
            </div>

            <div class="detail-item">
                <label>NISN</label>
                <strong><?= esc($siswa['nisn'] ?? '-') ?></strong>
            </div>

            <div class="detail-item">
                <label>Nama Siswa</label>
                <strong><?= esc($siswa['namaSiswa'] ?? '-') ?></strong>
            </div>

            <div class="detail-item">
                <label>Kelas</label>
                <strong><?= esc($siswa['kelas']['namaKelas'] ?? '-') ?></strong>
            </div>
        </div>
    </section>

    <section class="detail-card">
        <h3><i class="bi bi-person-hearts"></i> Informasi Orang Tua</h3>

        <div class="detail-grid">
            <div class="detail-item">
                <label>Nama Orang Tua</label>
                <strong><?= esc($siswa['orangTua']['namaOrtu'] ?? '-') ?></strong>
            </div>

            <div class="detail-item">
                <label>Nomor HP</label>
                <strong><?= esc($siswa['orangTua']['noHp'] ?? '-') ?></strong>
            </div>

            <div class="detail-item">
                <label>Alamat</label>
                <strong><?= esc($siswa['orangTua']['alamat'] ?? '-') ?></strong>
            </div>

            <div class="detail-item">
                <label>Username Akun Orang Tua</label>
                <strong><?= esc($siswa['orangTua']['user']['username'] ?? '-') ?></strong>
            </div>
        </div>
    </section>

    <div class="detail-actions">
        <a href="<?= site_url('admin/siswa') ?>" class="btn-kembali">
            <i class="bi bi-arrow-left"></i> Kembali ke Data Siswa
        </a>
    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const hamburgerButton = document.getElementById('hamburgerButton');
    const adminMenu = document.getElementById('adminMenu');

    if (!hamburgerButton || !adminMenu) {
        return;
    }

    const icon = hamburgerButton.querySelector('i');

    function aturMenu(status) {
        adminMenu.classList.toggle('show', status);
        hamburgerButton.setAttribute('aria-expanded', String(status));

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
});
</script>

</body>
</html>
