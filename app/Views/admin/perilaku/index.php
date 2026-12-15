<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Perilaku - SiPantau</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .page-top-bar {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .page-title-group {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .page-title-icon {
            font-size: 1.5rem;
            line-height: 1.2;
            margin-top: 2px;
        }

        .page-title-group h2 {
            margin: 0 0 4px 0;
        }

        .page-description {
            margin: 0;
            font-size: 0.92rem;
            opacity: 0.85;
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

    <button type="button" class="hamburger-button" id="hamburgerButton">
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

        <a href="<?= site_url('admin/perilaku') ?>" class="active">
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

<main class="dashboard-container tugas-page-container">

    <div class="page-top-bar">
        <div class="page-title-group">
            <i class="bi bi-clipboard2-check page-title-icon"></i>
            <div>
                <h2>Data Perilaku Siswa</h2>
                <p class="page-description">
                    Kelola catatan prestasi dan pelanggaran siswa berdasarkan kelas, jenis perilaku, tanggal, maupun pencarian.
                </p>
            </div>
        </div>

        <a href="<?= site_url('admin/perilaku/tambah') ?>" class="add-user-button">
            <i class="bi bi-plus-circle"></i>
            Tambah Perilaku
        </a>
    </div>

    <section class="user-management-section tugas-management-section absensi-management-section">

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <div class="tugas-filter-container">

            <div class="tugas-filter-item">
                <label for="filterKelas">Kelas</label>
                <select id="filterKelas">
                    <option value="">Semua Kelas</option>

                    <?php
                    $daftarNamaKelas = [];

                    foreach (($daftarSiswa ?? []) as $siswa) {
                        $namaKelas = $siswa['kelas']['namaKelas'] ?? '';

                        if ($namaKelas !== '') {
                            $daftarNamaKelas[$namaKelas] = $namaKelas;
                        }
                    }

                    ksort($daftarNamaKelas);
                    ?>

                    <?php foreach ($daftarNamaKelas as $namaKelas): ?>
                        <option value="<?= esc($namaKelas) ?>">
                            <?= esc($namaKelas) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="tugas-filter-item">
                <label for="filterJenis">Jenis Perilaku</label>
                <select id="filterJenis">
                    <option value="">Semua Jenis</option>
                    <option value="Prestasi">Prestasi</option>
                    <option value="Pelanggaran">Pelanggaran</option>
                </select>
            </div>

            <div class="tugas-filter-item">
                <label for="filterTanggal">Tanggal</label>
                <input type="date" id="filterTanggal">
            </div>

            <div class="tugas-filter-item tugas-search-item">
                <label for="searchPerilaku">Pencarian</label>
                <input
                    type="text"
                    id="searchPerilaku"
                    placeholder="Cari NIS, nama siswa, atau guru..."
                >
            </div>

        </div>

        <div class="user-table-wrapper">
            <table class="user-table absensi-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Guru</th>
                        <th>Jenis Perilaku</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($daftarPerilaku)): ?>
                        <?php $no = 1; ?>

                        <?php foreach ($daftarPerilaku as $item): ?>
                            <?php
                            $id = $item['idPerilaku'] ?? '';

                            $nis = $item['siswa']['nis'] ?? '';
                            $namaSiswa = $item['siswa']['namaSiswa'] ?? '';
                            $namaKelas = $item['siswa']['kelas']['namaKelas'] ?? '';

                            $namaGuru = $item['guru']['namaGuru'] ?? '';
                            $jenis = $item['jenis'] ?? '';

                            $tanggal = !empty($item['tanggal'])
                                ? substr((string) $item['tanggal'], 0, 10)
                                : '';

                            $keterangan = $item['keterangan'] ?? '';

                            $kelasJenis = $jenis === 'Prestasi'
                                ? 'tugas-status-belum'
                                : 'tugas-status-lewat';
                            ?>

                            <tr
                                data-kelas="<?= esc($namaKelas) ?>"
                                data-jenis="<?= esc($jenis) ?>"
                                data-tanggal="<?= esc($tanggal) ?>"
                                data-cari="<?= esc(strtolower($nis . ' ' . $namaSiswa . ' ' . $namaGuru)) ?>"
                            >
                                <td><?= $no++ ?></td>
                                <td><?= esc($nis) ?></td>
                                <td><?= esc($namaSiswa) ?></td>
                                <td><?= esc($namaKelas ?: '-') ?></td>
                                <td><?= esc($namaGuru) ?></td>

                                <td>
                                    <span class="tugas-status <?= esc($kelasJenis) ?>">
                                        <?= esc($jenis) ?>
                                    </span>
                                </td>

                                <td><?= esc($tanggal ?: '-') ?></td>

                                <td>
                                    <?= esc(strlen($keterangan) > 60
                                        ? substr($keterangan, 0, 60) . '...'
                                        : $keterangan) ?>
                                </td>

                                <td>
                                    <div class="user-action-buttons">

                                        <a
                                            href="<?= site_url('admin/perilaku/edit/' . $id) ?>"
                                            class="edit-user-button"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                            Edit
                                        </a>

                                        <form
                                            action="<?= site_url('admin/perilaku/hapus/' . $id) ?>"
                                            method="post"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data perilaku ini?')"
                                        >
                                            <?= csrf_field() ?>

                                            <button type="submit" class="delete-user-button">
                                                <i class="bi bi-trash"></i>
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="empty-user">
                                Belum ada data perilaku.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <tr id="tidakAdaHasilPerilaku" style="display:none;">
                        <td colspan="9" class="empty-user">
                            Data perilaku tidak ditemukan.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </section>
</main>

<script>
// =====================================
// HAMBURGER MENU
// =====================================

const hamburgerButton = document.getElementById('hamburgerButton');
const adminMenu = document.getElementById('adminMenu');

hamburgerButton.addEventListener('click', function () {
    const menuTerbuka = adminMenu.classList.toggle('show');

    hamburgerButton.setAttribute('aria-expanded', menuTerbuka);

    hamburgerButton.querySelector('i').className = menuTerbuka
        ? 'bi bi-x-lg'
        : 'bi bi-list';
});

document.addEventListener('click', function (event) {
    if (
        !adminMenu.contains(event.target) &&
        !hamburgerButton.contains(event.target)
    ) {
        adminMenu.classList.remove('show');
        hamburgerButton.setAttribute('aria-expanded', 'false');
        hamburgerButton.querySelector('i').className = 'bi bi-list';
    }
});

// =====================================
// FILTER DATA PERILAKU
// =====================================

const filterKelas = document.getElementById('filterKelas');
const filterJenis = document.getElementById('filterJenis');
const filterTanggal = document.getElementById('filterTanggal');
const searchPerilaku = document.getElementById('searchPerilaku');

const barisPerilaku = Array.from(
    document.querySelectorAll('.absensi-table tbody tr[data-kelas]')
);

const tidakAdaHasil = document.getElementById('tidakAdaHasilPerilaku');

function filterDataPerilaku() {
    const kelas = filterKelas.value.toLowerCase();
    const jenis = filterJenis.value.toLowerCase();
    const tanggal = filterTanggal.value;
    const pencarian = searchPerilaku.value.toLowerCase().trim();

    let jumlahTampil = 0;

    barisPerilaku.forEach(baris => {
        const cocokKelas =
            !kelas || baris.dataset.kelas.toLowerCase() === kelas;

        const cocokJenis =
            !jenis || baris.dataset.jenis.toLowerCase() === jenis;

        const cocokTanggal =
            !tanggal || baris.dataset.tanggal === tanggal;

        const cocokPencarian =
            !pencarian || baris.dataset.cari.includes(pencarian);

        const tampil =
            cocokKelas && cocokJenis && cocokTanggal && cocokPencarian;

        baris.style.display = tampil ? '' : 'none';

        if (tampil) {
            jumlahTampil++;
        }
    });

    tidakAdaHasil.style.display =
        jumlahTampil === 0 && barisPerilaku.length > 0 ? '' : 'none';
}

[filterKelas, filterJenis, filterTanggal].forEach(elemen => {
    elemen.addEventListener('change', filterDataPerilaku);
});

searchPerilaku.addEventListener('input', filterDataPerilaku);
</script>

</body>
</html>