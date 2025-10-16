<?php
require_once __DIR__ . '/includes/bootstrap.php';
App\Auth::requireAuth();
require_once __DIR__ . '/includes/header.php';

$logRepo = new App\Repositories\SearchLogRepository(App\Database::connection());
$history = $logRepo->historyForUser(App\Auth::user()['id'], 100);
?>
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Arama Geçmişim</h5>
        <a href="/search.php" class="btn btn-sm btn-outline-primary">Yeni Arama</a>
    </div>
    <div class="card-body">
        <?php if (!$history): ?>
            <p class="text-muted mb-0">Henüz arama kaydınız yok.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Anahtar Kelime</th>
                            <th>Filtreler</th>
                            <th>Tarih</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['query']) ?></td>
                                <td><small class="text-muted"><?= htmlspecialchars($row['filters']) ?></small></td>
                                <td><?= date('d.m.Y H:i', strtotime($row['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
