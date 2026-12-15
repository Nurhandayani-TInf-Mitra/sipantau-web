<?php
$daftarOrtu = is_array($daftarOrtu ?? null) ? $daftarOrtu : [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Pengelolaan Orang Tua - SiPantau') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        .admin-ortu-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px;
        }

        /* =========================
           JUDUL HALAMAN
        ========================= */
        .admin-ortu-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 24px;
        }

        .admin-ortu-heading h2 {
            margin: 0 0 8px;
            color: #30263A;
            font-size: 25px;
            font-weight: 700;
        }

        .admin-ortu-heading h2 i {
            color: #8E44AD;
            margin-right: 8px;
        }

        .admin-ortu-heading p {
            margin: 0;
            color: #777;
            font-size: 14px;
        }

        /* =========================
           TOMBOL TAMBAH
        ========================= */
        .add-user-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 17px;
            border-radius: 9px;
            background: #FFC107;
            color: #493700;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            transition: .2s;
        }

        .add-user-button:hover {
            background: #E8AD00;
            color: #493700;
        }

        /* =========================
           CARD UTAMA
        ========================= */
        .user-management-section {
            width: 100%;
            background: #FCF4FC;
            border: 1px solid #EBCDE8;
            border-radius: 15px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .04);
        }

        /* =========================
           JUMLAH ORANG TUA
        ========================= */
        .jumlah-ortu-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 18px 20px;
            margin-bottom: 22px;
            border-radius: 12px;
            background: #FFFFFF;
            border: 1px solid #EBDCEB;
        }

        .jumlah-ortu-icon {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #F5E8F5;
            color: #946A94;
            font-size: 25px;
        }

        .jumlah-ortu-info strong {
            display: block;
            color: #30263A;
            font-size: 25px;
            line-height: 1.2;
        }

        .jumlah-ortu-info span {
            display: block;
            margin-top: 4px;
            color: #777;
            font-size: 13px;
        }

        /* =========================
           PENCARIAN
        ========================= */
        .filter-ortu {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .search-ortu-wrapper {
            position: relative;
            width: 100%;
            max-width: 420px;
        }

        .search-ortu-wrapper i {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #888;
        }

        #searchOrtu {
            width: 100%;
            padding: 11px 14px 11px 40px;
            border: 1px solid #DDCEDD;
            border-radius: 9px;
            outline: none;
            background: #FFFFFF;
            font-size: 14px;
        }

        #searchOrtu:focus {
            border-color: #C68BC6;
            box-shadow: 0 0 0 3px rgba(142, 68, 173, .10);
        }

        .search-result {
            color: #777;
            font-size: 13px;
            margin-bottom: 12px;
        }

        /* =========================
           TABEL ORANG TUA
        ========================= */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            background: #FFFFFF;
            border: 1px solid #E9DDE9;
            border-radius: 11px;
        }

        .ortu-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 850px;
            background: #FFFFFF;
        }

        .ortu-table th {
            padding: 13px 12px;
            background: #EFC9E9;
            color: #493653;
            text-align: left;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
            border-bottom: 1px solid #E3B9DC;
        }

        .ortu-table td {
            padding: 14px 12px;
            color: #514858;
            font-size: 13px;
            background: #FFFFFF;
            border-bottom: 1px solid #F0EAF0;
            vertical-align: middle;
        }

        .ortu-table tbody tr:last-child td {
            border-bottom: none;
        }

        .ortu-table tbody tr:hover td {
            background: #FFFAFF;
        }

        /* =========================
           TOMBOL AKSI
        ========================= */
        .user-action-buttons {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .user-action-buttons a,
        .user-action-buttons button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 7px 10px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
            white-space: nowrap;
        }

        .detail-user-button {
            background: #DDF5E5;
            color: #218348;
        }

        .detail-user-button:hover {
            background: #C5EBD2;
            color: #176B38;
        }

        .edit-user-button {
            background: #FFF1C7;
            color: #946B00;
        }

        .edit-user-button:hover {
            background: #FFE6A0;
            color: #765400;
        }

        .delete-user-button {
            background: #FFE0E0;
            color: #C0392B;
        }

        .delete-user-button:hover {
            background: #FFCACA;
            color: #A5281C;
        }

        .user-action-buttons form {
            margin: 0;
        }

        /* =========================
           DATA KOSONG
        ========================= */
        .empty-row {
            padding: 28px !important;
            text-align: center;
            color: #999 !important;
        }

        /* =========================
           PESAN
        ========================= */
        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #E5F6EB;
            color: #247A43;
            border: 1px solid #C7EBD2;
        }

        .alert-danger {
            background: #FDEAEA;
            color: #B52D2D;
            border: 1px solid #F5CACA;
        }

        /* =========================
           RESPONSIVE
        ========================= */
        @media (max-width: 650px) {
            .admin-ortu-container {
                padding: 16px;
            }

            .admin-ortu-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .admin-ortu-heading h2 {
                font-size: 21px;
            }

            .add-user-button {
                width: 100%;
            }

            .user-management-section {
                padding: 15px;
            }

            .filter-ortu {
                align-items: stretch;
            }

            .search-ortu-wrapper {
                max-width: none;
            }

            .jumlah-ortu-card {
                padding: 15px;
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

            <a href="<?= site_url('admin/orang-tua') ?>" class="active">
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
        <div class="admin-ortu-container">

            <div class="admin-ortu-heading">
                <div>
                    <h2>
                        <i class="bi bi-person-hearts"></i>
                        Pengelolaan Data Orang Tua
                    </h2>
                    <p>Kelola data akun orang tua yang terdaftar di sekolah.</p>
                </div>

                <a href="<?= site_url('admin/orang-tua/tambah') ?>"
                   class="add-user-button">
                    <i class="bi bi-plus-circle"></i>
                    Tambah Orang Tua
                </a>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle"></i>
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle"></i>
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <section class="user-management-section">

                <!-- JUMLAH ORANG TUA -->
                <div class="jumlah-ortu-card">
                    <div class="jumlah-ortu-icon">
                        <i class="bi bi-person-hearts"></i>
                    </div>

                    <div class="jumlah-ortu-info">
                        <strong id="jumlahOrtu">
                            <?= count($daftarOrtu) ?>
                        </strong>
                        <span>Total orang tua yang terdaftar</span>
                    </div>
                </div>

                <!-- PENCARIAN -->
                <div class="filter-ortu">
                    <div class="search-ortu-wrapper">
                        <i class="bi bi-search"></i>
                        <input type="text"
                               id="searchOrtu"
                               placeholder="Cari nama, username, alamat, atau nomor HP...">
                    </div>
                </div>

                <div class="search-result" id="hasilPencarian">
                    Menampilkan <?= count($daftarOrtu) ?> data orang tua.
                </div>

                <!-- TABEL -->
                <div class="table-responsive">
                    <table class="ortu-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>ID Orang Tua</th>
                                <th>Nama Orang Tua</th>
                                <th>Username</th>
                                <th>Alamat</th>
                                <th>No. HP</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="tabelOrtu">
                            <?php if (!empty($daftarOrtu)): ?>
                                <?php foreach ($daftarOrtu as $index => $ortu): ?>
                                    <?php
                                    $idOrtu = $ortu['idOrtu'] ?? '';
                                    $namaOrtu = $ortu['namaOrtu'] ?? '-';
                                    $username = $ortu['user']['username'] ?? '-';
                                    $alamat = $ortu['alamat'] ?? '-';
                                    $noHp = $ortu['noHp'] ?? '-';
                                    ?>

                                    <tr class="baris-ortu">
                                        <td><?= $index + 1 ?></td>
                                        <td><?= esc($idOrtu) ?></td>
                                        <td><?= esc($namaOrtu) ?></td>
                                        <td><?= esc($username) ?></td>
                                        <td><?= esc($alamat) ?></td>
                                        <td><?= esc($noHp) ?></td>

                                        <td>
                                            <div class="user-action-buttons">

                                                <a href="<?= site_url('admin/orang-tua/detail/' . $idOrtu) ?>"
                                                   class="detail-user-button">
                                                    <i class="bi bi-eye"></i>
                                                    Detail
                                                </a>

                                                <a href="<?= site_url('admin/orang-tua/edit/' . $idOrtu) ?>"
                                                   class="edit-user-button">
                                                    <i class="bi bi-pencil-square"></i>
                                                    Edit
                                                </a>

                                                <form action="<?= site_url('admin/orang-tua/hapus/' . $idOrtu) ?>"
                                                      method="post"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data orang tua ini?')">
                                                    <?= csrf_field() ?>

                                                    <button type="submit"
                                                            class="delete-user-button">
                                                        <i class="bi bi-trash"></i>
                                                        Hapus
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="empty-row">
                                        Belum ada data orang tua.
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

            // =========================
            // PENCARIAN ORANG TUA
            // =========================
            const searchInput = document.getElementById('searchOrtu');
            const rows = document.querySelectorAll('.baris-ortu');
            const hasilPencarian = document.getElementById('hasilPencarian');

            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    const keyword = this.value.toLowerCase().trim();
                    let jumlahTampil = 0;

                    rows.forEach(function (row) {
                        const teks = row.textContent.toLowerCase();
                        const cocok = teks.includes(keyword);

                        row.style.display = cocok ? '' : 'none';

                        if (cocok) {
                            jumlahTampil++;
                        }
                    });

                    if (hasilPencarian) {
                        hasilPencarian.textContent =
                            'Menampilkan ' + jumlahTampil +
                            ' dari ' + rows.length + ' data orang tua.';
                    }
                });
            }
        });
    </script>

</body>
</html>
