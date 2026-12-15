<?php
    $daftarKelas = $daftarKelas ?? [];
    $daftarSiswa = $daftarSiswa ?? [];
    $apiError = $apiError ?? null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Tambah Perilaku - SiPantau') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .perilaku-container {
            width: 90%;
            max-width: 850px;
            margin: 30px auto;
        }

        .page-heading {
            margin-bottom: 22px;
        }

        .page-heading h2 {
            margin: 0 0 7px;
            color: #333;
        }

        .page-heading p {
            margin: 0;
            color: #777;
        }

        .form-card {
            background: #fff5fc;
            padding: 25px;
            border: 1px solid #efc1e8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(180, 100, 160, 0.06);
        }

        .form-card h3 {
            margin: 0 0 8px;
            color: #444;
            font-size: 18px;
        }

        .form-note {
            color: #777;
            font-size: 13px;
            margin: 0 0 22px;
        }

        .data-form {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }

        .form-group select,
        .form-group input,
        .form-group textarea {
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fff;
            font-size: 14px;
            box-sizing: border-box;
        }

        .form-group textarea {
            min-height: 130px;
            resize: vertical;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .action-button,
        .reset-button {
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

        .primary-button {
            background: #d98acb;
            color: #fff;
        }

        .primary-button:hover {
            background: #c875b9;
        }

        .reset-button {
            background: #eee;
            color: #444;
        }

        .reset-button:hover {
            background: #ddd;
        }

        .message {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .error-message {
            background: #fff0f0;
            color: #b42318;
        }

        .info-message {
            background: #eef8ff;
            color: #17618b;
        }

        .form-help {
            display: block;
            margin-top: 6px;
            color: #888;
            font-size: 12px;
        }

        @media (max-width: 700px) {
            .perilaku-container {
                width: 94%;
                margin: 22px auto;
            }

            .form-card {
                padding: 17px;
            }
        }

        @media (max-width: 500px) {
            .data-form {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions .action-button,
            .form-actions .reset-button {
                width: 100%;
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
        <a href="<?= site_url('guru/absensi') ?>">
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

<main class="perilaku-container">

    <div class="page-heading">
        <h2>
            <i class="bi bi-plus-circle"></i>
            Tambah Catatan Perilaku
        </h2>
        <p>Catat prestasi atau pelanggaran siswa di kelas yang Anda ajar.</p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="message error-message">
            <i class="bi bi-exclamation-circle"></i>
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($apiError)): ?>
        <div class="message error-message">
            <i class="bi bi-exclamation-circle"></i>
            <?= esc($apiError) ?>
        </div>
    <?php endif; ?>

    <section class="form-card">
        <h3>Formulir Catatan Perilaku</h3>
        <p class="form-note">
            Pilih kelas terlebih dahulu. Daftar siswa akan menyesuaikan kelas yang dipilih.
            Catatan baru akan tercatat atas nama Anda.
        </p>

        <?php if (empty($daftarKelas) || empty($daftarSiswa)): ?>

            <div class="message info-message">
                <i class="bi bi-info-circle"></i>
                Belum ada siswa dari kelas yang dapat Anda ajar.
            </div>

        <?php else: ?>

            <form action="<?= site_url('guru/perilaku/simpan') ?>" method="post">
                <?= csrf_field() ?>

                <div class="data-form">

                    <div class="form-group">
                        <label for="tambahKelas">Kelas</label>
                        <select id="tambahKelas" required>
                            <option value="">-- Pilih Kelas --</option>

                            <?php foreach ($daftarKelas as $idKelas => $namaKelas): ?>
                                <option value="<?= esc($idKelas) ?>">
                                    <?= esc($namaKelas) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tambahNis">Siswa</label>
                        <select name="nis" id="tambahNis" required disabled>
                            <option value="">-- Pilih Kelas Terlebih Dahulu --</option>

                            <?php foreach ($daftarSiswa as $siswa): ?>
                                <?php
                                    $nis = $siswa['nis'] ?? '';
                                    $idKelasSiswa = $siswa['kelas']['idKelas'] ?? '';
                                    $namaSiswa = $siswa['namaSiswa'] ?? '-';
                                ?>

                                <option
                                    value="<?= esc($nis) ?>"
                                    data-kelas="<?= esc($idKelasSiswa) ?>">
                                    <?= esc($nis) ?> - <?= esc($namaSiswa) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="form-help">
                            Siswa ditampilkan berdasarkan kelas yang dipilih.
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="tambahJenis">Jenis Perilaku</label>
                        <select name="jenis" id="tambahJenis" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="Prestasi">Prestasi</option>
                            <option value="Pelanggaran">Pelanggaran</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tambahTanggal">Tanggal</label>
                        <input
                            type="date"
                            name="tanggal"
                            id="tambahTanggal"
                            value="<?= esc(date('Y-m-d')) ?>"
                            required>
                    </div>

                    <div class="form-group full-width">
                        <label for="tambahKeterangan">Keterangan</label>
                        <textarea
                            name="keterangan"
                            id="tambahKeterangan"
                            placeholder="Tuliskan detail prestasi atau pelanggaran siswa..."
                            required></textarea>
                    </div>

                </div>

                <div class="form-actions">
                    <a href="<?= site_url('guru/perilaku') ?>" class="reset-button">
                        <i class="bi bi-arrow-left"></i>
                        Kembali
                    </a>

                    <button type="reset" class="reset-button" id="resetForm">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset Form
                    </button>

                    <button type="submit" class="action-button primary-button">
                        <i class="bi bi-save"></i>
                        Simpan Catatan
                    </button>
                </div>
            </form>

        <?php endif; ?>
    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Menu navigasi Guru
    const hamburgerButton = document.getElementById('guruMenuButton');
    const guruMenu = document.getElementById('guruMenu');

    if (hamburgerButton && guruMenu) {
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
    }

    // Dropdown siswa mengikuti kelas yang dipilih
    const kelasSelect = document.getElementById('tambahKelas');
    const siswaSelect = document.getElementById('tambahNis');
    const resetButton = document.getElementById('resetForm');

    if (!kelasSelect || !siswaSelect) return;

    const semuaPilihanSiswa = Array.from(siswaSelect.options)
        .filter(option => option.value !== '');

    function filterSiswa() {
        const kelasDipilih = kelasSelect.value;

        siswaSelect.innerHTML = '';

        const pilihanAwal = document.createElement('option');
        pilihanAwal.value = '';
        pilihanAwal.textContent = kelasDipilih
            ? '-- Pilih Siswa --'
            : '-- Pilih Kelas Terlebih Dahulu --';

        siswaSelect.appendChild(pilihanAwal);

        const siswaSesuaiKelas = semuaPilihanSiswa.filter(function (option) {
            return option.dataset.kelas === kelasDipilih;
        });

        siswaSesuaiKelas.forEach(function (option) {
            siswaSelect.appendChild(option.cloneNode(true));
        });

        siswaSelect.disabled = !kelasDipilih || siswaSesuaiKelas.length === 0;

        if (kelasDipilih && siswaSesuaiKelas.length === 0) {
            pilihanAwal.textContent = '-- Tidak Ada Siswa di Kelas Ini --';
        }
    }

    kelasSelect.addEventListener('change', filterSiswa);

    if (resetButton) {
        resetButton.addEventListener('click', function () {
            setTimeout(function () {
                kelasSelect.value = '';
                filterSiswa();
            }, 0);
        });
    }

    filterSiswa();
});
</script>

</body>
</html>
