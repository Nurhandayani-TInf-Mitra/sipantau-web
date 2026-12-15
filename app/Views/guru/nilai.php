<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .nilai-container {
            width: 90%;
            max-width: 1100px;
            margin: 30px auto;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .page-heading h2 {
            margin: 0;
            color: #56334f;
        }

        .page-heading p {
            margin: 6px 0 0;
            color: #777;
        }

        .btn-primary-custom,
        .btn-secondary-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 16px;
            border: 0;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary-custom {
            background: #b6ffae;
            color: #28552a;
        }

        .btn-secondary-custom {
            background: #f1e4ef;
            color: #684c65;
        }

        .btn-primary-custom:hover {
            background: #a2ed99;
        }

        .btn-secondary-custom:hover {
            background: #ead5e6;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .summary-card,
        .filter-card,
        .table-card,
        .task-info-card {
            background: #fff5fc;
            border: 1px solid #efc1e8;
            border-radius: 14px;
            padding: 20px;
        }

        .summary-card {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 0;
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #fac803;
            color: #604b00;
            font-size: 23px;
            flex-shrink: 0;
        }

        .summary-card strong {
            display: block;
            font-size: 24px;
            color: #56334f;
        }

        .summary-card span {
            color: #777;
            font-size: 13px;
        }

        .filter-card,
        .task-info-card,
        .table-card {
            margin-bottom: 20px;
        }

        .filter-card h3,
        .task-info-card h3,
        .table-card h3 {
            margin: 0 0 17px;
            color: #56334f;
        }

        /* FILTER: SUSUNAN DESKTOP */
        .nilai-container .filter-grid {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            grid-template-areas:
                "kelas mapel tugas"
                "deadline siswa actions";
    column-gap: 15px;
    row-gap: 15px;
    align-items: start !important;
    width: 100%;
}

.nilai-container .filter-grid > .form-group {
    display: flex !important;
    flex-direction: column;
    align-self: start !important;
    width: 100%;
    min-width: 0;
    margin: 0 !important;
}

.nilai-container .filter-grid > .form-group label {
    display: block;
    width: 100%;
    min-height: 20px;
    line-height: 20px;
    margin: 0 0 7px !important;
}

.nilai-container .filter-grid > .form-group select,
.nilai-container .filter-grid > .form-group input {
    width: 100%;
    height: 42px;
    min-height: 42px;
    box-sizing: border-box;
    margin: 0 !important;
}

.nilai-container .filter-grid > .form-group .helper-text {
    min-height: 16px;
    line-height: 16px;
    margin-top: 6px;
}

        .nilai-container .filter-grid > .filter-kelas {
            grid-area: kelas;
            min-width: 0;
        }

        .nilai-container .filter-grid > .filter-mapel {
            grid-area: mapel;
            min-width: 0;
        }

        .nilai-container .filter-grid > .filter-tugas {
            grid-area: tugas;
            min-width: 0;
        }

        .nilai-container .filter-grid > .filter-deadline {
            grid-area: deadline;
            min-width: 0;
        }

        .nilai-container .filter-grid > .filter-siswa {
            grid-area: siswa;
            min-width: 0;
        }

        .nilai-container .filter-grid > .filter-actions {
    grid-area: actions;
    display: flex;
    align-self: end;
    align-items: stretch;
    gap: 10px;
    flex-wrap: nowrap;
    min-width: 0;
    height: 42px;
}

.nilai-container .filter-grid > .filter-actions button,
.nilai-container .filter-grid > .filter-actions a {
    height: 42px;
    min-width: 110px;
    box-sizing: border-box;
    white-space: nowrap;
}

        .nilai-container .filter-grid > .form-group {
            display: block !important;
            width: 100%;
            margin: 0;
        }

        .nilai-container .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: #684c65;
            font-size: 14px;
        }

        .nilai-container .form-group select,
        .nilai-container .form-group input {
            display: block;
            width: 100%;
            height: 42px;
            padding: 10px 11px;
            border: 1px solid #dfc7da;
            border-radius: 8px;
            background: #fff;
            color: #493b47;
            box-sizing: border-box;
            font-size: 14px;
            margin: 0;
        }

        .nilai-container .form-group select:disabled {
            background: #f1eeee;
            cursor: not-allowed;
        }

        .filter-actions button,
        .filter-actions a {
            min-width: 110px;
        }

        .helper-text {
            color: #888;
            font-size: 12px;
            margin-top: 6px;
        }

        .task-info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .task-info-item {
            background: #fff;
            border: 1px solid #ead8e6;
            border-radius: 9px;
            padding: 13px;
            min-width: 0;
        }

        .task-info-item small,
        .task-description small {
            display: block;
            color: #888;
            margin-bottom: 6px;
        }

        .task-info-item strong {
            color: #56334f;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .task-description {
            margin-top: 15px;
            background: #fff;
            border: 1px solid #ead8e6;
            border-radius: 9px;
            padding: 13px;
        }

        .task-description p {
            margin: 0;
            color: #493b47;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .table-heading h3 {
            margin: 0;
            color: #56334f;
        }

        .table-wrapper {
            overflow-x: auto;
            background: #fff;
            border: 1px solid #ead8e6;
            border-radius: 10px;
        }

        .nilai-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
            background: #fff;
        }

        .nilai-table th,
        .nilai-table td {
            padding: 13px 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
            vertical-align: middle;
        }

        .nilai-table th {
            background: #f6e8f3;
            color: #56334f;
            white-space: nowrap;
            font-weight: 700;
        }

        .nilai-table tbody tr {
            background: #fff;
        }

        .nilai-table tbody tr:hover {
            background: #fffafd;
        }

        .nilai-table tbody tr:last-child td {
            border-bottom: none;
        }

        .nilai-badge {
            display: inline-block;
            min-width: 35px;
            text-align: center;
            padding: 5px 10px;
            border-radius: 20px;
            background: #e6f5ff;
            color: #17618a;
            font-weight: 700;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-sudah {
            background: #e5f8e2;
            color: #28632a;
        }

        .status-belum {
            background: #fff0c2;
            color: #806000;
        }

        .action-group {
            display: flex;
            gap: 7px;
            align-items: center;
            flex-wrap: wrap;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 7px 10px;
            border: 0;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .btn-detail {
            background: #e3f3ff;
            color: #17618a;
        }

        .btn-edit {
            background: #fff0c2;
            color: #806000;
        }

        .btn-delete {
            background: #ffe2e7;
            color: #a52c43;
        }

        .btn-add {
            background: #e5f8e2;
            color: #28632a;
        }

        .empty-state {
            text-align: center;
            padding: 35px 15px;
            color: #888;
        }

        .empty-state i {
            display: block;
            font-size: 35px;
            margin-bottom: 10px;
            color: #d7a9ce;
        }

        .empty-state p {
            margin: 5px 0 0;
            font-size: 14px;
        }

        .btn-disabled {
            opacity: 0.55;
            cursor: not-allowed;
            pointer-events: none;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 9px;
            margin-bottom: 15px;
        }

        .alert-success {
            background: #e5f8e2;
            color: #28632a;
        }

        .alert-error {
            background: #ffe8eb;
            color: #a52c43;
        }

        /* RESPONSIVE */
        @media (max-width: 700px) {
            .nilai-container {
                width: 94%;
                margin: 20px auto;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .nilai-container .filter-grid {
                grid-template-columns: minmax(0, 1fr) !important;
                grid-template-areas:
                    "kelas"
                    "mapel"
                    "tugas"
                    "deadline"
                    "siswa"
                    "actions";
            }

            .task-info-grid {
                grid-template-columns: 1fr;
            }

            .page-heading {
                align-items: flex-start;
            }

            .page-heading .btn-primary-custom {
                width: 100%;
            }

            .nilai-container .filter-grid > .filter-actions {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            .filter-actions button,
            .filter-actions a {
                width: 100%;
                min-width: 0;
            }
        }
    </style>
</head>

<body>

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
        <a href="<?= site_url('guru/tugas') ?>"><i class="bi bi-journal-text"></i> Tugas</a>
        <a href="<?= site_url('guru/nilai') ?>" class="active"><i class="bi bi-bar-chart"></i> Nilai</a>
        <a href="<?= site_url('guru/absensi') ?>"><i class="bi bi-calendar-check"></i> Absensi</a>
        <a href="<?= site_url('guru/perilaku') ?>"><i class="bi bi-clipboard2-check"></i> Perilaku</a>
        <a href="<?= site_url('guru/profil') ?>"><i class="bi bi-person-circle"></i> Profil</a>
        <a href="<?= site_url('logout') ?>" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
</header>

<main class="nilai-container">

    <div class="page-heading">
        <div>
            <h2>Data Nilai Siswa</h2>
            <p>Kelola nilai seluruh siswa berdasarkan kelas dan tugas yang Anda berikan.</p>
        </div>

        <?php
            $urlTambahMassal = site_url('guru/nilai/tambah') . '?' . http_build_query([
                'mode' => 'massal',
                'kelas' => $kelasTerpilih ?? '',
                'tugas' => $tugasTerpilihId ?? ''
            ]);

            $siapTambahMassal = !empty($kelasTerpilih) && !empty($tugasTerpilihId);
        ?>

        <?php if ($siapTambahMassal): ?>
            <a href="<?= esc($urlTambahMassal) ?>" class="btn-primary-custom">
                <i class="bi bi-plus-circle"></i> Tambah Nilai
            </a>
        <?php else: ?>
            <span class="btn-primary-custom btn-disabled" title="Pilih kelas dan tugas terlebih dahulu">
                <i class="bi bi-plus-circle"></i> Tambah Nilai
            </span>
        <?php endif; ?>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i>
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <i class="bi bi-exclamation-circle"></i>
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($apiError)): ?>
        <div class="alert alert-error">
            <i class="bi bi-exclamation-circle"></i>
            <?= esc($apiError) ?>
        </div>
    <?php endif; ?>

    <!-- RINGKASAN NILAI -->
    <section class="summary-grid">
        <div class="summary-card">
            <div class="summary-icon">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <strong><?= (int) ($jumlahSiswa ?? 0) ?></strong>
                <span>Jumlah siswa</span>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">
                <i class="bi bi-journal-check"></i>
            </div>
            <div>
                <strong><?= (int) ($jumlahSudahDinilai ?? 0) ?></strong>
                <span>Sudah dinilai</span>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">
                <i class="bi bi-journal-minus"></i>
            </div>
            <div>
                <strong><?= (int) ($jumlahBelumDinilai ?? 0) ?></strong>
                <span>Belum dinilai</span>
            </div>
        </div>
    </section>

    <!-- FILTER DATA NILAI -->
    <section class="filter-card">
        <h3><i class="bi bi-funnel"></i> Filter Data Nilai</h3>

        <form method="get" action="<?= site_url('guru/nilai') ?>" id="filterNilaiForm">
            <div class="filter-grid">

                <!-- FILTER KELAS -->
                <div class="form-group filter-kelas">
                    <label for="kelas">Kelas</label>
                    <select name="kelas" id="kelas">
                        <option value="">Semua Kelas</option>
                        <?php foreach (($daftarKelas ?? []) as $id => $nama): ?>
                            <option value="<?= esc($id) ?>"
                                <?= (string) ($kelasTerpilih ?? '') === (string) $id ? 'selected' : '' ?>>
                                <?= esc($nama) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- FILTER MATA PELAJARAN -->
                <div class="form-group filter-mapel">
                    <label for="mapel">Mata Pelajaran</label>
                    <select name="mapel" id="mapel">
                        <option value="">Semua Mata Pelajaran</option>
                        <?php foreach (($daftarMapel ?? []) as $id => $nama): ?>
                            <option value="<?= esc($id) ?>"
                                <?= (string) ($mapelTerpilih ?? '') === (string) $id ? 'selected' : '' ?>>
                                <?= esc($nama) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- FILTER TUGAS -->
                <div class="form-group filter-tugas">
                    <label for="tugas">Tugas</label>
                    <select name="tugas" id="tugas" <?= empty($kelasTerpilih) && empty($mapelTerpilih) ? 'disabled' : '' ?>>
                        <option value="">Semua Tugas</option>
                        <?php foreach (($daftarTugas ?? []) as $tugas): ?>
                            <?php
                                $idTugas = $tugas['idTugas'] ?? '';
                                $idKelasTugas = $tugas['kelas']['idKelas'] ?? '';
                                $idMapelTugas = $tugas['mapel']['idMapel'] ?? '';
                                $judulTugas = $tugas['judulTugas'] ?? 'Tugas tanpa judul';
                                $deadlineTugas = $tugas['deadline'] ?? '';
                                $deskripsiTugas = $tugas['deskripsi'] ?? '';
                            ?>
                            <option
                                value="<?= esc($idTugas) ?>"
                                data-kelas="<?= esc($idKelasTugas) ?>"
                                data-mapel="<?= esc($idMapelTugas) ?>"
                                data-deskripsi="<?= esc($deskripsiTugas, 'attr') ?>"
                                data-deadline="<?= esc($deadlineTugas) ?>"
                                <?= (string) ($tugasTerpilihId ?? '') === (string) $idTugas ? 'selected' : '' ?>>
                                <?= esc($judulTugas) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="helper-text">Daftar tugas mengikuti kelas dan mata pelajaran yang dipilih.</div>
                </div>

                <!-- FILTER DEADLINE -->
                <div class="form-group filter-deadline">
                    <label for="deadlineTugas">Deadline Tugas</label>
                    <input type="text" id="deadlineTugas" readonly
                        placeholder="Otomatis dari tugas yang dipilih">
                </div>

                <!-- PENCARIAN SISWA -->
                <div class="form-group filter-siswa">
                    <label for="siswa">Cari Siswa</label>
                    <input type="text" name="siswa" id="siswa"
                        value="<?= esc($kataKunci ?? '') ?>"
                        placeholder="Masukkan NIS atau nama siswa">
                </div>

                <!-- TOMBOL FILTER -->
                <div class="filter-actions">
                    <button type="submit" class="btn-primary-custom">
                        <i class="bi bi-search"></i> Terapkan
                    </button>

                    <a href="<?= site_url('guru/nilai') ?>" class="btn-secondary-custom">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>

            </div>
        </form>
    </section>

    <!-- INFORMASI TUGAS -->
    <?php if (!empty($tugasTerpilih)): ?>
        <?php
            $deskripsiTerpilih = $tugasTerpilih['deskripsi'] ?? '-';
            $deadlineTerpilih = $tugasTerpilih['deadline'] ?? '-';

            if (
                $deadlineTerpilih !== '-' &&
                strtotime($deadlineTerpilih) !== false
            ) {
                $deadlineTerpilih = date('d-m-Y', strtotime($deadlineTerpilih));
            }
        ?>

        <section class="task-info-card">
            <h3><i class="bi bi-journal-text"></i> Informasi Tugas</h3>

            <div class="task-info-grid">
                <div class="task-info-item">
                    <small>Judul Tugas</small>
                    <strong><?= esc($tugasTerpilih['judulTugas'] ?? '-') ?></strong>
                </div>

                <div class="task-info-item">
                    <small>Deadline</small>
                    <strong><?= esc($deadlineTerpilih) ?></strong>
                </div>

                <div class="task-info-item">
                    <small>Mata Pelajaran</small>
                    <strong><?= esc($tugasTerpilih['mapel']['namaMapel'] ?? '-') ?></strong>
                </div>

                <div class="task-info-item">
                    <small>Kelas</small>
                    <strong><?= esc($tugasTerpilih['kelas']['namaKelas'] ?? '-') ?></strong>
                </div>
            </div>

            <div class="task-description">
                <small>Deskripsi Tugas</small>
                <p><?= nl2br(esc($deskripsiTerpilih)) ?></p>
            </div>
        </section>
    <?php endif; ?>

    <!-- DAFTAR SISWA DAN NILAI -->
    <section class="table-card">
        <div class="table-heading">
            <h3>Daftar Siswa dan Nilai</h3>
        </div>

        <?php if (empty($kelasTerpilih)): ?>

            <div class="empty-state">
                <i class="bi bi-funnel"></i>
                Silakan pilih kelas terlebih dahulu.
                <p>Setelah itu, pilih tugas untuk melihat daftar nilai siswa.</p>
            </div>

        <?php elseif (empty($tugasTerpilih)): ?>

            <div class="empty-state">
                <i class="bi bi-journal-text"></i>
                Silakan pilih tugas terlebih dahulu.
                <p>Daftar seluruh siswa di kelas akan ditampilkan setelah tugas dipilih.</p>
            </div>

        <?php elseif (empty($daftarSiswa)): ?>

            <div class="empty-state">
                <i class="bi bi-person-x"></i>
                Tidak ada siswa yang ditemukan.
                <p>Periksa kembali kelas atau kata kunci pencarian.</p>
            </div>

        <?php else: ?>

            <div class="table-wrapper">
                <table class="nilai-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Nilai</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($daftarSiswa as $index => $siswa): ?>
                            <?php
                                $nis = (string) ($siswa['nis'] ?? '');
                                $nilaiItem = $nilaiPerSiswa[$nis] ?? null;
                                $sudahDinilai = !empty($nilaiItem);

                                $urlTambahTunggal = site_url('guru/nilai/tambah') . '?' . http_build_query([
                                    'mode' => 'tunggal',
                                    'kelas' => $kelasTerpilih,
                                    'tugas' => $tugasTerpilihId,
                                    'nis' => $nis
                                ]);
                            ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td><?= esc($nis !== '' ? $nis : '-') ?></td>

                                <td><?= esc($siswa['namaSiswa'] ?? '-') ?></td>

                                <td>
                                    <?php if ($sudahDinilai): ?>
                                        <span class="nilai-badge">
                                            <?= esc($nilaiItem['nilai'] ?? '-') ?>
                                        </span>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if ($sudahDinilai): ?>
                                        <span class="status-badge status-sudah">
                                            Sudah dinilai
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge status-belum">
                                            Belum dinilai
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="action-group">

                                        <?php if ($sudahDinilai): ?>

                                            <?php $idNilai = (int) ($nilaiItem['idNilai'] ?? 0); ?>

                                            <a class="action-btn btn-detail"
                                                href="<?= site_url('guru/nilai/detail/' . $idNilai) ?>"
                                                title="Detail">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>

                                            <a class="action-btn btn-edit"
                                                href="<?= site_url('guru/nilai/edit/' . $idNilai) ?>"
                                                title="Edit">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>

                                            <form method="post"
                                                action="<?= site_url('guru/nilai/hapus/' . $idNilai) ?>"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus nilai ini?');">

                                                <?= csrf_field() ?>

                                                <button type="submit" class="action-btn btn-delete" title="Hapus">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>

                                        <?php else: ?>

                                            <a class="action-btn btn-add"
                                                href="<?= esc($urlTambahTunggal) ?>"
                                                title="Tambah Nilai">
                                                <i class="bi bi-plus-circle"></i> Tambah
                                            </a>

                                        <?php endif; ?>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>
    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // =========================================
    // MENU HAMBURGER GURU
    // =========================================

    const button = document.getElementById('guruMenuButton');
    const menu = document.getElementById('guruMenu');

    if (button && menu) {
        const icon = button.querySelector('i');

        function aturMenu(status) {
            menu.classList.toggle('show', status);

            button.setAttribute('aria-expanded', String(status));
            button.setAttribute(
                'aria-label',
                status ? 'Tutup menu navigasi' : 'Buka menu navigasi'
            );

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
            if (event.key === 'Escape') {
                aturMenu(false);
            }
        });
    }

    // FILTER TUGAS BERDASARKAN KELAS DAN MATA PELAJARAN
    const kelasSelect = document.getElementById('kelas');
    const mapelSelect = document.getElementById('mapel');
    const tugasSelect = document.getElementById('tugas');
    const deadlineInput = document.getElementById('deadlineTugas');

    if (kelasSelect && mapelSelect && tugasSelect) {
        const semuaTugas = Array.from(tugasSelect.options)
            .filter(option => option.value !== '')
            .map(option => ({
                value: option.value,
                text: option.textContent.trim(),
                kelas: option.dataset.kelas || '',
                mapel: option.dataset.mapel || '',
                deadline: option.dataset.deadline || '',
                deskripsi: option.dataset.deskripsi || ''
            }));

        const tugasAwal = tugasSelect.value;

        function formatTanggal(tanggal) {
            if (!tanggal) return '';
            const bagian = tanggal.split('-');
            if (bagian.length !== 3) return tanggal;
            return `${bagian[2]}-${bagian[1]}-${bagian[0]}`;
        }

        function perbaruiDeadline() {
            const opsi = tugasSelect.options[tugasSelect.selectedIndex];
            if (deadlineInput && opsi && opsi.value !== '') {
                deadlineInput.value = formatTanggal(opsi.dataset.deadline || '');
            } else if (deadlineInput) {
                deadlineInput.value = '';
            }
        }

        function perbaruiDaftarTugas(pertahankanPilihan = false) {
            const kelasId = kelasSelect.value;
            const mapelId = mapelSelect.value;
            const pilihanSebelumnya = pertahankanPilihan ? tugasSelect.value : '';

            tugasSelect.innerHTML = '<option value="">Semua Tugas</option>';

            semuaTugas.forEach(function (tugas) {
                const sesuaiKelas = kelasId === '' || tugas.kelas === kelasId;
                const sesuaiMapel = mapelId === '' || tugas.mapel === mapelId;

                if (sesuaiKelas && sesuaiMapel) {
                    const option = document.createElement('option');
                    option.value = tugas.value;
                    option.textContent = tugas.text;
                    option.dataset.kelas = tugas.kelas;
                    option.dataset.mapel = tugas.mapel;
                    option.dataset.deadline = tugas.deadline;
                    option.dataset.deskripsi = tugas.deskripsi;
                    if (tugas.value === pilihanSebelumnya) option.selected = true;
                    tugasSelect.appendChild(option);
                }
            });

            tugasSelect.disabled = kelasId === '' && mapelId === '';
            perbaruiDeadline();
        }

        perbaruiDaftarTugas(true);
        if (tugasAwal !== '') {
            tugasSelect.value = tugasAwal;
            perbaruiDeadline();
        }

        kelasSelect.addEventListener('change', function () {
            perbaruiDaftarTugas(false);
        });

        mapelSelect.addEventListener('change', function () {
            perbaruiDaftarTugas(false);
        });

        tugasSelect.addEventListener('change', perbaruiDeadline);
    }
});
</script>

</body>
</html>
