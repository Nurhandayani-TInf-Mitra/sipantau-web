<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .detail-kelas-container {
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

        .detail-card {
            background: #fff5fc;
            padding: 22px;
            border: 1px solid #efc1e8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(180, 100, 160, 0.06);
        }

        .detail-card h3 {
            margin: 0 0 18px;
            color: #444;
            font-size: 17px;
        }

        .detail-summary {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #fff7fd;
            border: 1px solid #f3d9ed;
            border-radius: 10px;
            padding: 17px;
            margin-bottom: 22px;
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
            font-size: 21px;
            color: #444;
        }

        .detail-summary-info span {
            color: #777;
            font-size: 13px;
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
            min-width: 550px;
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
            font-weight: 600;
        }

        .siswa-table tbody tr:hover {
            background: #fff9fd;
        }

        .siswa-table tbody tr:last-child td {
            border-bottom: none;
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

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 20px;
            padding: 9px 15px;
            background: #f8e8f5;
            color: #8c4c80;
            border: 1px solid #efc1e8;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .back-button:hover {
            background: #edcce7;
            color: #713765;
        }

        @media (max-width: 700px) {
            .detail-kelas-container {
                width: 94%;
                margin: 22px auto;
            }

            .detail-card {
                padding: 16px;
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

        <a href="<?= site_url('guru/kelas') ?>" class="active">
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

<main class="detail-kelas-container">

    <a href="<?= site_url('guru/kelas') ?>" class="back-button">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Data Kelas
    </a>

    <div class="detail-heading">
        <h2>
            <i class="bi bi-people"></i>
            Detail Kelas
        </h2>

        <p>
            Daftar siswa yang terdaftar di kelas
            <?= esc($namaKelas) ?>.
        </p>
    </div>

    <?php if (!empty($apiError)): ?>

        <div class="error-message">
            <i class="bi bi-exclamation-circle"></i>
            <?= esc($apiError) ?>
        </div>

    <?php else: ?>

        <div class="detail-summary">

            <div class="detail-summary-icon">
                <i class="bi bi-people"></i>
            </div>

            <div class="detail-summary-info">
                <strong><?= count($daftarSiswa) ?></strong>
                <span>Total siswa di <?= esc($namaKelas) ?></span>
            </div>

        </div>

        <section class="detail-card">

            <h3>
                <i class="bi bi-list-ul"></i>
                Daftar Siswa - <?= esc($namaKelas) ?>
            </h3>

            <?php if (empty($daftarSiswa)): ?>

                <div class="empty-message">
                    <i class="bi bi-person-x"></i>
                    <p>Belum ada data siswa pada kelas ini.</p>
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
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($daftarSiswa as $index => $siswa): ?>

                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <?= esc($siswa['nis'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= esc($siswa['nisn'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= esc($siswa['namaSiswa'] ?? '-') ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </section>

    <?php endif; ?>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const hamburgerButton = document.getElementById('guruMenuButton');
    const guruMenu = document.getElementById('guruMenu');

    if (!hamburgerButton || !guruMenu) {
        return;
    }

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

});
</script>

</body>
</html>
