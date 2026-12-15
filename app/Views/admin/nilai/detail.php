<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Nilai - SiPantau</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .nilai-detail-container {
            max-width: 950px;
            margin: 30px auto;
            padding: 0 22px 40px;
        }

        .nilai-detail-heading {
            margin-bottom: 20px;
        }

        .nilai-detail-heading h2 {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 7px;
            font-size: 23px;
        }

        .nilai-detail-heading h2 i {
            color: #7041b8;
        }

        .nilai-detail-heading p {
            margin: 0;
            color: #777;
            font-size: 13px;
            line-height: 1.5;
        }

        .nilai-detail-card {
            padding: 28px;
            background: #fff7fc;
            border: 1px solid #e9cfe5;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
        }

        .nilai-detail-row {
            display: grid;
            grid-template-columns: 190px 1fr;
            gap: 15px;
            padding: 14px 0;
            border-bottom: 1px solid #eee;
        }

        .nilai-detail-row strong {
            color: #555;
            font-size: 13px;
        }

        .nilai-detail-row span {
            color: #333;
            font-size: 13px;
        }

        .nilai-detail-row:last-of-type {
            border-bottom: none;
        }

        .nilai-detail-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .nilai-back-button,
        .nilai-edit-button {
            min-height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 16px;
            border: none;
            border-radius: 7px;
            box-sizing: border-box;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background .2s ease;
        }

        .nilai-back-button {
            background: #eee;
            color: #444;
        }

        .nilai-back-button:hover {
            background: #ddd;
        }

        /* Tema tombol edit disamakan dengan halaman utama Nilai */
        .nilai-edit-button {
            background: #fff3d9;
            color: #d18a18;
            border: 1px solid #d18a18;
        }

        .nilai-edit-button:hover {
            background: #fff3d9;
        }

        @media(max-width: 600px) {
            .nilai-detail-container {
                padding: 0 13px 30px;
            }

            .nilai-detail-card {
                padding: 18px;
            }

            .nilai-detail-row {
                grid-template-columns: 1fr;
                gap: 5px;
            }

            .nilai-detail-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .nilai-back-button,
            .nilai-edit-button {
                width: 100%;
            }
        }
    </style>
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

    <button type="button"
        class="hamburger-button"
        id="hamburgerButton"
        aria-label="Buka menu navigasi"
        aria-expanded="false"
        aria-controls="adminMenu">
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
        <a href="<?= site_url('admin/perilaku') ?>"><i class="bi bi-clipboard2-check"></i> Perilaku</a>
        <a href="<?= site_url('admin/profil') ?>"><i class="bi bi-person-circle"></i> Profil</a>
        <a href="<?= site_url('logout') ?>" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
</header>

<?php
$siswa = $nilai['siswa'] ?? [];
$tugas = $nilai['tugas'] ?? [];
?>

<main class="dashboard-container nilai-detail-container">

    <div class="nilai-detail-heading">
        <h2>
            <i class="bi bi-clipboard-data"></i>
            Detail Nilai
        </h2>
        <p>Informasi lengkap hasil penilaian siswa berdasarkan tugas yang diberikan.</p>
    </div>

    <section class="nilai-detail-card">

        <div class="nilai-detail-row">
            <strong>ID Nilai</strong>
            <span><?= esc($nilai['idNilai'] ?? '-') ?></span>
        </div>

        <div class="nilai-detail-row">
            <strong>NIS</strong>
            <span><?= esc($siswa['nis'] ?? '-') ?></span>
        </div>

        <div class="nilai-detail-row">
            <strong>Nama Siswa</strong>
            <span><?= esc($siswa['namaSiswa'] ?? '-') ?></span>
        </div>

        <div class="nilai-detail-row">
            <strong>Kelas</strong>
            <span><?= esc($siswa['kelas']['namaKelas'] ?? '-') ?></span>
        </div>

        <div class="nilai-detail-row">
            <strong>Mata Pelajaran</strong>
            <span><?= esc($tugas['mapel']['namaMapel'] ?? '-') ?></span>
        </div>

        <div class="nilai-detail-row">
            <strong>Judul Tugas</strong>
            <span><?= esc($tugas['judulTugas'] ?? '-') ?></span>
        </div>

        <div class="nilai-detail-row">
            <strong>Guru</strong>
            <span><?= esc($tugas['guru']['namaGuru'] ?? '-') ?></span>
        </div>

        <div class="nilai-detail-row">
            <strong>Nilai</strong>
            <span><strong><?= esc($nilai['nilai'] ?? '-') ?></strong></span>
        </div>

        <div class="nilai-detail-actions">
            <a href="<?= site_url('admin/nilai') ?>" class="nilai-back-button">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

            <a href="<?= site_url('admin/nilai/edit/' . ($nilai['idNilai'] ?? '')) ?>"
                class="nilai-edit-button">
                <i class="bi bi-pencil-square"></i>
                Edit Nilai
            </a>
        </div>

    </section>
</main>

<script>
const hamburgerButton = document.getElementById('hamburgerButton');
const adminMenu = document.getElementById('adminMenu');

hamburgerButton?.addEventListener('click', function () {
    const terbuka = adminMenu.classList.toggle('show');

    hamburgerButton.setAttribute('aria-expanded', terbuka);
    hamburgerButton.setAttribute(
        'aria-label',
        terbuka ? 'Tutup menu navigasi' : 'Buka menu navigasi'
    );

    hamburgerButton.querySelector('i').className =
        terbuka ? 'bi bi-x-lg' : 'bi bi-list';
});

document.addEventListener('click', function (event) {
    if (
        adminMenu &&
        hamburgerButton &&
        !adminMenu.contains(event.target) &&
        !hamburgerButton.contains(event.target)
    ) {
        adminMenu.classList.remove('show');
        hamburgerButton.setAttribute('aria-expanded', 'false');
        hamburgerButton.setAttribute('aria-label', 'Buka menu navigasi');
        hamburgerButton.querySelector('i').className = 'bi bi-list';
    }
});
</script>

</body>
</html>
