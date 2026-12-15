<?php
$daftarJadwal = $daftarJadwal ?? [];

$daftarKelas = [];
$daftarHari = [];
$daftarGuru = [];
$daftarMapel = [];

foreach ($daftarJadwal as $jadwal) {
    $kelas = $jadwal['kelas']['namaKelas'] ?? '';
    $hari = $jadwal['hari'] ?? '';
    $guru = $jadwal['guru']['namaGuru'] ?? '';
    $mapel = $jadwal['mapel']['namaMapel'] ?? '';

    if ($kelas !== '') $daftarKelas[] = $kelas;
    if ($hari !== '') $daftarHari[] = $hari;
    if ($guru !== '') $daftarGuru[] = $guru;
    if ($mapel !== '') $daftarMapel[] = $mapel;
}

$daftarKelas = array_unique($daftarKelas);
$daftarHari = array_unique($daftarHari);
$daftarGuru = array_unique($daftarGuru);
$daftarMapel = array_unique($daftarMapel);

natcasesort($daftarKelas);
natcasesort($daftarHari);
natcasesort($daftarGuru);
natcasesort($daftarMapel);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .jadwal-page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 22px;
            padding: 0 4px;
        }

        .jadwal-page-heading .heading-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .jadwal-page-heading .heading-title > i {
            font-size: 30px;
            color: #9b59a5;
        }

        .jadwal-page-heading h2 {
            margin: 0 0 5px;
        }

        .jadwal-page-heading p {
            margin: 0;
            color: #777;
        }

        /* FILTER JADWAL */
        .jadwal-filter-card {
            background: #fff;
            border: 1px solid #ead9e8;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 18px;
        }

        .jadwal-filter-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            font-weight: 600;
            color: #444;
            margin: 0 0 16px;
        }

        .jadwal-filter-title i {
            color: #9b59a5;
        }

        .jadwal-search {
            margin-bottom: 18px;
        }

        .jadwal-search label,
        .jadwal-filter-item label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            color: #555;
        }

        .jadwal-search input,
        .jadwal-filter-item select {
            width: 100%;
            height: 42px;
            padding: 9px 12px;
            border: 1px solid #ded2dd;
            border-radius: 7px;
            background-color: #fff;
            color: #444;
            font-size: 13px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .jadwal-search input::placeholder {
            color: #999;
        }

        .jadwal-search input:focus,
        .jadwal-filter-item select:focus {
            border-color: #b77ab2;
            box-shadow: 0 0 0 3px rgba(183, 122, 178, .13);
        }

        .jadwal-filter-container {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .jadwal-filter-item {
            min-width: 0;
        }

        .jadwal-table-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 16px;
            font-size: 15px;
            font-weight: 600;
            color: #444;
        }

        .jadwal-table-title i {
            color: #9b59a5;
        }

        .jadwal-empty-row {
            text-align: center;
        }

        .jadwal-result {
            margin: 14px 0 0;
            color: #777;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .jadwal-filter-container {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .jadwal-page-heading {
                align-items: flex-start;
            }
        }

        @media (max-width: 480px) {
            .jadwal-filter-container {
                grid-template-columns: 1fr;
            }

            .jadwal-page-heading {
                flex-direction: column;
                align-items: stretch;
            }

            .jadwal-page-heading .add-user-button {
                width: 100%;
                text-align: center;
            }

            .jadwal-filter-card {
                padding: 14px;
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
            <i class="bi bi-house"></i> Dashboard
        </a>
        <a href="<?= site_url('admin/pengguna') ?>">
            <i class="bi bi-people"></i> Pengguna
        </a>
        <a href="<?= site_url('admin/siswa') ?>">
            <i class="bi bi-mortarboard"></i> Siswa
        </a>
        <a href="<?= site_url('admin/orang-tua') ?>">
            <i class="bi bi-person-hearts"></i> Orang Tua
        </a>
        <a href="<?= site_url('admin/guru') ?>">
            <i class="bi bi-person-workspace"></i> Guru
        </a>
        <a href="<?= site_url('admin/kelas') ?>">
            <i class="bi bi-building"></i> Kelas
        </a>
        <a href="<?= site_url('admin/mata-pelajaran') ?>">
            <i class="bi bi-book"></i> Mata Pelajaran
        </a>
        <a href="<?= site_url('admin/jadwal') ?>" class="active">
            <i class="bi bi-calendar-week"></i> Jadwal Mengajar
        </a>
        <a href="<?= site_url('admin/tugas') ?>">
            <i class="bi bi-journal-text"></i> Tugas
        </a>
        <a href="<?= site_url('admin/nilai') ?>">
            <i class="bi bi-bar-chart"></i> Nilai
        </a>
        <a href="<?= site_url('admin/absensi') ?>">
            <i class="bi bi-calendar-check"></i> Absensi
        </a>
        <a href="<?= site_url('admin/perilaku') ?>">
            <i class="bi bi-clipboard2-check"></i> Perilaku
        </a>
        <a href="<?= site_url('admin/profil') ?>">
            <i class="bi bi-person-circle"></i> Profil
        </a>
        <a href="<?= site_url('logout') ?>"
           onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
</header>

<main class="dashboard-container">

    <div class="jadwal-page-heading">
        <div class="heading-title">
            <i class="bi bi-calendar-week"></i>
            <div>
                <h2>Pengelolaan Jadwal Mengajar</h2>
                <p>Kelola jadwal mata pelajaran, guru, kelas, hari, dan jam mengajar.</p>
            </div>
        </div>

        <a href="<?= base_url('admin/jadwal/tambah') ?>" class="add-user-button">
            <i class="bi bi-plus-circle"></i>
            Tambah Jadwal
        </a>
    </div>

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

    <section class="user-management-section">

        <div class="jadwal-filter-card">

            <h3 class="jadwal-filter-title">
                <i class="bi bi-funnel"></i>
                Filter dan Pencarian Jadwal
            </h3>

            <div class="jadwal-search">
                <label for="searchJadwal">Pencarian</label>
                <input
                    type="text"
                    id="searchJadwal"
                    placeholder="Cari mata pelajaran, guru, kelas, atau jam..."
                >
            </div>

            <div class="jadwal-filter-container">

                <div class="jadwal-filter-item">
                    <label for="filterKelas">Kelas</label>
                    <select id="filterKelas">
                        <option value="">Semua Kelas</option>
                        <?php foreach ($daftarKelas as $kelas): ?>
                            <option value="<?= esc($kelas) ?>">
                                <?= esc($kelas) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="jadwal-filter-item">
                    <label for="filterHari">Hari</label>
                    <select id="filterHari">
                        <option value="">Semua Hari</option>
                        <?php foreach ($daftarHari as $hari): ?>
                            <option value="<?= esc($hari) ?>">
                                <?= esc($hari) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="jadwal-filter-item">
                    <label for="filterGuru">Guru</label>
                    <select id="filterGuru">
                        <option value="">Semua Guru</option>
                        <?php foreach ($daftarGuru as $guru): ?>
                            <option value="<?= esc($guru) ?>">
                                <?= esc($guru) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="jadwal-filter-item">
                    <label for="filterMapel">Mata Pelajaran</label>
                    <select id="filterMapel">
                        <option value="">Semua Mata Pelajaran</option>
                        <?php foreach ($daftarMapel as $mapel): ?>
                            <option value="<?= esc($mapel) ?>">
                                <?= esc($mapel) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>
        </div>

        <h3 class="jadwal-table-title">
            <i class="bi bi-list-ul"></i>
            Daftar Jadwal Mengajar
        </h3>

        <div class="user-table-wrapper">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Mata Pelajaran</th>
                        <th>NIP Guru</th>
                        <th>Nama Guru</th>
                        <th>Kelas</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabelJadwal">
                    <?php if (!empty($daftarJadwal)): ?>

                        <?php foreach ($daftarJadwal as $index => $jadwal): ?>
                            <?php
                            $namaMapel = $jadwal['mapel']['namaMapel'] ?? '-';
                            $nipGuru = $jadwal['guru']['nip'] ?? '-';
                            $namaGuru = $jadwal['guru']['namaGuru'] ?? '-';
                            $namaKelas = $jadwal['kelas']['namaKelas'] ?? '-';
                            $hari = $jadwal['hari'] ?? '-';

                            $jam = $jadwal['jam'] ?? '-';
                            $jamTampil = $jam !== '-' ? substr($jam, 0, 5) : '-';
                            ?>

                            <tr
                                data-kelas="<?= esc($namaKelas) ?>"
                                data-hari="<?= esc($hari) ?>"
                                data-guru="<?= esc($namaGuru) ?>"
                                data-mapel="<?= esc($namaMapel) ?>"
                            >
                                <td><?= $index + 1 ?></td>
                                <td><?= esc($namaMapel) ?></td>
                                <td><?= esc($nipGuru) ?></td>
                                <td><?= esc($namaGuru) ?></td>
                                <td><?= esc($namaKelas) ?></td>
                                <td><?= esc($hari) ?></td>
                                <td><?= esc($jamTampil) ?></td>
                                <td>
                                    <div class="user-action-buttons">
                                        <a
                                            href="<?= base_url('admin/jadwal/edit/' . ($jadwal['idJadwal'] ?? '')) ?>"
                                            class="edit-user-button"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                            Edit
                                        </a>

                                        <form
                                            action="<?= base_url('admin/jadwal/hapus/' . ($jadwal['idJadwal'] ?? '')) ?>"
                                            method="post"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?');"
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
                            <td colspan="8" class="jadwal-empty-row">
                                Belum ada data jadwal mengajar.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p id="hasilPencarian" class="jadwal-result"></p>

    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // MENU HAMBURGER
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

    // FILTER DAN PENCARIAN JADWAL
    const searchInput = document.getElementById('searchJadwal');
    const filterKelas = document.getElementById('filterKelas');
    const filterHari = document.getElementById('filterHari');
    const filterGuru = document.getElementById('filterGuru');
    const filterMapel = document.getElementById('filterMapel');
    const tabelJadwal = document.getElementById('tabelJadwal');
    const hasilPencarian = document.getElementById('hasilPencarian');

    if (
        searchInput &&
        filterKelas &&
        filterHari &&
        filterGuru &&
        filterMapel &&
        tabelJadwal &&
        hasilPencarian
    ) {
        const barisJadwal = Array.from(
            tabelJadwal.querySelectorAll('tr[data-kelas]')
        );

        function normalisasi(teks) {
            return String(teks || '').trim().toLowerCase();
        }

        function terapkanFilter() {
            const keyword = normalisasi(searchInput.value);
            const kelasDipilih = normalisasi(filterKelas.value);
            const hariDipilih = normalisasi(filterHari.value);
            const guruDipilih = normalisasi(filterGuru.value);
            const mapelDipilih = normalisasi(filterMapel.value);

            let jumlahTampil = 0;

            barisJadwal.forEach(function (baris) {
                const teksBaris = normalisasi(baris.textContent);

                const cocok =
                    teksBaris.includes(keyword) &&
                    (!kelasDipilih || normalisasi(baris.dataset.kelas) === kelasDipilih) &&
                    (!hariDipilih || normalisasi(baris.dataset.hari) === hariDipilih) &&
                    (!guruDipilih || normalisasi(baris.dataset.guru) === guruDipilih) &&
                    (!mapelDipilih || normalisasi(baris.dataset.mapel) === mapelDipilih);

                baris.style.display = cocok ? '' : 'none';

                if (cocok) {
                    jumlahTampil++;
                }
            });

            const adaFilter =
                keyword !== '' ||
                kelasDipilih !== '' ||
                hariDipilih !== '' ||
                guruDipilih !== '' ||
                mapelDipilih !== '';

            hasilPencarian.textContent = adaFilter
                ? jumlahTampil + ' dari ' + barisJadwal.length + ' jadwal ditampilkan.'
                : '';

            let barisKosong = tabelJadwal.querySelector('.hasil-filter-kosong');

            if (jumlahTampil === 0 && barisJadwal.length > 0) {
                if (!barisKosong) {
                    barisKosong = document.createElement('tr');
                    barisKosong.className = 'hasil-filter-kosong';

                    const sel = document.createElement('td');
                    sel.colSpan = 8;
                    sel.style.textAlign = 'center';
                    sel.textContent = 'Tidak ada jadwal yang sesuai dengan filter.';

                    barisKosong.appendChild(sel);
                    tabelJadwal.appendChild(barisKosong);
                }
            } else if (barisKosong) {
                barisKosong.remove();
            }
        }

        searchInput.addEventListener('input', terapkanFilter);
        filterKelas.addEventListener('change', terapkanFilter);
        filterHari.addEventListener('change', terapkanFilter);
        filterGuru.addEventListener('change', terapkanFilter);
        filterMapel.addEventListener('change', terapkanFilter);
    }
});
</script>

</body>
</html>
