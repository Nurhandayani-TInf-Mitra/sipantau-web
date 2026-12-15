<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .form-container { width:90%; max-width:750px; margin:30px auto; }
        .page-heading { margin-bottom:22px; }
        .page-heading h2 { color:#56334f; margin:0; }
        .page-heading p { color:#777; margin:6px 0 0; }

        .form-card {
            background:#fff5fc;
            border:1px solid #efc1e8;
            border-radius:14px;
            padding:25px;
        }

        .form-group { margin-bottom:19px; }

        .form-group label {
            display:block;
            margin-bottom:8px;
            color:#684c65;
            font-weight:600;
        }

        .form-group input,
        .form-group select {
            width:100%;
            padding:12px;
            border:1px solid #dfc7da;
            border-radius:8px;
            background:#fff;
            color:#493b47;
            box-sizing:border-box;
            font-size:14px;
        }

        .form-group small {
            display:block;
            margin-top:6px;
            color:#888;
        }

        .form-actions {
            display:flex;
            justify-content:flex-end;
            gap:10px;
            margin-top:25px;
        }

        .btn-primary-custom,
        .btn-secondary-custom {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:7px;
            padding:11px 17px;
            border:0;
            border-radius:9px;
            text-decoration:none;
            font-weight:600;
            cursor:pointer;
            font-size:14px;
        }

        .btn-primary-custom { background:#b6ffae; color:#28552a; }
        .btn-secondary-custom { background:#f1e4ef; color:#684c65; }

        .alert {
            padding:12px 15px;
            border-radius:9px;
            margin-bottom:15px;
        }

        .alert-error { background:#ffe8eb; color:#a52c43; }

        .info-box {
            padding:13px 15px;
            background:#f1eaff;
            color:#654c85;
            border-radius:9px;
            margin-bottom:20px;
            font-size:14px;
            line-height:1.6;
        }

        .info-box p {
            margin:6px 0 13px;
            white-space:pre-line;
            overflow-wrap:anywhere;
        }

        .info-box p:last-child { margin-bottom:0; }

        .info-box strong {
            display:block;
            margin-bottom:4px;
        }

        @media(max-width:600px) {
            .form-container { width:94%; margin:20px auto; }
            .form-card { padding:18px; }
            .form-actions { flex-direction:column-reverse; }
            .form-actions a,
            .form-actions button { width:100%; }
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

<main class="form-container">

    <div class="page-heading">
        <h2>Edit Nilai Siswa</h2>
        <p>Perbarui tugas, siswa, atau nilai yang telah dimasukkan.</p>
    </div>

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

    <section class="form-card">

        <div class="info-box">
            <i class="bi bi-info-circle"></i>
            Siswa yang tersedia akan menyesuaikan kelas dari tugas yang dipilih.
        </div>

        <form method="post"
              action="<?= site_url('guru/nilai/update/' . (int) $nilai['idNilai']) ?>">

            <?= csrf_field() ?>

            <div class="form-group">
                <label for="idTugas">Tugas <span>*</span></label>

                <select name="idTugas" id="idTugas" required>
                    <option value="">-- Pilih Tugas --</option>

                    <?php foreach ($daftarTugas as $tugas): ?>
                        <option
                            value="<?= (int) ($tugas['idTugas'] ?? 0) ?>"
                            data-kelas="<?= (int) ($tugas['kelas']['idKelas'] ?? 0) ?>"
                            data-deskripsi="<?= esc($tugas['deskripsi'] ?? '', 'attr') ?>"
                            data-deadline="<?= esc($tugas['deadline'] ?? '', 'attr') ?>"
                            <?= (string) old('idTugas', $nilai['tugas']['idTugas'] ?? '') === (string) ($tugas['idTugas'] ?? '') ? 'selected' : '' ?>>

                            <?= esc($tugas['judulTugas'] ?? 'Tanpa judul') ?>
                            — <?= esc($tugas['kelas']['namaKelas'] ?? '-') ?>
                            — <?= esc($tugas['mapel']['namaMapel'] ?? '-') ?>

                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="nis">Nama Siswa <span>*</span></label>

                <select name="nis" id="nis" required>
                    <option value="">-- Pilih tugas terlebih dahulu --</option>

                    <?php foreach ($daftarSiswa as $siswa): ?>
                        <option
                            value="<?= esc($siswa['nis'] ?? '') ?>"
                            data-kelas="<?= (int) ($siswa['kelas']['idKelas'] ?? 0) ?>"
                            <?= (string) old('nis', $nilai['siswa']['nis'] ?? '') === (string) ($siswa['nis'] ?? '') ? 'selected' : '' ?>>

                            <?= esc($siswa['namaSiswa'] ?? '-') ?>
                            (<?= esc($siswa['nis'] ?? '-') ?>)

                        </option>
                    <?php endforeach; ?>
                </select>

                <small id="infoSiswa">
                    Daftar siswa akan menyesuaikan kelas tugas.
                </small>
            </div>

            <!-- INFORMASI TUGAS DIPINDAHKAN KE ATAS INPUT NILAI -->
            <div class="info-box" id="infoTugas">
                <strong><i class="bi bi-card-text"></i> Deskripsi Tugas</strong>
                <p id="deskripsiTugas">-</p>

                <strong><i class="bi bi-calendar-event"></i> Deadline</strong>
                <p id="deadlineTugas">-</p>
            </div>

            <div class="form-group">
                <label for="nilai">Nilai <span>*</span></label>

                <input type="number" name="nilai" id="nilai"
                       min="0" max="100" step="1"
                       value="<?= esc(old('nilai', $nilai['nilai'] ?? '')) ?>"
                       placeholder="Masukkan nilai 0–100" required>

                <small>Nilai harus berupa angka bulat antara 0 sampai 100.</small>
            </div>

            <div class="form-actions">
                <a href="<?= site_url('guru/nilai') ?>" class="btn-secondary-custom">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>

                <button type="submit" class="btn-primary-custom">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
            </div>

        </form>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // MENU HAMBURGER GURU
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
            if (event.key === 'Escape') aturMenu(false);
        });
    }

    // FILTER SISWA BERDASARKAN TUGAS
    const tugasSelect = document.getElementById('idTugas');
    const siswaSelect = document.getElementById('nis');

    const deskripsiTugas = document.getElementById('deskripsiTugas');
    const deadlineTugas = document.getElementById('deadlineTugas');

    function formatTanggal(tanggal) {
        if (!tanggal) return '-';

        const bagian = tanggal.split('-');

        if (bagian.length !== 3) return tanggal;

        return `${bagian[2]}-${bagian[1]}-${bagian[0]}`;
    }

    function perbaruiDataTugas() {
        const tugasTerpilih = tugasSelect.options[tugasSelect.selectedIndex];

        if (!tugasTerpilih || !tugasTerpilih.value) {
            siswaSelect.disabled = true;
            siswaSelect.value = '';

            deskripsiTugas.textContent = '-';
            deadlineTugas.textContent = '-';

            return;
        }

        const idKelas = tugasTerpilih.dataset.kelas;

        // Menampilkan deskripsi dan deadline.
        deskripsiTugas.textContent =
            tugasTerpilih.dataset.deskripsi || '-';

        deadlineTugas.textContent =
            formatTanggal(tugasTerpilih.dataset.deadline || '');

        // Mengaktifkan pilihan siswa.
        siswaSelect.disabled = false;

        const siswaSaatIni = siswaSelect.value;
        let siswaMasihSesuai = false;

        Array.from(siswaSelect.options).forEach(function (option) {
            if (option.value === '') {
                option.hidden = false;
                option.disabled = false;
                return;
            }

            const sesuaiKelas = option.dataset.kelas === idKelas;

            option.hidden = !sesuaiKelas;
            option.disabled = !sesuaiKelas;

            if (sesuaiKelas && option.value === siswaSaatIni) {
                siswaMasihSesuai = true;
            }
        });

        if (!siswaMasihSesuai) {
            siswaSelect.value = '';
        }

        const placeholder = siswaSelect.options[0];

        if (placeholder) {
            placeholder.textContent = '-- Pilih Siswa --';
        }
    }

    tugasSelect.addEventListener('change', perbaruiDataTugas);

    // Menjalankan filter saat halaman pertama kali dibuka.
    perbaruiDataTugas();
});
</script>

</body>
</html>
