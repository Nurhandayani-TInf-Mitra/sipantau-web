<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .detail-container { width:90%; max-width:800px; margin:30px auto; }
        .page-heading { margin-bottom:22px; }
        .page-heading h2 { color:#56334f; margin:0; }
        .page-heading p { color:#777; margin:6px 0 0; }
        .detail-card { background:#fff5fc; border:1px solid #efc1e8; border-radius:14px; padding:25px; }
        .detail-section { margin-bottom:25px; }
        .detail-section h3 { color:#684c65; font-size:17px; border-bottom:1px solid #efc1e8; padding-bottom:10px; margin:0 0 15px; }
        .detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:17px 25px; }
        .detail-item label { display:block; color:#888; font-size:13px; margin-bottom:5px; }
        .detail-item strong { display:block; color:#493b47; font-size:15px; overflow-wrap:anywhere; }
        .nilai-highlight { background:#f9e7f5; border-radius:12px; padding:20px; text-align:center; margin-top:10px; }
        .nilai-highlight span { display:block; color:#684c65; font-size:14px; }
        .nilai-highlight strong { display:block; color:#56334f; font-size:38px; margin-top:5px; }
        .form-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:25px; }
        .btn-primary-custom, .btn-secondary-custom {
            display:inline-flex; align-items:center; justify-content:center; gap:7px;
            padding:11px 17px; border:0; border-radius:9px; text-decoration:none;
            font-weight:600; cursor:pointer; font-size:14px;
        }
        .btn-primary-custom { background:#b6ffae; color:#28552a; }
        .btn-secondary-custom { background:#f1e4ef; color:#684c65; }
        @media(max-width:600px) {
            .detail-container { width:94%; margin:20px auto; }
            .detail-card { padding:18px; }
            .detail-grid { grid-template-columns:1fr; }
            .form-actions { flex-direction:column; }
            .form-actions a { width:100%; }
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
        <a href="<?= site_url('guru/nilai') ?>"><i class="bi bi-bar-chart"></i> Nilai</a>
        <a href="<?= site_url('guru/absensi') ?>"><i class="bi bi-calendar-check"></i> Absensi</a>
        <a href="<?= site_url('guru/perilaku') ?>"><i class="bi bi-clipboard2-check"></i> Perilaku</a>
        <a href="<?= site_url('guru/profil') ?>"><i class="bi bi-person-circle"></i> Profil</a>
        <a href="<?= site_url('logout') ?>" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
</header>

<main class="detail-container">
    <div class="page-heading">
        <h2>Detail Nilai Siswa</h2>
        <p>Informasi lengkap hasil penilaian siswa.</p>
    </div>

    <section class="detail-card">
        <div class="detail-section">
            <h3><i class="bi bi-person"></i> Informasi Siswa</h3>
            <div class="detail-grid">
                <div class="detail-item">
                    <label>Nama Siswa</label>
                    <strong><?= esc($nilai['siswa']['namaSiswa'] ?? '-') ?></strong>
                </div>
                <div class="detail-item">
                    <label>Nomor Induk Siswa (NIS)</label>
                    <strong><?= esc($nilai['siswa']['nis'] ?? '-') ?></strong>
                </div>
                <div class="detail-item">
                    <label>NISN</label>
                    <strong><?= esc($nilai['siswa']['nisn'] ?? '-') ?></strong>
                </div>
                <div class="detail-item">
                    <label>Kelas</label>
                    <strong><?= esc($nilai['siswa']['kelas']['namaKelas'] ?? $nilai['tugas']['kelas']['namaKelas'] ?? '-') ?></strong>
                </div>
            </div>
        </div>

        <div class="detail-section">
            <h3><i class="bi bi-journal-text"></i> Informasi Tugas</h3>
            <div class="detail-grid">
                <div class="detail-item">
                    <label>Judul Tugas</label>
                    <strong><?= esc($nilai['tugas']['judulTugas'] ?? '-') ?></strong>
                </div>
                <div class="detail-item">
                    <label>Mata Pelajaran</label>
                    <strong><?= esc($nilai['tugas']['mapel']['namaMapel'] ?? '-') ?></strong>
                </div>
                <div class="detail-item">
                    <label>Kelas Tugas</label>
                    <strong><?= esc($nilai['tugas']['kelas']['namaKelas'] ?? '-') ?></strong>
                </div>
                <div class="detail-item">
                    <label>Guru</label>
                    <strong><?= esc($nilai['tugas']['guru']['namaGuru'] ?? '-') ?></strong>
                </div>
                <div class="detail-item">
                    <label>Deadline</label>
                    <strong>
                        <?php
                        $deadline = $nilai['tugas']['deadline'] ?? '';
                        echo $deadline !== '' ? esc(date('d-m-Y', strtotime($deadline))) : '-';
                        ?>
                    </strong>
                </div>
            </div>

            <div class="detail-item" style="margin-top:17px;">
                <label>Deskripsi Tugas</label>
                <strong style="font-weight:400; line-height:1.6;">
                    <?= nl2br(esc($nilai['tugas']['deskripsi'] ?? '-')) ?>
                </strong>
            </div>
        </div>

        <div class="detail-section">
            <h3><i class="bi bi-award"></i> Hasil Penilaian</h3>
            <div class="nilai-highlight">
                <span>Nilai Siswa</span>
                <strong><?= esc($nilai['nilai'] ?? '-') ?></strong>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?= site_url('guru/nilai') ?>" class="btn-secondary-custom">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <a href="<?= site_url('guru/nilai/edit/' . (int) $nilai['idNilai']) ?>"
               class="btn-primary-custom">
                <i class="bi bi-pencil"></i> Edit Nilai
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
