<?php
$mode = $mode ?? 'massal';
$nisTerpilih = $nisTerpilih ?? '';
$kelasTerpilih = $kelasTerpilih ?? '';
$idJadwalTerpilih = $idJadwalTerpilih ?? '';
$tanggalTerpilih = $tanggalTerpilih ?? date('Y-m-d');
$daftarKelas = $daftarKelas ?? [];
$daftarSiswa = $daftarSiswa ?? [];
$daftarJadwal = $daftarJadwal ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Tambah Absensi - SiPantau') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .absensi-page-container {
            max-width: 1450px;
            margin: 30px auto;
            padding: 0 22px 40px;
        }

        .absensi-page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 22px;
            flex-wrap: wrap;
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
            margin: 0 0 4px;
            font-size: 23px;
        }

        .absensi-heading-title p {
            margin: 0;
            color: #777;
            font-size: 13px;
        }

        .absensi-back-button {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-height: 40px;
            padding: 9px 15px;
            border-radius: 8px;
            background: #f3f0f7;
            color: #553488;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .absensi-card {
            padding: 22px;
            background: #fff7fc;
            border: 1px solid #e9cfe5;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
        }

        .absensi-section-label {
            margin: 0 0 14px;
            font-size: 15px;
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
            margin-bottom: 14px;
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

        .absensi-filter-item select,
        .absensi-filter-item input {
            width: 100%;
            min-height: 41px;
            box-sizing: border-box;
            padding: 9px 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            background: #fff;
            font-size: 13px;
        }

        .absensi-filter-item select:focus,
        .absensi-filter-item input:focus {
            outline: none;
            border-color: #9a72d0;
            box-shadow: 0 0 0 2px rgba(112,65,184,.1);
        }

        .absensi-filter-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .absensi-jadwal-info {
            font-size: 12.5px;
            color: #555;
            background: #fff;
            border: 1px solid #e9cfe5;
            padding: 8px 12px;
            border-radius: 8px;
        }

        .absensi-reset-btn {
            border: 0;
            background: transparent;
            color: #7041b8;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .absensi-warning {
            margin-bottom: 16px;
            padding: 10px 14px;
            border-radius: 8px;
            background: #fdeaea;
            color: #a72d2d;
            font-size: 12.5px;
            font-weight: 600;
            display: none;
        }

        .absensi-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .absensi-table {
            width: 100%;
            border: 1px solid #e9cfe5;
            border-collapse: collapse;
            min-width: 780px;
        }

        .absensi-table th,
        .absensi-table td {
            padding: 10px 11px;
            background: #fff;
            border-bottom: 1px solid #eee;
            font-size: 12.5px;
            vertical-align: middle;
        }

        .absensi-table th {
            background: #e9cfe5;
            color: #555;
            font-weight: 700;
            text-align: left;
        }

        .absensi-table select,
        .absensi-table input[type="text"] {
            width: 100%;
            min-height: 36px;
            padding: 6px 9px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 12.5px;
            box-sizing: border-box;
        }

        .absensi-submit-row {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .absensi-submit-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-height: 42px;
            padding: 10px 20px;
            border: 0;
            border-radius: 8px;
            background: #7041b8;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .absensi-alert {
            padding: 12px 15px;
            margin-bottom: 16px;
            border-radius: 7px;
            font-size: 13px;
        }

        .absensi-alert.error {
            background: #fdeaea;
            color: #a72d2d;
        }

        @media (max-width: 850px) {
            .absensi-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .absensi-filter-grid {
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
                <i class="bi bi-plus-circle"></i>
            </div>
            <div>
                <h2><?= $mode === 'massal' ? 'Tambah Absensi Massal' : 'Input Absensi Siswa' ?></h2>
                <p>Filter berdasarkan guru, kelas, mata pelajaran, hari, tanggal, dan jam mata pelajaran.</p>
            </div>
        </div>

        <a href="<?= site_url('admin/absensi') ?>" class="absensi-back-button">
            <i class="bi bi-arrow-left"></i> Kembali ke Data Absensi
        </a>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="absensi-alert error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <section class="absensi-card">
        <form action="<?= site_url('admin/absensi/simpan') ?>" method="post" id="formTambahAbsensi">
            <?= csrf_field() ?>
            <input type="hidden" name="mode" value="<?= esc($mode) ?>">
            <input type="hidden" name="idJadwal" id="idJadwalTerpilih" value="<?= esc($idJadwalTerpilih) ?>">

            <h3 class="absensi-section-label">
                <i class="bi bi-funnel"></i> Filter Jadwal &amp; Kehadiran
            </h3>

            <div class="absensi-filter-grid">
                <div class="absensi-filter-item">
                    <label for="filterGuru">Guru</label>
                    <select id="filterGuru">
                        <option value="">-- Pilih Guru --</option>
                    </select>
                </div>

                <div class="absensi-filter-item">
                    <label for="filterKelas">Kelas</label>
                    <select id="filterKelas">
                        <option value="">-- Pilih Kelas --</option>
                    </select>
                </div>

                <div class="absensi-filter-item">
                    <label for="filterMapel">Mata Pelajaran</label>
                    <select id="filterMapel">
                        <option value="">-- Pilih Mata Pelajaran --</option>
                    </select>
                </div>

                <div class="absensi-filter-item">
                    <label for="filterHari">Hari</label>
                    <select id="filterHari">
                        <option value="">-- Pilih Hari --</option>
                    </select>
                </div>

                <div class="absensi-filter-item">
                    <label for="filterTanggal">Tanggal</label>
                    <input type="date" name="tanggal" id="filterTanggal"
                        value="<?= esc($tanggalTerpilih ?: date('Y-m-d')) ?>" required>
                </div>

                <div class="absensi-filter-item">
                    <label for="filterJam">Jam Mata Pelajaran</label>
                    <select id="filterJam">
                        <option value="">-- Pilih Jam --</option>
                    </select>
                </div>
            </div>

            <div class="absensi-filter-meta">
                <div class="absensi-jadwal-info" id="statusJadwalTerpilih">
                    Jadwal terpilih: <strong>Belum lengkap</strong>
                </div>
                <button type="button" class="absensi-reset-btn" id="resetFilterJadwal">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
                </button>
            </div>

            <div class="absensi-warning" id="peringatanHariTanggal"></div>

            <div class="absensi-table-wrapper">
                <table class="absensi-table">
                    <thead>
                        <tr>
                            <th style="width: 45px;">Pilih</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th style="width: 150px;">Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftarSiswa as $siswa): ?>
                            <?php
                            $nis = (string) ($siswa['nis'] ?? '');
                            $namaSiswa = $siswa['namaSiswa'] ?? '-';
                            $idKelasS = (string) ($siswa['kelas']['idKelas'] ?? '');
                            $namaKelasS = $siswa['kelas']['namaKelas'] ?? '-';
                            $terpilih = ($mode === 'tunggal' && $nisTerpilih !== '' && $nis === $nisTerpilih);
                            if ($mode === 'tunggal' && $nisTerpilih !== '' && !$terpilih) {
                                continue;
                            }
                            ?>
                            <tr class="baris-siswa-absen" data-kelas="<?= esc($idKelasS) ?>">
                                <td>
                                    <input type="checkbox" name="nis[]" value="<?= esc($nis) ?>"
                                        <?= ($mode === 'massal' || $terpilih) ? 'checked' : '' ?>>
                                </td>
                                <td><?= esc($nis) ?></td>
                                <td><strong><?= esc($namaSiswa) ?></strong></td>
                                <td><?= esc($namaKelasS) ?></td>
                                <td>
                                    <select name="status[<?= esc($nis) ?>]">
                                        <option value="">-- Lewati --</option>
                                        <option value="Hadir" <?= $terpilih ? 'selected' : '' ?>>Hadir</option>
                                        <option value="Izin">Izin</option>
                                        <option value="Sakit">Sakit</option>
                                        <option value="Alpa">Alpa</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="keterangan[<?= esc($nis) ?>]"
                                        placeholder="Opsional...">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="absensi-submit-row">
                <button type="submit" class="absensi-submit-btn">
                    <i class="bi bi-save"></i> Simpan Absensi
                </button>
            </div>
        </form>
    </section>
</main>

<script>
const dataJadwal = <?= json_encode($daftarJadwal, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const dataKelas = <?= json_encode($daftarKelas, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

const hamburgerButton = document.getElementById('hamburgerButton');
const adminMenu = document.getElementById('adminMenu');

hamburgerButton?.addEventListener('click', function () {
    const terbuka = adminMenu.classList.toggle('show');
    hamburgerButton.setAttribute('aria-expanded', terbuka);
    hamburgerButton.querySelector('i').className = terbuka ? 'bi bi-x-lg' : 'bi bi-list';
});

const filterGuru = document.getElementById('filterGuru');
const filterKelas = document.getElementById('filterKelas');
const filterMapel = document.getElementById('filterMapel');
const filterHari = document.getElementById('filterHari');
const filterTanggal = document.getElementById('filterTanggal');
const filterJam = document.getElementById('filterJam');
const idJadwalInput = document.getElementById('idJadwalTerpilih');
const statusJadwalEl = document.getElementById('statusJadwalTerpilih');
const peringatanEl = document.getElementById('peringatanHariTanggal');
const barisSiswa = Array.from(document.querySelectorAll('.baris-siswa-absen'));

const urutanHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

function normalisasiHari(h) {
    if (!h) return '';
    const bersih = String(h).trim().toLowerCase();
    return urutanHari.find(item => item.toLowerCase() === bersih) || String(h).trim();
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

function isiSelect(el, placeholder, opsi, nilaiSebelumnya) {
    el.innerHTML = '';
    const opt0 = document.createElement('option');
    opt0.value = '';
    opt0.textContent = placeholder;
    el.appendChild(opt0);

    opsi.forEach(item => {
        const opt = document.createElement('option');
        opt.value = String(item.value);
        opt.textContent = item.label;
        el.appendChild(opt);
    });

    if (nilaiSebelumnya && opsi.some(o => String(o.value) === String(nilaiSebelumnya))) {
        el.value = String(nilaiSebelumnya);
    } else {
        el.value = '';
    }
}

function jadwalTersaring(sampaiLevel) {
    const g = filterGuru.value;
    const k = filterKelas.value;
    const m = filterMapel.value;
    const h = normalisasiHari(filterHari.value);
    const j = filterJam.value;

    return dataJadwal.filter(item => {
        if (sampaiLevel >= 1 && g && String(item.guru?.idGuru ?? '') !== g) return false;
        if (sampaiLevel >= 2 && k && String(item.kelas?.idKelas ?? '') !== k) return false;
        if (sampaiLevel >= 3 && m && String(item.mapel?.idMapel ?? '') !== m) return false;
        if (sampaiLevel >= 4 && h && normalisasiHari(item.hari) !== h) return false;
        if (sampaiLevel >= 5 && j && String(item.jam ?? '') !== j) return false;
        return true;
    });
}

function sinkronkanFilterJadwal() {
    const prevGuru = filterGuru.value;
    const prevKelas = filterKelas.value;
    const prevMapel = filterMapel.value;
    const prevHari = normalisasiHari(filterHari.value);
    const prevJam = filterJam.value;

    // 1. Guru dari jadwal
    const mapGuru = new Map();
    dataJadwal.forEach(item => {
        if (item.guru?.idGuru !== undefined && item.guru?.idGuru !== null) {
            mapGuru.set(String(item.guru.idGuru), item.guru.namaGuru || '-');
        }
    });
    const opsiGuru = Array.from(mapGuru.entries())
        .map(([value, label]) => ({ value, label }))
        .sort((a, b) => a.label.localeCompare(b.label, 'id'));
    isiSelect(filterGuru, '-- Pilih Guru --', opsiGuru, prevGuru);

    // 2. Kelas dari jadwal (disesuaikan guru jika dipilih)
    const jLevel1 = jadwalTersaring(1);
    const mapKelas = new Map();
    jLevel1.forEach(item => {
        if (item.kelas?.idKelas !== undefined && item.kelas?.idKelas !== null) {
            mapKelas.set(String(item.kelas.idKelas), item.kelas.namaKelas || '-');
        }
    });
    const opsiKelas = Array.from(mapKelas.entries())
        .map(([value, label]) => ({ value, label }))
        .sort((a, b) => a.label.localeCompare(b.label, 'id'));
    isiSelect(filterKelas, '-- Pilih Kelas --', opsiKelas, prevKelas);

    // 3. Mata Pelajaran dari jadwal (disesuaikan guru & kelas)
    const jLevel2 = jadwalTersaring(2);
    const mapMapel = new Map();
    jLevel2.forEach(item => {
        if (item.mapel?.idMapel !== undefined && item.mapel?.idMapel !== null) {
            mapMapel.set(String(item.mapel.idMapel), item.mapel.namaMapel || '-');
        }
    });
    const opsiMapel = Array.from(mapMapel.entries())
        .map(([value, label]) => ({ value, label }))
        .sort((a, b) => a.label.localeCompare(b.label, 'id'));
    isiSelect(filterMapel, '-- Pilih Mata Pelajaran --', opsiMapel, prevMapel);

    // 4. Hari dari jadwal (disesuaikan guru, kelas, & mapel)
    const jLevel3 = jadwalTersaring(3);
    const setHari = new Set();
    jLevel3.forEach(item => {
        const hNorm = normalisasiHari(item.hari);
        if (hNorm) setHari.add(hNorm);
    });
    const opsiHari = Array.from(setHari)
        .sort((a, b) => urutanHari.indexOf(a) - urutanHari.indexOf(b))
        .map(h => ({ value: h, label: h }));
    isiSelect(filterHari, '-- Pilih Hari --', opsiHari, prevHari);

    // 5. Jam Mata Pelajaran dari jadwal (disesuaikan guru, kelas, mapel, & hari)
    const jLevel4 = jadwalTersaring(4);
    const setJam = new Set();
    jLevel4.forEach(item => {
        if (item.jam) setJam.add(String(item.jam));
    });
    const opsiJam = Array.from(setJam)
        .sort((a, b) => a.localeCompare(b))
        .map(jam => ({ value: jam, label: jam }));
    isiSelect(filterJam, '-- Pilih Jam --', opsiJam, prevJam);

    // Tentukan idJadwal yang cocok
    const kandidatJadwal = jadwalTersaring(5);
    if (kandidatJadwal.length === 1) {
        idJadwalInput.value = String(kandidatJadwal[0].idJadwal ?? '');
        statusJadwalEl.innerHTML = `Jadwal terpilih: <strong>#${idJadwalInput.value} (${kandidatJadwal[0].hari}, ${kandidatJadwal[0].jam})</strong>`;
    } else {
        idJadwalInput.value = '';
        statusJadwalEl.innerHTML = kandidatJadwal.length > 1
            ? `Jadwal terpilih: <strong>Pilih jam mata pelajaran untuk memperjelas (${kandidatJadwal.length} jadwal cocok)</strong>`
            : `Jadwal terpilih: <strong>Belum lengkap</strong>`;
    }

    // Validasi hari & tanggal
    const hariDipilih = normalisasiHari(filterHari.value);
    const tglDipilih = filterTanggal.value;
    if (hariDipilih && tglDipilih) {
        const hariTgl = namaHariDariTanggal(tglDipilih);
        if (hariTgl && hariTgl !== hariDipilih) {
            peringatanEl.style.display = 'block';
            peringatanEl.textContent =
                `Tanggal ${tglDipilih} adalah hari ${hariTgl}, tidak sesuai dengan hari ${hariDipilih} yang dipilih.`;
        } else {
            peringatanEl.style.display = 'none';
            peringatanEl.textContent = '';
        }
    } else {
        peringatanEl.style.display = 'none';
        peringatanEl.textContent = '';
    }

    // Filter baris siswa berdasarkan kelas terpilih
    const kelasAktif = filterKelas.value;
    barisSiswa.forEach(tr => {
        tr.style.display = (!kelasAktif || tr.dataset.kelas === kelasAktif) ? '' : 'none';
    });
}

// Pra-isi dari parameter URL bila ada (misal dari tombol Input Absen pada baris siswa)
(function inisialisasiAwal() {
    const idJadwalAwal = '<?= esc($idJadwalTerpilih) ?>';
    const kelasAwal = '<?= esc($kelasTerpilih) ?>';

    sinkronkanFilterJadwal();

    if (idJadwalAwal) {
        const found = dataJadwal.find(j => String(j.idJadwal ?? '') === idJadwalAwal);
        if (found) {
            filterGuru.value = String(found.guru?.idGuru ?? '');
            sinkronkanFilterJadwal();
            filterKelas.value = String(found.kelas?.idKelas ?? '');
            sinkronkanFilterJadwal();
            filterMapel.value = String(found.mapel?.idMapel ?? '');
            sinkronkanFilterJadwal();
            filterHari.value = normalisasiHari(found.hari ?? '');
            sinkronkanFilterJadwal();
            filterJam.value = String(found.jam ?? '');
            sinkronkanFilterJadwal();
        }
    } else if (kelasAwal) {
        filterKelas.value = kelasAwal;
        sinkronkanFilterJadwal();
    }
})();

[filterGuru, filterKelas, filterMapel, filterHari, filterTanggal, filterJam].forEach(el => {
    el?.addEventListener('change', sinkronkanFilterJadwal);
});

document.getElementById('resetFilterJadwal')?.addEventListener('click', function () {
    filterGuru.value = '';
    filterKelas.value = '';
    filterMapel.value = '';
    filterHari.value = '';
    filterJam.value = '';
    sinkronkanFilterJadwal();
});

document.getElementById('formTambahAbsensi')?.addEventListener('submit', function (e) {
    if (!idJadwalInput.value) {
        e.preventDefault();
        alert('Lengkapi filter Guru, Kelas, Mata Pelajaran, Hari, dan Jam Mata Pelajaran hingga jadwal terpilih.');
        return;
    }

    const hariDipilih = normalisasiHari(filterHari.value);
    const tglDipilih = filterTanggal.value;
    if (hariDipilih && tglDipilih) {
        const hariTgl = namaHariDariTanggal(tglDipilih);
        if (hariTgl && hariTgl !== hariDipilih) {
            e.preventDefault();
            alert(`Tanggal ${tglDipilih} adalah hari ${hariTgl}, tidak sesuai dengan hari ${hariDipilih}.`);
        }
    }
});
</script>

</body>
</html>