<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Perilaku - SiPantau</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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

    <button type="button" class="hamburger-button" id="hamburgerButton">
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
        <a href="<?= site_url('admin/perilaku') ?>" class="active"><i class="bi bi-clipboard2-check"></i> Perilaku</a>
        <a href="<?= site_url('admin/profil') ?>"><i class="bi bi-person-circle"></i> Profil</a>
        <a href="<?= site_url('logout') ?>" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
</header>

<main class="dashboard-container tugas-page-container">

    <?php
    $idGuruSaatIni = $perilaku['guru']['idGuru'] ?? '';
    $nisSaatIni = $perilaku['siswa']['nis'] ?? '';
    $idKelasSaatIni = $perilaku['siswa']['kelas']['idKelas'] ?? '';
    $jenisSaatIni = $perilaku['jenis'] ?? '';
    $tanggalSaatIni = !empty($perilaku['tanggal'])
        ? substr((string) $perilaku['tanggal'], 0, 10)
        : '';
    ?>

    <section class="form-management-section">

        <div class="form-management-heading">
            <h2>Edit Data Perilaku</h2>
            <p>Perbarui catatan prestasi atau pelanggaran siswa.</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form
            action="<?= site_url('admin/perilaku/update/' . ($perilaku['idPerilaku'] ?? '')) ?>"
            method="post"
            class="management-form"
        >
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="idGuru">Guru</label>
                <select name="idGuru" id="idGuru" required>
                    <option value="">Pilih Guru</option>

                    <?php foreach (($daftarGuru ?? []) as $guru): ?>
                        <option
                            value="<?= esc($guru['idGuru'] ?? '') ?>"
                            <?= old('idGuru', $idGuruSaatIni) == ($guru['idGuru'] ?? '') ? 'selected' : '' ?>
                        >
                            <?= esc($guru['namaGuru'] ?? '-') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="idKelas">Kelas</label>
                <select id="idKelas" required>
                    <option value="">Pilih Kelas</option>

                    <?php foreach (($daftarKelas ?? []) as $kelas): ?>
                        <option
                            value="<?= esc($kelas['idKelas'] ?? '') ?>"
                            <?= old('idKelas', $idKelasSaatIni) == ($kelas['idKelas'] ?? '') ? 'selected' : '' ?>
                        >
                            <?= esc($kelas['namaKelas'] ?? '-') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="nis">Siswa</label>
                <select name="nis" id="nis" required>
                    <option value="">Pilih Siswa</option>
                </select>
            </div>

            <div class="form-group">
                <label for="jenis">Jenis Perilaku</label>
                <select name="jenis" id="jenis" required>
                    <option value="">Pilih Jenis Perilaku</option>
                    <option value="Prestasi" <?= old('jenis', $jenisSaatIni) === 'Prestasi' ? 'selected' : '' ?>>
                        Prestasi
                    </option>
                    <option value="Pelanggaran" <?= old('jenis', $jenisSaatIni) === 'Pelanggaran' ? 'selected' : '' ?>>
                        Pelanggaran
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input
                    type="date"
                    name="tanggal"
                    id="tanggal"
                    value="<?= esc(old('tanggal', $tanggalSaatIni)) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <textarea
                    name="keterangan"
                    id="keterangan"
                    rows="4"
                    required
                    placeholder="Masukkan keterangan perilaku siswa..."
                ><?= esc(old('keterangan', $perilaku['keterangan'] ?? '')) ?></textarea>
            </div>

            <div class="form-management-actions">
                <a href="<?= site_url('admin/perilaku') ?>" class="cancel-form-button">
                    Batal
                </a>

                <button type="submit" class="save-form-button">
                    <i class="bi bi-save"></i>
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </section>
</main>

<script>
const hamburgerButton = document.getElementById('hamburgerButton');
const adminMenu = document.getElementById('adminMenu');

hamburgerButton.addEventListener('click', function () {
    const terbuka = adminMenu.classList.toggle('show');

    hamburgerButton.setAttribute('aria-expanded', terbuka);
    hamburgerButton.querySelector('i').className =
        terbuka ? 'bi bi-x-lg' : 'bi bi-list';
});

document.addEventListener('click', function (event) {
    if (!adminMenu.contains(event.target) && !hamburgerButton.contains(event.target)) {
        adminMenu.classList.remove('show');
        hamburgerButton.setAttribute('aria-expanded', 'false');
        hamburgerButton.querySelector('i').className = 'bi bi-list';
    }
});

// =====================================
// FILTER SISWA BERDASARKAN KELAS
// =====================================

const semuaSiswa = <?= json_encode(
    array_map(function ($siswa) {
        return [
            'nis' => $siswa['nis'] ?? '',
            'namaSiswa' => $siswa['namaSiswa'] ?? '',
            'idKelas' => $siswa['kelas']['idKelas'] ?? $siswa['idKelas'] ?? ''
        ];
    }, $daftarSiswa ?? []),
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

const pilihKelas = document.getElementById('idKelas');
const pilihSiswa = document.getElementById('nis');

const nisAwal = <?= json_encode(old('nis', $nisSaatIni)) ?>;

function updatePilihanSiswa() {
    const idKelas = pilihKelas.value;

    pilihSiswa.innerHTML = '';

    if (!idKelas) {
        pilihSiswa.disabled = true;
        pilihSiswa.innerHTML = '<option value="">Pilih kelas terlebih dahulu</option>';
        return;
    }

    const siswaTerfilter = semuaSiswa.filter(siswa =>
        String(siswa.idKelas) === String(idKelas)
    );

    pilihSiswa.disabled = false;

    const opsiAwal = document.createElement('option');
    opsiAwal.value = '';
    opsiAwal.textContent = 'Pilih Siswa';
    pilihSiswa.appendChild(opsiAwal);

    siswaTerfilter.forEach(siswa => {
        const opsi = document.createElement('option');
        opsi.value = siswa.nis;
        opsi.textContent = siswa.namaSiswa + ' (' + siswa.nis + ')';

        if (String(siswa.nis) === String(nisAwal)) {
            opsi.selected = true;
        }

        pilihSiswa.appendChild(opsi);
    });

    if (siswaTerfilter.length === 0) {
        pilihSiswa.innerHTML = '<option value="">Tidak ada siswa pada kelas ini</option>';
        pilihSiswa.disabled = true;
    }
}

pilihKelas.addEventListener('change', function () {
    updatePilihanSiswa();
});

updatePilihanSiswa();
</script>

</body>
</html>
