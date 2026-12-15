<?php
$mode = $mode ?? 'tunggal';
$daftarTugas = $daftarTugas ?? [];
$daftarSiswa = $daftarSiswa ?? [];
$daftarKelas = $daftarKelas ?? [];
$nilaiPerSiswa = $nilaiPerSiswa ?? [];

$kelasTerpilih = $kelasTerpilih ?? '';
$tugasTerpilihId = $tugasTerpilihId ?? '';
$tugasTerpilih = $tugasTerpilih ?? null;
$nisTerpilih = $nisTerpilih ?? '';
$siswaTerpilih = $siswaTerpilih ?? null;

$nilaiLama = old('nilai', []);
if (!is_array($nilaiLama)) {
    $nilaiLama = [];
}

$ambilData = static function ($data, $key, $default = '') {
    if (is_array($data)) {
        return $data[$key] ?? $default;
    }

    if (is_object($data)) {
        return $data->$key ?? $default;
    }

    return $default;
};

$judulTugas = $ambilData($tugasTerpilih, 'judul', 'Tugas');
$deskripsiTugas = $ambilData($tugasTerpilih, 'deskripsi', '-');
$deadlineTugas = $ambilData($tugasTerpilih, 'deadline', '');
$kelasTugas = $ambilData(
    $ambilData($tugasTerpilih, 'kelas', []),
    'namaKelas',
    '-'
);
$mapelTugas = $ambilData(
    $ambilData($tugasTerpilih, 'mapel', []),
    'namaMapel',
    '-'
);

$deadlineFormat = '-';

if (!empty($deadlineTugas)) {
    try {
        $deadlineFormat = date('d-m-Y', strtotime($deadlineTugas));
    } catch (\Throwable $e) {
        $deadlineFormat = $deadlineTugas;
    }
}

$nilaiSudahAda = [];

if (!empty($tugasTerpilihId)) {
    $nilaiSudahAda = $nilaiPerSiswa[$tugasTerpilihId] ?? [];
}

$flashError = session()->getFlashdata('error');
$flashSuccess = session()->getFlashdata('success');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Tambah Nilai - SiPantau') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #FFF8FD;
            color: #333;
        }

        /* KONTEN */
        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px 40px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .page-heading h1 {
            font-size: 25px;
            color: #333;
            margin-bottom: 6px;
        }

        .page-heading p {
            color: #777;
            font-size: 14px;
            line-height: 1.5;
        }

        .back-button {
            display: inline-block;
            padding: 10px 16px;
            background: #eee;
            color: #333;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
        }

        .back-button:hover {
            background: #ddd;
        }

        .form-card,
        .info-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }

        .section-title {
            font-size: 17px;
            margin-bottom: 18px;
            color: #333;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px 25px;
        }

        .info-item {
            min-width: 0;
        }

        .info-label {
            display: block;
            font-size: 12px;
            color: #888;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            overflow-wrap: anywhere;
        }

        .description {
            margin-top: 18px;
            padding: 15px;
            background: #FFF8FD;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.6;
            white-space: normal;
        }

        .description strong {
            display: block;
            margin-bottom: 7px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 14px;
            background: #fff;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #D58BCB;
            box-shadow: 0 0 0 2px rgba(213, 139, 203, 0.15);
        }

        .form-hint {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            color: #888;
            line-height: 1.5;
        }

        .student-selected {
            padding: 15px;
            background: #F0CBEB;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .student-selected strong {
            display: block;
            margin-bottom: 5px;
        }

        .student-selected span {
            font-size: 13px;
            color: #555;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 7px;
            padding: 11px 19px;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
            text-align: center;
        }

        .btn-primary {
            background: #B6FFAE;
            color: #245321;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: #9DEB94;
        }

        .btn-secondary {
            background: #eee;
            color: #444;
        }

        .btn-secondary:hover {
            background: #ddd;
        }

        /* TABEL NILAI MASSAL */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .student-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        .student-table th,
        .student-table td {
            padding: 13px 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 13px;
            vertical-align: middle;
        }

        .student-table th {
            background: #FCE8F8;
            font-weight: 600;
            color: #444;
        }

        .student-table tr:hover td {
            background: #FFFBFE;
        }

        .student-table input {
            width: 100px;
            padding: 9px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-sudah {
            background: #E2F8DF;
            color: #28752B;
        }

        .status-belum {
            background: #FFF0D5;
            color: #956000;
        }

        .existing-score {
            font-weight: bold;
            color: #28752B;
        }

        /* PESAN */
        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
            line-height: 1.5;
        }

        .alert-error {
            background: #FFE5E5;
            color: #A52A2A;
        }

        .alert-success {
            background: #E2F8DF;
            color: #28752B;
        }

        .alert-info {
            background: #E8F5FF;
            color: #245A80;
        }

        .empty-state {
            text-align: center;
            padding: 30px 15px;
            color: #777;
            font-size: 14px;
            line-height: 1.6;
        }

        @media (max-width: 650px) {
            .container {
                margin-top: 22px;
                padding: 0 13px 30px;
            }

            .page-heading h1 {
                font-size: 21px;
            }

            .form-card,
            .info-card {
                padding: 18px;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<header class="header admin-header guru-header">
    <div class="brand">
        <img src="<?= base_url('assets/images/sipantau-logo.png') ?>" alt="Logo SiPantau">
        <div>
            <h1>SiPantau</h1>
            <p>Sistem Pemantauan Akademik dan Perilaku Siswa</p>
        </div>
    </div>

    <button type="button" class="hamburger-button" id="guruMenuButton"
        aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="guruMenu">
        <i class="bi bi-list"></i>
    </button>

    <nav class="admin-menu guru-menu" id="guruMenu">
        <a href="<?= site_url('guru/dashboard') ?>"><i class="bi bi-house"></i> Dashboard</a>
        <a href="<?= site_url('guru/siswa') ?>"><i class="bi bi-mortarboard"></i> Siswa</a>
        <a href="<?= site_url('guru/kelas') ?>"><i class="bi bi-building"></i> Kelas</a>
        <a href="<?= site_url('guru/jadwal') ?>"><i class="bi bi-calendar-week"></i> Jadwal Mengajar</a>
        <a href="<?= site_url('guru/tugas') ?>"><i class="bi bi-journal-text"></i> Tugas</a>
        <a href="<?= site_url('guru/nilai') ?>"><i class="bi bi-bar-chart"></i> Nilai</a>
        <a href="<?= site_url('guru/absensi') ?>"><i class="bi bi-calendar-check"></i> Absensi</a>
        <a href="<?= site_url('guru/perilaku') ?>"><i class="bi bi-clipboard2-check"></i> Perilaku</a>
        <a href="<?= site_url('guru/profil') ?>"><i class="bi bi-person-circle"></i> Profil</a>
        <a href="<?= site_url('logout') ?>" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
</header>

<main class="container">

    <div class="page-heading">
        <div>
            <h1>
                <?= $mode === 'massal' ? 'Tambah Nilai Massal' : 'Tambah Nilai Siswa' ?>
            </h1>

            <p>
                <?= $mode === 'massal'
                    ? 'Masukkan nilai beberapa siswa dalam satu kelas.'
                    : 'Masukkan nilai untuk siswa yang dipilih.' ?>
            </p>
        </div>

        <a href="<?= site_url('guru/nilai') ?>" class="back-button">
            Kembali ke Daftar Nilai
        </a>
    </div>

    <?php if (!empty($apiError)): ?>
        <div class="alert alert-error">
            <?= esc($apiError) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($flashError)): ?>
        <div class="alert alert-error">
            <?= esc($flashError) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($flashSuccess)): ?>
        <div class="alert alert-success">
            <?= esc($flashSuccess) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($tugasTerpilih)): ?>

        <div class="form-card">
            <h2 class="section-title">Pilih Kelas dan Tugas</h2>

            <div class="alert alert-info">
                Silakan pilih kelas dan tugas terlebih dahulu untuk melanjutkan pengisian nilai.
            </div>

            <form method="get" action="<?= site_url('guru/nilai/tambah') ?>">

                <div class="form-group">
                    <label for="kelas">Kelas</label>

                    <select name="kelas" id="kelas" required>
                        <option value="">-- Pilih Kelas --</option>

                        <?php foreach ($daftarKelas as $kelas): ?>
                            <?php
                            $idKelas = $ambilData($kelas, 'idKelas');
                            $namaKelas = $ambilData($kelas, 'namaKelas');
                            ?>

                            <option value="<?= esc($idKelas) ?>"
                                <?= (string) $kelasTerpilih === (string) $idKelas ? 'selected' : '' ?>>
                                <?= esc($namaKelas) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tugas">Tugas</label>

                    <select name="tugas" id="tugas" required>
                        <option value="">-- Pilih Tugas --</option>

                        <?php foreach ($daftarTugas as $tugas): ?>
                            <?php
                            $idTugas = $ambilData($tugas, 'idTugas');
                            $namaTugas = $ambilData($tugas, 'judul', 'Tugas');
                            $idKelasTugas = $ambilData(
                                $ambilData($tugas, 'kelas', []),
                                'idKelas'
                            );
                            ?>

                            <option
                                value="<?= esc($idTugas) ?>"
                                data-kelas="<?= esc($idKelasTugas) ?>"
                                <?= (string) $tugasTerpilihId === (string) $idTugas ? 'selected' : '' ?>
                            >
                                <?= esc($namaTugas) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <span class="form-hint">
                        Pilihan tugas akan disesuaikan dengan kelas yang dipilih.
                    </span>
                </div>

                <div class="form-group">
                    <label for="mode">Cara Pengisian</label>

                    <select name="mode" id="mode">
                        <option value="tunggal" <?= $mode === 'tunggal' ? 'selected' : '' ?>>
                            Satu Siswa
                        </option>
                        <option value="massal" <?= $mode === 'massal' ? 'selected' : '' ?>>
                            Banyak Siswa
                        </option>
                    </select>
                </div>

                <div class="form-actions">
                    <a href="<?= site_url('guru/nilai') ?>" class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Lanjutkan
                    </button>
                </div>

            </form>
        </div>

    <?php else: ?>

        <!-- INFORMASI TUGAS -->
        <section class="info-card">
            <h2 class="section-title">Informasi Tugas</h2>

            <div class="info-grid">

                <div class="info-item">
                    <span class="info-label">Nama Tugas</span>
                    <div class="info-value"><?= esc($judulTugas) ?></div>
                </div>

                <div class="info-item">
                    <span class="info-label">Kelas</span>
                    <div class="info-value"><?= esc($kelasTugas) ?></div>
                </div>

                <div class="info-item">
                    <span class="info-label">Mata Pelajaran</span>
                    <div class="info-value"><?= esc($mapelTugas) ?></div>
                </div>

                <div class="info-item">
                    <span class="info-label">Deadline</span>
                    <div class="info-value"><?= esc($deadlineFormat) ?></div>
                </div>

            </div>

            <div class="description">
                <strong>Deskripsi Tugas</strong>
                <?= nl2br(esc($deskripsiTugas)) ?>
            </div>
        </section>

        <!-- FORM NILAI -->
        <section class="form-card">

            <?php if ($mode === 'massal'): ?>

                <h2 class="section-title">Pengisian Nilai Siswa</h2>

                <div class="alert alert-info">
                    Masukkan nilai pada siswa yang berstatus <strong>Belum Dinilai</strong>.
                    Siswa yang sudah memiliki nilai tidak dapat diubah melalui halaman ini.
                    Nilai harus berupa angka 0 sampai 100.
                </div>

                <?php if (empty($daftarSiswa)): ?>

                    <div class="empty-state">
                        Tidak ada siswa yang ditemukan pada kelas ini.
                    </div>

                <?php else: ?>

                    <form method="post" action="<?= site_url('guru/nilai/simpan') ?>">

                        <?= csrf_field() ?>

                        <input type="hidden" name="mode" value="massal">
                        <input type="hidden" name="idTugas" value="<?= esc($tugasTerpilihId) ?>">

                        <div class="table-wrapper">
                            <table class="student-table">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">No.</th>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>Nilai</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php foreach ($daftarSiswa as $index => $siswa): ?>

                                        <?php
                                        $nis = $ambilData($siswa, 'nis');
                                        $namaSiswa = $ambilData($siswa, 'namaSiswa');

                                        $nilaiItem = $nilaiSudahAda[$nis] ?? null;
                                        $sudahDinilai = !empty($nilaiItem);

                                        $nilaiSaatIni = $ambilData($nilaiItem, 'nilai');

                                        ?>

                                        <tr>
                                            <td><?= $index + 1 ?></td>

                                            <td><?= esc($nis) ?></td>

                                            <td><?= esc($namaSiswa) ?></td>

                                            <td>
                                                <?php if ($sudahDinilai): ?>

                                                    <span class="existing-score">
                                                        <?= esc($nilaiSaatIni) ?>
                                                    </span>

                                                <?php else: ?>

                                                    <input
                                                        type="number"
                                                        name="nilai[<?= esc($nis) ?>]"
                                                        min="0"
                                                        max="100"
                                                        step="1"
                                                        value="<?= esc($nilaiLama[$nis] ?? '') ?>"
                                                        placeholder="0-100"
                                                    >

                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <?php if ($sudahDinilai): ?>

                                                    <span class="status status-sudah">
                                                        Sudah Dinilai
                                                    </span>

                                                <?php else: ?>

                                                    <span class="status status-belum">
                                                        Belum Dinilai
                                                    </span>

                                                <?php endif; ?>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="form-actions">
                            <a
                                href="<?= site_url('guru/nilai') . '?kelas=' . urlencode((string) $kelasTerpilih) . '&tugas=' . urlencode((string) $tugasTerpilihId) ?>"
                                class="btn btn-secondary"
                            >
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Simpan Semua Nilai
                            </button>
                        </div>

                    </form>

                <?php endif; ?>

            <?php else: ?>

                <h2 class="section-title">Nilai Siswa</h2>

                <?php if (empty($siswaTerpilih)): ?>

                    <div class="alert alert-error">
                        Data siswa tidak ditemukan. Silakan kembali ke daftar nilai dan pilih siswa yang ingin diberi nilai.
                    </div>

                    <div class="form-actions">
                        <a href="<?= site_url('guru/nilai') ?>" class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                <?php else: ?>

                    <?php
                    $nisSiswa = $ambilData($siswaTerpilih, 'nis');
                    $namaSiswa = $ambilData($siswaTerpilih, 'namaSiswa');
                    ?>

                    <div class="student-selected">
                        <strong><?= esc($namaSiswa) ?></strong>
                        <span>NIS: <?= esc($nisSiswa) ?></span>
                    </div>

                    <form method="post" action="<?= site_url('guru/nilai/simpan') ?>">

                        <?= csrf_field() ?>

                        <input type="hidden" name="mode" value="tunggal">
                        <input type="hidden" name="idTugas" value="<?= esc($tugasTerpilihId) ?>">
                        <input type="hidden" name="nis" value="<?= esc($nisSiswa) ?>">

                        <div class="form-group">
                            <label for="nilai">Nilai Siswa</label>

                            <input
                                type="number"
                                id="nilai"
                                name="nilai"
                                min="0"
                                max="100"
                                step="1"
                                value="<?= esc(old('nilai', '')) ?>"
                                placeholder="Masukkan nilai 0-100"
                                required
                            >

                            <span class="form-hint">
                                Masukkan angka antara 0 sampai 100.
                            </span>
                        </div>

                        <div class="form-actions">
                            <a
                                href="<?= site_url('guru/nilai') . '?kelas=' . urlencode((string) $kelasTerpilih) . '&tugas=' . urlencode((string) $tugasTerpilihId) ?>"
                                class="btn btn-secondary"
                            >
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Simpan Nilai
                            </button>
                        </div>

                    </form>

                <?php endif; ?>

            <?php endif; ?>

        </section>

    <?php endif; ?>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const button = document.getElementById('guruMenuButton');
    const menu = document.getElementById('guruMenu');

    if (!button || !menu) return;

    const icon = button.querySelector('i');

    function aturMenu(status) {
        menu.classList.toggle('show', status);
        button.setAttribute('aria-expanded', String(status));
        button.setAttribute('aria-label', status ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        if (icon) icon.className = status ? 'bi bi-x-lg' : 'bi bi-list';
    }

    button.addEventListener('click', function (event) {
        event.stopPropagation();
        aturMenu(!menu.classList.contains('show'));
    });

    menu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () { aturMenu(false); });
    });

    document.addEventListener('click', function (event) {
        if (!menu.contains(event.target) && !button.contains(event.target)) aturMenu(false);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') aturMenu(false);
    });
});
</script>

</body>
</html>