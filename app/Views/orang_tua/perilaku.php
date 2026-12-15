<?php
$nis = (string) ($siswaTerpilih['nis'] ?? '');
$namaSiswa = $siswaTerpilih['namaSiswa'] ?? 'Siswa';
$namaKelas = $siswaTerpilih['kelas']['namaKelas'] ?? '-';

// Mengamankan teks sebelum ditampilkan pada HTML.
$aman = static function ($teks): string {
    return esc((string) ($teks ?? ''));
};

// Format tanggal ke bahasa Indonesia.
$formatTanggal = static function ($tanggal): string {
    $timestamp = strtotime((string) $tanggal);

    if ($timestamp === false) {
        return (string) $tanggal;
    }

    $bulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];

    return date('j', $timestamp) . ' '
        . $bulan[(int) date('n', $timestamp)] . ' '
        . date('Y', $timestamp);
};

// Normalisasi jenis perilaku.
$normalJenis = static function ($jenis): string {
    return strtolower(trim((string) $jenis));
};

// Pisahkan catatan prestasi dan pelanggaran.
$daftarPrestasi = [];
$daftarPelanggaran = [];

foreach ($daftarPerilaku as $perilaku) {
    $jenis = $normalJenis($perilaku['jenis'] ?? '');

    if ($jenis === 'prestasi') {
        $daftarPrestasi[] = $perilaku;
    } elseif ($jenis === 'pelanggaran') {
        $daftarPelanggaran[] = $perilaku;
    }
}

// Kelompokkan seluruh perilaku berdasarkan tanggal.
$kelompokPerilaku = [];

foreach ($daftarPerilaku as $perilaku) {
    $tanggalAsli = (string) ($perilaku['tanggal'] ?? '');
    $tanggal = $tanggalAsli !== ''
        ? date('Y-m-d', strtotime($tanggalAsli))
        : '';

    if ($tanggal === '' || strtotime($tanggal) === false) {
        continue;
    }

    $kelompokPerilaku[$tanggal][] = $perilaku;
}

// Urutkan catatan dalam setiap tanggal berdasarkan tanggal terbaru.
uksort($kelompokPerilaku, static function ($a, $b) {
    return strcmp($b, $a);
});

// Baca filter kategori dari URL.
$filterRiwayat = service('request')->getGet('kategori');

if (!in_array($filterRiwayat, ['prestasi', 'pelanggaran'], true)) {
    $filterRiwayat = null;
}

// Ambil riwayat berdasarkan kategori yang dipilih.
$riwayatTerpilih = [];

if ($filterRiwayat !== null) {
    foreach ($kelompokPerilaku as $tanggal => $daftarPadaTanggal) {
        $daftarSesuai = array_values(array_filter(
            $daftarPadaTanggal,
            static function ($item) use ($normalJenis, $filterRiwayat) {
                return $normalJenis($item['jenis'] ?? '') === $filterRiwayat;
            }
        ));

        if (!empty($daftarSesuai)) {
            $riwayatTerpilih[$tanggal] = $daftarSesuai;
        }
    }
}

$urlDasar = site_url('orang-tua/perilaku');
$queryNis = '?nis=' . rawurlencode($nis);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Perilaku - SiPantau') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/perilaku.css') ?>">
</head>
<body>

    <header class="perilaku-header">
        <div class="perilaku-brand">
            <img
                src="<?= base_url('assets/images/sipantau-logo.png') ?>"
                alt="Logo SiPantau"
            >

            <div class="perilaku-brand-text">
                <h1>SiPantau</h1>
                <p>Sistem Pemantauan Akademik dan Perilaku Siswa</p>
            </div>
        </div>
    </header>

    <main class="perilaku-container">

        <div class="perilaku-identitas">
            <span class="identitas-ikon">👤</span>
            <span><?= $aman($namaSiswa) ?> - <?= $aman($namaKelas) ?></span>
        </div>

        <section class="perilaku-heading">
            <h2>Riwayat Perilaku Siswa</h2>
            <p>
                Pantau catatan prestasi dan pelanggaran anak selama di sekolah.
            </p>
        </section>

        <?php if (!empty($apiError)): ?>
            <div class="perilaku-alert">
                <?= $aman($apiError) ?>
            </div>
        <?php endif; ?>

        <section class="perilaku-ringkasan">
            <h3>Ringkasan Perilaku</h3>

            <div class="ringkasan-grid">

                <a
                    href="<?= $filterRiwayat === 'prestasi'
                        ? $urlDasar . $queryNis
                        : $urlDasar . $queryNis . '&kategori=prestasi' ?>"
                    class="ringkasan-card ringkasan-prestasi <?= $filterRiwayat === 'prestasi' ? 'terpilih' : '' ?>"
                >
                    <span class="ringkasan-judul">Prestasi</span>

                    <div class="ringkasan-angka">
                        <span class="ringkasan-ikon">🏆</span>
                        <strong><?= count($daftarPrestasi) ?></strong>
                        <span>catatan</span>
                    </div>

                    <span class="ringkasan-petunjuk">
                        <?= $filterRiwayat === 'prestasi'
                            ? 'Ketuk untuk menutup filter'
                            : 'Ketuk untuk melihat riwayat' ?>
                    </span>
                </a>

                <a
                    href="<?= $filterRiwayat === 'pelanggaran'
                        ? $urlDasar . $queryNis
                        : $urlDasar . $queryNis . '&kategori=pelanggaran' ?>"
                    class="ringkasan-card ringkasan-pelanggaran <?= $filterRiwayat === 'pelanggaran' ? 'terpilih' : '' ?>"
                >
                    <span class="ringkasan-judul">Pelanggaran</span>

                    <div class="ringkasan-angka">
                        <span class="ringkasan-ikon">⚠️</span>
                        <strong><?= count($daftarPelanggaran) ?></strong>
                        <span>catatan</span>
                    </div>

                    <span class="ringkasan-petunjuk">
                        <?= $filterRiwayat === 'pelanggaran'
                            ? 'Ketuk untuk menutup filter'
                            : 'Ketuk untuk melihat riwayat' ?>
                    </span>
                </a>

            </div>
        </section>

        <section class="perilaku-riwayat">
            <h3>Riwayat Perilaku</h3>

            <?php if ($filterRiwayat === null): ?>

                <div class="perilaku-petunjuk">
                    <div class="petunjuk-ikon">☝️</div>
                    <strong>Pilih kategori perilaku</strong>
                    <p>
                        Ketuk kartu Prestasi atau Pelanggaran untuk melihat
                        riwayat perilaku sesuai kategori.
                    </p>
                </div>

            <?php elseif (empty($riwayatTerpilih)): ?>

                <div class="perilaku-kosong">
                    <div class="kosong-ikon">📋</div>
                    <p>Belum ada riwayat pada kategori ini.</p>
                </div>

            <?php else: ?>

                <div class="riwayat-daftar">

                    <?php $nomorModal = 0; ?>

                    <?php foreach ($riwayatTerpilih as $tanggal => $daftarPadaTanggal): ?>

                        <div class="riwayat-tanggal">
                            <?= $aman($formatTanggal($tanggal)) ?>
                        </div>

                        <?php foreach ($daftarPadaTanggal as $perilaku): ?>

                            <?php
                            $nomorModal++;

                            $idModal = 'rincian-perilaku-' . $nomorModal;
                            $jenis = (string) ($perilaku['jenis'] ?? '');
                            $jenisNormal = $normalJenis($jenis);

                            $isPrestasi = $jenisNormal === 'prestasi';

                            $namaGuru = $perilaku['guru']['namaGuru'] ?? '-';
                            $keterangan = trim((string) ($perilaku['keterangan'] ?? ''));

                            $kelasJenis = $isPrestasi
                                ? 'jenis-prestasi'
                                : 'jenis-pelanggaran';

                            $ikonJenis = $isPrestasi ? '🏆' : '⚠️';
                            ?>

                            <button
                                type="button"
                                class="riwayat-card"
                                onclick="bukaRincian('<?= $idModal ?>')"
                            >
                                <span class="riwayat-ikon <?= $kelasJenis ?>">
                                    <?= $ikonJenis ?>
                                </span>

                                <span class="riwayat-informasi">
                                    <strong><?= $aman($jenis) ?></strong>

                                    <span class="riwayat-keterangan">
                                        <?= $aman(
                                            $keterangan !== ''
                                                ? $keterangan
                                                : 'Tidak ada keterangan.'
                                        ) ?>
                                    </span>

                                    <small>
                                        Guru: <?= $aman($namaGuru) ?>
                                    </small>
                                </span>

                                <span class="riwayat-panah">›</span>
                            </button>

                            <div
                                class="modal-overlay"
                                id="<?= $idModal ?>"
                                onclick="tutupRincianJikaLatar(event, '<?= $idModal ?>')"
                            >
                                <div class="modal-konten">

                                    <button
                                        type="button"
                                        class="modal-tutup"
                                        onclick="tutupRincian('<?= $idModal ?>')"
                                        aria-label="Tutup"
                                    >
                                        &times;
                                    </button>

                                    <div class="modal-handle"></div>

                                    <div class="modal-ikon <?= $kelasJenis ?>">
                                        <?= $ikonJenis ?>
                                    </div>

                                    <h3><?= $aman($jenis) ?></h3>

                                    <p class="modal-tanggal">
                                        <?= $aman($formatTanggal($tanggal)) ?>
                                    </p>

                                    <div class="modal-detail">

                                        <div class="modal-detail-item">
                                            <span>Nama Guru</span>
                                            <strong><?= $aman($namaGuru) ?></strong>
                                        </div>

                                        <div class="modal-detail-item">
                                            <span>Keterangan</span>
                                            <p>
                                                <?= $aman(
                                                    $keterangan !== ''
                                                        ? $keterangan
                                                        : 'Tidak ada keterangan.'
                                                ) ?>
                                            </p>
                                        </div>

                                    </div>

                                    <button
                                        type="button"
                                        class="modal-tombol-tutup"
                                        onclick="tutupRincian('<?= $idModal ?>')"
                                    >
                                        Tutup
                                    </button>

                                </div>
                            </div>

                        <?php endforeach; ?>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>
        </section>

    </main>

    <nav class="bottom-nav">
        <a
            href="<?= site_url('orang-tua/dashboard') . $queryNis ?>"
            class="nav-item"
        >
            <span>⌂</span>
            <small>Beranda</small>
        </a>
    </nav>

    <script>
        function bukaRincian(id) {
            const modal = document.getElementById(id);

            if (modal) {
                modal.classList.add('aktif');
                document.body.classList.add('modal-terbuka');
            }
        }

        function tutupRincian(id) {
            const modal = document.getElementById(id);

            if (modal) {
                modal.classList.remove('aktif');
                document.body.classList.remove('modal-terbuka');
            }
        }

        function tutupRincianJikaLatar(event, id) {
            if (event.target.id === id) {
                tutupRincian(id);
            }
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.modal-overlay.aktif')
                    .forEach(function(modal) {
                        modal.classList.remove('aktif');
                    });

                document.body.classList.remove('modal-terbuka');
            }
        });
    </script>

</body>
</html>
