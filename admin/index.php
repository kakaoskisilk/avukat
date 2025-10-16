<?php
require_once __DIR__ . '/../includes/admin_header.php';

$db = App\Database::connection();
$userRepo = new App\Repositories\UserRepository($db);
$caseRepo = new App\Repositories\CaseRepository($db);
$paymentRepo = new App\Repositories\PaymentRepository($db);
$logRepo = new App\Repositories\SearchLogRepository($db);

$totalUsers = $userRepo->count();
$activeSubscribers = $userRepo->countActiveSubscribers();
$monthlyRevenue = $paymentRepo->monthlyRevenue();
$recentPayments = $paymentRepo->recent();
$topQueries = $logRepo->topQueries();
$dailyIngest = $caseRepo->dailyIngestStats();
?>
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Toplam Kullanıcı</h6>
                <h2 class="fw-bold"><?= $totalUsers ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Aktif Aboneler</h6>
                <h2 class="fw-bold text-success"><?= $activeSubscribers ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Bu Ayki Gelir</h6>
                <h2 class="fw-bold text-primary"><?= number_format($monthlyRevenue, 2) ?> TL</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Veri Kaydı (7g)</h6>
                <h2 class="fw-bold text-warning"><?= array_sum(array_column($dailyIngest, 'total')) ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header">En Çok Aranan Konular</div>
            <div class="card-body">
                <canvas id="queryChart" height="120"></canvas>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-header">Günlük Karar Çekme</div>
            <div class="card-body">
                <canvas id="ingestChart" height="120"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header">Son Ödemeler</div>
            <div class="card-body">
                <?php if (!$recentPayments): ?>
                    <p class="text-muted">Ödeme kaydı yok.</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($recentPayments as $payment): ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><?= htmlspecialchars($payment['name']) ?></span>
                                <span><?= number_format($payment['amount'], 2) ?> <?= htmlspecialchars($payment['currency']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-header">Sistem Notu</div>
            <div class="card-body">
                <p class="mb-0">Crawler günlük olarak saat 06:00’da çalıştırılır. Gerekli durumlarda aşağıdaki sekmeden manuel tetikleyebilirsiniz.</p>
            </div>
        </div>
    </div>
</div>
<script>
const queryChart = document.getElementById('queryChart');
if (queryChart) {
    new Chart(queryChart, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($topQueries, 'query')) ?>,
            datasets: [{
                label: 'Sorgu Sayısı',
                data: <?= json_encode(array_map('intval', array_column($topQueries, 'total'))) ?>,
                backgroundColor: '#0d6efd'
            }]
        }
    });
}
const ingestChart = document.getElementById('ingestChart');
if (ingestChart) {
    new Chart(ingestChart, {
        type: 'line',
        data: {
            labels: <?= json_encode(array_column($dailyIngest, 'day')) ?>,
            datasets: [{
                label: 'Yeni Karar',
                data: <?= json_encode(array_map('intval', array_column($dailyIngest, 'total'))) ?>,
                borderColor: '#198754',
                fill: false
            }]
        }
    });
}
</script>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
