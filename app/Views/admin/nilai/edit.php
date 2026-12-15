<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Nilai - SiPantau</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .nilai-form-card {
            max-width: 850px;
            margin: 25px auto;
            padding: 28px;
            background: #fff7fc;
            border: 1px solid #e9cfe5;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
        }
        .nilai-form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 20px;
        }
        .nilai-form-group label { font-weight: 600; font-size: 14px; }
        .nilai-form-group input,
        .nilai-form-group select {
            width: 100%;
            box-sizing: border-box;
            padding: 11px 13px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 14px;
        }
        .nilai-form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }
        .nilai-cancel-button {
            padding: 10px 17px;
            border-radius: 7px;
            background: #eee;
            color: #333;
            text-decoration: none;
        }
        .nilai-save-button {
            padding: 10px 17px;
            border: #16834a;
            border-radius: 7px;
            background: #e5f7ed;
            color: #16834a;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s ease;
        }
        .nilai-save-button:hover {
            background: #e5f7ed;
            border: #16834a;
        }
        @media(max-width:600px) {
            .nilai-form-card { padding: 18px; }
            .nilai-form-actions {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>

<header class="header admin-header tugas-page-header">
    <div class="brand">
        <img src="<?= base_url('assets/images/sipantau-logo.png') ?>" alt="Logo SiPantau">
        <div><h1>SiPantau</h1><p>Sistem Pemantauan Akademik dan Perilaku Siswa</p></div>
    </div>
    <button type="button" class="hamburger-button" id="hamburgerButton"><i class="bi bi-list"></i></button>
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
$siswaTerpilih = $nilai['siswa'] ?? [];
$tugasTerpilih = $nilai['tugas'] ?? [];
$nisTerpilih = $siswaTerpilih['nis'] ?? '';
$idTugasTerpilih = $tugasTerpilih['idTugas'] ?? '';
?>

<main class="dashboard-container tugas-page-container">
    <section class="nilai-form-card">
        <h2>Edit Nilai</h2>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <form action="<?= site_url('admin/nilai/update/' . ($nilai['idNilai'] ?? '')) ?>" method="post">
            <?= csrf_field() ?>

            <div class="nilai-form-group">
                <label for="nis">Siswa</label>
                <select name="nis" id="nis" required>
                    <option value="">Pilih Siswa</option>
                    <?php foreach (($daftarSiswa ?? []) as $siswa): ?>
                        <option value="<?= esc($siswa['nis'] ?? '') ?>"
                            <?= old('nis', $nisTerpilih) == ($siswa['nis'] ?? '') ? 'selected' : '' ?>>
                            <?= esc($siswa['nis'] ?? '') ?> - <?= esc($siswa['namaSiswa'] ?? '') ?>
                            (<?= esc($siswa['kelas']['namaKelas'] ?? '-') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="nilai-form-group">
                <label for="idTugas">Tugas</label>
                <select name="idTugas" id="idTugas" required>
                    <option value="">Pilih Tugas</option>
                    <?php foreach (($daftarTugas ?? []) as $tugas): ?>
                        <option value="<?= esc($tugas['idTugas'] ?? '') ?>"
                            <?= old('idTugas', $idTugasTerpilih) == ($tugas['idTugas'] ?? '') ? 'selected' : '' ?>>
                            <?= esc($tugas['judulTugas'] ?? '') ?>
                            - <?= esc($tugas['mapel']['namaMapel'] ?? '-') ?>
                            (<?= esc($tugas['kelas']['namaKelas'] ?? '-') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="nilai-form-group">
                <label for="nilai">Nilai (0–100)</label>
                <input
                    type="number"
                    name="nilai"
                    id="nilai"
                    min="0"
                    max="100"
                    step="1"
                    value="<?= esc(old('nilai', $nilai['nilai'] ?? '')) ?>"
                    required
                >
            </div>

            <div class="nilai-form-actions">
                <a href="<?= site_url('admin/nilai') ?>" class="nilai-cancel-button">Batal</a>
                <button type="submit" class="nilai-save-button">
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
