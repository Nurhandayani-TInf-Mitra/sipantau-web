<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .kelas-container {
            width: 90%;
            max-width: 1100px;
            margin: 30px auto;
        }

        .kelas-heading {
            margin-bottom: 22px;
        }

        .kelas-heading h2 {
            margin: 0 0 7px;
            color: #333;
        }

        .kelas-heading p {
            margin: 0;
            color: #777;
        }

        .kelas-card {
            background: #fff5fc;
            padding: 22px;
            border: 1px solid #efc1e8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(180, 100, 160, 0.06);
            padding: 22px;
        }

        .kelas-card h3 {
            margin: 0 0 18px;
            color: #444;
            font-size: 17px;
        }

        .kelas-summary {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #fff7fd;
            border: 1px solid #f3d9ed;
            border-radius: 10px;
            padding: 17px;
            margin-bottom: 22px;
        }

        .kelas-summary-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8e8f5;
            color: #a45b96;
            border-radius: 10px;
            font-size: 22px;
            flex-shrink: 0;
        }

        .kelas-summary-info strong {
            display: block;
            font-size: 21px;
            color: #444;
        }

        .kelas-summary-info span {
            color: #777;
            font-size: 13px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            background: #ffffff;
            border: 1px solid #eaddea;
            border-radius: 10px;
        }

        .kelas-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
            background: #ffffff;
        }

        .kelas-table th,
        .kelas-table td {
            padding: 13px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }

        .kelas-table th {
            background: #f8e8f5;
            color: #444;
            font-weight: 600;
        }

        .kelas-table tbody tr:hover {
            background: #fff9fd;
        }

        .kelas-table tbody tr:last-child td {
            border-bottom: none;
        }

        .nama-kelas {
            color: #704568;
            font-weight: 600;
        }

        .btn-detail {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 7px 13px;
    border: none;
    border-radius: 8px;
    background: #d9f5df;
    color: #287a3d;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s ease;
}

.btn-detail:hover {
    background: #bce9c6;
    color: #1d6330;
    text-decoration: none;
}

        .nama-kelas:hover {
        background: #edcce7;
        color: #713765;
        text-decoration: none;
        }

        .nama-kelas i {
        margin-left: 5px;
        font-size: 11px;
        }

        .mapel-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .mapel-label {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 6px;
            background: #f3f4f6;
            color: #555;
            font-size: 12px;
        }

        .jumlah-jadwal {
            font-weight: 600;
            color: #444;
        }

        .empty-message,
        .error-message {
            padding: 18px;
            border-radius: 8px;
            text-align: center;
        }

        .empty-message {
            background: #f8f8f8;
            color: #777;
        }

        .error-message {
            background: #fff0f0;
            color: #b42318;
            margin-bottom: 20px;
        }

        @media (max-width: 700px) {
            .kelas-container {
                width: 94%;
                margin: 22px auto;
            }

            .kelas-card {
                padding: 16px;
            }
        }
    </style>
</head>

<body class="guru-dashboard-page">

<header class="header admin-header guru-header">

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
        id="guruMenuButton"
        aria-label="Buka menu navigasi"
        aria-expanded="false"
        aria-controls="guruMenu">
        <i class="bi bi-list"></i>
    </button>

    <nav class="admin-menu guru-menu" id="guruMenu">

        <a href="<?= site_url('guru/dashboard') ?>">
            <i class="bi bi-house"></i> Dashboard
        </a>

        <a href="<?= site_url('guru/siswa') ?>">
            <i class="bi bi-mortarboard"></i> Siswa
        </a>

        <a href="<?= site_url('guru/kelas') ?>" class="active">
            <i class="bi bi-building"></i> Kelas
        </a>

        <a href="<?= site_url('guru/jadwal') ?>">
            <i class="bi bi-calendar-week"></i> Jadwal Mengajar
        </a>

        <a href="<?= site_url('guru/tugas') ?>">
            <i class="bi bi-journal-text"></i> Tugas
        </a>

        <a href="<?= site_url('guru/nilai') ?>">
            <i class="bi bi-bar-chart"></i> Nilai
        </a>

        <a href="<?= site_url('guru/absensi') ?>">
            <i class="bi bi-calendar-check"></i> Absensi
        </a>

        <a href="<?= site_url('guru/perilaku') ?>">
            <i class="bi bi-clipboard2-check"></i> Perilaku
        </a>

        <a href="<?= site_url('guru/profil') ?>">
            <i class="bi bi-person-circle"></i> Profil
        </a>

        <a href="<?= site_url('logout') ?>"
           onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>

    </nav>

</header>

<main class="kelas-container">

    <div class="kelas-heading">
        <h2><i class="bi bi-building"></i> Data Kelas</h2>
        <p>Daftar kelas yang diajar sesuai jadwal mengajar Guru.</p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>

    <div class="error-message">
        <i class="bi bi-exclamation-circle"></i>
        <?= esc(session()->getFlashdata('error')) ?>
    </div>

<?php endif; ?>

    <?php if (!empty($apiError)): ?>

        <div class="error-message">
            <i class="bi bi-exclamation-circle"></i>
            <?= esc($apiError) ?>
        </div>

    <?php endif; ?>

    <?php if (empty($apiError)): ?>

        <div class="kelas-summary">
            <div class="kelas-summary-icon">
                <i class="bi bi-building"></i>
            </div>

            <div class="kelas-summary-info">
                <strong><?= count($daftarKelas) ?></strong>
                <span>Total kelas yang diajar</span>
            </div>
        </div>

        <section class="kelas-card">

            <h3>
                <i class="bi bi-list-ul"></i>
                Daftar Kelas yang Diajar
            </h3>

            <?php if (empty($daftarKelas)): ?>

                <div class="empty-message">
                    <i class="bi bi-building-x"></i>
                    <p>Belum ada kelas yang ditemukan berdasarkan jadwal mengajar Anda.</p>
                </div>

            <?php else: ?>

                <div class="table-wrapper">

                    <table class="kelas-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Kelas</th>
                                <th>Mata Pelajaran yang Diampu</th>
                                <th>Jumlah Jadwal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($daftarKelas)): ?>
        <?php $no = 1; ?>
        <?php foreach ($daftarKelas as $kelas): ?>
            <tr>
                <td><?= $no++ ?></td>

                <td>
                    <span class="nama-kelas">
                        <?= esc($kelas['namaKelas']) ?>
                    </span>
                </td>

                <td>
                    <!-- Pertahankan bagian daftar mata pelajaran
                         yang sudah ada pada kode sebelumnya -->
                </td>

                <td>
                    <?= esc($kelas['jumlahJadwal']) ?>
                </td>

                <td>
                    <a
                        href="<?= site_url('guru/kelas/' . $kelas['idKelas']) ?>"
                        class="btn-detail"
                        title="Lihat detail kelas"
                    >
                        <i class="bi bi-eye"></i>
                        Detail
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </section>

    <?php endif; ?>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const hamburgerButton = document.getElementById('guruMenuButton');
    const guruMenu = document.getElementById('guruMenu');

    if (!hamburgerButton || !guruMenu) {
        return;
    }

    const icon = hamburgerButton.querySelector('i');

    function aturMenu(status) {

        guruMenu.classList.toggle('show', status);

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

        aturMenu(!guruMenu.classList.contains('show'));
    });

    guruMenu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            aturMenu(false);
        });
    });

    document.addEventListener('click', function (event) {
        if (
            !guruMenu.contains(event.target) &&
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
