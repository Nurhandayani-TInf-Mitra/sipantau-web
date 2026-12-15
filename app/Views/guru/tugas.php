<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .tugas-container {
            width: 90%;
            max-width: 1100px;
            margin: 30px auto;
        }

        .tugas-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .tugas-heading h2 {
            margin: 0 0 7px;
            color: #333;
        }

        .tugas-heading p {
            margin: 0;
            color: #777;
        }

        .btn-tambah, .btn-filter, .btn-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-tambah, .btn-filter {
            background: #d9f5df;
            color: #287a3d;
        }

        .btn-tambah:hover, .btn-filter:hover {
            background: #bce9c6;
            color: #1d6330;
        }

        .btn-reset {
            background: #f1eaf0;
            color: #704568;
        }

        .btn-reset:hover {
            background: #eaddea;
            color: #704568;
        }

        .tugas-summary {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #fff7fd;
            border: 1px solid #f3d9ed;
            border-radius: 10px;
            padding: 17px;
            margin-bottom: 22px;
        }

        .tugas-summary-icon {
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

        .tugas-summary-info strong {
            display: block;
            font-size: 21px;
            color: #444;
        }

        .tugas-summary-info span {
            color: #777;
            font-size: 13px;
        }

        .tugas-card {
            background: #fff5fc;
            padding: 22px;
            border: 1px solid #efc1e8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(180, 100, 160, 0.06);
            margin-bottom: 22px;
        }

        .tugas-card h3 {
            margin: 0 0 18px;
            color: #444;
            font-size: 17px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 17px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 7px;
            color: #555;
            font-size: 13px;
            font-weight: 600;
        }

        .filter-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e3cfe0;
            border-radius: 8px;
            background: #fff;
            color: #444;
            font-size: 13px;
        }

        .filter-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            background: #fff;
            border: 1px solid #eaddea;
            border-radius: 10px;
        }

        .tugas-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            background: #fff;
        }

        .tugas-table th, .tugas-table td {
            padding: 13px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }

        .tugas-table th {
            background: #f8e8f5;
            color: #444;
            font-weight: 600;
            white-space: nowrap;
        }

        .tugas-table tbody tr:hover {
            background: #fff9fd;
        }

        .tugas-table tbody tr:last-child td {
            border-bottom: none;
        }

        .judul-tugas {
            color: #704568;
            font-weight: 600;
            min-width: 160px;
        }

        .status-deadline {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-belum {
            background: #e1f5e5;
            color: #287a3d;
        }

        .status-lewat {
            background: #ffe3e3;
            color: #b42318;
        }

        .aksi-wrapper {
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .aksi-wrapper form {
            margin: 0;
        }

        .btn-aksi {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 7px 10px;
            border: none;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-lihat {
            background: #d9f5df;
            color: #287a3d;
        }

        .btn-edit {
            background: #fff0c9;
            color: #946200;
        }

        .btn-hapus {
            background: #ffe3e3;
            color: #b42318;
        }

        .empty-message, .error-message, .success-message {
            padding: 16px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 18px;
        }

        .empty-message {
            background: #f8f8f8;
            color: #777;
        }

        .error-message {
            background: #fff0f0;
            color: #b42318;
        }

        .success-message {
            background: #eaf8ed;
            color: #287a3d;
        }

        .urutan-info {
            margin: -7px 0 14px;
            color: #777;
            font-size: 12px;
        }

        @media (max-width: 700px) {
            .tugas-container {
                width: 94%;
                margin: 22px auto;
            }

            .tugas-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .btn-tambah {
                width: 100%;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .tugas-card {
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

    <button type="button" class="hamburger-button" id="guruMenuButton"
        aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="guruMenu">
        <i class="bi bi-list"></i>
    </button>

    <nav class="admin-menu guru-menu" id="guruMenu">
        <a href="<?= site_url('guru/dashboard') ?>"><i class="bi bi-house"></i> Dashboard</a>
        <a href="<?= site_url('guru/siswa') ?>"><i class="bi bi-mortarboard"></i> Siswa</a>
        <a href="<?= site_url('guru/kelas') ?>"><i class="bi bi-building"></i> Kelas</a>
        <a href="<?= site_url('guru/jadwal') ?>"><i class="bi bi-calendar-week"></i> Jadwal Mengajar</a>
        <a href="<?= site_url('guru/tugas') ?>" class="active"><i class="bi bi-journal-text"></i> Tugas</a>
        <a href="<?= site_url('guru/nilai') ?>"><i class="bi bi-bar-chart"></i> Nilai</a>
        <a href="<?= site_url('guru/absensi') ?>"><i class="bi bi-calendar-check"></i> Absensi</a>
        <a href="<?= site_url('guru/perilaku') ?>"><i class="bi bi-clipboard2-check"></i> Perilaku</a>
        <a href="<?= site_url('guru/profil') ?>"><i class="bi bi-person-circle"></i> Profil</a>
        <a href="<?= site_url('logout') ?>" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
</header>

<main class="tugas-container">

    <div class="tugas-heading">
        <div>
            <h2><i class="bi bi-journal-text"></i> Data Tugas</h2>
            <p>Daftar tugas yang telah Anda berikan kepada siswa.</p>
        </div>

        <a href="<?= site_url('guru/tugas/tambah') ?>" class="btn-tambah">
            <i class="bi bi-plus-circle"></i> Tambah Tugas
        </a>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="error-message">
            <i class="bi bi-exclamation-circle"></i>
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="success-message">
            <i class="bi bi-check-circle"></i>
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($apiError)): ?>
        <div class="error-message">
            <i class="bi bi-exclamation-circle"></i>
            <?= esc($apiError) ?>
        </div>
    <?php else: ?>

        <div class="tugas-summary">
            <div class="tugas-summary-icon">
                <i class="bi bi-journal-text"></i>
            </div>
            <div class="tugas-summary-info">
                <strong><?= count($daftarTugas) ?></strong>
                <span>Total tugas sesuai filter</span>
            </div>
        </div>

        <section class="tugas-card">
            <h3><i class="bi bi-funnel"></i> Filter Data Tugas</h3>

            <form action="<?= site_url('guru/tugas') ?>" method="get">
                <div class="filter-grid">

                    <div class="filter-group">
                        <label for="status">Status Deadline</label>
                        <select name="status" id="status">
                            <option value="">Semua Status</option>
                            <option value="belum_lewat" <?= $statusTerpilih === 'belum_lewat' ? 'selected' : '' ?>>
                                Belum Lewat
                            </option>
                            <option value="sudah_lewat" <?= $statusTerpilih === 'sudah_lewat' ? 'selected' : '' ?>>
                                Sudah Lewat
                            </option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="kelas">Kelas</label>
                        <select name="kelas" id="kelas">
                            <option value="">Semua Kelas</option>
                            <?php foreach ($daftarKelas as $id => $nama): ?>
                                <option value="<?= esc($id) ?>"
                                    <?= (string) $kelasTerpilih === (string) $id ? 'selected' : '' ?>>
                                    <?= esc($nama) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="mapel">Mata Pelajaran</label>
                        <select name="mapel" id="mapel">
                            <option value="">Semua Mata Pelajaran</option>
                            <?php foreach ($daftarMapel as $id => $nama): ?>
                                <option value="<?= esc($id) ?>"
                                    <?= (string) $mapelTerpilih === (string) $id ? 'selected' : '' ?>>
                                    <?= esc($nama) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn-filter">
                        <i class="bi bi-search"></i> Terapkan Filter
                    </button>

                    <a href="<?= site_url('guru/tugas') ?>" class="btn-reset">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </form>
        </section>

        <section class="tugas-card">
            <h3><i class="bi bi-list-ul"></i> Daftar Tugas</h3>
            <p class="urutan-info">
                <i class="bi bi-sort-down"></i>
                Diurutkan berdasarkan deadline terbaru ke terlama.
            </p>

            <?php if (empty($daftarTugas)): ?>
                <div class="empty-message">
                    <i class="bi bi-journal-x"></i>
                    <p>Tidak ada tugas yang sesuai dengan filter yang dipilih.</p>
                </div>
            <?php else: ?>

                <div class="table-wrapper">
                    <table class="tugas-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Judul Tugas</th>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($daftarTugas as $tugas): ?>
                                <?php
                                    $deadline = $tugas['deadline'] ?? '';
                                    $sudahLewat = $deadline !== '' && $deadline < date('Y-m-d');
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        <div class="judul-tugas">
                                            <?= esc(trim($tugas['judulTugas'] ?? '-')) ?>
                                        </div>
                                    </td>

                                    <td><?= esc($tugas['kelas']['namaKelas'] ?? '-') ?></td>
                                    <td><?= esc($tugas['mapel']['namaMapel'] ?? '-') ?></td>

                                    <td>
                                        <?= $deadline !== '' ? esc(date('d-m-Y', strtotime($deadline))) : '-' ?>
                                    </td>

                                    <td>
                                        <?php if ($sudahLewat): ?>
                                            <span class="status-deadline status-lewat">Sudah Lewat</span>
                                        <?php else: ?>
                                            <span class="status-deadline status-belum">Belum Lewat</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <div class="aksi-wrapper">
                                            <a href="<?= site_url('guru/tugas/detail/' . $tugas['idTugas']) ?>"
                                                class="btn-aksi btn-lihat" title="Detail">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>

                                            <a href="<?= site_url('guru/tugas/edit/' . $tugas['idTugas']) ?>"
                                                class="btn-aksi btn-edit" title="Edit">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>

                                            <form action="<?= site_url('guru/tugas/hapus/' . $tugas['idTugas']) ?>"
                                                method="post"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn-aksi btn-hapus" title="Hapus">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>
        </section>

    <?php endif; ?>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const button = document.getElementById('guruMenuButton');
    const menu = document.getElementById('guruMenu');

    if (!button || !menu) return;

    const icon = button.querySelector('i');

    function aturMenu(status) {
        menu.classList.toggle('show', status);
        button.setAttribute('aria-expanded', String(status));
        button.setAttribute('aria-label', status ? 'Tutup menu navigasi' : 'Buka menu navigasi');

        if (icon) {
            icon.className = status ? 'bi bi-x-lg' : 'bi bi-list';
        }
    }

    button.addEventListener('click', function (event) {
        event.stopPropagation();
        aturMenu(!menu.classList.contains('show'));
    });

    menu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            aturMenu(false);
        });
    });

    document.addEventListener('click', function (event) {
        if (!menu.contains(event.target) && !button.contains(event.target)) {
            aturMenu(false);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') aturMenu(false);
    });
});
</script>

</body>
</html>
