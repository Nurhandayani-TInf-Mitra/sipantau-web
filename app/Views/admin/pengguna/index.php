<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .admin-page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        .admin-page-heading h2 {
            margin: 0 0 6px;
            color: #29232b;
            font-size: 22px;
        }

        .admin-page-heading h2 i {
            color: #9b6b98;
            margin-right: 5px;
        }

        .admin-page-heading p {
            margin: 0;
            color: #777;
            font-size: 14px;
        }

        .pengguna-content-card {
            background: #fffaff;
            border: 1px solid #edc9e9;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(120, 70, 115, 0.07);
        }

        .pengguna-total-card {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #fff;
            border: 1px solid #eed9ec;
            border-radius: 12px;
            padding: 15px 18px;
            margin-bottom: 22px;
        }

        .pengguna-total-icon {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #f7e8f5;
            color: #986b94;
            border-radius: 10px;
            font-size: 22px;
        }

        .pengguna-total-number {
            font-size: 25px;
            font-weight: 700;
            color: #302832;
            line-height: 1.2;
        }

        .pengguna-total-label {
            color: #777;
            font-size: 13px;
            margin-top: 4px;
        }

        .pengguna-content-card .user-filter {
            margin-bottom: 18px;
        }

        .pengguna-content-card .user-table-wrapper {
            background: #fff;
            border: 1px solid #eadfea;
            border-radius: 12px;
            overflow-x: auto;
        }

        .pengguna-content-card .user-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }

        .pengguna-content-card .user-table thead {
            background: #f0cde9;
        }

        .pengguna-content-card .user-table th {
            padding: 13px 12px;
            color: #382b38;
            font-weight: 700;
            white-space: nowrap;
        }

        .pengguna-content-card .user-table td {
            padding: 13px 12px;
            border-bottom: 1px solid #eee8ee;
            vertical-align: middle;
        }

        .pengguna-content-card .user-table tbody tr:last-child td {
            border-bottom: none;
        }

        .pengguna-content-card .user-table tbody tr:hover {
            background: #fff8fd;
        }

        .pengguna-content-card .search-result {
            margin: 14px 0 0;
        }

        @media (max-width: 600px) {
            .admin-page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .pengguna-content-card {
                padding: 14px;
            }
        }
    </style>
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

        <a href="<?= site_url('admin/pengguna') ?>" class="active">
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

    <!-- JUDUL DAN TOMBOL DI LUAR CARD -->
    <div class="admin-page-heading">
        <div>
            <h2>
                <i class="bi bi-people-fill"></i>
                Data Pengguna
            </h2>
            <p>Kelola akun Admin, Guru, dan Orang Tua.</p>
        </div>

        <a href="<?= site_url('admin/pengguna/tambah') ?>" class="add-user-button">
            <i class="bi bi-plus-circle"></i>
            Tambah Pengguna
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert-error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <!-- CARD DATA PENGGUNA -->
    <section class="pengguna-content-card">

        <div class="pengguna-total-card">
            <div class="pengguna-total-icon">
                <i class="bi bi-people"></i>
            </div>

            <div>
                <div class="pengguna-total-number">
                    <?= count($daftarPengguna ?? []) ?>
                </div>
                <div class="pengguna-total-label">
                    Total akun pengguna yang terdaftar
                </div>
            </div>
        </div>

        <div class="user-filter">
            <input
                type="text"
                id="cariPengguna"
                placeholder="Cari nama atau username..."
                autocomplete="off"
            >

            <select id="filterRole">
                <option value="">Semua Role</option>
                <option value="Admin">Admin</option>
                <option value="Guru">Guru</option>
                <option value="OrangTua">Orang Tua</option>
            </select>
        </div>

        <div class="user-table-wrapper">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pengguna</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>ID Pengguna</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="daftarPengguna">
                    <?php if (!empty($daftarPengguna)): ?>

                        <?php foreach ($daftarPengguna as $index => $pengguna): ?>

                            <tr
                                data-nama="<?= esc(strtolower($pengguna['nama'])) ?>"
                                data-username="<?= esc(strtolower($pengguna['username'])) ?>"
                                data-role="<?= esc($pengguna['role']) ?>"
                            >
                                <td><?= $index + 1 ?></td>

                                <td><?= esc($pengguna['nama']) ?></td>

                                <td><?= esc($pengguna['username']) ?></td>

                                <td>
                                    <span class="role-badge role-<?= strtolower(esc($pengguna['role'])) ?>">
                                        <?= esc($pengguna['role'] === 'OrangTua' ? 'Orang Tua' : $pengguna['role']) ?>
                                    </span>
                                </td>

                                <td><?= esc($pengguna['idUser']) ?></td>

                                <td>
                                    <div class="user-action-buttons">

                                        <a
                                            href="<?= base_url('admin/pengguna/edit/' . ($pengguna['idUser'] ?? '')) ?>"
                                            class="edit-user-button"
                                        >
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <details class="reset-password-details">
                                            <summary class="reset-password-button">
                                                🔑 Reset Password
                                            </summary>

                                            <form
                                                action="<?= site_url('admin/pengguna/reset-password/' . $pengguna['idUser']) ?>"
                                                method="POST"
                                                class="reset-password-form"
                                            >
                                                <?= csrf_field() ?>

                                                <label>Password Baru</label>

                                                <div class="password-input-wrapper">
                                                    <input
                                                        type="password"
                                                        name="passwordBaru"
                                                        placeholder="Minimal 6 karakter"
                                                        minlength="6"
                                                        required
                                                    >

                                                    <button
                                                        type="button"
                                                        class="toggle-password"
                                                        aria-label="Lihat password"
                                                        onclick="togglePassword(this)"
                                                    >
                                                        <i class="bi bi-eye-slash-fill"></i>
                                                    </button>
                                                </div>

                                                <label>Konfirmasi Password</label>

                                                <div class="password-input-wrapper">
                                                    <input
                                                        type="password"
                                                        name="konfirmasiPassword"
                                                        placeholder="Ulangi password baru"
                                                        minlength="6"
                                                        required
                                                    >

                                                    <button
                                                        type="button"
                                                        class="toggle-password"
                                                        aria-label="Lihat konfirmasi password"
                                                        onclick="togglePassword(this)"
                                                    >
                                                        <i class="bi bi-eye-slash-fill"></i>
                                                    </button>
                                                </div>

                                                <button type="submit">
                                                    Simpan Password
                                                </button>
                                            </form>
                                        </details>

                                        <form
                                            action="<?= site_url('admin/pengguna/hapus/' . $pengguna['idUser']) ?>"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna <?= esc($pengguna['username']) ?>? Data akun dan profil terkait akan dihapus.');"
                                        >
                                            <?= csrf_field() ?>

                                            <button type="submit" class="delete-user-button">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="empty-user">
                                Belum ada data pengguna.
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p id="hasilPencarian" class="search-result"></p>

    </section>

</main>

<script>
// =====================================
// PENCARIAN DAN FILTER PENGGUNA
// =====================================

const inputCari = document.getElementById('cariPengguna');
const filterRole = document.getElementById('filterRole');
const tabelPengguna = document.getElementById('daftarPengguna');
const hasilPencarian = document.getElementById('hasilPencarian');

function filterPengguna() {
    const kataKunci = inputCari.value.toLowerCase().trim();
    const roleDipilih = filterRole.value;
    const baris = tabelPengguna.querySelectorAll('tr[data-role]');

    let jumlahTampil = 0;

    baris.forEach((barisPengguna) => {
        const nama = barisPengguna.dataset.nama;
        const username = barisPengguna.dataset.username;
        const role = barisPengguna.dataset.role;

        const cocokKataKunci =
            nama.includes(kataKunci) ||
            username.includes(kataKunci);

        const cocokRole =
            roleDipilih === '' || role === roleDipilih;

        const tampil = cocokKataKunci && cocokRole;

        barisPengguna.style.display = tampil ? '' : 'none';

        if (tampil) {
            jumlahTampil++;
        }
    });

    hasilPencarian.textContent =
        baris.length > 0
            ? jumlahTampil + ' pengguna ditampilkan.'
            : '';
}

inputCari.addEventListener('input', filterPengguna);
filterRole.addEventListener('change', filterPengguna);

filterPengguna();

// =====================================
// TAMPILKAN / SEMBUNYIKAN PASSWORD
// =====================================

function togglePassword(button) {
    const input = button.parentElement.querySelector('input');
    const icon = button.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';

        icon.classList.remove('bi-eye-slash-fill');
        icon.classList.add('bi-eye-fill');

        button.setAttribute('aria-label', 'Sembunyikan password');
    } else {
        input.type = 'password';

        icon.classList.remove('bi-eye-fill');
        icon.classList.add('bi-eye-slash-fill');

        button.setAttribute('aria-label', 'Tampilkan password');
    }
}

// =====================================
// MENU HAMBURGER ADMIN
// =====================================

const hamburgerButton = document.getElementById('hamburgerButton');
const adminMenu = document.getElementById('adminMenu');

hamburgerButton.addEventListener('click', function () {
    const menuTerbuka = adminMenu.classList.toggle('show');

    hamburgerButton.setAttribute('aria-expanded', menuTerbuka);
    hamburgerButton.setAttribute(
        'aria-label',
        menuTerbuka ? 'Tutup menu navigasi' : 'Buka menu navigasi'
    );

    const icon = hamburgerButton.querySelector('i');

    icon.className = menuTerbuka
        ? 'bi bi-x-lg'
        : 'bi bi-list';
});

// Tutup menu ketika pengguna mengeklik area di luar menu
document.addEventListener('click', function (event) {
    if (
        !adminMenu.contains(event.target) &&
        !hamburgerButton.contains(event.target)
    ) {
        adminMenu.classList.remove('show');
        hamburgerButton.setAttribute('aria-expanded', 'false');
        hamburgerButton.setAttribute('aria-label', 'Buka menu navigasi');

        hamburgerButton.querySelector('i').className = 'bi bi-list';
    }
});
</script>

</body>
</html>
