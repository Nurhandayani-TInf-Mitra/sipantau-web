<?php
$mode = $mode ?? 'tambah';
$isEdit = ($mode === 'edit');

$jadwal = $jadwal ?? [];
$daftarMapel = $daftarMapel ?? [];
$daftarKelas = $daftarKelas ?? [];

$namaMapelTerpilih = old(
    'idMapel',
    $jadwal['mapel']['idMapel'] ?? ''
);

$idGuruTerpilih = old(
    'idGuru',
    $jadwal['guru']['idGuru'] ?? ''
);

$idKelasTerpilih = old(
    'idKelas',
    $jadwal['kelas']['idKelas'] ?? ''
);

$hariTerpilih = old('hari', $jadwal['hari'] ?? '');

$jamTerpilih = old(
    'jam',
    isset($jadwal['jam']) ? substr($jadwal['jam'], 0, 5) : ''
);

$action = $isEdit
    ? base_url('admin/jadwal/update/' . ($jadwal['idJadwal'] ?? ''))
    : base_url('admin/jadwal/simpan');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? ($isEdit ? 'Edit Jadwal Mengajar' : 'Tambah Jadwal Mengajar')) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* Penyesuaian tombol form jadwal */
        .form-action-buttons {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .form-action-buttons .add-user-button,
        .form-action-buttons .edit-user-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 40px;
            box-sizing: border-box;
            margin: 0;
            padding: 10px 16px;
            line-height: 1.2;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            vertical-align: middle;
            white-space: nowrap;
            border-radius: 8px;
            cursor: pointer;
        }

        .form-action-buttons .add-user-button {
            border: 1px solid transparent;
        }

        .form-action-buttons .edit-user-button {
            border: 1px solid transparent;
        }

        .form-action-buttons .add-user-button i,
        .form-action-buttons .edit-user-button i {
            line-height: 1;
        }

        @media (max-width: 480px) {
            .form-action-buttons {
                gap: 8px;
            }

            .form-action-buttons .add-user-button,
            .form-action-buttons .edit-user-button {
                min-height: 40px;
                padding: 10px 12px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>

<header class="header admin-header">
    <div class="brand">
        <img src="<?= base_url('assets/images/sipantau-logo.png') ?>" alt="Logo SiPantau">
        <div>
            <h1>SiPantau</h1>
            <p>Sistem Pemantauan Akademik dan Perilaku Siswa</p>
        </div>
    </div>

    <button type="button"
            class="hamburger-button"
            id="hamburgerButton"
            aria-label="Buka menu navigasi"
            aria-expanded="false"
            aria-controls="adminMenu">
        <i class="bi bi-list"></i>
    </button>

    <nav class="admin-menu" id="adminMenu">
        <a href="<?= site_url('admin/dashboard') ?>">
            <i class="bi bi-house"></i>
            Dashboard
        </a>

        <a href="<?= site_url('admin/pengguna') ?>">
            <i class="bi bi-people"></i>
            Pengguna
        </a>

        <a href="<?= site_url('admin/siswa') ?>">
            <i class="bi bi-mortarboard"></i>
            Siswa
        </a>

        <a href="<?= site_url('admin/orang-tua') ?>">
            <i class="bi bi-person-hearts"></i>
            Orang Tua
        </a>

        <a href="<?= site_url('admin/guru') ?>">
            <i class="bi bi-person-workspace"></i>
            Guru
        </a>

        <a href="<?= site_url('admin/kelas') ?>">
            <i class="bi bi-building"></i>
            Kelas
        </a>

        <a href="<?= site_url('admin/mata-pelajaran') ?>">
            <i class="bi bi-book"></i>
            Mata Pelajaran
        </a>

        <a href="<?= site_url('admin/jadwal') ?>">
            <i class="bi bi-calendar-week"></i>
            Jadwal Mengajar
        </a>

        <a href="<?= site_url('admin/tugas') ?>">
            <i class="bi bi-journal-text"></i>
            Tugas
        </a>

        <a href="<?= site_url('admin/nilai') ?>">
            <i class="bi bi-bar-chart"></i>
            Nilai
        </a>

        <a href="<?= site_url('admin/absensi') ?>">
            <i class="bi bi-calendar-check"></i>
            Absensi
        </a>

        <a href="<?= site_url('admin/perilaku') ?>">
            <i class="bi bi-clipboard2-check"></i>
            Perilaku
        </a>

        <a href="<?= site_url('admin/profil') ?>">
            <i class="bi bi-person-circle"></i>
            Profil
        </a>

        <a href="<?= site_url('logout') ?>"
           onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>
    </nav>
</header>

<main class="dashboard-container">

    <section class="user-management-section">

        <div class="user-management-heading">
            <div>
                <h2>
                    <?= $isEdit ? 'Edit Jadwal Mengajar' : 'Tambah Jadwal Mengajar' ?>
                </h2>

                <p>
                    <?= $isEdit
                        ? 'Perbarui informasi jadwal mengajar.'
                        : 'Masukkan informasi jadwal mengajar baru.' ?>
                </p>
            </div>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= $action ?>" method="post" class="management-form">

            <?= csrf_field() ?>

            <div class="form-group">
                <label for="idMapel">Mata Pelajaran</label>

                <select name="idMapel" id="idMapel" required>
                    <option value="">-- Pilih Mata Pelajaran --</option>

                    <?php foreach ($daftarMapel as $mapel): ?>
                        <option
                            value="<?= esc($mapel['idMapel']) ?>"
                            <?= (string) $namaMapelTerpilih === (string) $mapel['idMapel'] ? 'selected' : '' ?>
                        >
                            <?= esc($mapel['namaMapel'] ?? '-') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="idGuru">Guru Pengampu</label>

                <select name="idGuru" id="idGuru" required>
                    <option value="">-- Pilih Mata Pelajaran Terlebih Dahulu --</option>
                </select>
            </div>

            <div class="form-group">
                <label for="idKelas">Kelas</label>

                <select name="idKelas" id="idKelas" required>
                    <option value="">-- Pilih Kelas --</option>

                    <?php foreach ($daftarKelas as $kelas): ?>
                        <option
                            value="<?= esc($kelas['idKelas']) ?>"
                            <?= (string) $idKelasTerpilih === (string) $kelas['idKelas'] ? 'selected' : '' ?>
                        >
                            <?= esc($kelas['namaKelas'] ?? '-') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="hari">Hari</label>

                <select name="hari" id="hari" required>
                    <option value="">-- Pilih Hari --</option>

                    <?php
                    $daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
                    ?>

                    <?php foreach ($daftarHari as $hari): ?>
                        <option
                            value="<?= esc($hari) ?>"
                            <?= $hariTerpilih === $hari ? 'selected' : '' ?>
                        >
                            <?= esc($hari) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="jam">Jam Mengajar</label>

                <input
                    type="time"
                    name="jam"
                    id="jam"
                    value="<?= esc($jamTerpilih) ?>"
                    required
                >
            </div>

            <div class="form-action-buttons">

                <button type="submit" class="add-user-button">
                    <i class="bi bi-save"></i>
                    <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Jadwal' ?>
                </button>

                <a href="<?= base_url('admin/jadwal') ?>" class="edit-user-button">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>

            </div>

        </form>

    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const hamburgerButton = document.getElementById('hamburgerButton');
    const adminMenu = document.getElementById('adminMenu');

    if (hamburgerButton && adminMenu) {
        const icon = hamburgerButton.querySelector('i');

        function aturMenu(status) {
            adminMenu.classList.toggle('show', status);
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
            aturMenu(!adminMenu.classList.contains('show'));
        });

        document.addEventListener('click', function (event) {
            if (
                !adminMenu.contains(event.target) &&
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

    const searchInput = document.getElementById('searchKelas');
    const tabelKelas = document.getElementById('tabelKelas');
    const hasilPencarian = document.getElementById('hasilPencarian');

    if (searchInput && tabelKelas && hasilPencarian) {
        searchInput.addEventListener('input', function () {
            const keyword = this.value.trim().toLowerCase();
            const baris = tabelKelas.querySelectorAll('tr');
            let jumlahTampil = 0;

            baris.forEach(function (tr) {
                const teks = tr.textContent.toLowerCase();
                const cocok = teks.includes(keyword);

                tr.style.display = cocok ? '' : 'none';

                if (cocok) {
                    jumlahTampil++;
                }
            });

            if (keyword !== '') {
                hasilPencarian.textContent =
                    jumlahTampil + ' dari ' + baris.length + ' data kelas ditemukan.';
            } else {
                hasilPencarian.textContent = '';
            }
        });
    }

});
</script>

</body>
</html>
