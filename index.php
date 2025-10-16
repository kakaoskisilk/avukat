<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (App\Auth::check()) {
    header('Location: /dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(config('name')) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= asset('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body class="d-flex align-items-center" style="min-height:100vh; background: linear-gradient(135deg, #0d1b4c, #0d6efd);">
<div class="container text-white">
    <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
            <h1 class="display-4 fw-bold mb-3">Avukatlar için profesyonel emsal karar platformu</h1>
            <p class="lead mb-4">Emsal karar arama, abonelik yönetimi, ofis paneli ve daha fazlası tek platformda.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="/register.php" class="btn btn-light btn-lg text-primary">Hemen Kayıt Ol</a>
                <a href="/login.php" class="btn btn-outline-light btn-lg">Giriş Yap</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
