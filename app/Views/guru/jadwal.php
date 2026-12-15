<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .jadwal-container {
            width: 90%;
            max-width: 1100px;
            margin: 30px auto;
        }

        .jadwal-heading {
            margin-bottom: 22px;
        }

        .jadwal-heading h2 {
            margin: 0 0 7px;
            color: #333;
        }

        .jadwal-heading p {
            margin: 0;
            color: #777;
        }

        .filter-card {
            background: #fff5fc;
            padding: 22px;
            border: 1px solid #efc1e8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(180, 100, 160, 0.06);
            margin-bottom: 24px;
        }

        .filter-card h3 {
            margin: 0 0 18px;
            color: #444;
            font-size: 17px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 1fr 1fr auto auto;
            gap: 14px;
            align-items: end;
        }

        .filter-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: #555;
        }

        .filter-group select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fff;
            font-size: 14px;
        }

        .filter-button,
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

        .filter-button {
            background: #d98acb;
            color: #fff;
        }

        .filter-button:hover {
            background: #c875b9;
        }

        .reset-button {
            background: #eee;
            color: #444;
        }

        .reset-button:hover {
            background: #ddd;
        }

        .jadwal-card {
            background: #fff5fc;
            padding: 22px;
            border: 1px solid #efc1e8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(180, 100, 160, 0.06);
        }

        .jadwal-card h3 {
            margin: 0 0 18px;
            color: #444;
            font-size: 17px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            background: #ffffff;
            border: 1px solid #eaddea;
            border-radius: 10px;
        }

        .jadwal-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
            background: #ffffff;
        }

        .jadwal-table th,
        .jadwal-table td {
            padding: 13px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .jadwal-table th {
            background: #f8e8f5;
            color: #444;
            font-weight: 600;
        }

        .jadwal-table tbody tr:hover {
            background: #fff9fd;
        }

        .jadwal-table tbody tr:last-child td {
            border-bottom: none;
        }

        .hari-label {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #f8e8f5;
            color: #8c4c80;
            font-size: 13px;
            font-weight: 600;
        }

        .jam-label {
            font-weight: 600;
            color: #444;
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
            .jadwal-container {
                width: 94%;
                margin: 22px auto;
            }

            .filter-form {
                grid-template-columns: 1fr 1fr;
            }

            .filter-button,
            .reset-button {
                width: 100%;
            }

            .filter-card,
            .jadwal-card {
                padding: 16px;
            }
        }

        @media (max-width: 430px) {
            .filter-form {
                grid-template-columns: 1fr;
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

        <a href="<?= site_url('guru/jadwal') ?>" class="active">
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

<main class="jadwal-container">

    <div class="jadwal-heading">
        <h2><i class="bi bi-calendar-week"></i> Jadwal Mengajar</h2>
        <p>Daftar jadwal mengajar sesuai mata pelajaran dan kelas yang diampu.</p>
    </div>

    <?php if (!empty($apiError)): ?>
        <div class="error-message">
            <i class="bi bi-exclamation-circle"></i>
            <?= esc($apiError) ?>
        </div>
    <?php endif; ?>

    <section class="filter-card">

        <h3><i class="bi bi-funnel"></i> Filter Jadwal</h3>

        <form action="<?= site_url('guru/jadwal') ?>" method="get" class="filter-form">

            <div class="filter-group">
                <label for="hari">Hari</label>

                <select name="hari" id="hari">
                    <option value="">Semua Hari</option>

                    <?php foreach ($daftarHari as $hari): ?>
                        <option
                            value="<?= esc($hari) ?>"
                            <?= $hariTerpilih === $hari ? 'selected' : '' ?>>
                            <?= esc($hari) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label for="mapel">Mata Pelajaran</label>

                <select name="mapel" id="mapel">
                    <option value="">Semua Mata Pelajaran</option>

                    <?php foreach ($daftarMapel as $idMapel => $namaMapel): ?>
                        <option
                            value="<?= esc($idMapel) ?>"
                            <?= (string) $mapelTerpilih === (string) $idMapel ? 'selected' : '' ?>>
                            <?= esc($namaMapel) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="filter-button">
                <i class="bi bi-search"></i> Tampilkan
            </button>

            <a href="<?= site_url('guru/jadwal') ?>" class="reset-button">
                <i class="bi bi-arrow-counterclockwise"></i> Reset
            </a>

        </form>

    </section>

    <section class="jadwal-card">

        <h3><i class="bi bi-list-ul"></i> Daftar Jadwal Mengajar</h3>

        <?php if (empty($daftarJadwal)): ?>

            <div class="empty-message">
                <i class="bi bi-calendar-x"></i>
                <p>Tidak ada jadwal mengajar yang ditemukan.</p>
            </div>

        <?php else: ?>

            <div class="table-wrapper">

                <table class="jadwal-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Mata Pelajaran</th>
                            <th>Kelas</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($daftarJadwal as $index => $jadwal): ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <span class="hari-label">
                                        <?= esc($jadwal['hari'] ?? '-') ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="jam-label">
                                        <?= !empty($jadwal['jam'])
                                            ? esc(date('H:i', strtotime($jadwal['jam'])))
                                            : '-' ?>
                                    </span>
                                </td>

                                <td>
                                    <?= esc($jadwal['mapel']['namaMapel'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= esc($jadwal['kelas']['namaKelas'] ?? '-') ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </section>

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
