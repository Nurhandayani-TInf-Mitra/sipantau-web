<?php
$tanggalHariIni = date('Y-m-d');

$daftarTugas = $daftarTugas ?? [];
$jumlahTugas = count($daftarTugas);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tugas - SiPantau</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* =====================================
           TATA LETAK HALAMAN
        ===================================== */

        body {
            background: #ffffff;
        }

        .tugas-page-header {
            width: calc(100% - 32px);
            max-width: 982px;
            margin: 12px auto 24px;
            padding: 25px 26px;
            min-height: 148px;
            box-sizing: border-box;
            background: #f0cbed;
            border-radius: 16px;
            box-shadow: none;
        }

        .tugas-page-header .brand {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .tugas-page-header .brand img {
            width: 120px;
            height: 90px;
            object-fit: contain;
        }

        .tugas-page-header .brand h1 {
            margin: 0 0 4px;
            font-size: 28px;
            color: #292331;
        }

        .tugas-page-header .brand p {
            margin: 0;
            font-size: 17px;
            color: #292331;
        }

        .tugas-page-header .hamburger-button {
            background: #ffffff;
            color: #555;
            border-radius: 9px;
        }

        .tugas-page-header .admin-menu {
            z-index: 1000;
        }

        .tugas-page-container {
            width: calc(100% - 32px);
            max-width: 982px;
            margin: 0 auto 40px;
            padding: 0;
            box-sizing: border-box;
        }

        /* =====================================
           JUDUL DAN TOMBOL TAMBAH
        ===================================== */

        .tugas-page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 18px;
        }

        .tugas-heading-title h2 {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 5px;
            font-size: 21px;
            color: #333;
        }

        .tugas-heading-title h2 i {
            color: #9b6599;
            font-size: 20px;
        }

        .tugas-heading-title p {
            margin: 0;
            color: #777;
            font-size: 14px;
        }

        .tugas-page-heading .add-user-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 15px;
            border: none;
            border-radius: 9px;
            background: #ffc400;
            color: #332900;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .tugas-page-heading .add-user-button:hover {
            background: #edb900;
        }

        /* =====================================
           NOTIFIKASI
        ===================================== */

        .tugas-alert {
            margin-bottom: 16px;
        }

        /* =====================================
           CARD RINGKASAN
        ===================================== */

        .tugas-summary-card {
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 72px;
            box-sizing: border-box;
            padding: 12px 15px;
            margin-bottom: 19px;
            border: 1px solid #efd8e9;
            border-radius: 11px;
            background: #fff9fd;
        }

        .tugas-summary-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 9px;
            background: #f8eaf5;
            color: #986092;
            font-size: 21px;
        }

        .tugas-summary-info h3 {
            margin: 0 0 2px;
            font-size: 20px;
            color: #3d3540;
        }

        .tugas-summary-info p {
            margin: 0;
            font-size: 12px;
            color: #777;
        }

        /* =====================================
           CARD DAFTAR TUGAS
        ===================================== */

        .tugas-content-card {
            padding: 18px 20px 20px;
            border: 1px solid #e9cde3;
            border-radius: 16px;
            background: #fff7fc;
            box-shadow: none;
        }

        .tugas-list-heading {
            margin-bottom: 15px;
        }

        .tugas-list-heading h3 {
            display: flex;
            align-items: center;
            gap: 7px;
            margin: 0;
            font-size: 15px;
            color: #454047;
        }

        /* =====================================
           FILTER
           Susunan filter tetap dipertahankan
        ===================================== */

        .tugas-filter-container {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        .tugas-filter-item {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }

        .tugas-filter-item label {
            font-size: 12px;
            font-weight: 600;
            color: #555;
        }

        .tugas-filter-item select,
        .tugas-filter-item input {
            width: 100%;
            min-width: 0;
            height: 37px;
            padding: 7px 10px;
            box-sizing: border-box;
            border: 1px solid #e1cddd;
            border-radius: 8px;
            background: #ffffff;
            color: #444;
            font-size: 12px;
        }

        .tugas-filter-item select:focus,
        .tugas-filter-item input:focus {
            outline: none;
            border-color: #b77bad;
            box-shadow: 0 0 0 2px rgba(183, 123, 173, .12);
        }

        /* =====================================
           TABEL
        ===================================== */

        .tugas-content-card .user-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #eee1eb;
            border-radius: 10px;
            background: #ffffff;
        }

        .tugas-content-card .user-table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
        }

        .tugas-content-card .user-table thead th {
            padding: 12px 13px;
            background: #f7eaf4;
            color: #49414a;
            font-size: 13px;
            font-weight: 700;
            text-align: left;
            white-space: nowrap;
        }

        .tugas-content-card .user-table tbody td {
            padding: 12px 13px;
            border-bottom: 1px solid #eeeeee;
            color: #514b54;
            font-size: 13px;
            vertical-align: middle;
        }

        .tugas-content-card .user-table tbody tr:last-child td {
            border-bottom: none;
        }

        .tugas-content-card .user-table tbody tr:hover {
            background: #fffafd;
        }

        .tugas-status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .tugas-status-lewat {
            background: #fde4e4;
            color: #b83232;
        }

        .tugas-status-belum {
            background: #e0f4e6;
            color: #287744;
        }

        .tugas-content-card .user-action-buttons {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
        }

        .tugas-content-card .user-action-buttons a,
        .tugas-content-card .user-action-buttons button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            min-width: 62px;
            padding: 5px 9px;
            border: none;
            border-radius: 6px;
            font-size: 11px;
            text-decoration: none;
            cursor: pointer;
        }

        .tugas-content-card .detail-user-button {
            background: #dcf3e2;
            color: #287744;
        }

        .tugas-content-card .edit-user-button {
            background: #fff1c7;
            color: #856400;
        }

        .tugas-content-card .delete-user-button {
            background: #fde1e1;
            color: #a52d2d;
        }

        .tugas-content-card .user-action-buttons form {
            margin: 0;
        }

        #tidakAdaHasil td {
            padding: 20px;
            text-align: center;
            color: #777;
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 768px) {
            .tugas-page-header {
                min-height: auto;
                padding: 20px;
            }

            .tugas-page-header .brand img {
                width: 85px;
                height: 70px;
            }

            .tugas-page-header .brand h1 {
                font-size: 23px;
            }

            .tugas-page-header .brand p {
                font-size: 13px;
            }

            .tugas-filter-container {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 480px) {
            .tugas-page-heading {
                align-items: flex-start;
            }

            .tugas-page-heading .add-user-button {
                padding: 9px 10px;
                font-size: 12px;
            }

            .tugas-heading-title h2 {
                font-size: 18px;
            }

            .tugas-heading-title p {
                font-size: 12px;
            }

            .tugas-filter-container {
                grid-template-columns: 1fr;
            }

            .tugas-content-card {
                padding: 14px 12px;
            }

            .tugas-page-header .brand {
                gap: 9px;
            }

            .tugas-page-header .brand img {
                width: 65px;
                height: 60px;
            }

            .tugas-page-header .brand h1 {
                font-size: 20px;
            }

            .tugas-page-header .brand p {
                font-size: 11px;
            }
        }


.tugas-page-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.tugas-page-heading h2 {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 5px;
}

.tugas-page-heading h2 i {
    color: #9b59a5;
}

.tugas-page-heading p {
    margin: 0;
    color: #777;
}

.tugas-summary-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px;
    margin-bottom: 20px;
    background: #fff8fd;
    border: 1px solid #efd8eb;
    border-radius: 12px;
}

.tugas-summary-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border-radius: 10px;
    background: #f8eaf6;
    color: #9b59a5;
    font-size: 21px;
}

.tugas-summary-info h3 {
    margin: 0 0 3px;
    font-size: 20px;
}

.tugas-summary-info p {
    margin: 0;
    color: #777;
    font-size: 13px;
}

.tugas-content-card {
    background: #fff7fc;
    border: 1px solid #e9cfe5;
    border-radius: 14px;
    padding: 20px;
}

.tugas-content-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 16px;
    font-size: 16px;
    color: #444;
}

.tugas-content-title i {
    color: #777;
}

@media (max-width: 600px) {
    .tugas-page-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .tugas-page-heading .add-user-button {
        width: 100%;
        text-align: center;
    }

    .tugas-content-card {
        padding: 14px;
    }
}

    </style>
</head>

<body>

<!-- HEADER -->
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

        <a href="<?= site_url('admin/dashboard') ?>">
            <i class="bi bi-house"></i> Dashboard
        </a>

        <a href="<?= site_url('admin/pengguna') ?>">
            <i class="bi bi-people"></i> Pengguna
        </a>

        <a href="<?= site_url('admin/siswa') ?>">
            <i class="bi bi-mortarboard"></i> Siswa
        </a>

        <a href="<?= site_url('admin/orang-tua') ?>">
            <i class="bi bi-person-hearts"></i> Orang Tua
        </a>

        <a href="<?= site_url('admin/guru') ?>">
            <i class="bi bi-person-workspace"></i> Guru
        </a>

        <a href="<?= site_url('admin/kelas') ?>">
            <i class="bi bi-building"></i> Kelas
        </a>

        <a href="<?= site_url('admin/mata-pelajaran') ?>">
            <i class="bi bi-book"></i> Mata Pelajaran
        </a>

        <a href="<?= site_url('admin/jadwal') ?>">
            <i class="bi bi-calendar-week"></i> Jadwal Mengajar
        </a>

        <a href="<?= site_url('admin/tugas') ?>" class="active">
            <i class="bi bi-journal-text"></i> Tugas
        </a>

        <a href="<?= site_url('admin/nilai') ?>">
            <i class="bi bi-bar-chart"></i> Nilai
        </a>

        <a href="<?= site_url('admin/absensi') ?>">
            <i class="bi bi-calendar-check"></i> Absensi
        </a>

        <a href="<?= site_url('admin/perilaku') ?>">
            <i class="bi bi-clipboard2-check"></i> Perilaku
        </a>

        <a href="<?= site_url('admin/profil') ?>">
            <i class="bi bi-person-circle"></i> Profil
        </a>

        <a href="<?= site_url('logout') ?>"
           onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>

    </nav>
</header>


<!-- KONTEN UTAMA -->

<main class="dashboard-container tugas-page-container">

    <div class="tugas-page-heading">
        <div>
            <h2>
                <i class="bi bi-journal-text"></i>
                Pengelolaan Tugas
            </h2>
            <p>Kelola dan pantau tugas berdasarkan mata pelajaran, kelas, guru, dan deadline.</p>
        </div>

        <a href="<?= site_url('admin/tugas/tambah') ?>" class="add-user-button">
            <i class="bi bi-plus-circle"></i>
            Tambah Tugas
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

    <div class="tugas-summary-card">
        <div class="tugas-summary-icon">
            <i class="bi bi-journal-text"></i>
        </div>
        <div class="tugas-summary-info">
            <h3 id="jumlahTugas"><?= count($daftarTugas ?? []) ?></h3>
            <p id="keteranganJumlahTugas">Total tugas yang terdaftar</p>
        </div>
    </div>

    <section class="tugas-content-card">

        <h3 class="tugas-content-title">
            <i class="bi bi-list-ul"></i>
            Daftar Tugas
        </h3>

        <div class="tugas-filter-container">

            <div class="tugas-filter-item">
                <label for="filterStatus">Status Deadline</label>
                <select id="filterStatus">
                    <option value="">Semua Status</option>
                    <option value="belum">Belum Lewat</option>
                    <option value="lewat">Sudah Lewat</option>
                </select>
            </div>

            <div class="tugas-filter-item">
                <label for="filterKelas">Kelas</label>
                <select id="filterKelas">
                    <option value="">Semua Kelas</option>
                    <?php foreach (($daftarKelas ?? []) as $kelas): ?>
                        <option value="<?= esc($kelas['namaKelas'] ?? '') ?>">
                            <?= esc($kelas['namaKelas'] ?? '') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="tugas-filter-item">
                <label for="filterMapel">Mata Pelajaran</label>
                <select id="filterMapel">
                    <option value="">Semua Mata Pelajaran</option>
                    <?php foreach (($daftarMapel ?? []) as $mapel): ?>
                        <option value="<?= esc($mapel['namaMapel'] ?? '') ?>">
                            <?= esc($mapel['namaMapel'] ?? '') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="tugas-filter-item">
                <label for="filterGuru">Guru</label>
                <select id="filterGuru">
                    <option value="">Semua Guru</option>
                    <?php foreach (($daftarGuru ?? []) as $guru): ?>
                        <option value="<?= esc($guru['namaGuru'] ?? '') ?>">
                            <?= esc($guru['namaGuru'] ?? '') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="tugas-filter-item tugas-search-item">
                <label for="searchTugas">Pencarian</label>
                <input type="text"
                       id="searchTugas"
                       placeholder="Cari judul tugas...">
            </div>

        </div>

        <div class="user-table-wrapper">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Tugas</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                        <th>Guru</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabelTugas">

                    <?php if (!empty($daftarTugas)): ?>
                        <?php $no = 1; ?>

                        <?php foreach ($daftarTugas as $tugas): ?>
                            <?php
                            $idTugas = $tugas['idTugas'] ?? '';
                            $judulTugas = $tugas['judulTugas'] ?? '';
                            $namaMapel = $tugas['mapel']['namaMapel'] ?? '';
                            $namaKelas = $tugas['kelas']['namaKelas'] ?? '';
                            $namaGuru = $tugas['guru']['namaGuru'] ?? '';

                            $deadline = !empty($tugas['deadline'])
                                ? substr((string) $tugas['deadline'], 0, 10)
                                : '';

                            $statusDeadline = (
                                $deadline !== '' &&
                                $deadline < $tanggalHariIni
                            ) ? 'lewat' : 'belum';
                            ?>

                            <tr
                                data-status="<?= esc($statusDeadline) ?>"
                                data-kelas="<?= esc($namaKelas) ?>"
                                data-mapel="<?= esc($namaMapel) ?>"
                                data-guru="<?= esc($namaGuru) ?>"
                            >
                                <td><?= $no++ ?></td>
                                <td><?= esc($judulTugas) ?></td>
                                <td><?= esc($namaMapel) ?></td>
                                <td><?= esc($namaKelas) ?></td>
                                <td><?= esc($namaGuru) ?></td>
                                <td><?= esc($deadline ?: '-') ?></td>
                                <td>
                                    <?php if ($statusDeadline === 'lewat'): ?>
                                        <span class="tugas-status tugas-status-lewat">
                                            Sudah Lewat
                                        </span>
                                    <?php else: ?>
                                        <span class="tugas-status tugas-status-belum">
                                            Belum Lewat
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="user-action-buttons">
                                        <a href="<?= site_url('admin/tugas/detail/' . $idTugas) ?>"
                                           class="detail-user-button">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>

                                        <a href="<?= site_url('admin/tugas/edit/' . $idTugas) ?>"
                                           class="edit-user-button">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <form action="<?= site_url('admin/tugas/hapus/' . $idTugas) ?>"
                                              method="post"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="delete-user-button">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align:center;">
                                Belum ada data tugas.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <tr id="tidakAdaHasil" style="display:none;">
                        <td colspan="8" style="text-align:center;">
                            Data tugas tidak ditemukan.
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

    </section>
</main>

<!-- DATA GURU DAN MATA PELAJARAN -->
<script>
const dataGuruMapel = <?= json_encode(
    $daftarGuruMapel ?? [],
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

const semuaGuru = <?= json_encode(
    array_values(array_filter(array_map(
        fn($guru) => $guru['namaGuru'] ?? '',
        $daftarGuru ?? []
    ))),
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;
</script>


<!-- JAVASCRIPT -->
<script>

document.addEventListener('DOMContentLoaded', function () {

    // MENU HAMBURGER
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
            if (!adminMenu.contains(event.target) &&
                !hamburgerButton.contains(event.target)) {
                aturMenu(false);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') aturMenu(false);
        });
    }

    // ELEMEN FILTER
    const filterStatus = document.getElementById('filterStatus');
    const filterKelas = document.getElementById('filterKelas');
    const filterMapel = document.getElementById('filterMapel');
    const filterGuru = document.getElementById('filterGuru');
    const searchTugas = document.getElementById('searchTugas');

    const barisTugas = Array.from(
        document.querySelectorAll('#tabelTugas tr[data-status]')
    );

    const tidakAdaHasil = document.getElementById('tidakAdaHasil');
    const jumlahTugas = document.getElementById('jumlahTugas');
    const keteranganJumlahTugas = document.getElementById('keteranganJumlahTugas');

    // FILTER GURU BERDASARKAN MAPEL
    function updateGuruOptions() {
        const mapelDipilih = filterMapel.value;
        const guruSebelumnya = filterGuru.value;

        let daftarGuru = [];

        if (mapelDipilih === '') {
            daftarGuru = [...new Set(semuaGuru)];
        } else {
            daftarGuru = [
                ...new Set(
                    dataGuruMapel
                        .filter(item =>
                            item.mapel &&
                            item.mapel.namaMapel === mapelDipilih
                        )
                        .map(item =>
                            item.guru ? item.guru.namaGuru : ''
                        )
                        .filter(nama => nama)
                )
            ];
        }

        daftarGuru.sort((a, b) => a.localeCompare(b, 'id'));

        filterGuru.innerHTML = '';

        const opsiSemua = document.createElement('option');
        opsiSemua.value = '';
        opsiSemua.textContent = 'Semua Guru';
        filterGuru.appendChild(opsiSemua);

        daftarGuru.forEach(namaGuru => {
            const opsi = document.createElement('option');
            opsi.value = namaGuru;
            opsi.textContent = namaGuru;
            filterGuru.appendChild(opsi);
        });

        if (daftarGuru.includes(guruSebelumnya)) {
            filterGuru.value = guruSebelumnya;
        } else {
            filterGuru.value = '';
        }
    }

    // FILTER DATA DAN PERBARUI JUMLAH
    function filterDataTugas() {
        const status = filterStatus.value;
        const kelas = filterKelas.value;
        const mapel = filterMapel.value;
        const guru = filterGuru.value;
        const pencarian = searchTugas.value.toLowerCase().trim();

        let jumlahTampil = 0;

        barisTugas.forEach(baris => {
            const cocokStatus =
                !status || baris.dataset.status === status;

            const cocokKelas =
                !kelas ||
                (baris.dataset.kelas || '').toLowerCase() === kelas.toLowerCase();

            const cocokMapel =
                !mapel ||
                (baris.dataset.mapel || '').toLowerCase() === mapel.toLowerCase();

            const cocokGuru =
                !guru ||
                (baris.dataset.guru || '').toLowerCase() === guru.toLowerCase();

            const cocokPencarian =
                baris.textContent.toLowerCase().includes(pencarian);

            const tampil =
                cocokStatus &&
                cocokKelas &&
                cocokMapel &&
                cocokGuru &&
                cocokPencarian;

            baris.style.display = tampil ? '' : 'none';

            if (tampil) jumlahTampil++;
        });

        // PERBARUI ANGKA JUMLAH TUGAS
        if (jumlahTugas) {
            jumlahTugas.textContent = jumlahTampil;
        }

        // PERBARUI KETERANGAN JUMLAH
        const adaFilter =
            status !== '' ||
            kelas !== '' ||
            mapel !== '' ||
            guru !== '' ||
            pencarian !== '';

        if (keteranganJumlahTugas) {
            keteranganJumlahTugas.textContent = adaFilter
                ? 'Tugas yang sesuai dengan filter'
                : 'Total tugas yang terdaftar';
        }

        // PESAN JIKA TIDAK ADA HASIL
        if (tidakAdaHasil) {
            tidakAdaHasil.style.display =
                jumlahTampil === 0 && barisTugas.length > 0
                    ? ''
                    : 'none';
        }
    }

    // EVENT FILTER
    filterMapel.addEventListener('change', function () {
        updateGuruOptions();
        filterDataTugas();
    });

    filterStatus.addEventListener('change', filterDataTugas);
    filterKelas.addEventListener('change', filterDataTugas);
    filterGuru.addEventListener('change', filterDataTugas);
    searchTugas.addEventListener('input', filterDataTugas);

    // PENGATURAN AWAL
    updateGuruOptions();
    filterDataTugas();
});

</script>

</body>
</html>
