<?php
require_once __DIR__ . '/bootstrap.php';
App\Auth::requireAdmin();
$user = App\Auth::user();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yönetim - <?= htmlspecialchars(config('name')) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= asset('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body>
<div class="d-flex">
    <nav class="flex-shrink-0 p-3 bg-dark text-white" style="width:260px; min-height:100vh;">
        <a href="/admin/index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
            <span class="fs-5">Admin Paneli</span>
        </a>
        <hr class="text-secondary">
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item"><a href="/admin/index.php" class="nav-link text-white"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li><a href="/admin/users.php" class="nav-link text-white"><i class="bi bi-people me-2"></i>Kullanıcılar</a></li>
            <li><a href="/admin/payments.php" class="nav-link text-white"><i class="bi bi-credit-card me-2"></i>Ödemeler</a></li>
            <li><a href="/admin/crawler.php" class="nav-link text-white"><i class="bi bi-cloud-download me-2"></i>Crawler</a></li>
        </ul>
        <hr class="text-secondary">
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle me-2"></i><?= htmlspecialchars($user['name']) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                <li><a class="dropdown-item" href="/dashboard.php">Kullanıcı Paneli</a></li>
                <li><a class="dropdown-item" href="/logout.php">Çıkış</a></li>
            </ul>
        </div>
    </nav>
    <main class="flex-grow-1 p-4 bg-light">
<?php if ($message = flash('success')): ?>
    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<?php if ($message = flash('error')): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
