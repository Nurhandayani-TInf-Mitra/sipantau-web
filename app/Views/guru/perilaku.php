<?php
    $daftarSiswa = $daftarSiswa ?? [];
    $daftarPerilaku = $daftarPerilaku ?? [];
    $daftarKelas = $daftarKelas ?? [];

    $kelasTerpilih = $kelasTerpilih ?? '';
    $jenisTerpilih = $jenisTerpilih ?? '';
    $tanggalTerpilih = $tanggalTerpilih ?? '';
    $kataKunci = $kataKunci ?? '';
    $idGuruLogin = (int) ($idGuruLogin ?? 0);
    $apiError = $apiError ?? null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Data Perilaku - SiPantau') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .perilaku-container {
            width: 90%;
            max-width: 1200px;
            margin: 30px auto;
        }

        .perilaku-heading { margin-bottom: 22px; }
        .perilaku-heading h2 { margin: 0 0 7px; color: #333; }
        .perilaku-heading p { margin: 0; color: #777; }

        .filter-card, .perilaku-card {
            background: #fff5fc;
            padding: 22px;
            border: 1px solid #efc1e8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(180, 100, 160, 0.06);
            margin-bottom: 24px;
        }

        .filter-card h3, .perilaku-card h3 {
            margin: 0 0 18px;
            color: #444;
            font-size: 17px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            align-items: end;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }

        .form-group select,
        .form-group input {
            width: 100%;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fff;
            font-size: 14px;
            box-sizing: border-box;
        }

        .full-width { grid-column: 1 / -1; }

        .filter-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            margin-top: 18px;
            flex-wrap: wrap;
        }

        .action-button, .reset-button, .small-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
            white-space: nowrap;
        }

        .primary-button, .small-button {
            background: #d98acb;
            color: #fff;
        }

        .primary-button:hover, .small-button:hover {
            background: #c875b9;
        }

        .reset-button {
            background: #eee;
            color: #444;
        }

        .reset-button:hover { background: #ddd; }

        .edit-button { background: #e6a928; color: #fff; }
        .edit-button:hover { background: #cb921b; }

        .delete-button { background: #dc5968; color: #fff; }
        .delete-button:hover { background: #c74454; }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            background: #fff;
            border: 1px solid #eaddea;
            border-radius: 10px;
        }

        .perilaku-table {
            width: 100%;
            min-width: 1000px;
            border-collapse: collapse;
            background: #fff;
        }

        .perilaku-table th, .perilaku-table td {
            padding: 13px 15px;
            text-align: left;
            vertical-align: top;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .perilaku-table th {
            background: #f8e8f5;
            color: #444;
            font-weight: 600;
        }

        .perilaku-table tbody tr:hover { background: #fff9fd; }
        .perilaku-table tbody tr:last-child td { border-bottom: none; }

        .jenis-label {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .jenis-prestasi { background: #e2f8df; color: #347a32; }
        .jenis-pelanggaran { background: #ffe3e8; color: #b4233c; }

        .message {
            padding: 16px 18px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 18px;
        }

        .success-message, .info-message {
            background: #eef8ff;
            color: #17618b;
        }

        .error-message {
            background: #fff0f0;
            color: #b42318;
        }

        .empty-message {
            background: #f8f8f8;
            color: #777;
            padding: 18px;
            text-align: center;
        }

        .form-note {
            color: #777;
            font-size: 13px;
            margin: 0 0 14px;
        }

        .aksi-group {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
        }

        .inline-edit {
            margin-top: 10px;
            min-width: 260px;
        }

        .inline-edit summary {
            cursor: pointer;
            color: #9b5a8e;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .inline-edit .edit-fields {
            display: grid;
            gap: 9px;
            min-width: 250px;
        }

        .inline-edit input,
        .inline-edit select,
        .inline-edit textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font: inherit;
            background: #fff;
        }

        .inline-edit textarea {
            min-height: 65px;
            resize: vertical;
        }

        .owner-note {
            color: #777;
            font-size: 12px;
        }

        @media (max-width: 850px) {
            .filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .perilaku-container {
                width: 94%;
                margin: 22px auto;
            }

            .filter-card, .perilaku-card {
                padding: 16px;
            }

            .action-button, .reset-button {
                width: 100%;
            }
        }

        @media (max-width: 430px) {
            .filter-form {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                flex-direction: column;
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

        <a href="<?= site_url('guru/perilaku') ?>" class="active">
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

    <div class="perilaku-heading">
        <h2><i class="bi bi-clipboard2-check"></i> Data Perilaku Siswa</h2>
        <p>Catat dan pantau prestasi serta pelanggaran siswa di kelas yang Anda ajar.</p>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="message success-message">
            <i class="bi bi-check-circle"></i>
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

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

    <!-- TOMBOL TAMBAH PERILAKU -->
    <div class="filter-actions" style="justify-content: flex-start; margin: 0 0 18px;">
        <a href="<?= site_url('guru/perilaku/tambah') ?>"
           class="action-button primary-button">
            <i class="bi bi-plus-circle"></i> Tambah Catatan
        </a>
    </div>

    <!-- FILTER PERILAKU -->
    <section class="filter-card">
        <h3><i class="bi bi-funnel"></i> Filter Catatan Perilaku</h3>

        <form action="<?= site_url('guru/perilaku') ?>" method="get" class="filter-form">

            <div class="form-group">
                <label for="filterKelas">Kelas</label>
                <select name="kelas" id="filterKelas">
                    <option value="">-- Semua Kelas --</option>

                    <?php foreach ($daftarKelas as $idKelas => $namaKelas): ?>
                        <option value="<?= esc($idKelas) ?>"
                            <?= (string) $kelasTerpilih === (string) $idKelas ? 'selected' : '' ?>>
                            <?= esc($namaKelas) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="filterJenis">Jenis Perilaku</label>
                <select name="jenis" id="filterJenis">
                    <option value="">-- Semua Jenis --</option>
                    <option value="Prestasi"
                        <?= $jenisTerpilih === 'Prestasi' ? 'selected' : '' ?>>
                        Prestasi
                    </option>
                    <option value="Pelanggaran"
                        <?= $jenisTerpilih === 'Pelanggaran' ? 'selected' : '' ?>>
                        Pelanggaran
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="filterTanggal">Tanggal</label>
                <input type="date"
                       name="tanggal"
                       id="filterTanggal"
                       value="<?= esc($tanggalTerpilih) ?>">
            </div>

            <div class="form-group">
                <label for="filterSiswa">Nama Siswa / NIS</label>
                <input type="text"
                       name="siswa"
                       id="filterSiswa"
                       placeholder="Masukkan nama atau NIS..."
                       value="<?= esc($kataKunci) ?>">
            </div>

            <div class="filter-actions full-width">
                <a href="<?= site_url('guru/perilaku') ?>" class="reset-button">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
                </a>

                <button type="submit" class="action-button primary-button">
                    <i class="bi bi-search"></i> Tampilkan
                </button>
            </div>

        </form>
    </section>

    <!-- DAFTAR PERILAKU -->
    <section class="perilaku-card">
        <h3><i class="bi bi-list-ul"></i> Daftar Catatan Perilaku</h3>

        <p class="form-note">
            Catatan dari seluruh Guru pada siswa di kelas yang Anda ajar ditampilkan di sini.
            Anda hanya dapat mengubah atau menghapus catatan milik sendiri.
        </p>

        <div class="table-wrapper">
            <table class="perilaku-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Kelas</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Jenis</th>
                        <th>Keterangan</th>
                        <th>Dicatat Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($daftarPerilaku)): ?>
                        <tr>
                            <td colspan="9">
                                <div class="empty-message">
                                    Belum ada catatan Perilaku yang sesuai dengan filter.
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>

                        <?php foreach ($daftarPerilaku as $index => $perilaku): ?>
                            <?php
                                $idPerilaku = (int) ($perilaku['idPerilaku'] ?? 0);
                                $jenis = (string) ($perilaku['jenis'] ?? '');
                                $bolehEdit = !empty($perilaku['bolehEdit']);
                                $nisCatatan = (string) ($perilaku['nisSiswa'] ?? '');
                            ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <?= esc($perilaku['tanggal'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= esc($perilaku['namaKelas'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= esc($nisCatatan) ?>
                                </td>

                                <td>
                                    <?= esc($perilaku['namaSiswa'] ?? '-') ?>
                                </td>

                                <td>
                                    <span class="jenis-label <?= $jenis === 'Prestasi' ? 'jenis-prestasi' : 'jenis-pelanggaran' ?>">
                                        <?= esc($jenis ?: '-') ?>
                                    </span>
                                </td>

                                <td>
                                    <?= nl2br(esc($perilaku['keterangan'] ?? '-')) ?>
                                </td>

                                <td>
                                    <?= esc($perilaku['namaGuruPencatat'] ?? '-') ?>
                                </td>

                                <td>
                                    <?php if ($bolehEdit && $idPerilaku > 0): ?>

                                        <div class="aksi-group">
                                            <button type="button"
                                                    class="small-button edit-button"
                                                    onclick="toggleEdit('edit-<?= $idPerilaku ?>')">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </button>

                                            <form action="<?= site_url('guru/perilaku/hapus/' . $idPerilaku) ?>"
                                                  method="post"
                                                  onsubmit="return confirm('Yakin ingin menghapus catatan Perilaku ini?')">

                                                <?= csrf_field() ?>

                                                <input type="hidden" name="filterKelas"
                                                       value="<?= esc($kelasTerpilih) ?>">

                                                <input type="hidden" name="filterJenis"
                                                       value="<?= esc($jenisTerpilih) ?>">

                                                <input type="hidden" name="filterTanggal"
                                                       value="<?= esc($tanggalTerpilih) ?>">

                                                <input type="hidden" name="filterSiswa"
                                                       value="<?= esc($kataKunci) ?>">

                                                <button type="submit" class="small-button delete-button">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>

                                        <!-- FORM EDIT PERILAKU -->
                                        <div class="inline-edit" id="edit-<?= $idPerilaku ?>" hidden>
                                            <form action="<?= site_url('guru/perilaku/update/' . $idPerilaku) ?>"
                                                  method="post">

                                                <?= csrf_field() ?>

                                                <input type="hidden" name="filterKelas"
                                                       value="<?= esc($kelasTerpilih) ?>">

                                                <input type="hidden" name="filterJenis"
                                                       value="<?= esc($jenisTerpilih) ?>">

                                                <input type="hidden" name="filterTanggal"
                                                       value="<?= esc($tanggalTerpilih) ?>">

                                                <input type="hidden" name="filterSiswa"
                                                       value="<?= esc($kataKunci) ?>">

                                                <div class="edit-fields">

                                                    <label>Siswa</label>
                                                    <select name="nis" required>
                                                        <?php foreach ($daftarSiswa as $siswa): ?>
                                                            <option value="<?= esc($siswa['nis'] ?? '') ?>"
                                                                <?= (string) ($siswa['nis'] ?? '') === $nisCatatan ? 'selected' : '' ?>>

                                                                <?= esc($siswa['namaSiswa'] ?? '-') ?>
                                                                (<?= esc($siswa['nis'] ?? '-') ?>)
                                                                - <?= esc($siswa['kelas']['namaKelas'] ?? '-') ?>

                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>

                                                    <label>Jenis Perilaku</label>
                                                    <select name="jenis" required>
                                                        <option value="Prestasi"
                                                            <?= $jenis === 'Prestasi' ? 'selected' : '' ?>>
                                                            Prestasi
                                                        </option>

                                                        <option value="Pelanggaran"
                                                            <?= $jenis === 'Pelanggaran' ? 'selected' : '' ?>>
                                                            Pelanggaran
                                                        </option>
                                                    </select>

                                                    <label>Tanggal</label>
                                                    <input type="date"
                                                           name="tanggal"
                                                           value="<?= esc($perilaku['tanggal'] ?? '') ?>"
                                                           required>

                                                    <label>Keterangan</label>
                                                    <textarea name="keterangan" required><?= esc($perilaku['keterangan'] ?? '') ?></textarea>

                                                    <button type="submit" class="small-button">
                                                        <i class="bi bi-save"></i> Simpan Perubahan
                                                    </button>

                                                </div>
                                            </form>
                                        </div>

                                    <?php else: ?>

                                        <span class="owner-note">Hanya lihat</span>

                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const hamburgerButton = document.getElementById('guruMenuButton');
    const guruMenu = document.getElementById('guruMenu');

    if (!hamburgerButton || !guruMenu) return;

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

function toggleEdit(id) {
    const panel = document.getElementById(id);

    if (!panel) return;

    panel.hidden = !panel.hidden;
}
</script>

</body>
</html>
