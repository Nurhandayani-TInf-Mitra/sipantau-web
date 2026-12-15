<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .mapel-container {
            width: 90%;
            max-width: 1100px;
            margin: 30px auto;
        }

        .mapel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .mapel-heading h2 {
            margin: 0 0 7px;
            color: #333;
        }

        .mapel-heading p {
            margin: 0;
            color: #777;
        }

        .add-mapel-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 16px;
            border-radius: 8px;
            background: #ffc107;
            color: #333;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s ease;
            white-space: nowrap;
        }

        .add-mapel-button:hover {
            background: #e9ae00;
            color: #222;
        }

        .mapel-summary {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #fff7fd;
            border: 1px solid #f3d9ed;
            border-radius: 10px;
            padding: 17px;
            margin-bottom: 22px;
        }

        .mapel-summary-icon {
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

        .mapel-summary-info strong {
            display: block;
            font-size: 21px;
            color: #444;
        }

        .mapel-summary-info span {
            color: #777;
            font-size: 13px;
        }

        .mapel-card {
            background: #fff5fc;
            padding: 22px;
            border: 1px solid #efc1e8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(180, 100, 160, 0.06);
        }

        .mapel-card h3 {
            margin: 0 0 18px;
            color: #444;
            font-size: 17px;
        }

        .mapel-search {
            margin-bottom: 16px;
        }

        .mapel-search label {
            display: block;
            margin-bottom: 7px;
            color: #555;
            font-size: 13px;
            font-weight: 600;
        }

        .mapel-search input {
            width: 100%;
            box-sizing: border-box;
            padding: 11px 12px;
            border: 1px solid #e2c9df;
            border-radius: 8px;
            background: #fff;
            color: #444;
            font-size: 14px;
        }

        .mapel-search input:focus {
            outline: none;
            border-color: #bd83b2;
            box-shadow: 0 0 0 3px rgba(189, 131, 178, 0.12);
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            background: #fff;
            border: 1px solid #eaddea;
            border-radius: 10px;
        }

        .mapel-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
            background: #fff;
        }

        .mapel-table th,
        .mapel-table td {
            padding: 13px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        .mapel-table th {
            background: #f8e8f5;
            color: #444;
            font-weight: 600;
        }

        .mapel-table tbody tr:hover {
            background: #fff9fd;
        }

        .mapel-table tbody tr:last-child td {
            border-bottom: none;
        }

        .nama-mapel {
            color: #704568;
            font-weight: 600;
        }

        .user-action-buttons {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
        }

        .user-action-buttons a,
        .user-action-buttons button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 8px 11px;
            border: none;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: 0.2s ease;
        }

        .detail-user-button {
            background: #d9f5df;
            color: #287a3d;
        }

        .detail-user-button:hover {
            background: #bce9c6;
            color: #1d6330;
        }

        .edit-user-button {
            background: #fff0c2;
            color: #8a6500;
        }

        .edit-user-button:hover {
            background: #ffe49a;
            color: #6f5100;
        }

        .delete-user-button {
            background: #ffe1e1;
            color: #b42318;
        }

        .delete-user-button:hover {
            background: #ffcaca;
            color: #8f1c14;
        }

        .user-action-buttons form {
            margin: 0;
        }

        .search-result {
            margin: 12px 0 0;
            color: #777;
            font-size: 13px;
        }

        .empty-message {
            padding: 18px;
            border-radius: 8px;
            background: #f8f8f8;
            color: #777;
            text-align: center;
        }

        .alert {
            margin-bottom: 18px;
        }

        @media (max-width: 700px) {
            .mapel-container {
                width: 94%;
                margin: 22px auto;
            }

            .mapel-card {
                padding: 16px;
            }

            .mapel-heading {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body class="guru-dashboard-page">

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

        <a href="<?= site_url('admin/mata-pelajaran') ?>" class="active">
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

<main class="mapel-container">

    <div class="mapel-heading">

        <div>
            <h2>
                <i class="bi bi-book"></i>
                Data Mata Pelajaran
            </h2>

            <p>Daftar mata pelajaran yang diajarkan di sekolah.</p>
        </div>

        <a
            href="<?= site_url('admin/mata-pelajaran/tambah') ?>"
            class="add-mapel-button">
            <i class="bi bi-plus-circle"></i>
            Tambah Mata Pelajaran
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

    <div class="mapel-summary">

        <div class="mapel-summary-icon">
            <i class="bi bi-book"></i>
        </div>

        <div class="mapel-summary-info">
            <strong><?= count($daftarMapel ?? []) ?></strong>
            <span>Total mata pelajaran yang diajarkan</span>
        </div>

    </div>

    <section class="mapel-card">

        <h3>
            <i class="bi bi-list-ul"></i>
            Daftar Mata Pelajaran
        </h3>

        <div class="mapel-search">

            <label for="searchMapel">
                <i class="bi bi-search"></i>
                Cari ID atau Nama Mata Pelajaran
            </label>

            <input
                type="text"
                id="searchMapel"
                placeholder="Masukkan ID atau nama mata pelajaran..."
                autocomplete="off">

        </div>

        <?php if (!empty($daftarMapel)): ?>

            <div class="table-wrapper">

                <table class="mapel-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>ID Mata Pelajaran</th>
                            <th>Nama Mata Pelajaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="tabelMapel">

                        <?php $no = 1; ?>

                        <?php foreach ($daftarMapel as $mapel): ?>

                            <?php
                                $idMapel = (string) ($mapel['idMapel'] ?? '');
                                $namaMapel = $mapel['namaMapel'] ?? '-';
                            ?>

                            <tr data-carian="<?= esc(mb_strtolower($idMapel . ' ' . $namaMapel)) ?>">

                                <td><?= $no++ ?></td>

                                <td>
                                    <?= esc($idMapel ?: '-') ?>
                                </td>

                                <td>
                                    <span class="nama-mapel">
                                        <?= esc($namaMapel) ?>
                                    </span>
                                </td>

                                <td>

                                    <div class="user-action-buttons">

                                        <a
                                            href="<?= site_url('admin/mata-pelajaran/detail/' . rawurlencode($idMapel)) ?>"
                                            class="detail-user-button">
                                            <i class="bi bi-eye"></i>
                                            Detail
                                        </a>

                                        <a
                                            href="<?= site_url('admin/mata-pelajaran/edit/' . rawurlencode($idMapel)) ?>"
                                            class="edit-user-button">
                                            <i class="bi bi-pencil-square"></i>
                                            Edit
                                        </a>

                                        <form
                                            action="<?= site_url('admin/mata-pelajaran/hapus/' . rawurlencode($idMapel)) ?>"
                                            method="post"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus mata pelajaran ini?');">

                                            <?= csrf_field() ?>

                                            <button type="submit" class="delete-user-button">
                                                <i class="bi bi-trash"></i>
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <p id="hasilPencarian" class="search-result"></p>

        <?php else: ?>

            <div class="empty-message">
                <i class="bi bi-book"></i>
                <p>Belum ada data mata pelajaran.</p>
            </div>

        <?php endif; ?>

    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // MENU NAVIGASI
    // =====================================

    const hamburgerButton = document.getElementById('hamburgerButton');
    const adminMenu = document.getElementById('adminMenu');

    if (hamburgerButton && adminMenu) {

        const icon = hamburgerButton.querySelector('i');

        function aturMenu(status) {

            adminMenu.classList.toggle('show', status);

            hamburgerButton.setAttribute(
                'aria-expanded',
                String(status)
            );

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

        adminMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                aturMenu(false);
            });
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

    // =====================================
    // PENCARIAN MATA PELAJARAN
    // =====================================

    const searchInput = document.getElementById('searchMapel');
    const tabelMapel = document.getElementById('tabelMapel');
    const hasilPencarian = document.getElementById('hasilPencarian');

    if (searchInput && tabelMapel && hasilPencarian) {

        const seluruhBaris = tabelMapel.querySelectorAll('tr[data-carian]');

        searchInput.addEventListener('input', function () {

            const keyword = this.value.trim().toLowerCase();

            let jumlahTampil = 0;

            seluruhBaris.forEach(function (baris) {

                const teks = baris.dataset.carian || '';
                const cocok = teks.includes(keyword);

                baris.style.display = cocok ? '' : 'none';

                if (cocok) {
                    jumlahTampil++;
                }

            });

            if (keyword !== '') {

                hasilPencarian.textContent =
                    jumlahTampil + ' dari ' +
                    seluruhBaris.length +
                    ' mata pelajaran ditemukan.';

            } else {

                hasilPencarian.textContent = '';

            }

        });
    }

});
</script>

</body>
</html>
