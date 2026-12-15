<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .siswa-container {
            width: 90%;
            max-width: 1100px;
            margin: 30px auto;
        }

        .siswa-heading {
            margin-bottom: 22px;
        }

        .siswa-heading h2 {
            margin: 0 0 7px;
            color: #333;
        }

        .siswa-heading p {
            margin: 0;
            color: #777;
        }

        .siswa-card {
            padding: 22px;
            background: #fff5fc;
            border: 1px solid #efc1e8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(180, 100, 160, 0.06);
        }

        .siswa-card h3 {
            margin: 0 0 18px;
            color: #444;
            font-size: 17px;
        }

        .siswa-summary {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 17px;
            margin-bottom: 22px;
            background: #fff7fd;
            border: 1px solid #f3d9ed;
            border-radius: 10px;
        }

        .siswa-summary-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            background: #f8e8f5;
            color: #a45b96;
            border-radius: 10px;
            font-size: 22px;
        }

        .siswa-summary-info strong {
            display: block;
            color: #444;
            font-size: 21px;
        }

        .siswa-summary-info span {
            color: #777;
            font-size: 13px;
        }

        .filter-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            padding: 17px;
            margin-bottom: 22px;
            background: #fff7fd;
            border: 1px solid #f3d9ed;
            border-radius: 10px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 7px;
            color: #555;
            font-size: 13px;
            font-weight: 600;
        }

        .filter-group select,
        .filter-group input {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #e2c9df;
            border-radius: 8px;
            background: #fff;
            color: #444;
            font-size: 13px;
            outline: none;
        }

        .filter-group select:focus,
        .filter-group input:focus {
            border-color: #bd83b2;
            box-shadow: 0 0 0 3px rgba(189, 131, 178, 0.12);
        }

        .filter-group select:disabled {
            background: #f1f1f1;
            color: #999;
            cursor: not-allowed;
        }

        .filter-hint {
            display: block;
            margin-top: 6px;
            color: #888;
            font-size: 11px;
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
            min-width: 760px;
            border-collapse: collapse;
            background: #fff;
        }

        .siswa-table th,
        .siswa-table td {
            padding: 13px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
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

        .nama-siswa {
            color: #704568;
            font-weight: 600;
        }

        .kelas-label {
            display: inline-block;
            padding: 5px 9px;
            background: #f3f4f6;
            color: #555;
            border-radius: 6px;
            font-size: 12px;
            white-space: nowrap;
        }

        .btn-detail {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 12px;
            background: #d9f5df;
            color: #287a3d;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: 0.2s ease;
        }

        .btn-detail:hover {
            background: #bce9c6;
            color: #1d6330;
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
            margin-bottom: 20px;
            background: #fff0f0;
            color: #b42318;
        }

        .search-result {
            margin: 12px 0 0;
            color: #777;
            font-size: 13px;
        }

        @media (max-width: 700px) {
            .siswa-container {
                width: 94%;
                margin: 22px auto;
            }

            .siswa-card {
                padding: 16px;
            }
        }

        @media (max-width: 520px) {
            .filter-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body class="guru-dashboard-page">
    <?php
    $kelasPerMapel = [];

    foreach (($kombinasiKelasMapel ?? []) as $idKelas => $daftarIdMapel) {
        foreach ($daftarIdMapel as $idMapel => $aktif) {
            $kelasPerMapel[(string) $idMapel][(string) $idKelas] = true;
        }
    }
    ?>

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

        <a href="<?= site_url('guru/siswa') ?>" class="active">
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

        <a href="<?= site_url('guru/perilaku') ?>">
            <i class="bi bi-clipboard2-check"></i> Perilaku
        </a>

        <a href="<?= site_url('guru/profil') ?>">
            <i class="bi bi-person-circle"></i> Profil
        </a>

        <a href="<?= site_url('logout') ?>"
           onclick="return confirm('Apakah Anda yakin ingin keluar?');">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
</header>

<main class="siswa-container">

    <div class="siswa-heading">
        <h2><i class="bi bi-mortarboard"></i> Data Siswa</h2>
        <p>Daftar siswa dari kelas dan mata pelajaran yang Anda ajar.</p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="error-message">
            <i class="bi bi-exclamation-circle"></i>
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($apiError)): ?>

        <div class="error-message">
            <i class="bi bi-exclamation-circle"></i>
            <?= esc($apiError) ?>
        </div>

    <?php else: ?>

        <div class="siswa-summary">
            <div class="siswa-summary-icon">
                <i class="bi bi-people"></i>
            </div>

            <div class="siswa-summary-info">
                <strong><?= count($daftarSiswa) ?></strong>
                <span>Total siswa yang ditampilkan</span>
            </div>
        </div>

        <section class="siswa-card">

            <h3>
                <i class="bi bi-list-ul"></i>
                Daftar Siswa
            </h3>

            <form
                action="<?= site_url('guru/siswa') ?>"
                method="get"
                class="filter-container"
                id="formFilterSiswa">

                <div class="filter-group">
                    <label for="filterMapel">
                        <i class="bi bi-book"></i>
                        Mata Pelajaran
                    </label>

                    <select name="mapel" id="filterMapel">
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

                <div class="filter-group">
                    <label for="filterKelas">
                        <i class="bi bi-building"></i>
                        Kelas
                    </label>

                    <select
                        name="kelas"
                        id="filterKelas"
                        <?= $mapelTerpilih === '' ? 'disabled' : '' ?>>

                        <option value="">
                            <?= $mapelTerpilih === ''
                                ? 'Pilih mata pelajaran terlebih dahulu'
                                : 'Semua Kelas' ?>
                        </option>

                        <?php
                            $kelasUntukMapel = [];

                            if (
                                $mapelTerpilih !== '' &&
                                !empty($kelasPerMapel[$mapelTerpilih])
                            ) {
                                foreach ($kelasPerMapel[$mapelTerpilih] as $idKelas => $aktif) {
                                    if (isset($daftarKelas[$idKelas])) {
                                        $kelasUntukMapel[$idKelas] = $daftarKelas[$idKelas];
                                    }
                                }
                            }

                            asort($kelasUntukMapel, SORT_NATURAL | SORT_FLAG_CASE);
                        ?>

                        <?php foreach ($kelasUntukMapel as $idKelas => $namaKelas): ?>
                            <option
                                value="<?= esc($idKelas) ?>"
                                <?= (string) $kelasTerpilih === (string) $idKelas ? 'selected' : '' ?>>
                                <?= esc($namaKelas) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <small class="filter-hint">
                        Pilihan kelas mengikuti mata pelajaran yang dipilih.
                    </small>
                </div>
            </form>

            <div class="filter-group" style="margin-bottom: 20px;">
                <label for="searchSiswa">
                    <i class="bi bi-search"></i>
                    Cari NIS atau Nama Siswa
                </label>

                <input
                    type="text"
                    id="searchSiswa"
                    placeholder="Masukkan NIS atau nama siswa..."
                    autocomplete="off">
            </div>

            <?php if (empty($daftarSiswa)): ?>

                <div class="empty-message">
                    <i class="bi bi-person-x"></i>
                    <p>
                        Tidak ada data siswa yang ditemukan berdasarkan filter yang dipilih.
                    </p>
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
                                <th>Nama Kelas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="tabelSiswa">
                            <?php $no = 1; ?>

                            <?php foreach ($daftarSiswa as $siswa): ?>
                                <tr
                                    data-carian="<?= esc(mb_strtolower(
                                        ($siswa['nis'] ?? '') . ' ' .
                                        ($siswa['namaSiswa'] ?? '')
                                    )) ?>">

                                    <td><?= $no++ ?></td>

                                    <td><?= esc($siswa['nis'] ?? '-') ?></td>

                                    <td><?= esc($siswa['nisn'] ?? '-') ?></td>

                                    <td>
                                        <span class="nama-siswa">
                                            <?= esc($siswa['namaSiswa'] ?? '-') ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="kelas-label">
                                            <?= esc($siswa['namaKelas'] ?? '-') ?>
                                        </span>
                                    </td>

                                    <td>
                                        <a
                                            href="<?= site_url('guru/siswa/detail/' . rawurlencode((string) ($siswa['nis'] ?? ''))) ?>"
                                            class="btn-detail">
                                            <i class="bi bi-eye"></i>
                                            Detail
                                        </a>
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

    // =====================================
    // HAMBURGER MENU
    // =====================================

    const hamburgerButton = document.getElementById('guruMenuButton');
    const guruMenu = document.getElementById('guruMenu');

    if (hamburgerButton && guruMenu) {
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
    }

    // =====================================
    // FILTER MATA PELAJARAN DAN KELAS
    // =====================================

    const formFilter = document.getElementById('formFilterSiswa');
    const filterMapel = document.getElementById('filterMapel');
    const filterKelas = document.getElementById('filterKelas');

    // Data pasangan mata pelajaran dan kelas dari controller.
    const kombinasiKelasMapel = <?= json_encode(
        $kelasPerMapel,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    const daftarKelas = <?= json_encode(
        $daftarKelas ?? [],
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    function perbaruiPilihanKelas(resetPilihan = false) {
        const idMapel = filterMapel.value;
        const kelasSebelumnya = resetPilihan ? '' : filterKelas.value;

        filterKelas.innerHTML = '';

        const optionSemua = document.createElement('option');
        optionSemua.value = '';
        optionSemua.textContent = idMapel
            ? 'Semua Kelas'
            : 'Pilih mata pelajaran terlebih dahulu';

        filterKelas.appendChild(optionSemua);

        if (!idMapel) {
            filterKelas.disabled = true;
            return;
        }

        filterKelas.disabled = false;

        const pasanganKelas = kombinasiKelasMapel[idMapel] || {};
        const idDaftarKelas = Object.keys(pasanganKelas);

        idDaftarKelas.sort(function (a, b) {
            const namaA = daftarKelas[a] || '';
            const namaB = daftarKelas[b] || '';

            return namaA.localeCompare(namaB, 'id', {
                numeric: true,
                sensitivity: 'base'
            });
        });

        idDaftarKelas.forEach(function (idKelas) {
            if (!Object.prototype.hasOwnProperty.call(daftarKelas, idKelas)) {
                return;
            }

            const option = document.createElement('option');
            option.value = idKelas;
            option.textContent = daftarKelas[idKelas];

            filterKelas.appendChild(option);
        });

        // Pertahankan kelas hanya jika masih sesuai dengan mapel.
        if (
            kelasSebelumnya &&
            idDaftarKelas.includes(kelasSebelumnya)
        ) {
            filterKelas.value = kelasSebelumnya;
        } else {
            filterKelas.value = '';
        }
    }

    if (filterMapel && filterKelas && formFilter) {
        // Menyesuaikan daftar kelas ketika halaman pertama kali dibuka.
        perbaruiPilihanKelas(false);

        filterMapel.addEventListener('change', function () {
            // Ganti mapel berarti pilihan kelas sebelumnya harus direset.
            perbaruiPilihanKelas(true);

            // Terapkan filter secara langsung.
            formFilter.submit();
        });

        filterKelas.addEventListener('change', function () {
            formFilter.submit();
        });
    }

    // =====================================
    // PENCARIAN NIS DAN NAMA SISWA
    // =====================================

    const searchSiswa = document.getElementById('searchSiswa');
    const tabelSiswa = document.getElementById('tabelSiswa');
    const hasilPencarian = document.getElementById('hasilPencarian');
    const nilaiPencarian = document.getElementById('nilaiPencarian');

    if (searchSiswa && tabelSiswa) {
        function terapkanPencarian() {
            const keyword = searchSiswa.value.trim().toLowerCase();
            const baris = tabelSiswa.querySelectorAll('tr[data-carian]');

            let jumlahTampil = 0;

            baris.forEach(function (tr) {
                const teks = tr.dataset.carian || '';
                const cocok = teks.includes(keyword);

                tr.style.display = cocok ? '' : 'none';

                if (cocok) {
                    jumlahTampil++;
                }
            });

            if (hasilPencarian) {
                hasilPencarian.textContent =
                    jumlahTampil + ' dari ' + baris.length +
                    ' data siswa ditampilkan.';
            }
        }

        searchSiswa.addEventListener('input', function () {
            terapkanPencarian();
        });

        // Terapkan pencarian awal jika ada kata kunci dari URL.
        terapkanPencarian();

        // Enter menyimpan kata kunci ke URL agar filter tetap terbawa.
        searchSiswa.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();

                if (nilaiPencarian) {
                    nilaiPencarian.value = searchSiswa.value.trim();
                }

                formFilter.submit();
            }
        });
    }

});
</script>

</body>
</html>
