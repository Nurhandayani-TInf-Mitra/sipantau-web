<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Login - SiPantau') ?></title>

    <link rel="stylesheet"
          href="<?= base_url('assets/css/auth.css') ?>">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

    <main class="auth-container">
        <?= $this->renderSection('content') ?>
    </main>

    <script src="<?= base_url('assets/js/auth.js') ?>"></script>
</body>
</html>