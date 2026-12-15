<?php
$ortu = is_array($ortu ?? null) ? $ortu : [];
$daftarAnak = is_array($daftarAnak ?? null) ? $daftarAnak : [];

$idOrtu = $ortu['idOrtu'] ?? '-';
$namaOrtu = $ortu['namaOrtu'] ?? '-';
$username = $ortu['user']['username'] ?? '-';
$idUser = $ortu['user']['idUser'] ?? '-';
$alamat = $ortu['alamat'] ?? '-';
$noHp = $ortu['noHp'] ?? '-';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Detail Orang Tua - SiPantau') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        .detail-ortu-container {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 24px;
        }

        /* =========================
           JUDUL DAN DESKRIPSI
        ========================= */
        .detail-heading {
            margin-bottom: 22px;
        }

        .detail-heading h2 {
            margin: 0 0 7px;
            color: #30263A;
            font-size: 25px;
            font-weight: 700;
        }

        .detail-heading h2 i {
            color: #8E44AD;
            margin-right: 8px;
        }

        .detail-heading p {
            margin: 0;
            color: #777;
            font-size: 14px;
        }

        /* =========================
           TOMBOL KEMBALI
        ========================= */
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 20px;
            padding: 9px 14px;
            background: #DDF5E5;
            color: #218348;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .back-button:hover {
            background: #C5EBD2;
            color: #176B38;
        }

        /* =========================
           CARD INFORMASI
        ========================= */
        .detail-card {
            background: #FFF6FD;
            padding: 22px;
            margin-bottom: 20px;
            border: 1px solid #EBC9E7;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .04);
        }

        .detail-card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding-bottom: 13px;
            border-bottom: 1px solid #EAD5E8;
        }

        .detail-card-title i {
            color: #946A94;
            font-size: 20px;
        }

        .detail-card-title h3 {
            margin: 0;
            color: #67466A;
            font-size: 17px;
            font-weight: 700;
        }

        /* =========================
           INFORMASI ORANG TUA
        ========================= */
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .detail-item {
            min-width: 0;
            padding: 13px 14px;
            background: #FFFFFF;
            border: 1px solid #EADFE9;
            border-radius: 9px;
        }

        .detail-item.full-width {
            grid-column: 1 / -1;
        }

        .detail-label {
            display: block;
            margin-bottom: 6px;
            color: #888;
            font-size: 12px;
        }

        .detail-value {
            display: block;
            color: #403747;
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        /* =========================
           JUMLAH ANAK
        ========================= */
        .jumlah-anak {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-left: auto;
            padding: 7px 12px;
            border-radius: 20px;
            background: #F2E7F8;
            color: #80449A;
            font-size: 12px;
            font-weight: 700;
        }

        /* =========================
           TABEL DATA ANAK
        ========================= */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            background: #FFFFFF;
            border: 1px solid #E9DDE9;
            border-radius: 11px;
        }

        .anak-table {
            width: 100%;
            min-width: 650px;
            border-collapse: separate;
            border-spacing: 0;
            background: #FFFFFF;
        }

        .anak-table th {
            padding: 13px 12px;
            background: #EFC9E9;
            color: #493653;
            text-align: left;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
            border-bottom: 1px solid #E3B9DC;
        }

        .anak-table td {
            padding: 14px 12px;
            color: #514858;
            font-size: 13px;
            background: #FFFFFF;
            border-bottom: 1px solid #F0EAF0;
            vertical-align: middle;
        }

        .anak-table tbody tr:last-child td {
            border-bottom: none;
        }

        .anak-table tbody tr:hover td {
            background: #FFFAFF;
        }

        .empty-row {
            padding: 28px !important;
            text-align: center;
            color: #999 !important;
        }

        /* =========================
           RESPONSIVE
        ========================= */
        @media (max-width: 650px) {
            .detail-ortu-container {
                padding: 16px;
            }

            .detail-heading h2 {
                font-size: 21px;
            }

            .detail-card {
                padding: 16px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .detail-item.full-width {
                grid-column: auto;
            }

            .detail-card-title {
                flex-wrap: wrap;
            }

            .jumlah-anak {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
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
                aria-expanded="false">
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

    <!-- KONTEN -->
    <main class="dashboard-container">
        <div class="detail-ortu-container">

            <a href="<?= site_url('admin/orang-tua') ?>" class="back-button">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Data Orang Tua
            </a>

            <div class="detail-heading">
                <h2>
                    <i class="bi bi-person-vcard-fill"></i>
                    Detail Orang Tua
                </h2>
                <p>Informasi akun orang tua dan data siswa yang terhubung.</p>
            </div>

            <!-- INFORMASI ORANG TUA -->
            <section class="detail-card">

                <div class="detail-card-title">
                    <i class="bi bi-person-circle"></i>
                    <h3>Informasi Orang Tua</h3>
                </div>

                <div class="detail-grid">

                    <div class="detail-item">
                        <span class="detail-label">ID Orang Tua</span>
                        <span class="detail-value"><?= esc($idOrtu) ?></span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">ID Pengguna</span>
                        <span class="detail-value"><?= esc($idUser) ?></span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Nama Orang Tua</span>
                        <span class="detail-value"><?= esc($namaOrtu) ?></span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Username</span>
                        <span class="detail-value"><?= esc($username) ?></span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Nomor HP</span>
                        <span class="detail-value"><?= esc($noHp) ?></span>
                    </div>

                    <div class="detail-item full-width">
                        <span class="detail-label">Alamat</span>
                        <span class="detail-value"><?= esc($alamat) ?></span>
                    </div>

                </div>
            </section>

            <!-- DATA ANAK -->
            <section class="detail-card">

                <div class="detail-card-title">
                    <i class="bi bi-mortarboard-fill"></i>
                    <h3>Data Anak</h3>

                    <span class="jumlah-anak">
                        <i class="bi bi-people-fill"></i>
                        <?= count($daftarAnak) ?> Siswa
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="anak-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>NIS</th>
                                <th>NISN</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($daftarAnak)): ?>
                                <?php foreach ($daftarAnak as $index => $anak): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= esc($anak['nis'] ?? '-') ?></td>
                                        <td><?= esc($anak['nisn'] ?? '-') ?></td>
                                        <td><?= esc($anak['namaSiswa'] ?? '-') ?></td>
                                        <td><?= esc($anak['kelas']['namaKelas'] ?? '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="empty-row">
                                        Belum ada siswa yang terhubung dengan orang tua ini.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </section>

        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // =========================
            // MENU HAMBURGER
            // =========================
            const hamburgerButton = document.getElementById('hamburgerButton');
            const adminMenu = document.getElementById('adminMenu');

            if (hamburgerButton && adminMenu) {
                const icon = hamburgerButton.querySelector('i');

                hamburgerButton.addEventListener('click', function (event) {
                    event.preventDefault();
                    event.stopPropagation();

                    const menuTerbuka = adminMenu.classList.toggle('show');

                    hamburgerButton.setAttribute(
                        'aria-expanded',
                        menuTerbuka ? 'true' : 'false'
                    );

                    if (icon) {
                        icon.className = menuTerbuka
                            ? 'bi bi-x-lg'
                            : 'bi bi-list';
                    }
                });

                adminMenu.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', function () {
                        adminMenu.classList.remove('show');

                        hamburgerButton.setAttribute('aria-expanded', 'false');

                        if (icon) {
                            icon.className = 'bi bi-list';
                        }
                    });
                });

                document.addEventListener('click', function (event) {
                    if (
                        adminMenu.classList.contains('show') &&
                        !adminMenu.contains(event.target) &&
                        !hamburgerButton.contains(event.target)
                    ) {
                        adminMenu.classList.remove('show');

                        hamburgerButton.setAttribute('aria-expanded', 'false');

                        if (icon) {
                            icon.className = 'bi bi-list';
                        }
                    }
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        adminMenu.classList.remove('show');

                        hamburgerButton.setAttribute('aria-expanded', 'false');

                        if (icon) {
                            icon.className = 'bi bi-list';
                        }
                    }
                });
            }
        });
    </script>

</body>
</html>
