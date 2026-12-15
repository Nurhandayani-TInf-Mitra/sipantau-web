<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .kelas-container {
            width: 90%;
            max-width: 1100px;
            margin: 30px auto;
        }

        .kelas-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
        }

        .kelas-heading h2 {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0 0 7px;
            color: #333;
        }

        .kelas-heading h2 i {
            color: #a45b96;
        }

        .kelas-heading p {
            margin: 0;
            color: #777;
        }

        .kelas-summary {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #fff7fd;
            border: 1px solid #f3d9ed;
            border-radius: 10px;
            padding: 17px;
            margin-bottom: 22px;
        }

        .kelas-summary-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8e8f5;
            color: #a45b96;
            border-radius: 10px;
            font-size: 22px;
            flex-shrink: 0;
        }

        .kelas-summary-info strong {
            display: block;
            font-size: 21px;
            color: #444;
        }

        .kelas-summary-info span {
            color: #777;
            font-size: 13px;
        }

        .kelas-card {
            background: #fff5fc;
            padding: 22px;
            border: 1px solid #efc1e8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(180, 100, 160, 0.06);
        }

        .kelas-card h3 {
            margin: 0 0 18px;
            color: #444;
            font-size: 17px;
        }

        .kelas-search {
            margin-bottom: 16px;
        }

        .kelas-search input {
            width: 100%;
            box-sizing: border-box;
            padding: 11px 12px;
            border: 1px solid #e2c9df;
            border-radius: 8px;
            background: #fff;
            color: #444;
            font-size: 14px;
        }

        .kelas-search input:focus {
            outline: none;
            border-color: #bd83b2;
            box-shadow: 0 0 0 3px rgba(189, 131, 178, 0.12);
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            background: #fff;
            border: 1px solid #eaddea;
            border-radius: 10px;
        }

        .kelas-table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
            background: #fff;
        }

        .kelas-table th,
        .kelas-table td {
            padding: 13px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        .kelas-table th {
            background: #f8e8f5;
            color: #444;
            font-weight: 600;
        }

        .kelas-table tbody tr:hover {
            background: #fff9fd;
        }

        .kelas-table tbody tr:last-child td {
            border-bottom: none;
        }

        .nama-kelas {
            color: #704568;
            font-weight: 600;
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
            padding: 7px 11px;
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

        .empty-message,
        .error-message {
            padding: 18px;
            border-radius: 8px;
            text-align: center;
        }

        .empty-message {
            background: #f8f8f8;
            color: #777;
        }

        .error-message {
            background: #fff0f0;
            color: #b42318;
            margin-bottom: 20px;
        }

        @media (max-width: 700px) {
            .kelas-container {
                width: 94%;
                margin: 22px auto;
            }

            .kelas-card {
                padding: 16px;
            }

            .kelas-heading {
                align-items: flex-start;
            }

            .kelas-heading h2 {
                font-size: 18px;
            }

            .kelas-heading .add-user-button {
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

    <button type="button"
            class="hamburger-button"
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

        <a href="<?= site_url('admin/kelas') ?>" class="active">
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

<main class="kelas-container">

    <div class="kelas-heading">
        <div>
            <h2>
                <i class="bi bi-building"></i>
                Pengelolaan Kelas
            </h2>
            <p>Kelola data kelas yang terdaftar di sekolah.</p>
        </div>

        <a href="<?= site_url('admin/kelas/tambah') ?>" class="add-user-button">
            <i class="bi bi-plus-circle"></i> Tambah Kelas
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

    <?php if (!empty($apiError)): ?>
        <div class="error-message">
            <i class="bi bi-exclamation-circle"></i>
            <?= esc($apiError) ?>
        </div>
    <?php else: ?>

        <div class="kelas-summary">
            <div class="kelas-summary-icon">
                <i class="bi bi-building"></i>
            </div>

            <div class="kelas-summary-info">
                <strong><?= count($daftarKelas) ?></strong>
                <span>Total kelas yang terdaftar di sekolah</span>
            </div>
        </div>

        <section class="kelas-card">

            <h3>
                <i class="bi bi-list-ul"></i>
                Daftar Kelas
            </h3>

            <div class="kelas-search">
                <input
                    type="text"
                    id="searchKelas"
                    placeholder="Cari ID kelas atau nama kelas..."
                    autocomplete="off">
            </div>

            <?php if (empty($daftarKelas)): ?>

                <div class="empty-message">
                    <i class="bi bi-building-x"></i>
                    <p>Belum ada data kelas.</p>
                </div>

            <?php else: ?>

                <div class="table-wrapper">
                    <table class="kelas-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>ID Kelas</th>
                                <th>Nama Kelas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="tabelKelas">
                            <?php $no = 1; ?>

                            <?php foreach ($daftarKelas as $kelas): ?>
                                <?php $idKelas = $kelas['idKelas'] ?? ''; ?>

                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($idKelas) ?></td>
                                    <td>
                                        <span class="nama-kelas">
                                            <?= esc($kelas['namaKelas'] ?? '-') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="user-action-buttons">

                                            <a
                                                href="<?= site_url('admin/kelas/detail/' . rawurlencode((string) $idKelas)) ?>"
                                                class="detail-user-button">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>

                                            <a
                                                href="<?= site_url('admin/kelas/edit/' . rawurlencode((string) $idKelas)) ?>"
                                                class="edit-user-button">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>

                                            <form
                                                action="<?= site_url('admin/kelas/hapus/' . rawurlencode((string) $idKelas)) ?>"
                                                method="post"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?');">

                                                <?= csrf_field() ?>

                                                <button type="submit" class="delete-user-button">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <p id="hasilPencarian" class="search-result"></p>

            <?php endif; ?>

        </section>

    <?php endif; ?>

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
