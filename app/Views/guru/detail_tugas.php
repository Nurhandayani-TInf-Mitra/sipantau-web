<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .detail-container { width:90%; max-width:850px; margin:30px auto; }
        .detail-card { background:#fff5fc; padding:25px; border:1px solid #efc1e8; border-radius:16px; }
        .detail-card h2 { margin-top:0; color:#333; }
        .detail-item { padding:15px 0; border-bottom:1px solid #eaddea; }
        .detail-item:last-child { border-bottom:none; }
        .detail-label { display:block; color:#777; font-size:13px; margin-bottom:6px; }
        .detail-value { color:#444; font-weight:600; white-space:pre-wrap; overflow-wrap:anywhere; }
        .detail-actions { display:flex; gap:10px; flex-wrap:wrap; margin-top:22px; }
        .btn-detail { padding:10px 15px; border-radius:8px; text-decoration:none; font-weight:600; }
        .btn-edit { background:#fff0c9; color:#946200; }
        .btn-back { background:#eee5ed; color:#704568; }
        @media(max-width:700px) { .detail-container {width:94%;} .detail-card {padding:17px;} }
    </style>
</head>
<body class="guru-dashboard-page">

<header class="header admin-header guru-header">
    <div class="brand">
        <img src="<?= base_url('assets/images/sipantau-logo.png') ?>" alt="Logo SiPantau">
        <div><h1>SiPantau</h1><p>Sistem Pemantauan Akademik dan Perilaku Siswa</p></div>
    </div>
    <button type="button" class="hamburger-button" id="guruMenuButton" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="guruMenu">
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
        <a href="<?= site_url('logout') ?>" onclick="return confirm('Apakah Anda yakin ingin keluar?')"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </nav>
</header>

<main class="detail-container">
    <section class="detail-card">
        <h2><i class="bi bi-journal-text"></i> Detail Tugas</h2>

        <div class="detail-item">
            <span class="detail-label">ID Tugas</span>
            <div class="detail-value"><?= esc($tugas['idTugas'] ?? '-') ?></div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Judul Tugas</span>
            <div class="detail-value"><?= esc(trim($tugas['judulTugas'] ?? '-')) ?></div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Deskripsi</span>
            <div class="detail-value"><?= esc(trim($tugas['deskripsi'] ?? '-')) ?></div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Kelas</span>
            <div class="detail-value"><?= esc($tugas['kelas']['namaKelas'] ?? '-') ?></div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Mata Pelajaran</span>
            <div class="detail-value"><?= esc($tugas['mapel']['namaMapel'] ?? '-') ?></div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Deadline</span>
            <div class="detail-value">
                <?= !empty($tugas['deadline']) ? esc(date('d-m-Y', strtotime($tugas['deadline']))) : '-' ?>
            </div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Status Deadline</span>
            <?php $sudahLewat = !empty($tugas['deadline']) && $tugas['deadline'] < date('Y-m-d'); ?>
            <div class="detail-value"><?= $sudahLewat ? 'Sudah Lewat' : 'Belum Lewat' ?></div>
        </div>

        <div class="detail-actions">
            <a href="<?= site_url('guru/tugas') ?>" class="btn-detail btn-back">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <a href="<?= site_url('guru/tugas/edit/' . $tugas['idTugas']) ?>" class="btn-detail btn-edit">
                <i class="bi bi-pencil-square"></i> Edit Tugas
            </a>
        </div>
    </section>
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
        if (icon) icon.className = status ? 'bi bi-x-lg' : 'bi bi-list';
    }
    button.addEventListener('click', function (e) {
        e.stopPropagation();
        aturMenu(!menu.classList.contains('show'));
    });
    document.addEventListener('click', function (e) {
        if (!menu.contains(e.target) && !button.contains(e.target)) aturMenu(false);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') aturMenu(false);
    });
});
</script>
</body>
</html>
