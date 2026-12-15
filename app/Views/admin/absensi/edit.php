<?php
$absensi = $absensi ?? [];
$daftarSiswa = $daftarSiswa ?? [];
$daftarJadwal = $daftarJadwal ?? [];

$idAbsen = $absensi['idAbsen'] ?? '';
$nisSaatIni = (string) ($absensi['siswa']['nis'] ?? '');
$idJadwalSaatIni = (string) ($absensi['jadwal']['idJadwal'] ?? '');
$tanggalSaatIni = $absensi['tanggal'] ?? '';
$statusSaatIni = $absensi['status'] ?? 'Hadir';
$keteranganSaatIni = $absensi['keterangan'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Edit Absensi - SiPantau') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .absensi-page-container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 22px 40px;
        }

        .absensi-page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .absensi-heading-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .absensi-heading-icon {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #f0e8ff;
            color: #7041b8;
            font-size: 22px;
        }

        .absensi-heading-title h2 {
            margin: 0 0 4px;
            font-size: 23px;
        }

        .absensi-heading-title p {
            margin: 0;
            color: #777;
            font-size: 13px;
        }

        .absensi-back-button {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-height: 40px;
            padding: 9px 15px;
            border-radius: 8px;
            background: #f3f0f7;
            color: #553488;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .absensi-card {
            padding: 24px;
            background: #fff7fc;
            border: 1px solid #e9cfe5;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
        }

        .absensi-field {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-bottom: 16px;
        }

        .absensi-field label {
            font-size: 13px;
            font-weight: 600;
            color: #444;
        }

        .absensi-field select,
        .absensi-field input {
            width: 100%;
            min-height: 41px;
            box-sizing: border-box;
            padding: 9px 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            background: #fff;
            font-size: 13px;
        }

        .absensi-submit-row {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .absensi-submit-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-height: 42px;
            padding: 10px 20px;
            border: 0;
            border-radius: 8px;
            background: #7041b8;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .absensi-alert {
            padding: 12px 15px;
            margin-bottom: 16px;
            border-radius: 7px;
            font-size: 13px;
        }

        .absensi-alert.error {
            background: #fdeaea;
            color: #a72d2d;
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

    <button type="button" class="hamburger-button" id="hamburgerButton"
        aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="adminMenu">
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
        <a href="<?= site_url('admin/absensi') ?>" class="active"><i class="bi bi-calendar-check"></i> Absensi</a>
        <a href="<?= site_url('admin/perilaku') ?>"><i class="bi bi-clipboard2-check"></i> Perilaku</a>
        <a href="<?= site_url('admin/profil') ?>"><i class="bi bi-person-circle"></i> Profil</a>
        <a href="<?= site_url('logout') ?>" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
</header>

<main class="dashboard-container absensi-page-container">
    <div class="absensi-page-heading">
        <div class="absensi-heading-title">
            <div class="absensi-heading-icon">
                <i class="bi bi-pencil-square"></i>
            </div>
            <div>
                <h2>Edit Data Absensi</h2>
                <p>Perbarui status kehadiran atau keterangan siswa.</p>
            </div>
        </div>

        <a href="<?= site_url('admin/absensi') ?>" class="absensi-back-button">
            <i class="bi bi-arrow-left"></i> Kembali ke Data Absensi
        </a>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="absensi-alert error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <section class="absensi-card">
        <form action="<?= site_url('admin/absensi/update/' . $idAbsen) ?>" method="post">
            <?= csrf_field() ?>

            <div class="absensi-field">
                <label for="nis">Siswa</label>
                <select name="nis" id="nis" required>
                    <?php foreach ($daftarSiswa as $siswa): ?>
                        <?php $nisOpsi = (string) ($siswa['nis'] ?? ''); ?>
                        <option value="<?= esc($nisOpsi) ?>" <?= $nisOpsi === $nisSaatIni ? 'selected' : '' ?>>
                            <?= esc(($siswa['nis'] ?? '') . ' - ' . ($siswa['namaSiswa'] ?? '-') . ' (' . ($siswa['kelas']['namaKelas'] ?? '-') . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="absensi-field">
                <label for="idJadwal">Jadwal Mengajar</label>
                <select name="idJadwal" id="idJadwal" required>
                    <?php foreach ($daftarJadwal as $jadwal): ?>
                        <?php $idJOpsi = (string) ($jadwal['idJadwal'] ?? ''); ?>
                        <option value="<?= esc($idJOpsi) ?>" <?= $idJOpsi === $idJadwalSaatIni ? 'selected' : '' ?>>
                            <?= esc(($jadwal['kelas']['namaKelas'] ?? '-') . ' - ' . ($jadwal['mapel']['namaMapel'] ?? '-') . ' (' . ($jadwal['hari'] ?? '-') . ', ' . ($jadwal['jam'] ?? '') . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="absensi-field">
                <label for="tanggal">Tanggal Absensi</label>
                <input type="date" name="tanggal" id="tanggal" value="<?= esc($tanggalSaatIni) ?>" required>
            </div>

            <div class="absensi-field">
                <label for="status">Status Kehadiran</label>
                <select name="status" id="status" required>
                    <?php foreach (['Hadir', 'Izin', 'Sakit', 'Alpa'] as $st): ?>
                        <option value="<?= $st ?>" <?= $st === $statusSaatIni ? 'selected' : '' ?>>
                            <?= $st ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="absensi-field">
                <label for="keterangan">Keterangan</label>
                <input type="text" name="keterangan" id="keterangan"
                    value="<?= esc($keteranganSaatIni) ?>" placeholder="Opsional...">
            </div>

            <div class="absensi-submit-row">
                <button type="submit" class="absensi-submit-btn">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </section>
</main>

<script>
const hamburgerButton = document.getElementById('hamburgerButton');
const adminMenu = document.getElementById('adminMenu');

hamburgerButton?.addEventListener('click', function () {
    const terbuka = adminMenu.classList.toggle('show');
    hamburgerButton.setAttribute('aria-expanded', terbuka);
    hamburgerButton.querySelector('i').className = terbuka ? 'bi bi-x-lg' : 'bi bi-list';
});
</script>

</body>
</html>