<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .admin-page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        .admin-page-heading h2 {
            margin: 0 0 6px;
            color: #29232b;
            font-size: 22px;
        }

        .admin-page-heading h2 i {
            color: #9b6b98;
            margin-right: 5px;
        }

        .admin-page-heading p {
            margin: 0;
            color: #777;
            font-size: 14px;
        }

        .guru-content-card {
            background: #fffaff;
            border: 1px solid #edc9e9;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(120, 70, 115, 0.07);
        }

        .guru-total-card {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #fff;
            border: 1px solid #eed9ec;
            border-radius: 12px;
            padding: 15px 18px;
            margin-bottom: 22px;
        }

        .guru-total-icon {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #f7e8f5;
            color: #986b94;
            border-radius: 10px;
            font-size: 22px;
        }

        .guru-total-number {
            font-size: 25px;
            font-weight: 700;
            color: #302832;
            line-height: 1.2;
        }

        .guru-total-label {
            color: #777;
            font-size: 13px;
            margin-top: 4px;
        }

        .guru-content-card .user-filter {
            margin-bottom: 18px;
        }

        .guru-content-card .user-table-wrapper {
            background: #fff;
            border: 1px solid #eadfea;
            border-radius: 12px;
            overflow-x: auto;
        }

        .guru-content-card .user-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }

        .guru-content-card .user-table thead {
            background: #f0cde9;
        }

        .guru-content-card .user-table th {
            padding: 13px 12px;
            color: #382b38;
            font-weight: 700;
            white-space: nowrap;
        }

        .guru-content-card .user-table td {
            padding: 13px 12px;
            border-bottom: 1px solid #eee8ee;
            vertical-align: middle;
        }

        .guru-content-card .user-table tbody tr:last-child td {
            border-bottom: none;
        }

        .guru-content-card .user-table tbody tr:hover {
            background: #fff8fd;
        }

        .guru-content-card .search-result {
            margin: 14px 0 0;
        }

        @media (max-width: 600px) {
            .admin-page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .guru-content-card {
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

    <button
        type="button"
        class="hamburger-button"
        id="hamburgerButton"
        aria-label="Buka menu navigasi"
        aria-expanded="false"
        aria-controls="adminMenu"
    >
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

        <a href="<?= site_url('admin/guru') ?>" class="active">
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

    <!-- JUDUL DAN TOMBOL DI LUAR CARD -->
    <div class="admin-page-heading">
        <div>
            <h2>
                <i class="bi bi-person-workspace"></i>
                Pengelolaan Data Guru
            </h2>
            <p>Kelola data guru yang terdaftar di sekolah.</p>
        </div>

        <a href="<?= base_url('admin/guru/tambah') ?>" class="add-user-button">
            <i class="bi bi-plus-circle"></i>
            Tambah Guru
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

    <!-- CARD DATA GURU -->
    <section class="guru-content-card">

        <div class="guru-total-card">
            <div class="guru-total-icon">
                <i class="bi bi-person-workspace"></i>
            </div>

            <div>
                <div class="guru-total-number">
                    <?= count($daftarGuru ?? []) ?>
                </div>
                <div class="guru-total-label">
                    Total guru yang terdaftar di sekolah
                </div>
            </div>
        </div>

        <div class="user-filter">
            <input
                type="text"
                id="searchGuru"
                placeholder="Cari ID Guru, NIP, nama guru, username, alamat, atau nomor HP..."
                autocomplete="off"
            >
        </div>

        <div class="user-table-wrapper">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Guru</th>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Username</th>
                        <th>Alamat</th>
                        <th>No. HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabelGuru">
                    <?php if (!empty($daftarGuru)): ?>
                        <?php foreach ($daftarGuru as $index => $guru): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= esc($guru['idGuru'] ?? '-') ?></td>
                                <td><?= esc($guru['nip'] ?? '-') ?></td>
                                <td><?= esc($guru['namaGuru'] ?? '-') ?></td>
                                <td><?= esc($guru['user']['username'] ?? '-') ?></td>
                                <td><?= esc($guru['alamat'] ?? '-') ?></td>
                                <td><?= esc($guru['noHp'] ?? '-') ?></td>
                                <td>
                                    <div class="user-action-buttons">
                                        <a
                                            href="<?= base_url('admin/guru/detail/' . ($guru['idGuru'] ?? '')) ?>"
                                            class="detail-user-button"
                                        >
                                            <i class="bi bi-eye"></i> Detail
                                        </a>

                                        <a
                                            href="<?= base_url('admin/guru/edit/' . ($guru['idGuru'] ?? '')) ?>"
                                            class="edit-user-button"
                                        >
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <form
                                            action="<?= base_url('admin/guru/hapus/' . ($guru['idGuru'] ?? '')) ?>"
                                            method="post"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data guru ini?');"
                                        >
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
                            <td colspan="8" style="text-align:center;">
                                Belum ada data guru.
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
// =====================================
// HAMBURGER MENU
// =====================================

const hamburgerButton = document.getElementById('hamburgerButton');
const adminMenu = document.getElementById('adminMenu');

hamburgerButton.addEventListener('click', function () {
    const menuTerbuka = adminMenu.classList.toggle('show');

    hamburgerButton.setAttribute('aria-expanded', menuTerbuka);
    hamburgerButton.setAttribute(
        'aria-label',
        menuTerbuka ? 'Tutup menu navigasi' : 'Buka menu navigasi'
    );

    const icon = hamburgerButton.querySelector('i');

    icon.className = menuTerbuka
        ? 'bi bi-x-lg'
        : 'bi bi-list';
});

// Tutup menu ketika pengguna mengeklik area di luar menu
document.addEventListener('click', function (event) {
    if (
        !adminMenu.contains(event.target) &&
        !hamburgerButton.contains(event.target)
    ) {
        adminMenu.classList.remove('show');
        hamburgerButton.setAttribute('aria-expanded', 'false');
        hamburgerButton.setAttribute('aria-label', 'Buka menu navigasi');

        hamburgerButton.querySelector('i').className = 'bi bi-list';
    }
});

// =====================================
// PENCARIAN GURU
// =====================================

const searchInput = document.getElementById('searchGuru');
const tabelGuru = document.getElementById('tabelGuru');
const hasilPencarian = document.getElementById('hasilPencarian');

searchInput.addEventListener('input', function () {
    const keyword = this.value.toLowerCase();
    const baris = tabelGuru.querySelectorAll('tr');
    let jumlahTampil = 0;

    baris.forEach(function (tr) {
        const teks = tr.textContent.toLowerCase();
        const cocok = teks.includes(keyword);

        tr.style.display = cocok ? '' : 'none';

        if (cocok && tr.querySelector('td')) {
            jumlahTampil++;
        }
    });

    if (keyword !== '') {
        hasilPencarian.textContent =
            jumlahTampil + ' data guru ditemukan.';
    } else {
        hasilPencarian.textContent = '';
    }
});
</script>

</body>
</html>
