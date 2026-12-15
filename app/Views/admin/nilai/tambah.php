<?php
$mode = $mode ?? 'massal';
$daftarSiswa = $daftarSiswa ?? [];
$daftarTugas = $daftarTugas ?? [];
$daftarJadwal = $daftarJadwal ?? [];
$idTugasTerpilih = (string) ($idTugasTerpilih ?? '');
$nisTerpilih = (string) ($nisTerpilih ?? '');
$siswaTerpilih = $siswaTerpilih ?? null;

$tugasTerpilih = null;

foreach ($daftarTugas as $itemTugas) {
    if ((string) ($itemTugas['idTugas'] ?? '') === $idTugasTerpilih) {
        $tugasTerpilih = $itemTugas;
        break;
    }
}

$siswaUntukTugas = [];

if ($tugasTerpilih) {
    $idKelasTugas = (string) ($tugasTerpilih['kelas']['idKelas'] ?? '');

    foreach ($daftarSiswa as $itemSiswa) {
        if ((string) ($itemSiswa['kelas']['idKelas'] ?? '') === $idKelasTugas) {
            $siswaUntukTugas[] = $itemSiswa;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Nilai - SiPantau</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .nilai-form-container {
            max-width: 1050px;
            margin: 30px auto;
            padding: 0 22px 40px;
        }

        .nilai-form-heading {
            margin-bottom: 20px;
        }

        .nilai-form-heading h2 {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 7px;
            font-size: 23px;
        }

        .nilai-form-heading h2 i {
            color: #7041b8;
        }

        .nilai-form-heading p {
            margin: 0;
            color: #777;
            font-size: 13px;
            line-height: 1.5;
        }

        .nilai-form-card {
            padding: 25px;
            background: #fff7fc;
            border: 1px solid #e9cfe5;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.07);
        }

        .nilai-form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 20px;
        }

        .nilai-form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #444;
        }

        .nilai-form-group input,
        .nilai-form-group select {
            width: 100%;
            min-height: 42px;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 13px;
            background: #fff;
        }

        .nilai-form-group input:focus,
        .nilai-form-group select:focus {
            outline: none;
            border-color: #9a72d0;
            box-shadow: 0 0 0 2px rgba(112,65,184,.1);
        }

        .nilai-info-siswa {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 20px;
        }

        .nilai-info-item {
            padding: 13px 15px;
            background: #f8f6fb;
            border-radius: 8px;
        }

        .nilai-info-item span {
            display: block;
            margin-bottom: 5px;
            color: #777;
            font-size: 11px;
        }

        .nilai-info-item strong {
            color: #333;
            font-size: 13px;
        }

        .nilai-table-wrapper {
            width: 100%;
            background: #fff;
            border: 1px solid #e9cfe5;
            border-radius: 12px;
            overflow-x: auto;
            margin: 10px 0 20px;
        }

        .nilai-input-table {
            width: 100%;
            min-width: 550px;
            border-collapse: collapse;
        }

        .nilai-input-table th,
        .nilai-input-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 12px;
        }

        .nilai-input-table th {
            background: #e9cfe5;
            color: #555;
        }

        .nilai-input-table input {
            width: 100px;
            min-height: 36px;
            padding: 7px 9px;
            background: #fff7fc;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .nilai-empty-message {
            padding: 18px;
            text-align: center !important;
            color: #888;
            font-size: 13px;
            background: #fafafa;
            border-radius: 8px;
        }

        .nilai-alert-error {
            padding: 12px 15px;
            margin-bottom: 18px;
            border-radius: 7px;
            background: #fdeaea;
            color: #a72d2d;
            font-size: 13px;
        }

        .nilai-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }

        .nilai-cancel-button,
        .nilai-submit-button {
            min-width: 125px;
            min-height: 41px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 16px;
            border: 0;
            border-radius: 7px;
            box-sizing: border-box;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .nilai-cancel-button {
            background: #eee;
            color: #444;
        }

        .nilai-submit-button {
            background: #e8f7ee;
            color: #157347;
        }

        .nilai-submit-button:hover {
            background: #e8f7ee;
            color: #157347;
        }

        .nilai-submit-button:disabled {
            background: #e8f7ee;
            cursor: not-allowed;
        }

        @media(max-width: 650px) {
            .nilai-form-container {
                padding: 0 13px 30px;
            }

            .nilai-form-card {
                padding: 17px;
            }

            .nilai-info-siswa {
                grid-template-columns: 1fr;
            }

            .nilai-form-actions {
                flex-direction: column-reverse;
            }

            .nilai-cancel-button,
            .nilai-submit-button {
                width: 100%;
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
        <a href="<?= site_url('admin/absensi') ?>"><i class="bi bi-calendar-check"></i> Absensi</a>
        <a href="<?= site_url('admin/perilaku') ?>"><i class="bi bi-clipboard2-check"></i> Perilaku</a>
        <a href="<?= site_url('admin/profil') ?>"><i class="bi bi-person-circle"></i> Profil</a>
        <a href="<?= site_url('logout') ?>" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
</header>

<main class="dashboard-container nilai-form-container">

    <div class="nilai-form-heading">
        <h2>
            <i class="bi bi-plus-square"></i>
            <?= $mode === 'massal' ? 'Tambah Nilai Massal' : 'Tambah Nilai Siswa' ?>
        </h2>

        <p>
            <?php if ($mode === 'massal'): ?>
                Pilih guru, mata pelajaran, kelas, dan tugas untuk memasukkan nilai beberapa siswa sekaligus.
            <?php else: ?>
                Masukkan nilai untuk siswa yang telah dipilih.
            <?php endif; ?>
        </p>
    </div>

    <section class="nilai-form-card">

        <?php if (session()->getFlashdata('error')): ?>
            <div class="nilai-alert-error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('admin/nilai/simpan') ?>" method="post" id="formNilai">
            <?= csrf_field() ?>

            <input type="hidden" name="mode" value="<?= esc($mode) ?>">

            <?php if ($mode === 'tunggal'): ?>

                <input type="hidden" name="nis" value="<?= esc($nisTerpilih) ?>">
                <input type="hidden" name="idTugas" value="<?= esc($idTugasTerpilih) ?>">

                <?php if ($siswaTerpilih): ?>
                    <div class="nilai-info-siswa">
                        <div class="nilai-info-item">
                            <span>NIS</span>
                            <strong><?= esc($siswaTerpilih['nis'] ?? '-') ?></strong>
                        </div>
                        <div class="nilai-info-item">
                            <span>Nama Siswa</span>
                            <strong><?= esc($siswaTerpilih['namaSiswa'] ?? '-') ?></strong>
                        </div>
                        <div class="nilai-info-item">
                            <span>Kelas</span>
                            <strong><?= esc($siswaTerpilih['kelas']['namaKelas'] ?? '-') ?></strong>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="nilai-form-group">
                    <label>Tugas</label>
                    <input type="text"
                        value="<?= esc($tugasTerpilih['judulTugas'] ?? 'Tugas tidak ditemukan') ?>"
                        readonly>
                </div>

                <div class="nilai-form-group">
                    <label for="nilai">Nilai (0–100)</label>
                    <input type="number"
                        name="nilai"
                        id="nilai"
                        min="0"
                        max="100"
                        step="1"
                        value="<?= esc(old('nilai') ?? '') ?>"
                        placeholder="Masukkan nilai siswa"
                        required>
                </div>

            <?php else: ?>

                <div class="nilai-form-group">
                    <label for="filterGuru">1. Pilih Guru</label>
                    <select id="filterGuru">
                        <option value="">Pilih guru terlebih dahulu</option>
                    </select>
                </div>

                <div class="nilai-form-group">
                    <label for="filterMapel">2. Pilih Mata Pelajaran</label>
                    <select id="filterMapel" disabled>
                        <option value="">Pilih guru terlebih dahulu</option>
                    </select>
                </div>

                <div class="nilai-form-group">
                    <label for="filterKelas">3. Pilih Kelas</label>
                    <select id="filterKelas" disabled>
                        <option value="">Pilih mata pelajaran terlebih dahulu</option>
                    </select>
                </div>

                <div class="nilai-form-group">
                    <label for="idTugas">4. Pilih Tugas</label>
                    <select name="idTugas" id="idTugas" required disabled>
                        <option value="">Pilih kelas terlebih dahulu</option>
                    </select>
                </div>

                <div class="nilai-info-siswa">
                    <div class="nilai-info-item">
                        <span>Guru</span>
                        <strong id="infoGuru">Belum dipilih</strong>
                    </div>
                    <div class="nilai-info-item">
                        <span>Mata Pelajaran</span>
                        <strong id="infoMapel">Belum dipilih</strong>
                    </div>
                    <div class="nilai-info-item">
                        <span>Kelas</span>
                        <strong id="infoKelas">Belum dipilih</strong>
                    </div>
                </div>

                <h3 style="font-size:15px; margin:20px 0 5px;">
                    Daftar Nilai Siswa
                </h3>

                <p style="font-size:12px; color:#777; margin:0 0 12px;">
                    Kosongkan kolom nilai jika siswa belum/tidak mengerjakan tugas.
                </p>

                <div class="nilai-table-wrapper">
                    <table class="nilai-input-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Nilai (0–100)</th>
                            </tr>
                        </thead>
                        <tbody id="daftarInputSiswa">
                            <tr>
                                <td colspan="4" class="nilai-empty-message">
                                    Pilih guru, mata pelajaran, kelas, dan tugas untuk menampilkan daftar siswa.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

            <div class="nilai-form-actions">
                <a href="<?= site_url('admin/nilai') ?>" class="nilai-cancel-button">
                    <i class="bi bi-arrow-left"></i> Batal
                </a>

                <button type="submit" class="nilai-submit-button" id="tombolSimpan"
                    <?= $mode === 'massal' && !$tugasTerpilih ? 'disabled' : '' ?>>
                    <i class="bi bi-save"></i> Simpan Nilai
                </button>
            </div>

        </form>
    </section>
</main>

<script>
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

const daftarTugas = <?= json_encode(
    $daftarTugas,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

const daftarSiswa = <?= json_encode(
    $daftarSiswa,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

const daftarJadwal = <?= json_encode(
    $daftarJadwal,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

const modeNilai = <?= json_encode($mode) ?>;
const idTugasAwal = <?= json_encode($idTugasTerpilih) ?>;

if (modeNilai === 'massal') {
    const selectGuru = document.getElementById('filterGuru');
    const selectMapel = document.getElementById('filterMapel');
    const selectKelas = document.getElementById('filterKelas');
    const selectTugas = document.getElementById('idTugas');
    const tbodySiswa = document.getElementById('daftarInputSiswa');
    const tombolSimpan = document.getElementById('tombolSimpan');

    /*
     * Jadwal menjadi sumber pilihan guru, mata pelajaran, dan kelas.
     * Jika daftarJadwal belum dikirim controller, daftar tugas digunakan
     * sebagai sumber alternatif agar halaman tetap dapat digunakan.
     */
    const sumberPilihan = daftarJadwal.length > 0
        ? daftarJadwal
        : daftarTugas;

    function idGuru(item) {
        return String(item.guru?.idGuru ?? item.idGuru ?? '');
    }

    function namaGuru(item) {
        return item.guru?.namaGuru ?? item.namaGuru ?? '-';
    }

    function idMapel(item) {
        return String(item.mapel?.idMapel ?? item.idMapel ?? '');
    }

    function namaMapel(item) {
        return item.mapel?.namaMapel ?? item.namaMapel ?? '-';
    }

    function idKelas(item) {
        return String(item.kelas?.idKelas ?? item.idKelas ?? '');
    }

    function namaKelas(item) {
        return item.kelas?.namaKelas ?? item.namaKelas ?? '-';
    }

    function isiPilihan(select, daftar, nilai, teksAwal) {
        select.innerHTML = '';

        const opsiAwal = document.createElement('option');
        opsiAwal.value = '';
        opsiAwal.textContent = teksAwal;
        select.appendChild(opsiAwal);

        daftar.forEach(item => {
            const opsi = document.createElement('option');
            opsi.value = item.id;
            opsi.textContent = item.nama;
            select.appendChild(opsi);
        });

        select.value = nilai || '';
    }

    function daftarUnik(data, ambilId, ambilNama) {
        const hasil = new Map();

        data.forEach(item => {
            const id = ambilId(item);
            if (id && !hasil.has(id)) {
                hasil.set(id, {
                    id: id,
                    nama: ambilNama(item)
                });
            }
        });

        return Array.from(hasil.values()).sort((a, b) =>
            a.nama.localeCompare(b.nama, 'id')
        );
    }

    function resetInfo() {
        document.getElementById('infoGuru').textContent = 'Belum dipilih';
        document.getElementById('infoMapel').textContent = 'Belum dipilih';
        document.getElementById('infoKelas').textContent = 'Belum dipilih';
    }

    function tampilkanPesan(pesan) {
        tbodySiswa.innerHTML = '';

        const baris = document.createElement('tr');
        const kolom = document.createElement('td');

        kolom.colSpan = 4;
        kolom.className = 'nilai-empty-message';
        kolom.textContent = pesan;

        baris.appendChild(kolom);
        tbodySiswa.appendChild(baris);
    }

    function perbaruiGuru() {
        const guru = daftarUnik(sumberPilihan, idGuru, namaGuru);

        isiPilihan(
            selectGuru,
            guru,
            '',
            'Pilih guru terlebih dahulu'
        );

        isiPilihan(
            selectMapel,
            [],
            '',
            'Pilih guru terlebih dahulu'
        );

        isiPilihan(
            selectKelas,
            [],
            '',
            'Pilih mata pelajaran terlebih dahulu'
        );

        isiPilihan(
            selectTugas,
            [],
            '',
            'Pilih kelas terlebih dahulu'
        );

        selectMapel.disabled = true;
        selectKelas.disabled = true;
        selectTugas.disabled = true;

        tampilkanPesan('Pilih guru, mata pelajaran, kelas, dan tugas untuk menampilkan daftar siswa.');
        resetInfo();
        tombolSimpan.disabled = true;
    }

    function perbaruiMapel() {
        const guruId = selectGuru.value;

        const jadwalGuru = sumberPilihan.filter(item =>
            idGuru(item) === guruId
        );

        const mapel = daftarUnik(jadwalGuru, idMapel, namaMapel);

        isiPilihan(
            selectMapel,
            mapel,
            '',
            'Pilih mata pelajaran'
        );

        selectMapel.disabled = !guruId;

        isiPilihan(selectKelas, [], '', 'Pilih mata pelajaran terlebih dahulu');
        isiPilihan(selectTugas, [], '', 'Pilih kelas terlebih dahulu');

        selectKelas.disabled = true;
        selectTugas.disabled = true;

        tampilkanPesan('Pilih mata pelajaran untuk melanjutkan.');
        resetInfo();
        tombolSimpan.disabled = true;
    }

    function perbaruiKelas() {
        const guruId = selectGuru.value;
        const mapelId = selectMapel.value;

        const jadwalGuruMapel = sumberPilihan.filter(item =>
            idGuru(item) === guruId &&
            idMapel(item) === mapelId
        );

        const kelas = daftarUnik(jadwalGuruMapel, idKelas, namaKelas);

        isiPilihan(
            selectKelas,
            kelas,
            '',
            'Pilih kelas'
        );

        selectKelas.disabled = !mapelId;

        isiPilihan(selectTugas, [], '', 'Pilih kelas terlebih dahulu');
        selectTugas.disabled = true;

        tampilkanPesan('Pilih kelas untuk menampilkan tugas yang tersedia.');
        resetInfo();
        tombolSimpan.disabled = true;
    }

    function perbaruiTugas() {
        const guruId = selectGuru.value;
        const mapelId = selectMapel.value;
        const kelasId = selectKelas.value;

        const tugasTersedia = daftarTugas.filter(tugas =>
            idGuru(tugas) === guruId &&
            idMapel(tugas) === mapelId &&
            idKelas(tugas) === kelasId
        );

        selectTugas.innerHTML = '';

        const opsiAwal = document.createElement('option');
        opsiAwal.value = '';
        opsiAwal.textContent = tugasTersedia.length
            ? 'Pilih tugas'
            : 'Belum ada tugas untuk pilihan ini';

        selectTugas.appendChild(opsiAwal);

        tugasTersedia.forEach(tugas => {
            const opsi = document.createElement('option');
            opsi.value = tugas.idTugas;
            opsi.textContent = tugas.judulTugas ?? 'Tugas tanpa judul';
            selectTugas.appendChild(opsi);
        });

        selectTugas.disabled = tugasTersedia.length === 0;

        document.getElementById('infoGuru').textContent =
            selectGuru.options[selectGuru.selectedIndex]?.text ?? '-';

        document.getElementById('infoMapel').textContent =
            selectMapel.options[selectMapel.selectedIndex]?.text ?? '-';

        document.getElementById('infoKelas').textContent =
            selectKelas.options[selectKelas.selectedIndex]?.text ?? '-';

        tampilkanPesan(
            tugasTersedia.length
                ? 'Pilih tugas untuk menampilkan daftar siswa.'
                : 'Belum ada tugas yang diinput untuk kombinasi pilihan ini.'
        );

        tombolSimpan.disabled = true;
    }

    function tampilkanSiswa() {
        const tugas = daftarTugas.find(item =>
            String(item.idTugas) === String(selectTugas.value)
        );

        tbodySiswa.innerHTML = '';

        if (!tugas) {
            tampilkanPesan('Pilih tugas untuk menampilkan daftar siswa.');
            tombolSimpan.disabled = true;
            return;
        }

        const kelasId = idKelas(tugas);

        const siswaKelas = daftarSiswa.filter(siswa =>
            String(siswa.kelas?.idKelas ?? '') === kelasId
        );

        if (siswaKelas.length === 0) {
            tampilkanPesan('Tidak ada siswa pada kelas tugas ini.');
            tombolSimpan.disabled = true;
            return;
        }

        siswaKelas.forEach((siswa, index) => {
            const baris = document.createElement('tr');

            const tdNomor = document.createElement('td');
            tdNomor.textContent = index + 1;

            const tdNis = document.createElement('td');
            tdNis.textContent = siswa.nis ?? '-';

            const tdNama = document.createElement('td');
            tdNama.textContent = siswa.namaSiswa ?? '-';

            const tdNilai = document.createElement('td');
            const input = document.createElement('input');

            input.type = 'number';
            input.name = `nilai[${siswa.nis}]`;
            input.min = '0';
            input.max = '100';
            input.step = '1';
            input.placeholder = '0–100';

            tdNilai.appendChild(input);

            baris.appendChild(tdNomor);
            baris.appendChild(tdNis);
            baris.appendChild(tdNama);
            baris.appendChild(tdNilai);

            tbodySiswa.appendChild(baris);
        });

        tombolSimpan.disabled = false;
    }

    selectGuru.addEventListener('change', perbaruiMapel);
    selectMapel.addEventListener('change', perbaruiKelas);
    selectKelas.addEventListener('change', perbaruiTugas);
    selectTugas.addEventListener('change', tampilkanSiswa);

    perbaruiGuru();

    /*
     * Jika halaman dibuka dengan ID tugas tertentu, pilihan berjenjang
     * akan otomatis diarahkan ke guru, mapel, dan kelas tugas tersebut.
     */
    if (idTugasAwal) {
        const tugasAwal = daftarTugas.find(item =>
            String(item.idTugas) === String(idTugasAwal)
        );

        if (tugasAwal) {
            selectGuru.value = idGuru(tugasAwal);
            perbaruiMapel();

            selectMapel.value = idMapel(tugasAwal);
            perbaruiKelas();

            selectKelas.value = idKelas(tugasAwal);
            perbaruiTugas();

            selectTugas.value = String(idTugasAwal);
            tampilkanSiswa();
        }
    }
}
</script>

</body>
</html>
