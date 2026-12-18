<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">

    <style>
        /* ==============================
           ANALISIS AI
        ============================== */

        .ai-section {
            margin-top: 20px;
            padding: 10px;
            background: #f9edf8;
            border: 1px solid #ebc9e7;
            border-radius: 20px;
        }

        .ai-card {
            background: #ffffff;
            border: 1px solid #ead0e6;
            border-radius: 17px;
            padding: 18px;
        }

        .ai-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .ai-header-icon {
            font-size: 22px;
            color: #9955a5;
        }

        .ai-header h3 {
            margin: 0;
            font-size: 19px;
            font-weight: 700;
            color: #29232b;
        }

        .ai-category {
            padding: 16px;
            border: 1px solid;
            border-radius: 13px;
            margin-bottom: 17px;
        }

        .ai-category h2 {
            margin: 0 0 9px;
            font-size: 22px;
            line-height: 1.4;
            font-weight: 800;
        }

        .ai-category p {
            margin: 5px 0;
            font-size: 15px;
            line-height: 1.5;
        }

        /* Pendampingan Rutin - Hijau */
        .ai-category.ai-rutin {
            background: #e8f4ef;
            border-color: #b8d6c9;
        }

        .ai-rutin h2 {
            color: #39945d;
        }

        /* Pendampingan Lebih - Kuning */
        .ai-category.ai-lebih {
            background: #f7f3e9;
            border-color: #dfd1ae;
        }

        .ai-lebih h2 {
            color: #b58335;
        }

        /* Pendampingan Intensif - Merah */
        .ai-category.ai-intensif {
            background: #fbe9e9;
            border-color: #e9bcbc;
        }

        .ai-intensif h2 {
            color: #d94b57;
        }

        /* Jika hasil kategori belum dikenali */
        .ai-category.ai-tidak-tersedia {
            background: #f4f0f5;
            border-color: #d9cbdc;
        }

        .ai-tidak-tersedia h2 {
            color: #777777;
        }

        .ai-variables {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .ai-variable {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-size: 16px;
        }

        .ai-variable span {
            color: #555555;
        }

        .ai-variable strong {
            color: #252525;
            text-align: right;
        }

        .ai-divider {
            border: none;
            border-top: 1px solid #dddddd;
            margin: 17px 0 12px;
        }

        .ai-period {
            font-size: 14px;
            color: #666666;
            line-height: 1.6;
            margin-bottom: 10px;
        }

        .ai-information {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .ai-information p {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin: 0;
            font-size: 14px;
            line-height: 1.6;
            color: #555555;
        }

        .ai-information .info-icon {
            flex-shrink: 0;
        }

        .ai-error {
            padding: 13px;
            background: #fff0f0;
            color: #bd3030;
            border: 1px solid #f0caca;
            border-radius: 10px;
            font-size: 14px;
            line-height: 1.5;
        }

        .ai-unavailable {
            padding: 15px;
            text-align: center;
            background: #f8f5f8;
            border-radius: 10px;
            color: #777777;
            font-size: 14px;
        }

        @media (max-width: 480px) {
            .ai-section {
                padding: 8px;
            }

            .ai-card {
                padding: 15px;
            }

            .ai-header h3 {
                font-size: 19px;
            }

            .ai-category h2 {
                font-size: 21px;
            }

            .ai-variable {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <div class="brand">
        <img
            src="<?= base_url('assets/images/sipantau-logo.png') ?>"
            alt="Logo SiPantau"
        >

        <div>
            <h1>SiPantau</h1>
            <p>Sistem Pemantauan Akademik dan Perilaku Siswa</p>
        </div>
    </div>
</header>

<main class="dashboard-container">

    <?php if (!empty($apiError)): ?>
        <div class="alert-error">
            <?= esc($apiError) ?>
        </div>
    <?php endif; ?>

    <!-- ==============================
         INFORMASI ORANG TUA
    =============================== -->

    <div class="parent-info">
        <div class="parent-avatar">👤</div>

        <div class="parent-text">

            <?php if ($orangTua !== null): ?>

                <p class="parent-name">
                    <?= esc($orangTua['namaOrtu'] ?? '-') ?>
                </p>

                <p class="parent-id">
                    ID Orang Tua:
                    <?= esc($orangTua['idOrtu'] ?? '-') ?>
                </p>

            <?php else: ?>

                <p>Data orang tua tidak ditemukan.</p>

            <?php endif; ?>

        </div>
    </div>


    <!-- ==============================
         PEMILIHAN DAN INFORMASI ANAK
    =============================== -->

    <?php if (empty($daftarSiswa)): ?>

        <section class="student-section">

            <h3>Informasi Anak</h3>

            <p>
                Belum ada data anak yang terhubung dengan akun Anda.
            </p>

        </section>

    <?php elseif ($siswaTerpilih === null): ?>

        <section class="student-section">

            <h3>Pilih Anak</h3>

            <p>
                Silakan pilih anak yang ingin Anda pantau.
            </p>

            <div class="student-grid">

                <?php foreach ($daftarSiswa as $siswa): ?>

                    <a
                        href="<?= site_url('orang-tua/dashboard') . '?nis=' . rawurlencode($siswa['nis']) ?>"
                        class="student-card student-select-card"
                    >

                        <div class="student-avatar">👤</div>

                        <div class="student-card-info">

                            <h4>
                                <?= esc($siswa['namaSiswa'] ?? '-') ?>
                            </h4>

                            <p>
                                Kelas:
                                <?= esc($siswa['kelas']['namaKelas'] ?? '-') ?>
                            </p>

                            <p>
                                NIS:
                                <?= esc($siswa['nis'] ?? '-') ?>
                            </p>

                        </div>

                        <span class="student-arrow">›</span>

                    </a>

                <?php endforeach; ?>

            </div>

        </section>

    <?php else: ?>

        <!-- INFORMASI ANAK TERPILIH -->

        <section class="student-section">

            <div class="selected-student-heading">

                <div>
                    <h3>Informasi Anak</h3>
                    <p>Anak yang sedang Anda pantau.</p>
                </div>

                <?php if ($jumlahSiswa > 1): ?>

                    <a
                        href="<?= site_url('orang-tua/dashboard') ?>"
                        class="change-student-button"
                    >
                        <span>↻</span> Pilih Anak
                    </a>

                <?php endif; ?>

            </div>

            <div class="selected-student-card">

                <div class="student-avatar">👤</div>

                <div class="student-card-info">

                    <h4>
                        <?= esc($siswaTerpilih['namaSiswa'] ?? '-') ?>
                    </h4>

                    <p>
                        Kelas:
                        <?= esc($siswaTerpilih['kelas']['namaKelas'] ?? '-') ?>
                    </p>

                    <p>
                        NIS:
                        <?= esc($siswaTerpilih['nis'] ?? '-') ?>
                    </p>

                </div>

            </div>

        </section>


        <!-- ==============================
             ANALISIS AI
        =============================== -->

        <?php

        // Data hasil analisis dari Spring Boot API.
        $hasilAi = is_array($hasilAi ?? null)
            ? $hasilAi
            : [];

        // Output linguistik Fuzzy Mamdani.
        $hasilAnalisis = trim(
            (string) ($hasilAi['kategoriPengawasan'] ?? '')
        );

        // Pemetaan output Fuzzy menjadi kategori pendampingan.
        $pemetaanKategori = [

            'Cukup' => [
                'nama' => 'Pendampingan Rutin',
                'kelas' => 'ai-rutin'
            ],

            'Sedang' => [
                'nama' => 'Pendampingan Lebih',
                'kelas' => 'ai-lebih'
            ],

            'Lebih Ketat' => [
                'nama' => 'Pendampingan Intensif',
                'kelas' => 'ai-intensif'
            ]

        ];

        $kategoriData = $pemetaanKategori[$hasilAnalisis] ?? [
            'nama' => 'Hasil analisis belum tersedia',
            'kelas' => 'ai-tidak-tersedia'
        ];

        $kategori = $kategoriData['nama'];
        $kelasKategori = $kategoriData['kelas'];

        // Memastikan hasil analisis benar-benar tersedia.
        $analisisTersedia = !empty($hasilAi)
            && isset($pemetaanKategori[$hasilAnalisis])
            && isset($hasilAi['nilaiAkhir']);

        // Format nilai dengan dua angka desimal.
        $formatNilai = static function ($nilai) {

            if ($nilai === null || !is_numeric($nilai)) {
                return '-';
            }

            return number_format(
                (float) $nilai,
                2,
                ',',
                '.'
            );
        };

        // Format periode analisis.
        $tanggalMulai = !empty($hasilAi['tanggalMulai'])
            ? date(
                'd/m/Y',
                strtotime($hasilAi['tanggalMulai'])
            )
            : '-';

        $tanggalAkhir = !empty($hasilAi['tanggalAkhir'])
            ? date(
                'd/m/Y',
                strtotime($hasilAi['tanggalAkhir'])
            )
            : '-';

        // Data perilaku hanya ditampilkan jika digunakan AI.
        $menggunakanPerilaku = (
            $hasilAi['menggunakanPerilaku'] ?? false
        ) === true;

        $nilaiPerilaku = $menggunakanPerilaku
            ? $formatNilai($hasilAi['nilaiPerilaku'] ?? null)
            : 'Tidak tersedia';

        ?>

        <section class="ai-section">

            <div class="ai-card">

                <div class="ai-header">

                    <span class="ai-header-icon">✦</span>

                    <h3>Analisis Pendampingan Siswa</h3>

                </div>


                <?php if (!empty($aiError)): ?>

                    <!-- Jika API AI mengalami kesalahan -->

                    <div class="ai-error">
                        Gagal mengambil hasil analisis AI:
                        <?= esc($aiError) ?>
                    </div>

                <?php elseif (!$analisisTersedia): ?>

                    <!-- Jika hasil analisis belum tersedia -->

                    <div class="ai-unavailable">
                        Hasil analisis pendampingan siswa belum tersedia.
                    </div>

                <?php else: ?>

                    <!-- KATEGORI HASIL AI -->

                    <div class="ai-category <?= esc($kelasKategori) ?>">

                        <h2>
                            <?= esc($kategori) ?>
                        </h2>

                        <p>
                            Hasil analisis:
                            <strong>
                                <?= esc($hasilAnalisis) ?>
                            </strong>
                        </p>

                    </div>


                    <!-- VARIABEL INPUT FUZZY -->

                    <div class="ai-variables">

                        <div class="ai-variable">

                            <span>Akademik</span>

                            <strong>
                                <?= esc($formatNilai($hasilAi['nilaiAkademik'] ?? null)) ?>
                            </strong>

                        </div>


                        <div class="ai-variable">

                            <span>Kehadiran</span>

                            <strong>
                                <?= esc($formatNilai($hasilAi['nilaiKehadiran'] ?? null)) ?>
                            </strong>

                        </div>


                        <div class="ai-variable">

                            <span>Perilaku</span>

                            <strong>
                                <?= esc($nilaiPerilaku) ?>
                            </strong>

                        </div>

                    </div>


                    <hr class="ai-divider">


                    <!-- PERIODE ANALISIS -->

                    <div class="ai-period">

                        Periode analisis:
                        <?= esc($tanggalMulai) ?>
                        s.d.
                        <?= esc($tanggalAkhir) ?>

                    </div>


                    <!-- KETERANGAN ANALISIS -->

                    <div class="ai-information">

                        <?php if (!empty($hasilAi['keteranganAkademik'])): ?>

                            <p>
                                <span class="info-icon">ⓘ</span>

                                <span>
                                    <?= esc($hasilAi['keteranganAkademik']) ?>
                                </span>
                            </p>

                        <?php endif; ?>


                        <?php if (!empty($hasilAi['keteranganPerilaku'])): ?>

                            <p>
                                <span class="info-icon">ⓘ</span>

                                <span>
                                    <?= esc($hasilAi['keteranganPerilaku']) ?>
                                </span>
                            </p>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>

            </div>

        </section>


        <!-- ==============================
             MENU PEMANTAUAN
        =============================== -->

        <section class="menu-section">

            <h3>Menu Pemantauan</h3>

            <div class="menu-grid">

                <a
                    href="<?= site_url('orang-tua/tugas') . '?nis=' . rawurlencode($siswaTerpilih['nis']) ?>"
                    class="menu-card menu-tugas"
                >
                    <span>📋</span>
                    <strong>Tugas</strong>
                </a>


                <a
                    href="<?= site_url('orang-tua/nilai') . '?nis=' . rawurlencode($siswaTerpilih['nis']) ?>"
                    class="menu-card menu-nilai"
                >
                    <span>📊</span>
                    <strong>Nilai</strong>
                </a>


                <a
                    href="<?= site_url('orang-tua/absensi') . '?nis=' . rawurlencode($siswaTerpilih['nis']) ?>"
                    class="menu-card menu-absensi"
                >
                    <span>📅</span>
                    <strong>Absensi</strong>
                </a>


                <a
                    href="<?= site_url('orang-tua/perilaku') . '?nis=' . rawurlencode($siswaTerpilih['nis']) ?>"
                    class="menu-card menu-perilaku"
                >
                    <span>🧠</span>
                    <strong>Perilaku</strong>
                </a>

            </div>

        </section>

    <?php endif; ?>

</main>


<!-- ==============================
     NAVIGASI BAWAH
=============================== -->

<nav class="bottom-nav">

    <a
        href="<?= site_url('orang-tua/dashboard') ?>"
        class="nav-item active"
    >
        <span>⌂</span>
        <small>Beranda</small>
    </a>


    <a
        href="<?= site_url('orang-tua/profil') ?>"
        class="nav-item"
    >
        <span>👤</span>
        <small>Profil</small>
    </a>

</nav>

</body>
</html>
