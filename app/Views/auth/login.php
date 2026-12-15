<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>

<div class="login-wrapper">

    <!-- Logo dan identitas aplikasi -->
    <div class="brand-section">

        <img
            src="<?= base_url('assets/images/sipantau-logo.png') ?>"
            alt="Logo SiPantau"
            class="brand-logo"
        >

        <h1>SiPantau</h1>

        <p class="brand-description">
            Sistem Pemantauan Akademik<br>
            dan Perilaku Siswa
        </p>

    </div>

    <!-- Kartu Login -->
    <div class="login-card">

        <?php if (session()->getFlashdata('error')): ?>
            <div class="login-error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <h2 class="login-title">Masuk ke sistem</h2>

        <form id="loginForm"
                action="<?= base_url('login/authenticate') ?>"
                method="POST">

            <?= csrf_field() ?>

            <!-- Username -->
            <div class="form-group">
                <label for="username">Username</label>

                <div class="input-wrapper">

                    <span class="input-icon">
                        <i class="bi bi-person-fill"></i>
                    </span>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required
                    >

                </div>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">Password</label>

                <div class="input-wrapper">

                    <span class="input-icon">
                        <i class="bi bi-lock"></i>
                    </span>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                        aria-label="Tampilkan password"
                    >
                        <i class="bi bi-eye-slash-fill" id="eyeIcon"></i>
                    </button>

                </div>
            </div>

            <!-- Ingat Saya dan Lupa Password -->
            <div class="login-options">

                <label class="remember-option">
                    <input
                        type="checkbox"
                        id="ingatSaya"
                        name="ingatSaya"
                    >
                    <span>Ingat Saya</span>
                </label>

                <a href="#" id="forgotPassword">
                    Lupa Password?
                </a>

            </div>

            <!-- Tombol Login -->
            <div class="login-button-container">
                <button type="submit" class="login-button">
                    Login
                </button>
            </div>

        </form>

    </div>

</div>

<?= $this->endSection() ?>