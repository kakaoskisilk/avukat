<?php
require_once __DIR__ . '/includes/bootstrap.php';
App\Auth::requireAuth();
require_once __DIR__ . '/includes/header.php';

$db = App\Database::connection();
$user = App\Auth::user();
$caseRepo = new App\Repositories\CaseRepository($db);
$paymentRepo = new App\Repositories\PaymentRepository($db);
$logRepo = new App\Repositories\SearchLogRepository($db);
$favRepo = new App\Repositories\FavoriteRepository($db);

$recentSearches = $logRepo->historyForUser($user['id'], 5);
$favorites = $favRepo->list($user['id']);
$payments = $paymentRepo->findLatestForUser($user['id'], 5);
?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="dashboard-stat">
            <div>
                <h4 class="mb-1">Aktif Abonelik</h4>
                <p class="mb-0"><?= $user['subscription_expires_at'] ? 'Bitiş: ' . date('d.m.Y', strtotime($user['subscription_expires_at'])) : 'Pasif' ?></p>
            </div>
            <div class="display-6"><i class="bi bi-shield-lock"></i></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="dashboard-stat bg-success">
            <div>
                <h4 class="mb-1">Favori Kararlar</h4>
                <p class="mb-0"><?= count($favorites) ?> kayıt</p>
            </div>
            <div class="display-6"><i class="bi bi-star"></i></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="dashboard-stat bg-warning">
            <div>
                <h4 class="mb-1">Son Aramalar</h4>
                <p class="mb-0"><?= count($recentSearches) ?> kayıt</p>
            </div>
            <div class="display-6"><i class="bi bi-search"></i></div>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Ofis Paneli Kısayolları</h5>
                <a href="/widgets.php" class="btn btn-sm btn-outline-primary">Tümünü Gör</a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <a class="btn btn-outline-primary w-100" href="/search.php">Emsal Karar Ara</a>
                    </div>
                    <div class="col-md-6">
                        <a class="btn btn-outline-secondary w-100" href="/calendar.php">Duruşma Takvimi</a>
                    </div>
                    <div class="col-md-6">
                        <a class="btn btn-outline-success w-100" href="/subscription.php">Abonelik Yönetimi</a>
                    </div>
                    <div class="col-md-6">
                        <a class="btn btn-outline-dark w-100" href="/profile.php">Profil Bilgileri</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">
                Son Aramalarınız
            </div>
            <div class="card-body">
                <?php if ($recentSearches): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($recentSearches as $search): ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><?= htmlspecialchars($search['query']) ?></span>
                                <small class="text-muted"><?= date('d.m.Y H:i', strtotime($search['created_at'])) ?></small>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="mb-0">Henüz arama yapmadınız.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header">Son Ödemeler</div>
            <div class="card-body">
                <?php if ($payments): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($payments as $payment): ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><?= strtoupper($payment['method']) ?></span>
                                <span><?= number_format($payment['amount'], 2) ?> <?= htmlspecialchars($payment['currency']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="mb-0">Henüz ödeme yapmadınız.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">Favori Kararlar</div>
            <div class="card-body">
                <?php if ($favorites): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach (array_slice($favorites, 0, 5) as $case): ?>
                            <li class="list-group-item">
                                <strong><?= htmlspecialchars($case['title']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($case['chamber']) ?> - <?= date('d.m.Y', strtotime($case['decision_date'])) ?></small>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="mb-0">Favori kararınız bulunmuyor.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
