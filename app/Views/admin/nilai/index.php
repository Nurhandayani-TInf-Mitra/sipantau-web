<?php
$barisNilai = $barisNilai ?? [];
$daftarGuru = $daftarGuru ?? [];
$daftarJadwal = $daftarJadwal ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Nilai - SiPantau</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .nilai-page-container {
            max-width: 1500px;
            margin: 30px auto;
            padding: 0 22px 40px;
        }

        .nilai-page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 22px;
        }

        .nilai-heading-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nilai-heading-icon {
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

        .nilai-heading-title h2 {
            margin: 0 0 5px;
            font-size: 23px;
        }

        .nilai-heading-title p {
            margin: 0;
            color: #777;
            font-size: 13px;
            line-height: 1.5;
        }

        .nilai-add-button {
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

        .nilai-add-button:hover {
            background: #e8f7ee;
        }

        .nilai-card {
            padding: 22px;
            background: #fff7fc;
            border: 1px solid #e9cfe5;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
        }

        .nilai-statistics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .nilai-stat-card {
            padding: 16px 18px;
            border: 1px solid #eee;
            border-radius: 10px;
            background: #fff;
        }

        .nilai-stat-card span {
            display: block;
            color: #777;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .nilai-stat-card strong {
            font-size: 23px;
            color: #333;
        }

        .nilai-stat-card.sudah strong {
            color: #16834a;
        }

        .nilai-stat-card.belum strong {
            color: #d18a18;
        }

        .nilai-filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .nilai-filter-item {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .nilai-filter-item label {
            font-size: 13px;
            font-weight: 600;
            color: #444;
        }

        .nilai-filter-item input,
        .nilai-filter-item select {
            width: 100%;
            min-height: 41px;
            box-sizing: border-box;
            padding: 9px 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            background: #fff;
            font-size: 13px;
        }

        .nilai-filter-item input:focus,
        .nilai-filter-item select:focus {
            outline: none;
            border-color: #9a72d0;
            box-shadow: 0 0 0 2px rgba(112,65,184,.1);
        }

        .nilai-filter-actions {
            display: flex;
            justify-content: flex-end;
            margin: -3px 0 16px;
        }

        .nilai-reset-filter {
            border: 0;
            background: transparent;
            color: #7041b8;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
        }

        .nilai-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 12px;
        }

        .nilai-table {
            width: 100%;
            border: 1px solid #e9cfe5;
            border-collapse: collapse;
            min-width: 1050px;
        }

        .nilai-table th,
        .nilai-table td {
            padding: 12px 11px;
            background: #fff;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 12px;
            vertical-align: middle;
        }

        .nilai-table th {
            background: #e9cfe5;
            color: #555;
            font-weight: 700;
            white-space: nowrap;
        }

        .nilai-table tbody tr:hover {
            background: #fff;
            border-radius: 14px;
        }

        .nilai-status {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .nilai-status.sudah {
            background: #e5f7ed;
            color: #16834a;
        }

        .nilai-status.belum {
            background: #fff3d9;
            color: #a66b0a;
        }

        .nilai-action-group {
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .nilai-action-group a,
        .nilai-action-group button {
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

        .nilai-detail-button {
            background: #e8f2ff;
            color: #2463a6;
        }

        .nilai-edit-button {
            background: #fff2dc;
            color: #a66b0a;
        }

        .nilai-delete-button {
            background: #ffe8e8;
            color: #c03939;
        }

        .nilai-add-row-button {
            background: #e8f7ee;
            color: #16834a;
        }

        .nilai-empty-row {
            padding: 25px !important;
            text-align: center !important;
            color: #888;
        }

        .nilai-alert {
            padding: 12px 15px;
            margin-bottom: 16px;
            border-radius: 7px;
            font-size: 13px;
        }

        .nilai-alert.success {
            background: #e8f7ee;
            color: #176b3d;
        }

        .nilai-alert.error {
            background: #fdeaea;
            color: #a72d2d;
        }

        @media(max-width: 850px) {
            .nilai-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 600px) {
            .nilai-page-container {
                padding: 0 13px 30px;
            }

            .nilai-page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .nilai-add-button {
                width: 100%;
            }

            .nilai-card {
                padding: 15px;
            }

            .nilai-filter-grid,
            .nilai-statistics {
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
        <a href="<?= site_url('admin/nilai') ?>" class="active"><i class="bi bi-bar-chart"></i> Nilai</a>
        <a href="<?= site_url('admin/absensi') ?>"><i class="bi bi-calendar-check"></i> Absensi</a>
        <a href="<?= site_url('admin/perilaku') ?>"><i class="bi bi-clipboard2-check"></i> Perilaku</a>
        <a href="<?= site_url('admin/profil') ?>"><i class="bi bi-person-circle"></i> Profil</a>
        <a href="<?= site_url('logout') ?>" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
</header>

<main class="dashboard-container nilai-page-container">

    <div class="nilai-page-heading">
        <div class="nilai-heading-title">
            <div class="nilai-heading-icon">
                <i class="bi bi-bar-chart-line-fill"></i>
            </div>
            <div>
                <h2>Data Nilai Siswa</h2>
                <p>Kelola dan pantau nilai siswa berdasarkan guru, kelas, mata pelajaran, dan tugas.</p>
            </div>
        </div>

        <a href="<?= site_url('admin/nilai/tambah?mode=massal') ?>" class="nilai-add-button">
            <i class="bi bi-plus-circle"></i>
            Tambah Nilai
        </a>
    </div>

    <section class="nilai-card">

        <?php if (session()->getFlashdata('success')): ?>
            <div class="nilai-alert success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="nilai-alert error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <div class="nilai-statistics">
            <div class="nilai-stat-card">
                <span>Total Data Siswa dan Tugas</span>
                <strong id="jumlahTotal">0</strong>
            </div>
            <div class="nilai-stat-card sudah">
                <span>Sudah Dinilai</span>
                <strong id="jumlahSudah">0</strong>
            </div>
            <div class="nilai-stat-card belum">
                <span>Belum Dinilai</span>
                <strong id="jumlahBelum">0</strong>
            </div>
        </div>

        <div class="nilai-filter-grid">

            <div class="nilai-filter-item">
                <label for="filterGuru">Guru</label>
                <select id="filterGuru">
                    <option value="">Semua Guru</option>
                </select>
            </div>

            <div class="nilai-filter-item">
                <label for="filterKelas">Kelas</label>
                <select id="filterKelas" disabled>
                    <option value="">Semua Kelas</option>
                </select>
            </div>

            <div class="nilai-filter-item">
                <label for="filterMapel">Mata Pelajaran</label>
                <select id="filterMapel" disabled>
                    <option value="">Semua Mata Pelajaran</option>
                </select>
            </div>

            <div class="nilai-filter-item">
                <label for="filterTugas">Tugas</label>
                <select id="filterTugas" disabled>
                    <option value="">Semua Tugas</option>
                </select>
            </div>

            <div class="nilai-filter-item">
                <label for="filterSiswa">NIS / Nama Siswa</label>
                <input type="text" id="filterSiswa" placeholder="Masukkan NIS atau nama siswa...">
            </div>

            <div class="nilai-filter-item">
                <label for="searchNilai">Pencarian</label>
                <input type="text" id="searchNilai" placeholder="Cari data nilai...">
            </div>

        </div>

        <div class="nilai-filter-actions">
            <button type="button" class="nilai-reset-filter" id="resetFilter">
                <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
            </button>
        </div>

        <div class="nilai-table-wrapper">
            <table class="nilai-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Judul Tugas</th>
                        <th>Guru</th>
                        <th>Nilai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabelNilai">
                    <?php if (!empty($barisNilai)): ?>
                        <?php foreach ($barisNilai as $item): ?>
                            <tr
                                data-guru="<?= esc($item['idGuru']) ?>"
                                data-kelas="<?= esc($item['idKelas']) ?>"
                                data-mapel="<?= esc($item['idMapel']) ?>"
                                data-tugas="<?= esc($item['idTugas']) ?>"
                                data-nis="<?= esc($item['nis']) ?>"
                                data-siswa="<?= esc($item['namaSiswa']) ?>"
                                data-status="<?= $item['sudahDinilai'] ? 'sudah' : 'belum' ?>"
                            >
                                <td class="nomor-baris"></td>
                                <td><?= esc($item['nis']) ?></td>
                                <td><?= esc($item['namaSiswa']) ?></td>
                                <td><?= esc($item['namaKelas']) ?></td>
                                <td><?= esc($item['namaMapel']) ?></td>
                                <td><?= esc($item['judulTugas']) ?></td>
                                <td><?= esc($item['namaGuru']) ?></td>

                                <td>
                                    <strong>
                                        <?= $item['sudahDinilai'] ? esc($item['nilai']) : '—' ?>
                                    </strong>
                                </td>

                                <td>
                                    <?php if ($item['sudahDinilai']): ?>
                                        <span class="nilai-status sudah">Sudah Dinilai</span>
                                    <?php else: ?>
                                        <span class="nilai-status belum">Belum Dinilai</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="nilai-action-group">
                                        <?php if ($item['sudahDinilai']): ?>
                                            <a class="nilai-detail-button"
                                                href="<?= site_url('admin/nilai/detail/' . $item['idNilai']) ?>">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>

                                            <a class="nilai-edit-button"
                                                href="<?= site_url('admin/nilai/edit/' . $item['idNilai']) ?>">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>

                                            <form action="<?= site_url('admin/nilai/hapus/' . $item['idNilai']) ?>"
                                                method="post"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus nilai ini?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="nilai-delete-button">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <a class="nilai-add-row-button"
                                                href="<?= site_url('admin/nilai/tambah?' . http_build_query([
                                                    'mode' => 'tunggal',
                                                    'nis' => $item['nis'],
                                                    'tugas' => $item['idTugas']
                                                ])) ?>">
                                                <i class="bi bi-plus-circle"></i> Tambah
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <tr id="barisKosong" style="<?= empty($barisNilai) ? '' : 'display:none;' ?>">
                        <td colspan="10" class="nilai-empty-row">
                            Tidak ada data yang sesuai dengan filter.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </section>
</main>

<script>
const dataJadwal = <?= json_encode(
    $daftarJadwal,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

const dataGuru = <?= json_encode(
    $daftarGuru,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

const hamburgerButton = document.getElementById('hamburgerButton');
const adminMenu = document.getElementById('adminMenu');

hamburgerButton?.addEventListener('click', function () {
    const terbuka = adminMenu.classList.toggle('show');

    hamburgerButton.setAttribute('aria-expanded', terbuka);
    hamburgerButton.setAttribute(
        'aria-label',
        terbuka ? 'Tutup menu navigasi' : 'Buka menu navigasi'
    );

    hamburgerButton.querySelector('i').className =
        terbuka ? 'bi bi-x-lg' : 'bi bi-list';
});

document.addEventListener('click', function (event) {
    if (
        adminMenu &&
        hamburgerButton &&
        !adminMenu.contains(event.target) &&
        !hamburgerButton.contains(event.target)
    ) {
        adminMenu.classList.remove('show');
        hamburgerButton.setAttribute('aria-expanded', 'false');
        hamburgerButton.setAttribute('aria-label', 'Buka menu navigasi');
        hamburgerButton.querySelector('i').className = 'bi bi-list';
    }
});

const filterGuru = document.getElementById('filterGuru');
const filterKelas = document.getElementById('filterKelas');
const filterMapel = document.getElementById('filterMapel');
const filterTugas = document.getElementById('filterTugas');
const filterSiswa = document.getElementById('filterSiswa');
const searchNilai = document.getElementById('searchNilai');

const semuaBaris = Array.from(
    document.querySelectorAll('#tabelNilai tr[data-guru]')
);

const barisKosong = document.getElementById('barisKosong');

function isiSelect(select, label, daftar, valueKey, textKey) {
    select.innerHTML = '';

    const opsiAwal = document.createElement('option');
    opsiAwal.value = '';
    opsiAwal.textContent = label;
    select.appendChild(opsiAwal);

    daftar.forEach(item => {
        const opsi = document.createElement('option');
        opsi.value = String(item[valueKey] ?? '');
        opsi.textContent = item[textKey] ?? '-';
        select.appendChild(opsi);
    });
}

function daftarUnik(daftar, key) {
    const hasil = new Map();

    daftar.forEach(item => {
        const id = item[key];

        if (id !== undefined && id !== null && id !== '') {
            hasil.set(String(id), item);
        }
    });

    return Array.from(hasil.values());
}

function jadwalGuru(idGuru) {
    return dataJadwal.filter(item =>
        String(item.guru?.idGuru ?? '') === String(idGuru)
    );
}

function updateKelas() {
    const idGuru = filterGuru.value;

    const jadwal = idGuru
        ? jadwalGuru(idGuru)
        : dataJadwal;

    const kelas = daftarUnik(
        jadwal.map(item => ({
            idKelas: item.kelas?.idKelas,
            namaKelas: item.kelas?.namaKelas
        })),
        'idKelas'
    );

    isiSelect(filterKelas, 'Semua Kelas', kelas, 'idKelas', 'namaKelas');
    filterKelas.disabled = !idGuru;

    updateMapel();
}

function updateMapel() {
    const idGuru = filterGuru.value;
    const idKelas = filterKelas.value;

    let jadwal = dataJadwal;

    if (idGuru) {
        jadwal = jadwal.filter(item =>
            String(item.guru?.idGuru ?? '') === String(idGuru)
        );
    }

    if (idKelas) {
        jadwal = jadwal.filter(item =>
            String(item.kelas?.idKelas ?? '') === String(idKelas)
        );
    }

    const mapel = daftarUnik(
        jadwal.map(item => ({
            idMapel: item.mapel?.idMapel,
            namaMapel: item.mapel?.namaMapel
        })),
        'idMapel'
    );

    isiSelect(
        filterMapel,
        'Semua Mata Pelajaran',
        mapel,
        'idMapel',
        'namaMapel'
    );

    filterMapel.disabled = !idKelas;

    updateTugas();
}

function updateTugas() {
    const idGuru = filterGuru.value;
    const idKelas = filterKelas.value;
    const idMapel = filterMapel.value;

    const tugas = <?= json_encode(
        $daftarTugas,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>.filter(item => {
        const cocokGuru = !idGuru ||
            String(item.guru?.idGuru ?? '') === String(idGuru);

        const cocokKelas = !idKelas ||
            String(item.kelas?.idKelas ?? '') === String(idKelas);

        const cocokMapel = !idMapel ||
            String(item.mapel?.idMapel ?? '') === String(idMapel);

        return cocokGuru && cocokKelas && cocokMapel;
    });

    isiSelect(filterTugas, 'Semua Tugas', tugas, 'idTugas', 'judulTugas');
    filterTugas.disabled = !idMapel;

    filterDataNilai();
}

function filterDataNilai() {
    const guru = filterGuru.value;
    const kelas = filterKelas.value;
    const mapel = filterMapel.value;
    const tugas = filterTugas.value;
    const siswa = filterSiswa.value.toLowerCase().trim();
    const pencarian = searchNilai.value.toLowerCase().trim();

    let jumlahTampil = 0;
    let jumlahSudah = 0;
    let jumlahBelum = 0;

    semuaBaris.forEach((baris, index) => {
        const cocokGuru = !guru || baris.dataset.guru === guru;
        const cocokKelas = !kelas || baris.dataset.kelas === kelas;
        const cocokMapel = !mapel || baris.dataset.mapel === mapel;
        const cocokTugas = !tugas || baris.dataset.tugas === tugas;

        const cocokSiswa = !siswa ||
            baris.dataset.nis.toLowerCase().includes(siswa) ||
            baris.dataset.siswa.toLowerCase().includes(siswa);

        const cocokPencarian = !pencarian ||
            baris.textContent.toLowerCase().includes(pencarian);

        const tampil =
            cocokGuru &&
            cocokKelas &&
            cocokMapel &&
            cocokTugas &&
            cocokSiswa &&
            cocokPencarian;

        baris.style.display = tampil ? '' : 'none';

        if (tampil) {
            jumlahTampil++;

            baris.querySelector('.nomor-baris').textContent = jumlahTampil;

            if (baris.dataset.status === 'sudah') {
                jumlahSudah++;
            } else {
                jumlahBelum++;
            }
        }
    });

    document.getElementById('jumlahTotal').textContent = jumlahTampil;
    document.getElementById('jumlahSudah').textContent = jumlahSudah;
    document.getElementById('jumlahBelum').textContent = jumlahBelum;

    barisKosong.style.display = jumlahTampil === 0 ? '' : 'none';
}

filterGuru.addEventListener('change', function () {
    updateKelas();
});

filterKelas.addEventListener('change', function () {
    updateMapel();
});

filterMapel.addEventListener('change', function () {
    updateTugas();
});

filterTugas.addEventListener('change', filterDataNilai);
filterSiswa.addEventListener('input', filterDataNilai);
searchNilai.addEventListener('input', filterDataNilai);

document.getElementById('resetFilter').addEventListener('click', function () {
    filterGuru.value = '';
    filterSiswa.value = '';
    searchNilai.value = '';

    updateKelas();
});

function inisialisasiGuru() {
    const guru = dataGuru
        .map(item => ({
            idGuru: item.idGuru,
            namaGuru: item.namaGuru
        }))
        .sort((a, b) =>
            String(a.namaGuru).localeCompare(String(b.namaGuru), 'id')
        );

    isiSelect(filterGuru, 'Semua Guru', guru, 'idGuru', 'namaGuru');

    filterDataNilai();
}

inisialisasiGuru();
</script>

</body>
</html>
