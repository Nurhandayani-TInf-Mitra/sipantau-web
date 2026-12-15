<?php
    $daftarSiswa = $daftarSiswa ?? [];
    $daftarAbsensi = $daftarAbsensi ?? [];
    $daftarKelas = $daftarKelas ?? [];
    $daftarHari = $daftarHari ?? [];
    $daftarMapel = $daftarMapel ?? [];
    $daftarJadwal = $daftarJadwal ?? [];

    $jadwalAktif = $jadwalAktif ?? null;

    $kelasTerpilih = $kelasTerpilih ?? '';
    $hariTerpilih = $hariTerpilih ?? '';
    $tanggalTerpilih = $tanggalTerpilih ?? '';
    $mapelTerpilih = $mapelTerpilih ?? '';
    $jadwalTerpilih = $jadwalTerpilih ?? '';
    $kataKunci = $kataKunci ?? '';
    $apiError = $apiError ?? null;

    $filterHariTanggalTidakSesuai =
        $filterHariTanggalTidakSesuai ?? false;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Data Absensi - SiPantau') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <style>
        .absensi-container {
            width: 90%;
            max-width: 1200px;
            margin: 30px auto;
        }

        .absensi-heading {
            margin-bottom: 22px;
        }

        .absensi-heading h2 {
            margin: 0 0 7px;
            color: #333;
        }

        .absensi-heading p {
            margin: 0;
            color: #777;
        }

        .filter-card,
        .absensi-card,
        .jadwal-card {
            background: #fff5fc;
            padding: 22px;
            border: 1px solid #efc1e8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(180, 100, 160, 0.06);
            margin-bottom: 24px;
        }

        .filter-card h3,
        .absensi-card h3,
        .jadwal-card h3 {
            margin: 0 0 18px;
            color: #444;
            font-size: 17px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            align-items: end;
        }

        .filter-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }

        .filter-group select,
        .filter-group input {
            width: 100%;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fff;
            font-size: 14px;
        }

        .filter-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            margin-top: 18px;
        }

        .filter-button,
        .reset-button,
        .search-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 17px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
            white-space: nowrap;
        }

        .filter-button,
        .search-button {
            background: #d98acb;
            color: #fff;
        }

        .filter-button:hover,
        .search-button:hover {
            background: #c875b9;
        }

        .reset-button {
            background: #eee;
            color: #444;
        }

        .reset-button:hover {
            background: #ddd;
        }

        .jadwal-info {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .info-item {
            background: #fff;
            border: 1px solid #efc1e8;
            border-radius: 10px;
            padding: 14px;
        }

        .info-item small {
            display: block;
            margin-bottom: 6px;
            color: #888;
        }

        .info-item strong {
            color: #444;
            font-size: 14px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            background: #fff;
            border: 1px solid #eaddea;
            border-radius: 10px;
        }

        .absensi-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            background: #fff;
        }

        .absensi-table th,
        .absensi-table td {
            padding: 13px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .absensi-table th {
            background: #f8e8f5;
            color: #444;
            font-weight: 600;
        }

        .absensi-table tbody tr:hover {
            background: #fff9fd;
        }

        .absensi-table tbody tr:last-child td {
            border-bottom: none;
        }

        .status-label {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-hadir {
            background: #e2f8df;
            color: #347a32;
        }

        .status-alpa {
            background: #ffe3e8;
            color: #b4233c;
        }

        .status-izin,
        .status-sakit {
            background: #fff1cc;
            color: #806000;
        }

        .status-belum {
            background: #eee;
            color: #666;
        }

        .empty-message,
        .error-message,
        .info-message,
        .warning-message {
            padding: 16px 18px;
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

        .info-message {
            background: #eef8ff;
            color: #17618b;
        }

        .warning-message {
            background: #fff3cd;
            color: #856404;
        }

        .search-form {
            margin-bottom: 18px;
        }

        .search-form .filter-form {
            grid-template-columns: minmax(220px, 400px) auto auto;
            justify-content: start;
        }

        .date-note {
            color: #777;
            font-size: 13px;
            margin-top: 10px;
        }

        .absensi-input {
            width: 100%;
            min-width: 110px;
            padding: 9px 10px;
            border: 1px solid #ddd;
            border-radius: 7px;
            background: #fff;
            font-size: 13px;
        }

        .absensi-input:disabled {
            background: #f3f3f3;
        }

        .absensi-action,
        .simpan-massal button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 13px;
            border: none;
            border-radius: 7px;
            background: #d98acb;
            color: #fff;
            cursor: pointer;
            font-size: 13px;
            text-decoration: none;
            white-space: nowrap;
        }

        .absensi-action:hover,
        .simpan-massal button:hover {
            background: #c875b9;
        }

        .absensi-action.edit {
            background: #e6a928;
        }

        .absensi-action.edit:hover {
            background: #cb921b;
        }

        .simpan-massal {
            margin-bottom: 16px;
            display: flex;
            justify-content: flex-end;
        }

        .simpan-massal button:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .form-note {
            color: #777;
            font-size: 13px;
            margin: 0 0 14px;
        }

        @media (max-width: 850px) {
            .filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .jadwal-info {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .absensi-container {
                width: 94%;
                margin: 22px auto;
            }

            .filter-card,
            .absensi-card,
            .jadwal-card {
                padding: 16px;
            }

            .filter-button,
            .reset-button,
            .search-button {
                width: 100%;
            }

            .search-form .filter-form {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 430px) {
            .filter-form,
            .jadwal-info {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                flex-direction: column;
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

        <a href="<?= site_url('guru/kelas') ?>">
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

        <a href="<?= site_url('guru/absensi') ?>" class="active">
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

<main class="absensi-container">

    <div class="absensi-heading">
        <h2><i class="bi bi-calendar-check"></i> Data Absensi Siswa</h2>
        <p>Kelola dan pantau kehadiran siswa berdasarkan jadwal mengajar.</p>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="info-message">
            <i class="bi bi-check-circle"></i>
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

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

    <?php if ($filterHariTanggalTidakSesuai): ?>
        <div class="warning-message">
            <i class="bi bi-exclamation-triangle"></i>
            Hari yang dipilih tidak sesuai dengan tanggal absensi.
            Silakan sesuaikan pilihan Hari atau Tanggal.
        </div>
    <?php endif; ?>

    <!-- FILTER UTAMA -->
    <section class="filter-card">

        <h3><i class="bi bi-funnel"></i> Filter Absensi</h3>

        <form
            action="<?= site_url('guru/absensi') ?>"
            method="get"
            class="filter-form">

            <div class="filter-group">
                <label for="kelas">Kelas</label>

                <select name="kelas" id="kelas" onchange="this.form.submit()">
                    <option value="">-- Pilih Kelas --</option>

                    <?php foreach ($daftarKelas as $idKelas => $namaKelas): ?>
                        <option
                            value="<?= esc($idKelas) ?>"
                            <?= (string) $kelasTerpilih === (string) $idKelas ? 'selected' : '' ?>>
                            <?= esc($namaKelas) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="filter-group">
                <label for="hari">Hari</label>

                <select
                    name="hari"
                    id="hari"
                    onchange="this.form.submit()"
                    <?= $kelasTerpilih === '' ? 'disabled' : '' ?>>

                    <option value="">-- Pilih Hari --</option>

                    <?php foreach ($daftarHari as $hari): ?>
                        <option
                            value="<?= esc($hari) ?>"
                            <?= $hariTerpilih === $hari ? 'selected' : '' ?>>
                            <?= esc($hari) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="filter-group">
                <label for="tanggal">Tanggal Absensi</label>

                <input
                    type="text"
                    name="tanggal"
                    id="tanggal"
                    placeholder="Pilih hari terlebih dahulu"
                    value="<?= esc($tanggalTerpilih) ?>"
                    <?= $hariTerpilih === '' ? 'disabled' : '' ?>
                    autocomplete="off">
            </div>

            <div class="filter-group">
                <label for="mapel">Mata Pelajaran</label>

                <select
                    name="mapel"
                    id="mapel"
                    <?= $hariTerpilih === '' ? 'disabled' : '' ?>>

                    <option value="">-- Pilih Mata Pelajaran --</option>

                    <?php foreach ($daftarMapel as $idMapel => $namaMapel): ?>
                        <option
                            value="<?= esc($idMapel) ?>"
                            <?= (string) $mapelTerpilih === (string) $idMapel ? 'selected' : '' ?>>
                            <?= esc($namaMapel) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="filter-actions" style="grid-column: 1 / -1;">

                <a href="<?= site_url('guru/absensi') ?>" class="reset-button">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </a>

                <button type="submit" class="filter-button">
                    <i class="bi bi-search"></i> Tampilkan
                </button>

            </div>

        </form>

        <p class="date-note">
            Catatan: Hari dan tanggal harus sesuai dengan hari jadwal mengajar.
        </p>

    </section>

    <!-- PILIH JADWAL -->
    <?php if (!$filterHariTanggalTidakSesuai && count($daftarJadwal) > 1 && $jadwalAktif === null): ?>

        <section class="jadwal-card">

            <h3><i class="bi bi-clock"></i> Pilih Jam Mengajar</h3>

            <form action="<?= site_url('guru/absensi') ?>" method="get">

                <input type="hidden" name="kelas" value="<?= esc($kelasTerpilih) ?>">
                <input type="hidden" name="hari" value="<?= esc($hariTerpilih) ?>">
                <input type="hidden" name="tanggal" value="<?= esc($tanggalTerpilih) ?>">
                <input type="hidden" name="mapel" value="<?= esc($mapelTerpilih) ?>">
                <input type="hidden" name="siswa" value="<?= esc($kataKunci) ?>">

                <div class="filter-group">
                    <label for="jadwal">Jadwal Mengajar</label>

                    <select name="jadwal" id="jadwal" required>
                        <option value="">-- Pilih Jadwal --</option>

                        <?php foreach ($daftarJadwal as $jadwal): ?>
                            <option value="<?= esc($jadwal['idJadwal'] ?? '') ?>">
                                <?= esc($jadwal['jam'] ?? '-') ?>
                                |
                                <?= esc($jadwal['kelas']['namaKelas'] ?? '-') ?>
                                |
                                <?= esc($jadwal['mapel']['namaMapel'] ?? '-') ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="filter-button">
                        <i class="bi bi-check-circle"></i> Pilih Jadwal
                    </button>
                </div>

            </form>

        </section>

    <?php endif; ?>

    <!-- INFORMASI JADWAL AKTIF -->
    <?php if ($jadwalAktif !== null): ?>

        <section class="jadwal-card">

            <h3><i class="bi bi-calendar-event"></i> Informasi Jadwal Mengajar</h3>

            <div class="jadwal-info">

                <div class="info-item">
                    <small>Kelas</small>
                    <strong>
                        <?= esc($jadwalAktif['kelas']['namaKelas'] ?? '-') ?>
                    </strong>
                </div>

                <div class="info-item">
                    <small>Hari</small>
                    <strong>
                        <?= esc($jadwalAktif['hari'] ?? '-') ?>
                    </strong>
                </div>

                <div class="info-item">
                    <small>Mata Pelajaran</small>
                    <strong>
                        <?= esc($jadwalAktif['mapel']['namaMapel'] ?? '-') ?>
                    </strong>
                </div>

                <div class="info-item">
                    <small>Jam Mengajar</small>
                    <strong>
                        <?= esc($jadwalAktif['jam'] ?? '-') ?>
                    </strong>
                </div>

            </div>

            <?php if ($tanggalTerpilih === ''): ?>
                <div class="info-message">
                    Silakan pilih tanggal absensi terlebih dahulu
                    untuk menampilkan daftar kehadiran siswa.
                </div>
            <?php endif; ?>

        </section>

    <?php endif; ?>

    <!-- DAFTAR SISWA DAN ABSENSI -->
    <?php if ($jadwalAktif !== null && $tanggalTerpilih !== '' && !$filterHariTanggalTidakSesuai): ?>

        <section class="absensi-card">

            <h3><i class="bi bi-people"></i> Daftar Kehadiran Siswa</h3>

            <!-- PENCARIAN SISWA -->
            <form
                action="<?= site_url('guru/absensi') ?>"
                method="get"
                class="search-form">

                <input type="hidden" name="kelas" value="<?= esc($kelasTerpilih) ?>">
                <input type="hidden" name="hari" value="<?= esc($hariTerpilih) ?>">
                <input type="hidden" name="tanggal" value="<?= esc($tanggalTerpilih) ?>">
                <input type="hidden" name="mapel" value="<?= esc($mapelTerpilih) ?>">
                <input type="hidden" name="jadwal" value="<?= esc($jadwalTerpilih) ?>">

                <div class="filter-form">

                    <div class="filter-group">
                        <label for="siswa">Cari Nama Siswa / NIS</label>

                        <input
                            type="text"
                            name="siswa"
                            id="siswa"
                            placeholder="Masukkan nama atau NIS..."
                            value="<?= esc($kataKunci) ?>">
                    </div>

                    <button type="submit" class="search-button">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a
                        href="<?= site_url('guru/absensi') . '?' . http_build_query([
                            'kelas' => $kelasTerpilih,
                            'hari' => $hariTerpilih,
                            'tanggal' => $tanggalTerpilih,
                            'mapel' => $mapelTerpilih,
                            'jadwal' => $jadwalTerpilih
                        ]) ?>"
                        class="reset-button">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset Pencarian
                    </a>

                </div>

            </form>

            <!-- FORM SIMPAN ABSENSI -->
            <form
                action="<?= site_url('guru/absensi/simpan') ?>"
                method="post"
                id="formAbsensiMassal">

                <?= csrf_field() ?>

                <input
                    type="hidden"
                    name="idJadwal"
                    value="<?= esc($jadwalAktif['idJadwal'] ?? '') ?>">

                <input
                    type="hidden"
                    name="tanggal"
                    value="<?= esc($tanggalTerpilih) ?>">

                <!-- Filter untuk mempertahankan halaman setelah penyimpanan -->
                <input type="hidden" name="kelas" value="<?= esc($kelasTerpilih) ?>">
                <input type="hidden" name="hari" value="<?= esc($hariTerpilih) ?>">
                <input type="hidden" name="mapel" value="<?= esc($mapelTerpilih) ?>">
                <input type="hidden" name="jadwal" value="<?= esc($jadwalTerpilih) ?>">
                <input type="hidden" name="siswa" value="<?= esc($kataKunci) ?>">

                <?php if (!empty($daftarSiswa)): ?>

                    <div class="simpan-massal">
                        <button
                            type="submit"
                            id="tombolSimpanSemua"
                            <?= $kataKunci !== '' ? 'disabled' : '' ?>>
                            <i class="bi bi-save"></i>
                            Simpan Semua Absensi
                        </button>
                    </div>

                    <?php if ($kataKunci !== ''): ?>
                        <p class="form-note">
                            Kosongkan pencarian terlebih dahulu untuk menyimpan absensi
                            seluruh siswa dalam kelas.
                        </p>
                    <?php else: ?>
                        <p class="form-note">
                            Pilih status kehadiran setiap siswa, kemudian klik
                            Simpan Semua Absensi.
                        </p>
                    <?php endif; ?>

                <?php endif; ?>

                <!-- Tombol submit tersembunyi untuk aksi satu siswa -->
                <button
                    type="submit"
                    id="tombolSubmitSatu"
                    style="display: none;">
                </button>

                <div class="table-wrapper">

                    <table class="absensi-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Status Kehadiran</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (empty($daftarSiswa)): ?>

                                <tr>
                                    <td colspan="6">
                                        <div class="empty-message">
                                            Tidak ada siswa yang ditemukan.
                                        </div>
                                    </td>
                                </tr>

                            <?php else: ?>

                                <?php foreach ($daftarSiswa as $index => $siswa): ?>

                                    <?php
                                        $nis = (string) ($siswa['nis'] ?? '');
                                        $absensi = $daftarAbsensi[$nis] ?? null;
                                        $status = $absensi['status'] ?? '';
                                    ?>

                                    <tr>

                                        <td><?= $index + 1 ?></td>

                                        <td><?= esc($nis) ?></td>

                                        <td>
                                            <?= esc($siswa['namaSiswa'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <select
                                                name="status[<?= esc($nis) ?>]"
                                                class="absensi-input input-status"
                                                required>

                                                <option value="">
                                                    -- Pilih Status --
                                                </option>

                                                <?php foreach (['Hadir', 'Alpa', 'Izin', 'Sakit'] as $pilihanStatus): ?>
                                                    <option
                                                        value="<?= esc($pilihanStatus) ?>"
                                                        <?= $status === $pilihanStatus ? 'selected' : '' ?>>
                                                        <?= esc($pilihanStatus) ?>
                                                    </option>
                                                <?php endforeach; ?>

                                            </select>
                                        </td>

                                        <td>
                                            <input
                                                type="text"
                                                name="keterangan[<?= esc($nis) ?>]"
                                                class="absensi-input"
                                                placeholder="Keterangan (opsional)"
                                                value="<?= esc($absensi['keterangan'] ?? '') ?>">
                                        </td>

                                        <td>
                                            <button
                                                type="button"
                                                class="absensi-action <?= $absensi !== null ? 'edit' : '' ?>"
                                                onclick="simpanAbsensiSiswa(this)">

                                                <?php if ($absensi !== null): ?>
                                                    <i class="bi bi-pencil-square"></i>
                                                    Edit Absensi
                                                <?php else: ?>
                                                    <i class="bi bi-plus-circle"></i>
                                                    Isi Absensi
                                                <?php endif; ?>

                                            </button>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </form>

        </section>

    <?php endif; ?>

</main>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<!-- DATE PICKER -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputTanggal = document.getElementById('tanggal');
    const pilihanHari = document.getElementById('hari');

    if (!inputTanggal || !pilihanHari) {
        return;
    }

    const nomorHari = {
        'Minggu': 0,
        'Senin': 1,
        'Selasa': 2,
        'Rabu': 3,
        'Kamis': 4,
        'Jumat': 5,
        'Sabtu': 6
    };

    const hariTerpilih = pilihanHari.value;
    const nomorHariTerpilih = nomorHari[hariTerpilih];

    if (
        typeof flatpickr === 'undefined' ||
        nomorHariTerpilih === undefined
    ) {
        inputTanggal.disabled = true;
        return;
    }

    flatpickr(inputTanggal, {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd F Y',
        allowInput: false,
        disableMobile: true,

        disable: [
            function (tanggal) {
                return tanggal.getDay() !== nomorHariTerpilih;
            }
        ]
    });

});
</script>

<!-- MENU HAMBURGER GURU -->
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

<!-- SIMPAN ABSENSI SATU SISWA -->
<script>
function simpanAbsensiSiswa(tombol) {

    const form = document.getElementById('formAbsensiMassal');

    if (!form) {
        return;
    }

    const barisTerpilih = tombol.closest('tr');

    if (!barisTerpilih) {
        return;
    }

    const pilihanStatus = barisTerpilih.querySelector(
        'select[name^="status["]'
    );

    if (!pilihanStatus || pilihanStatus.value === '') {
        alert('Silakan pilih status kehadiran siswa terlebih dahulu.');

        if (pilihanStatus) {
            pilihanStatus.focus();
        }

        return;
    }

    // Nonaktifkan input siswa lain agar hanya data siswa terpilih
    // yang dikirim ke controller.
    form.querySelectorAll('tbody tr').forEach(function (baris) {

        if (baris === barisTerpilih) {
            return;
        }

        baris.querySelectorAll('input, select').forEach(function (input) {
            input.disabled = true;
        });

    });

    // Kirim form menggunakan tombol submit tersembunyi.
    form.requestSubmit(
        document.getElementById('tombolSubmitSatu')
    );

}
</script>

</body>
</html>