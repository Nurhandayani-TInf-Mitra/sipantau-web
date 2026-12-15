<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .filter-siswa {
            display: grid;
            grid-template-columns: minmax(200px, 0.7fr) minmax(250px, 1.3fr);
            gap: 14px;
            margin: 20px 0;
        }

        .filter-siswa label {
            display: block;
            margin-bottom: 7px;
            color: #555;
            font-size: 13px;
            font-weight: 600;
        }

        .filter-siswa input,
        .filter-siswa select {
            width: 100%;
            box-sizing: border-box;
            padding: 11px 12px;
            border: 1px solid #e2c9df;
            border-radius: 8px;
            background: #fff;
            color: #444;
            font-size: 14px;
        }

        .filter-siswa input:focus,
        .filter-siswa select:focus {
            outline: none;
            border-color: #bd83b2;
            box-shadow: 0 0 0 3px rgba(189, 131, 178, 0.12);
        }

        .user-action-buttons {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
        }

        .user-action-buttons a,
        .user-action-buttons button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 8px 11px;
            border: none;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: 0.2s ease;
        }

        .detail-user-button {
            background: #d9f5df;
            color: #287a3d;
        }

        .detail-user-button:hover {
            background: #bce9c6;
            color: #1d6330;
        }

        .edit-user-button {
            background: #fff0c2;
            color: #8a6500;
        }

        .edit-user-button:hover {
            background: #ffe49a;
            color: #6f5100;
        }

        .delete-user-button {
            background: #ffe1e1;
            color: #b42318;
        }

        .delete-user-button:hover {
            background: #ffcaca;
            color: #8f1c14;
        }

        .search-result {
            margin: 12px 0 0;
            color: #777;
            font-size: 13px;
        }

        .empty-row {
            padding: 20px;
            text-align: center;
            color: #777;
        }

        @media (max-width: 650px) {
            .filter-siswa {
                grid-template-columns: 1fr;
            }
        }

        /* Heading halaman di luar card */
.admin-siswa-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 20px;
}

.admin-siswa-heading h2 {
    display: flex;
    align-items: center;
    gap: 9px;
    margin: 0 0 6px;
    color: #333;
    font-size: 22px;
}

.admin-siswa-heading h2 i {
    color: #a16c9b;
}

.admin-siswa-heading p {
    margin: 0;
    color: #777;
    font-size: 14px;
}

/* Card jumlah siswa */
.jumlah-siswa-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 17px 20px;
    margin-bottom: 20px;
    background: #fff9fe;
    border: 1px solid #efd9ec;
    border-radius: 12px;
}

.jumlah-siswa-icon {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #f7e8f5;
    color: #a16c9b;
    font-size: 22px;
}

.jumlah-siswa-info strong {
    display: block;
    color: #333;
    font-size: 22px;
    line-height: 1.3;
}

.jumlah-siswa-info span {
    color: #777;
    font-size: 13px;
}

/* Responsif */
@media (max-width: 650px) {
    .admin-siswa-heading {
        align-items: flex-start;
    }

    .admin-siswa-heading h2 {
        font-size: 18px;
    }

    .admin-siswa-heading .add-user-button {
        white-space: nowrap;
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

    <button type="button" class="hamburger-button"
            id="hamburgerButton"
            aria-label="Buka menu navigasi"
            aria-expanded="false">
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

        <a href="<?= site_url('admin/siswa') ?>" class="active">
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

    <!-- Heading halaman di luar card -->
    <div class="admin-siswa-heading">
        <div>
            <h2>
                <i class="bi bi-mortarboard-fill"></i>
                Pengelolaan Data Siswa
            </h2>
            <p>Kelola data siswa yang terdaftar di sekolah.</p>
        </div>

        <a href="<?= site_url('admin/siswa/tambah') ?>"
           class="add-user-button">
            <i class="bi bi-plus-circle"></i>
            Tambah Siswa
        </a>
    </div>

    <!-- Card pengelolaan siswa -->
    <section class="user-management-section">

        <!-- Card jumlah siswa -->
        <div class="jumlah-siswa-card">
            <div class="jumlah-siswa-icon">
                <i class="bi bi-people"></i>
            </div>

            <div class="jumlah-siswa-info">
                <strong id="jumlahSiswa">
                    <?= is_array($daftarSiswa) ? count($daftarSiswa) : 0 ?>
                </strong>
                <span id="keteranganJumlahSiswa">
                    Total siswa yang terdaftar di sekolah
                </span>
            </div>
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

        <div class="filter-siswa">
            <div>
                <label for="filterKelas">
                    <i class="bi bi-building"></i> Filter Kelas
                </label>

                <select id="filterKelas">
                    <option value="">Semua Kelas</option>

                    <?php if (!empty($daftarKelas)): ?>
                        <?php foreach ($daftarKelas as $key => $kelas): ?>
                            <?php
                                if (is_array($kelas)) {
                                    $namaKelas = $kelas['namaKelas'] ?? '';
                                } else {
                                    $namaKelas = (string) $kelas;
                                }
                            ?>

                            <?php if ($namaKelas !== ''): ?>
                                <option value="<?= esc($namaKelas) ?>">
                                    <?= esc($namaKelas) ?>
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div>
                <label for="searchSiswa">
                    <i class="bi bi-search"></i> Cari NIS atau Nama Siswa
                </label>

                <input
                    type="text"
                    id="searchSiswa"
                    placeholder="Masukkan NIS atau nama siswa..."
                    autocomplete="off">
            </div>
        </div>

        <div class="user-table-wrapper">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIS</th>
                        <th>NISN</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Orang Tua</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabelSiswa">
                    <?php if (!empty($daftarSiswa)): ?>
                        <?php $no = 1; ?>

                        <?php foreach ($daftarSiswa as $siswa): ?>
                            <?php
                                $nis = (string) ($siswa['nis'] ?? '');
                                $namaKelas = $siswa['kelas']['namaKelas'] ?? '-';
                            ?>

                            <tr
                                data-kelas="<?= esc(mb_strtolower($namaKelas)) ?>"
                                data-carian="<?= esc(mb_strtolower(
                                    ($siswa['nis'] ?? '') . ' ' .
                                    ($siswa['namaSiswa'] ?? '')
                                )) ?>">

                                <td><?= $no++ ?></td>
                                <td><?= esc($siswa['nis'] ?? '-') ?></td>
                                <td><?= esc($siswa['nisn'] ?? '-') ?></td>
                                <td><?= esc($siswa['namaSiswa'] ?? '-') ?></td>
                                <td><?= esc($namaKelas) ?></td>
                                <td><?= esc($siswa['orangTua']['namaOrtu'] ?? '-') ?></td>

                                <td>
                                    <div class="user-action-buttons">

                                        <a
                                            href="<?= site_url('admin/siswa/detail/' . rawurlencode($nis)) ?>"
                                            class="detail-user-button">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>

                                        <a
                                            href="<?= site_url('admin/siswa/edit/' . rawurlencode($nis)) ?>"
                                            class="edit-user-button">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <form
                                            action="<?= site_url('admin/siswa/hapus/' . rawurlencode($nis)) ?>"
                                            method="post"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?');">

                                            <?= csrf_field() ?>

                                            <button type="submit" class="delete-user-button">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="empty-row">
                                Belum ada data siswa.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p id="hasilPencarian" class="search-result"></p>

    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const hamburgerButton = document.getElementById('hamburgerButton');
    const adminMenu = document.getElementById('adminMenu');

    if (hamburgerButton && adminMenu) {
        hamburgerButton.addEventListener('click', function (event) {
            event.stopPropagation();

            const terbuka = adminMenu.classList.toggle('show');

            hamburgerButton.setAttribute('aria-expanded', String(terbuka));
            hamburgerButton.querySelector('i').className =
                terbuka ? 'bi bi-x-lg' : 'bi bi-list';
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
    }

    const filterKelas = document.getElementById('filterKelas');
    const searchSiswa = document.getElementById('searchSiswa');
    const tabelSiswa = document.getElementById('tabelSiswa');
    const hasilPencarian = document.getElementById('hasilPencarian');
    const jumlahSiswa = document.getElementById('jumlahSiswa');
    const keteranganJumlahSiswa = document.getElementById('keteranganJumlahSiswa');

    function terapkanFilter() {
    const kelasDipilih = filterKelas.value.toLowerCase();
    const keyword = searchSiswa.value.trim().toLowerCase();
    const baris = tabelSiswa.querySelectorAll('tr[data-kelas]');

    let jumlahSesuaiKelas = 0;
    let jumlahTampil = 0;

    baris.forEach(function (tr) {
        const kelas = tr.dataset.kelas || '';
        const teks = tr.dataset.carian || '';

        const cocokKelas =
            kelasDipilih === '' || kelas === kelasDipilih;

        const cocokKata =
            keyword === '' || teks.includes(keyword);

        // Hitung jumlah siswa berdasarkan filter kelas saja
        if (cocokKelas) {
            jumlahSesuaiKelas++;
        }

        // Tampilkan tabel berdasarkan kelas dan pencarian
        const tampil = cocokKelas && cocokKata;

        tr.style.display = tampil ? '' : 'none';

        if (tampil) {
            jumlahTampil++;
        }
    });

    // Perbarui card jumlah siswa
    jumlahSiswa.textContent = jumlahSesuaiKelas;

    if (kelasDipilih === '') {
        keteranganJumlahSiswa.textContent =
            'Total siswa yang terdaftar di sekolah';
    } else {
        keteranganJumlahSiswa.textContent =
            'Total siswa yang terdaftar di kelas ' +
            filterKelas.options[filterKelas.selectedIndex].text;
    }

    // Perbarui keterangan hasil pencarian
    if (baris.length === 0) {
        hasilPencarian.textContent = '';
    } else {
        hasilPencarian.textContent =
            jumlahTampil + ' dari ' + baris.length +
            ' data siswa ditampilkan.';
    }
}

    filterKelas.addEventListener('change', terapkanFilter);
    searchSiswa.addEventListener('input', terapkanFilter);

    terapkanFilter();
});
</script>

</body>
</html>
