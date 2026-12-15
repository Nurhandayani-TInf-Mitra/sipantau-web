<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >
</head>
<body>

<header class="header">
    <div class="brand">
        <img src="<?= base_url('assets/images/sipantau-logo.png') ?>" alt="Logo SiPantau">
        <div>
            <h1>SiPantau</h1>
            <p>Sistem Pemantauan Akademik dan Perilaku Siswa</p>
        </div>
    </div>
</header>

<main class="dashboard-container">

    <section class="change-password-section">

        <div class="change-password-heading">
            <h2>Ganti Password</h2>
            <p>Silakan masukkan password lama dan password baru Anda.</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert-error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('validation')): ?>
            <div class="alert-error">
                <?php foreach (session()->getFlashdata('validation') as $pesan): ?>
                    <p><?= esc($pesan) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form
            action="<?= site_url('orang-tua/ganti-password/proses') ?>"
            method="post"
            class="change-password-form"
        >
            <?= csrf_field() ?>

            <div class="password-field">
                <label for="passwordLama">Password Lama</label>

                <div class="password-input-wrapper">
                    <input
                        type="password"
                        id="passwordLama"
                        name="passwordLama"
                        placeholder="Masukkan password lama"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="passwordLama"
                        aria-label="Tampilkan password lama"
                    >
                        <i class="bi bi-eye-slash-fill"></i>
                    </button>
                </div>
            </div>

            <div class="password-field">
                <label for="passwordBaru">Password Baru</label>

                <div class="password-input-wrapper">
                    <input
                        type="password"
                        id="passwordBaru"
                        name="passwordBaru"
                        placeholder="Masukkan password baru"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="passwordBaru"
                        aria-label="Tampilkan password baru"
                    >
                        <i class="bi bi-eye-slash-fill"></i>
                    </button>
                </div>
            </div>

            <div class="password-field">
                <label for="konfirmasiPassword">Konfirmasi Password Baru</label>

                <div class="password-input-wrapper">
                    <input
                        type="password"
                        id="konfirmasiPassword"
                        name="konfirmasiPassword"
                        placeholder="Masukkan kembali password baru"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="konfirmasiPassword"
                        aria-label="Tampilkan konfirmasi password"
                    >
                        <i class="bi bi-eye-slash-fill"></i>
                    </button>
                </div>
            </div>

            <div class="change-password-actions">
                <a href="<?= site_url('orang-tua/profil') ?>" class="cancel-button">
                    Batal
                </a>

                <button type="submit" class="save-password-button">
                    Ganti Password
                </button>
            </div>

        </form>

    </section>

</main>

<script>

document.querySelectorAll('.toggle-password').forEach(function(button) {
    button.addEventListener('click', function() {
        const input = document.getElementById(this.dataset.target);
        const icon = this.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye-slash-fill');
            icon.classList.add('bi-eye-fill');
            this.setAttribute('aria-label', 'Sembunyikan password');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-fill');
            icon.classList.add('bi-eye-slash-fill');
            this.setAttribute('aria-label', 'Tampilkan password');
        }
    });
});

</script>

</body>
</html>