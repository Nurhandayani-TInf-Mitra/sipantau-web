<?php
$daftarAbsensi = $daftarAbsensi ?? [];
$daftarKelas = $daftarKelas ?? [];
$daftarSiswa = $daftarSiswa ?? [];
$daftarJadwal = $daftarJadwal ?? [];
$daftarGuru = $daftarGuru ?? [];
$daftarMapel = $daftarMapel ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Data Absensi - SiPantau') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .absensi-page-container {
            max-width: 1500px;
            margin: 30px auto;
            padding: 0 22px 40px;
        }

        .absensi-page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 22px;
        }

        .absensi-heading-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .absensi-heading-icon {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #f0e8ff;
            color: #7041b8;
            font-size: 22px;
            flex-shrink: 0;
        }

        .absensi-heading-title h2 {
            margin: 0 0 5px;
            font-size: 23px;
        }

        .absensi-heading-title p {
            margin: 0;
            color: #777;
            font-size: 13px;
            line-height: 1.5;
        }

        .absensi-add-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 17px;
            border-radius: 8px;
            background: #e8f7ee;
            color: #16834a;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .absensi-card {
            padding: 22px;
            margin-bottom: 20px;
            background: #fff7fc;
            border: 1px solid #e9cfe5;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
        }

        .absensi-card-title {
            margin: 0 0 16px;
            font-size: 16px;
            font-weight: 700;
            color: #333;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .absensi-filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 16px;
        }

        .absensi-filter-item {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .absensi-filter-item label {
            font-size: 13px;
            font-weight: 600;
            color: #444;
        }

        .absensi-filter-item input,
        .absensi-filter-item select {
            width: 100%;
            min-height: 41px;
            box-sizing: border-box;
            padding: 9px 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            background: #fff;
            font-size: 13px;
        }

        .absensi-filter-item input:focus,
        .absensi-filter-item select:focus {
            outline: none;
            border-color: #9a72d0;
            box-shadow: 0 0 0 2px rgba(112,65,184,.1);
        }

        .absensi-filter-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .absensi-note {
            margin: 0;
            font-size: 12px;
            color: #777;
        }

        .absensi-warning {
            margin-top: 10px;
            padding: 10px 14px;
            border-radius: 8px;
            background: #fdeaea;
            color: #a72d2d;
            font-size: 12.5px;
            font-weight: 600;
            display: none;
        }

        .absensi-reset-filter {
            border: 0;
            background: transparent;
            color: #7041b8;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .absensi-jadwal-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
        }

        .absensi-info-box {
            padding: 12px 14px;
            border: 1px solid #e9cfe5;
            border-radius: 8px;
            background: #fff;
        }

        .absensi-info-box span {
            display: block;
            font-size: 11px;
            color: #777;
            margin-bottom: 4px;
        }

        .absensi-info-box strong {
            font-size: 13px;
            color: #333;
        }

        .absensi-search-row {
            display: flex;
            gap: 10px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .absensi-search-row input {
            flex: 1;
            min-width: 240px;
            max-width: 360px;
            min-height: 38px;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            background: #fff;
            font-size: 13px;
        }

        .absensi-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 12px;
        }

        .absensi-table {
            width: 100%;
            border: 1px solid #e9cfe5;
            border-collapse: collapse;
            min-width: 960px;
        }

        .absensi-table th,
        .absensi-table td {
            padding: 12px 11px;
            background: #fff;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 12px;
            vertical-align: middle;
        }

        .absensi-table th {
            background: #e9cfe5;
            color: #555;
            font-weight: 700;
            white-space: nowrap;
        }

        .absensi-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .absensi-badge.hadir {
            background: #e5f7ed;
            color: #16834a;
        }

        .absensi-badge.izin {
            background: #e8f2ff;
            color: #2463a6;
        }

        .absensi-badge.sakit {
            background: #fff3d9;
            color: #a66b0a;
        }

        .absensi-badge.alpa {
            background: #ffe8e8;
            color: #c03939;
        }

        .absensi-badge.belum {
            background: #f3f4f6;
            color: #555;
        }

        .absensi-action-group {
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .absensi-action-group a,
        .absensi-action-group button {
            min-height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 6px 9px;
            border: 0;
            border-radius: 6px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        .absensi-edit-btn {
            background: #fff2dc;
            color: #a66b0a;
        }

        .absensi-add-row-btn {
            background: #e8f7ee;
            color: #16834a;
        }

        .absensi-delete-btn {
            background: #ffe8e8;
            color: #c03939;
        }

        .absensi-empty-row {
            padding: 24px !important;
            text-align: center !important;
            color: #888;
        }

        .absensi-alert {
            padding: 12px 15px;
            margin-bottom: 16px;
            border-radius: 7px;
            font-size: 13px;
        }

        .absensi-alert.success {
            background: #e8f7ee;
            color: #176b3d;
        }

        .absensi-alert.error {
            background: #fdeaea;
            color: #a72d2d;
        }

        @media (max-width: 992px) {
            .absensi-jadwal-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 850px) {
            .absensi-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .absensi-page-container {
                padding: 0 13px 30px;
            }

            .absensi-page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .absensi-add-button {
                width: 100%;
            }

            .absensi-card {
                padding: 15px;
            }

            .absensi-filter-grid,
            .absensi-jadwal-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<header class="header admin-header tugas-page-header">
    <div class="brand">
        <img src="<?= base_url('assets/images/sipantau-logo.png') ?>" alt="Logo SiPantau">
        <div>
            <h1>SiPantau</h1>
            <p>Sistem Pemantauan Akademik dan Perilaku Siswa</p>
        </div>
    </div>

    <button type="button" class="hamburger-button" id="hamburgerButton"
        aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="adminMenu">
        <i class="bi bi-list"></i>
    </button>

    <nav class="admin-menu" id="adminMenu">
        <a href="<?= site_url('admin/dashboard') ?>"><i class="bi bi-house"></i> Dashboard</a>
        <a href="<?= site_url('admin/pengguna') ?>"><i class="bi bi-people"></i> Pengguna</a>
        <a href="<?= site_url('admin/siswa') ?>"><i class="bi bi-mortarboard"></i> Siswa</a>
        <a href="<?= site_url('admin/orang-tua') ?>"><i class="bi bi-person-hearts"></i> Orang Tua</a>
        <a href="<?= site_url('admin/guru') ?>"><i class="bi bi-person-workspace"></i> Guru</a>
        <a href="<?= site_url('admin/kelas') ?>"><i class="bi bi-building"></i> Kelas</a>
        <a href="<?= site_url('admin/mata-pelajaran') ?>"><i class="bi bi-book"></i> Mata Pelajaran</a>
        <a href="<?= site_url('admin/jadwal') ?>"><i class="bi bi-calendar-week"></i> Jadwal Mengajar</a>
        <a href="<?= site_url('admin/tugas') ?>"><i class="bi bi-journal-text"></i> Tugas</a>
        <a href="<?= site_url('admin/nilai') ?>"><i class="bi bi-bar-chart"></i> Nilai</a>
        <a href="<?= site_url('admin/absensi') ?>" class="active"><i class="bi bi-calendar-check"></i> Absensi</a>
        <a href="<?= site_url('admin/perilaku') ?>"><i class="bi bi-clipboard2-check"></i> Perilaku</a>
        <a href="<?= site_url('admin/profil') ?>"><i class="bi bi-person-circle"></i> Profil</a>
        <a href="<?= site_url('logout') ?>" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
</header>

<main class="dashboard-container absensi-page-container">

    <div class="absensi-page-heading">
        <div class="absensi-heading-title">
            <div class="absensi-heading-icon">
                <i class="bi bi-calendar-check"></i>
            </div>
            <div>
                <h2>Data Absensi Siswa</h2>
                <p>Kelola dan pantau kehadiran siswa berdasarkan guru, kelas, mata pelajaran, dan jadwal mengajar.</p>
            </div>
        </div>

        <a href="<?= site_url('admin/absensi/tambah?mode=massal') ?>" class="absensi-add-button">
            <i class="bi bi-plus-circle"></i>
            Tambah Absensi Massal
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="absensi-alert success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="absensi-alert error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <!-- Filter Absensi -->
    <section class="absensi-card">
        <h3 class="absensi-card-title"><i class="bi bi-funnel"></i> Filter Absensi</h3>

        <div class="absensi-filter-grid">
            <div class="absensi-filter-item">
                <label for="filterGuru">Guru</label>
                <select id="filterGuru">
                    <option value="">Semua Guru</option>
                </select>
            </div>

            <div class="absensi-filter-item">
                <label for="filterKelas">Kelas</label>
                <select id="filterKelas">
                    <option value="">Semua Kelas</option>
                </select>
            </div>

            <div class="absensi-filter-item">
                <label for="filterMapel">Mata Pelajaran</label>
                <select id="filterMapel">
                    <option value="">Semua Mata Pelajaran</option>
                </select>
            </div>

            <div class="absensi-filter-item">
                <label for="filterHari">Hari</label>
                <select id="filterHari">
                    <option value="">Semua Hari</option>
                </select>
            </div>

            <div class="absensi-filter-item">
                <label for="filterTanggal">Tanggal Absensi</label>
                <input type="date" id="filterTanggal">
            </div>

            <div class="absensi-filter-item">
                <label for="filterStatus">Status Kehadiran</label>
                <select id="filterStatus">
                    <option value="">Semua Status Kehadiran</option>
                    <option value="Hadir">Hadir</option>
                    <option value="Izin">Izin</option>
                    <option value="Sakit">Sakit</option>
                    <option value="Alpa">Alpa</option>
                    <option value="Belum Absen">Belum Absen</option>
                </select>
            </div>
        </div>

        <div class="absensi-filter-footer">
            <p class="absensi-note">Catatan: Jika hari dipilih, tanggal harus sesuai hari tersebut. Bila kelas dipilih, seluruh siswa kelas tetap ditampilkan.</p>
            <button type="button" class="absensi-reset-filter" id="resetFilterAbsensi">
                <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
            </button>
        </div>

        <div class="absensi-warning" id="peringatanHariTanggal"></div>
    </section>

    <!-- Informasi Jadwal Mengajar -->
    <section class="absensi-card">
        <h3 class="absensi-card-title"><i class="bi bi-calendar-event"></i> Informasi Jadwal Mengajar</h3>
        <div class="absensi-jadwal-grid">
            <div class="absensi-info-box">
                <span>Guru</span>
                <strong id="infoGuru">Semua Guru</strong>
            </div>
            <div class="absensi-info-box">
                <span>Kelas</span>
                <strong id="infoKelas">Semua Kelas</strong>
            </div>
            <div class="absensi-info-box">
                <span>Hari</span>
                <strong id="infoHari">Semua Hari</strong>
            </div>
            <div class="absensi-info-box">
                <span>Mata Pelajaran</span>
                <strong id="infoMapel">Semua Mata Pelajaran</strong>
            </div>
            <div class="absensi-info-box">
                <span>Jam Mengajar</span>
                <strong id="infoJam">-</strong>
            </div>
        </div>
    </section>

    <!-- Daftar Kehadiran Siswa -->
    <section class="absensi-card">
        <h3 class="absensi-card-title"><i class="bi bi-people"></i> Daftar Kehadiran Siswa</h3>

        <div class="absensi-search-row">
            <input type="text" id="cariSiswaAbsensi" placeholder="Masukkan nama atau NIS...">
            <button type="button" class="absensi-reset-filter" id="resetCariSiswa">
                <i class="bi bi-arrow-counterclockwise"></i> Reset Pencarian
            </button>
        </div>

        <div class="absensi-table-wrapper">
            <table class="absensi-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>Hari / Tanggal</th>
                        <th>Status Kehadiran</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelAbsensi"></tbody>
            </table>
        </div>
    </section>

</main>

<script>
const dataAbsensi = <?= json_encode($daftarAbsensi, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const dataKelas = <?= json_encode($daftarKelas, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const dataSiswa = <?= json_encode($daftarSiswa, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const dataJadwal = <?= json_encode($daftarJadwal, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const dataGuru = <?= json_encode($daftarGuru, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const dataMapel = <?= json_encode($daftarMapel, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const csrfTokenName = '<?= csrf_token() ?>';
const csrfTokenValue = '<?= csrf_hash() ?>';

const hamburgerButton = document.getElementById('hamburgerButton');
const adminMenu = document.getElementById('adminMenu');

hamburgerButton?.addEventListener('click', function () {
    const terbuka = adminMenu.classList.toggle('show');
    hamburgerButton.setAttribute('aria-expanded', terbuka);
    hamburgerButton.setAttribute('aria-label', terbuka ? 'Tutup menu navigasi' : 'Buka menu navigasi');
    hamburgerButton.querySelector('i').className = terbuka ? 'bi bi-x-lg' : 'bi bi-list';
});

document.addEventListener('click', function (event) {
    if (adminMenu && hamburgerButton && !adminMenu.contains(event.target) && !hamburgerButton.contains(event.target)) {
        adminMenu.classList.remove('show');
        hamburgerButton.setAttribute('aria-expanded', 'false');
        hamburgerButton.setAttribute('aria-label', 'Buka menu navigasi');
        hamburgerButton.querySelector('i').className = 'bi bi-list';
    }
});

const filterGuru = document.getElementById('filterGuru');
const filterKelas = document.getElementById('filterKelas');
const filterMapel = document.getElementById('filterMapel');
const filterHari = document.getElementById('filterHari');
const filterTanggal = document.getElementById('filterTanggal');
const filterStatus = document.getElementById('filterStatus');
const cariSiswaAbsensi = document.getElementById('cariSiswaAbsensi');
const peringatanHariTanggal = document.getElementById('peringatanHariTanggal');
const tabelAbsensi = document.getElementById('tabelAbsensi');

const urutanHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

function normalisasiHari(h) {
    if (!h) return '';
    const bersih = String(h).trim().toLowerCase();
    const cocok = urutanHari.find(item => item.toLowerCase() === bersih);
    return cocok || String(h).trim();
}

function namaHariDariTanggal(tglStr) {
    if (!tglStr) return '';
    const parts = tglStr.split('-');
    if (parts.length !== 3) return '';
    const dt = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
    if (Number.isNaN(dt.getTime())) return '';
    const mapHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    return mapHari[dt.getDay()] || '';
}

function isiOpsi(selectEl, placeholder, items, prevValue) {
    selectEl.innerHTML = '';
    const opt0 = document.createElement('option');
    opt0.value = '';
    opt0.textContent = placeholder;
    selectEl.appendChild(opt0);

    items.forEach(item => {
        const opt = document.createElement('option');
        opt.value = String(item.value);
        opt.textContent = item.label;
        selectEl.appendChild(opt);
    });

    if (prevValue && items.some(i => String(i.value) === String(prevValue))) {
        selectEl.value = String(prevValue);
    } else {
        selectEl.value = '';
    }
}

function jadwalSesuai(guruVal, kelasVal, mapelVal, hariVal) {
    return dataJadwal.filter(j => {
        const cocokGuru = !guruVal || String(j.guru?.idGuru ?? '') === guruVal;
        const cocokKelas = !kelasVal || String(j.kelas?.idKelas ?? '') === kelasVal;
        const cocokMapel = !mapelVal || String(j.mapel?.idMapel ?? '') === mapelVal;
        const cocokHari = !hariVal || normalisasiHari(j.hari) === normalisasiHari(hariVal);
        return cocokGuru && cocokKelas && cocokMapel && cocokHari;
    });
}

function sinkronkanPilihanFilter() {
    const prevGuru = filterGuru.value;
    const prevKelas = filterKelas.value;
    const prevMapel = filterMapel.value;
    const prevHari = filterHari.value;

    // 1. Opsi Guru
    const opsiGuru = dataGuru
        .map(g => ({ value: g.idGuru, label: g.namaGuru || '-' }))
        .sort((a, b) => a.label.localeCompare(b.label, 'id'));
    isiOpsi(filterGuru, 'Semua Guru', opsiGuru, prevGuru);
    const guruAktif = filterGuru.value;

    // 2. Opsi Kelas (sesuai jadwal guru jika guru dipilih)
    const jadwalGuru = guruAktif
        ? dataJadwal.filter(j => String(j.guru?.idGuru ?? '') === guruAktif)
        : dataJadwal;

    const mapKelas = new Map();
    if (!guruAktif) {
        dataKelas.forEach(k => {
            if (k.idKelas !== undefined && k.idKelas !== null && k.idKelas !== '') {
                mapKelas.set(String(k.idKelas), k.namaKelas || '-');
            }
        });
    }
    jadwalGuru.forEach(j => {
        if (j.kelas?.idKelas !== undefined && j.kelas?.idKelas !== null && j.kelas?.idKelas !== '') {
            mapKelas.set(String(j.kelas.idKelas), j.kelas.namaKelas || '-');
        }
    });
    const opsiKelas = Array.from(mapKelas.entries())
        .map(([value, label]) => ({ value, label }))
        .sort((a, b) => a.label.localeCompare(b.label, 'id'));
    isiOpsi(filterKelas, 'Semua Kelas', opsiKelas, prevKelas);
    const kelasAktif = filterKelas.value;

    // 3. Opsi Mata Pelajaran (sesuai jadwal guru jika guru dipilih)
    const mapMapel = new Map();
    if (!guruAktif) {
        dataMapel.forEach(m => {
            if (m.idMapel !== undefined && m.idMapel !== null && m.idMapel !== '') {
                mapMapel.set(String(m.idMapel), m.namaMapel || '-');
            }
        });
    }
    jadwalGuru.forEach(j => {
        if (j.mapel?.idMapel !== undefined && j.mapel?.idMapel !== null && j.mapel?.idMapel !== '') {
            mapMapel.set(String(j.mapel.idMapel), j.mapel.namaMapel || '-');
        }
    });
    const opsiMapel = Array.from(mapMapel.entries())
        .map(([value, label]) => ({ value, label }))
        .sort((a, b) => a.label.localeCompare(b.label, 'id'));
    isiOpsi(filterMapel, 'Semua Mata Pelajaran', opsiMapel, prevMapel);
    const mapelAktif = filterMapel.value;

    // 4. Opsi Hari (selalu ambil dari jadwal yang cocok dengan guru dan/atau mapel yang dipilih)
    let jadwalHari = dataJadwal;
    if (guruAktif) {
        jadwalHari = jadwalHari.filter(j => String(j.guru?.idGuru ?? '') === guruAktif);
    }
    if (mapelAktif) {
        jadwalHari = jadwalHari.filter(j => String(j.mapel?.idMapel ?? '') === mapelAktif);
    }
    if (kelasAktif) {
        const jadwalDenganKelas = jadwalHari.filter(j => String(j.kelas?.idKelas ?? '') === kelasAktif);
        if (jadwalDenganKelas.length > 0) {
            jadwalHari = jadwalDenganKelas;
        }
    }

    const setHari = new Set();
    if (!guruAktif && !mapelAktif && !kelasAktif) {
        urutanHari.forEach(h => setHari.add(h));
    } else {
        jadwalHari.forEach(j => {
            const hNorm = normalisasiHari(j.hari);
            if (hNorm) setHari.add(hNorm);
        });
    }

    const opsiHari = Array.from(setHari)
        .sort((a, b) => urutanHari.indexOf(a) - urutanHari.indexOf(b))
        .map(h => ({ value: h, label: h }));
    isiOpsi(filterHari, 'Semua Hari', opsiHari, prevHari);
}

function validasiHariDanTanggal() {
    const hariDipilih = normalisasiHari(filterHari.value);
    const tanggalDipilih = filterTanggal.value;

    if (hariDipilih && tanggalDipilih) {
        const hariDariTgl = normalisasiHari(namaHariDariTanggal(tanggalDipilih));
        if (hariDariTgl && hariDariTgl !== hariDipilih) {
            peringatanHariTanggal.style.display = 'block';
            peringatanHariTanggal.textContent =
                `Tanggal ${tanggalDipilih} adalah hari ${hariDariTgl}, tidak sesuai dengan hari ${hariDipilih} yang dipilih.`;
            return false;
        }
    }

    peringatanHariTanggal.style.display = 'none';
    peringatanHariTanggal.textContent = '';
    return true;
}

function perbaruiInfoJadwal(cocokJadwal) {
    document.getElementById('infoGuru').textContent =
        filterGuru.selectedIndex > 0 ? filterGuru.options[filterGuru.selectedIndex].text : 'Semua Guru';
    document.getElementById('infoKelas').textContent =
        filterKelas.selectedIndex > 0 ? filterKelas.options[filterKelas.selectedIndex].text : 'Semua Kelas';
    document.getElementById('infoHari').textContent =
        filterHari.value || 'Semua Hari';
    document.getElementById('infoMapel').textContent =
        filterMapel.selectedIndex > 0 ? filterMapel.options[filterMapel.selectedIndex].text : 'Semua Mata Pelajaran';

    const jamUnik = Array.from(new Set(cocokJadwal.map(j => j.jam).filter(Boolean)));
    document.getElementById('infoJam').textContent =
        jamUnik.length === 1 ? jamUnik[0] : (jamUnik.length > 1 ? jamUnik.join(', ') : '-');
}

function renderTabelAbsensi() {
    sinkronkanPilihanFilter();
    const tanggalValid = validasiHariDanTanggal();

    const guruVal = filterGuru.value;
    const kelasVal = filterKelas.value;
    const mapelVal = filterMapel.value;
    const hariVal = normalisasiHari(filterHari.value);
    const tanggalVal = filterTanggal.value;
    const statusVal = filterStatus.value;
    const keyword = cariSiswaAbsensi.value.toLowerCase().trim();

    const jadwalCocok = jadwalSesuai(guruVal, kelasVal, mapelVal, hariVal);
    perbaruiInfoJadwal(jadwalCocok);

    if (!tanggalValid) {
        tabelAbsensi.innerHTML = `
            <tr>
                <td colspan="10" class="absensi-empty-row">
                    Sesuaikan tanggal absensi dengan hari yang dipilih untuk menampilkan data.
                </td>
            </tr>`;
        return;
    }

    const absensiCocok = dataAbsensi.filter(item => {
        const j = item.jadwal || {};
        const s = item.siswa || {};
        const idGuru = String(j.guru?.idGuru ?? '');
        const idKelas = String(j.kelas?.idKelas ?? s.kelas?.idKelas ?? '');
        const idMapel = String(j.mapel?.idMapel ?? '');
        const hari = normalisasiHari(j.hari);
        const tgl = String(item.tanggal ?? '');
        const status = String(item.status ?? '');

        if (guruVal && idGuru !== guruVal) return false;
        if (kelasVal && idKelas !== kelasVal) return false;
        if (mapelVal && idMapel !== mapelVal) return false;
        if (hariVal && hari !== hariVal) return false;
        if (tanggalVal && tgl !== tanggalVal) return false;
        if (statusVal && status !== statusVal) return false;
        return true;
    });

    const barisGabungan = [];
    const nisSudahMasuk = new Set();

    absensiCocok.forEach(item => {
        const j = item.jadwal || {};
        const s = item.siswa || {};
        const nis = String(s.nis ?? '');
        nisSudahMasuk.add(nis);

        barisGabungan.push({
            idAbsen: item.idAbsen ?? '',
            nis,
            namaSiswa: s.namaSiswa || '-',
            idKelas: String(j.kelas?.idKelas ?? s.kelas?.idKelas ?? ''),
            namaKelas: j.kelas?.namaKelas || s.kelas?.namaKelas || '-',
            idJadwal: j.idJadwal ?? '',
            namaGuru: j.guru?.namaGuru || '-',
            namaMapel: j.mapel?.namaMapel || '-',
            hari: normalisasiHari(j.hari) || '-',
            tanggal: item.tanggal || '-',
            status: item.status || 'Belum Absen',
            keterangan: item.keterangan || '-'
        });
    });

    const adaFilterAktif = Boolean(guruVal || kelasVal || mapelVal || hariVal || tanggalVal || statusVal);
    if (adaFilterAktif && kelasVal) {
        const siswaKelas = dataSiswa.filter(s => String(s.kelas?.idKelas ?? '') === kelasVal);
        const infoJadwalAcuan = jadwalCocok[0] || {};
        const guruAcuan = infoJadwalAcuan.guru?.namaGuru ||
            (filterGuru.selectedIndex > 0 ? filterGuru.options[filterGuru.selectedIndex].text : '-');
        const mapelAcuan = infoJadwalAcuan.mapel?.namaMapel ||
            (filterMapel.selectedIndex > 0 ? filterMapel.options[filterMapel.selectedIndex].text : '-');
        const hariAcuan = normalisasiHari(infoJadwalAcuan.hari) || hariVal || normalisasiHari(namaHariDariTanggal(tanggalVal)) || '-';
        const tanggalAcuan = tanggalVal || '-';

        siswaKelas.forEach(s => {
            const nis = String(s.nis ?? '');
            if (nisSudahMasuk.has(nis)) return;
            if (statusVal && statusVal !== 'Belum Absen') return;

            barisGabungan.push({
                idAbsen: '',
                nis,
                namaSiswa: s.namaSiswa || '-',
                idKelas: kelasVal,
                namaKelas: s.kelas?.namaKelas || '-',
                idJadwal: infoJadwalAcuan.idJadwal ?? '',
                namaGuru: guruAcuan,
                namaMapel: mapelAcuan,
                hari: hariAcuan,
                tanggal: tanggalAcuan,
                status: 'Belum Absen',
                keterangan: '-'
            });
        });
    }

    const hasilAkhir = barisGabungan.filter(row => {
        if (!keyword) return true;
        return row.nis.toLowerCase().includes(keyword) || row.namaSiswa.toLowerCase().includes(keyword);
    });

    if (hasilAkhir.length === 0) {
        tabelAbsensi.innerHTML = `
            <tr>
                <td colspan="10" class="absensi-empty-row">
                    Tidak ada data yang sesuai dengan filter.
                </td>
            </tr>`;
        return;
    }

    tabelAbsensi.innerHTML = hasilAkhir.map((row, idx) => {
        const stLower = String(row.status || '').toLowerCase();
        const badgeClass = stLower === 'belum absen' ? 'belum' : stLower;

        const tambahUrl = `<?= site_url('admin/absensi/tambah') ?>?mode=tunggal&nis=${encodeURIComponent(row.nis)}&kelas=${encodeURIComponent(row.idKelas)}&idJadwal=${encodeURIComponent(row.idJadwal)}${row.tanggal && row.tanggal !== '-' ? '&tanggal=' + encodeURIComponent(row.tanggal) : ''}`;

        const aksiHtml = row.idAbsen
            ? `<div class="absensi-action-group">
                    <a class="absensi-edit-btn" href="<?= site_url('admin/absensi/edit') ?>/${encodeURIComponent(row.idAbsen)}">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <form action="<?= site_url('admin/absensi/hapus') ?>/${encodeURIComponent(row.idAbsen)}" method="post"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data absensi ini?')">
                        <input type="hidden" name="${csrfTokenName}" value="${csrfTokenValue}">
                        <button type="submit" class="absensi-delete-btn">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
               </div>`
            : `<div class="absensi-action-group">
                    <a class="absensi-add-row-btn" href="${tambahUrl}">
                        <i class="bi bi-plus-circle"></i> Input Absen
                    </a>
               </div>`;

        return `
            <tr>
                <td>${idx + 1}</td>
                <td>${row.nis}</td>
                <td><strong>${row.namaSiswa}</strong></td>
                <td>${row.namaKelas}</td>
                <td>${row.namaGuru}</td>
                <td>${row.namaMapel}</td>
                <td>${row.hari} / ${row.tanggal}</td>
                <td><span class="absensi-badge ${badgeClass}">${row.status}</span></td>
                <td>${row.keterangan}</td>
                <td>${aksiHtml}</td>
            </tr>`;
    }).join('');
}

[filterGuru, filterKelas, filterMapel, filterHari, filterTanggal, filterStatus].forEach(el => {
    el?.addEventListener('change', renderTabelAbsensi);
});
cariSiswaAbsensi?.addEventListener('input', renderTabelAbsensi);

document.getElementById('resetFilterAbsensi')?.addEventListener('click', function () {
    filterGuru.value = '';
    filterKelas.value = '';
    filterMapel.value = '';
    filterHari.value = '';
    filterTanggal.value = '';
    filterStatus.value = '';
    renderTabelAbsensi();
});

document.getElementById('resetCariSiswa')?.addEventListener('click', function () {
    cariSiswaAbsensi.value = '';
    renderTabelAbsensi();
});

renderTabelAbsensi();
</script>

</body>
</html>