<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .form-container { width:90%; max-width:850px; margin:30px auto; }
        .form-card { background:#fff5fc; padding:25px; border:1px solid #efc1e8; border-radius:16px; }
        .form-card h2 { color:#333; margin-top:0; }
        .form-group { margin-bottom:18px; }
        .form-group label { display:block; margin-bottom:7px; font-weight:600; color:#555; }
        .form-group input, .form-group textarea, .form-group select {
            width:100%; box-sizing:border-box; padding:11px 12px;
            border:1px solid #e3cfe0; border-radius:8px; background:#fff; font-size:14px;
        }
        .form-group textarea { min-height:120px; resize:vertical; }
        .form-actions { display:flex; gap:10px; flex-wrap:wrap; }
        .btn-simpan, .btn-kembali {
            display:inline-flex; align-items:center; gap:7px; padding:10px 16px;
            border:0; border-radius:8px; font-weight:600; text-decoration:none; cursor:pointer;
        }
        .btn-simpan { background:#d9f5df; color:#287a3d; }
        .btn-kembali { background:#eee5ed; color:#704568; }
        .error-message { padding:14px; margin-bottom:18px; border-radius:8px; background:#fff0f0; color:#b42318; }
        @media(max-width:700px) { .form-container {width:94%;} .form-card {padding:17px;} }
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

<main class="form-container">
    <section class="form-card">
        <h2><i class="bi bi-pencil-square"></i> Edit Tugas</h2>
        <p>Perbarui informasi tugas berikut.</p>

        <?php if (!empty($apiError)): ?>
            <div class="error-message"><?= esc($apiError) ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="error-message"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <form action="<?= site_url('guru/tugas/update/' . $tugas['idTugas']) ?>" method="post">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="judulTugas">Judul Tugas</label>
                <input type="text" id="judulTugas" name="judulTugas"
                    value="<?= esc(old('judulTugas', $tugas['judulTugas'] ?? '')) ?>"
                    maxlength="255" required>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Tugas</label>
                <textarea id="deskripsi" name="deskripsi" required><?= esc(old('deskripsi', $tugas['deskripsi'] ?? '')) ?></textarea>
            </div>

            <div class="form-group">
                <label for="deadline">Deadline</label>
                <input type="date" id="deadline" name="deadline"
                    value="<?= esc(old('deadline', $tugas['deadline'] ?? '')) ?>" required>
            </div>

            <div class="form-group">
                <label for="idKelas">Kelas</label>
                <select id="idKelas" name="idKelas" required>
                    <option value="">-- Pilih Kelas --</option>
                    <?php foreach ($daftarKelas as $id => $nama): ?>
                        <option value="<?= esc($id) ?>"
                            <?= old('idKelas', $tugas['kelas']['idKelas'] ?? '') == $id ? 'selected' : '' ?>>
                            <?= esc($nama) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="idMapel">Mata Pelajaran</label>
                <select id="idMapel" name="idMapel" required>
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    <?php foreach ($daftarMapel as $id => $nama): ?>
                        <option value="<?= esc($id) ?>"
                            <?= old('idMapel', $tugas['mapel']['idMapel'] ?? '') == $id ? 'selected' : '' ?>>
                            <?= esc($nama) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small>Pilih kombinasi kelas dan mata pelajaran sesuai jadwal mengajar Anda.</small>
            </div>

            <div class="form-actions">
                <a href="<?= site_url('guru/tugas') ?>" class="btn-kembali">
                    <i class="bi bi-arrow-left"></i> Kembali
                <button type="submit" class="btn-simpan">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
                </a>
            </div>
        </form>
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
