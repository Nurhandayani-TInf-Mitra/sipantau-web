<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .detail-container {
            width: 90%;
            max-width: 1100px;
            margin: 30px auto;
        }

        .detail-heading {
            margin-bottom: 22px;
        }

        .detail-heading h2 {
            margin: 0 0 7px;
            color: #333;
        }

        .detail-heading p {
            margin: 0;
            color: #777;
        }

        .detail-summary {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 17px;
            margin-bottom: 22px;
            background: #fff7fd;
            border: 1px solid #f3d9ed;
            border-radius: 10px;
        }

        .detail-summary-icon {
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

        .detail-summary-info strong {
            display: block;
            color: #444;
            font-size: 21px;
        }

        .detail-summary-info span {
            color: #777;
            font-size: 13px;
        }

        .detail-card {
            padding: 22px;
            background: #fff5fc;
            border: 1px solid #efc1e8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(180, 100, 160, 0.06);
        }

        .detail-card h3 {
            margin: 0 0 18px;
            color: #444;
            font-size: 17px;
        }

        .detail-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .detail-search {
            flex: 1;
        }

        .detail-search input {
            width: 100%;
            box-sizing: border-box;
            padding: 11px 12px;
            border: 1px solid #e2c9df;
            border-radius: 8px;
            background: #fff;
            font-size: 14px;
        }

        .detail-search input:focus {
            outline: none;
            border-color: #bd83b2;
            box-shadow: 0 0 0 3px rgba(189, 131, 178, 0.12);
        }

        .btn-kembali {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 13px;
            border-radius: 8px;
            background: #f3e6f1;
            color: #704568;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-kembali:hover {
            background: #ead4e6;
            color: #59334f;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            background: #fff;
            border: 1px solid #eaddea;
            border-radius: 10px;
        }

        .siswa-table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
            background: #fff;
        }

        .siswa-table th,
        .siswa-table td {
            padding: 13px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .siswa-table th {
            background: #f8e8f5;
            color: #444;
        }

        .siswa-table tbody tr:hover {
            background: #fff9fd;
        }

        .siswa-table tbody tr:last-child td {
            border-bottom: none;
        }

        .nama-siswa {
            color: #704568;
            font-weight: 600;
        }

        .empty-message {
            padding: 20px;
            border-radius: 8px;
            background: #f8f8f8;
            color: #777;
            text-align: center;
        }

        .search-result {
            margin: 12px 0 0;
            color: #777;
            font-size: 13px;
        }

        @media (max-width: 650px) {
            .detail-container {
                width: 94%;
                margin: 22px auto;
            }

            .detail-card {
                padding: 16px;
            }

            .detail-actions {
                align-items: stretch;
                flex-direction: column;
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

<main class="detail-container">

    <div class="detail-heading">
        <h2>
            <i class="bi bi-building"></i>
            Detail Kelas <?= esc($kelas['namaKelas'] ?? '-') ?>
        </h2>
        <p>Daftar siswa yang terdaftar pada kelas ini.</p>
    </div>

    <div class="detail-summary">
        <div class="detail-summary-icon">
            <i class="bi bi-people"></i>
        </div>

        <div class="detail-summary-info">
            <strong><?= count($daftarSiswa) ?></strong>
            <span>Total siswa di kelas <?= esc($kelas['namaKelas'] ?? '-') ?></span>
        </div>
    </div>

    <section class="detail-card">

        <h3>
            <i class="bi bi-list-ul"></i>
            Daftar Siswa
        </h3>

        <div class="detail-actions">
            <div class="detail-search">
                <input
                    type="text"
                    id="searchSiswa"
                    placeholder="Cari NIS atau nama siswa..."
                    autocomplete="off">
            </div>

            <a href="<?= site_url('admin/kelas') ?>" class="btn-kembali">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
        </div>

        <?php if (empty($daftarSiswa)): ?>

            <div class="empty-message">
                <i class="bi bi-people"></i>
                <p>Belum ada siswa yang terdaftar di kelas ini.</p>
            </div>

        <?php else: ?>

            <div class="table-wrapper">
                <table class="siswa-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>NIS</th>
                            <th>NISN</th>
                            <th>Nama Siswa</th>
                            <th>Orang Tua</th>
                        </tr>
                    </thead>

                    <tbody id="tabelSiswa">
                        <?php $no = 1; ?>

                        <?php foreach ($daftarSiswa as $siswa): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($siswa['nis'] ?? '-') ?></td>
                                <td><?= esc($siswa['nisn'] ?? '-') ?></td>
                                <td>
                                    <span class="nama-siswa">
                                        <?= esc($siswa['namaSiswa'] ?? '-') ?>
                                    </span>
                                </td>
                                <td>
                                    <?= esc($siswa['orangTua']['namaOrtu'] ?? '-') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <p id="hasilPencarian" class="search-result"></p>

        <?php endif; ?>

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

    const searchSiswa = document.getElementById('searchSiswa');
    const tabelSiswa = document.getElementById('tabelSiswa');
    const hasilPencarian = document.getElementById('hasilPencarian');

    if (searchSiswa && tabelSiswa && hasilPencarian) {
        searchSiswa.addEventListener('input', function () {
            const keyword = this.value.trim().toLowerCase();
            const baris = tabelSiswa.querySelectorAll('tr');
            let jumlahTampil = 0;

            baris.forEach(function (tr) {
                const cocok = tr.textContent.toLowerCase().includes(keyword);

                tr.style.display = cocok ? '' : 'none';

                if (cocok) {
                    jumlahTampil++;
                }
            });

            hasilPencarian.textContent = keyword !== ''
                ? jumlahTampil + ' dari ' + baris.length + ' siswa ditemukan.'
                : '';
        });
    }

});
</script>

</body>
</html>
