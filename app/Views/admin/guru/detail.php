<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<header class="header admin-header">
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
        id="hamburgerButton"
        aria-label="Buka menu navigasi"
        aria-expanded="false"
        aria-controls="adminMenu"
    >
        <i class="bi bi-list"></i>
    </button>

    <nav class="admin-menu" id="adminMenu">
        <a href="<?= site_url('admin/dashboard') ?>">
            <i class="bi bi-house"></i>
            Dashboard
        </a>

        <a href="<?= site_url('admin/pengguna') ?>">
            <i class="bi bi-people"></i>
            Pengguna
        </a>

        <a href="<?= site_url('admin/siswa') ?>">
            <i class="bi bi-mortarboard"></i>
            Siswa
        </a>

        <a href="<?= site_url('admin/orang-tua') ?>">
            <i class="bi bi-person-hearts"></i>
            Orang Tua
        </a>

        <a href="<?= site_url('admin/guru') ?>">
            <i class="bi bi-person-workspace"></i>
            Guru
        </a>

        <a href="<?= site_url('admin/kelas') ?>">
            <i class="bi bi-building"></i>
            Kelas
        </a>

        <a href="<?= site_url('admin/mata-pelajaran') ?>">
            <i class="bi bi-book"></i>
            Mata Pelajaran
        </a>

        <a href="<?= site_url('admin/jadwal') ?>">
            <i class="bi bi-calendar-week"></i>
            Jadwal Mengajar
        </a>

        <a href="<?= site_url('admin/tugas') ?>">
            <i class="bi bi-journal-text"></i>
            Tugas
        </a>

        <a href="<?= site_url('admin/nilai') ?>">
            <i class="bi bi-bar-chart"></i>
            Nilai
        </a>

        <a href="<?= site_url('admin/absensi') ?>">
            <i class="bi bi-calendar-check"></i>
            Absensi
        </a>

        <a href="<?= site_url('admin/perilaku') ?>">
            <i class="bi bi-clipboard2-check"></i>
            Perilaku
        </a>

        <a href="<?= site_url('admin/profil') ?>">
            <i class="bi bi-person-circle"></i>
            Profil
        </a>

        <a href="<?= site_url('logout') ?>"
           onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>
    </nav>
</header>

<main class="dashboard-container">

    <section class="user-management-section">

        <div class="user-management-heading">
            <div>
                <h2>Detail Guru</h2>
                <p>Informasi lengkap guru dan jadwal mengajarnya.</p>
            </div>

            <a href="<?= base_url('admin/guru') ?>" class="add-user-button">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <h3>Informasi Pribadi</h3>

        <div class="user-table-wrapper">
            <table class="user-table">
                <tbody>
                    <tr>
                        <th>ID Guru</th>
                        <td><?= esc($guru['idGuru'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Nama Guru</th>
                        <td><?= esc($guru['namaGuru'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>NIP</th>
                        <td><?= esc($guru['nip'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td><?= esc($guru['alamat'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>No. HP</th>
                        <td><?= esc($guru['noHp'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Username</th>
                        <td><?= esc($guru['user']['username'] ?? '-') ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <br>

        <h3>Mata Pelajaran dan Kelas yang Diampu</h3>

            <div class="user-table-wrapper">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Mata Pelajaran</th>
                            <th>Kelas</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $daftarAmpu = [];

                        foreach ($daftarJadwal as $jadwal) {
                            $namaMapel = $jadwal['mapel']['namaMapel'] ?? '-';
                            $namaKelas = $jadwal['kelas']['namaKelas'] ?? '-';

                            $key = $namaMapel . '|' . $namaKelas;

                            $daftarAmpu[$key] = [
                                'mapel' => $namaMapel,
                                'kelas' => $namaKelas
                            ];
                        }
                        ?>

                        <?php if (!empty($daftarAmpu)): ?>

                            <?php foreach (array_values($daftarAmpu) as $index => $ampu): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= esc($ampu['mapel']) ?></td>
                                    <td><?= esc($ampu['kelas']) ?></td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="3" style="text-align:center;">
                                    Belum ada mata pelajaran dan kelas yang diampu.
                                </td>
                            </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <br>

        <h3>Jadwal Mengajar</h3>

        <div class="user-table-wrapper">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                        <th>Hari</th>
                        <th>Jam</th>
                    </tr>
                </thead>

            <tbody>
                <?php if (!empty($daftarJadwal)): ?>

                    <?php foreach ($daftarJadwal as $index => $jadwal): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= esc($jadwal['mapel']['namaMapel'] ?? '-') ?></td>
                            <td><?= esc($jadwal['kelas']['namaKelas'] ?? '-') ?></td>
                            <td><?= esc($jadwal['hari'] ?? '-') ?></td>
                            <td>
                                <?= !empty($jadwal['jam'])
                                    ? esc(date('H:i', strtotime($jadwal['jam'])))
                                    : '-' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" style="text-align:center;">
                            Belum ada jadwal mengajar untuk guru ini.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

    </section>

</main>

<script>
const hamburgerButton = document.getElementById('hamburgerButton');
const adminMenu = document.getElementById('adminMenu');

hamburgerButton.addEventListener('click', function (event) {
    event.stopPropagation();
    adminMenu.classList.toggle('show');
});

document.addEventListener('click', function (event) {
    if (!adminMenu.contains(event.target) &&
        !hamburgerButton.contains(event.target)) {
        adminMenu.classList.remove('show');
    }
});
</script>

</body>
</html>
