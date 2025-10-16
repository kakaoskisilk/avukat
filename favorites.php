<?php
require_once __DIR__ . '/includes/bootstrap.php';
App\Auth::requireAuth();
require_once __DIR__ . '/includes/header.php';

$favRepo = new App\Repositories\FavoriteRepository(App\Database::connection());
$favorites = $favRepo->list(App\Auth::user()['id']);
?>
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Favori Kararlarım</h5>
        <a href="/search.php" class="btn btn-sm btn-outline-primary">Yeni Arama Yap</a>
    </div>
    <div class="card-body">
        <?php if (!$favorites): ?>
            <p class="text-muted mb-0">Henüz favorilere eklenmiş karar yok.</p>
        <?php else: ?>
            <?php foreach ($favorites as $case): ?>
                <div class="border rounded-3 p-3 mb-3">
                    <h5 class="mb-1"><a href="/view_case.php?id=<?= $case['id'] ?>" class="text-decoration-none"><?= htmlspecialchars($case['title']) ?></a></h5>
                    <div class="text-muted small mb-2"><?= htmlspecialchars($case['court']) ?> • <?= htmlspecialchars($case['chamber']) ?> • <?= date('d.m.Y', strtotime($case['decision_date'])) ?></div>
                    <p class="text-muted mb-2"><?= htmlspecialchars(mb_strimwidth($case['summary'] ?: $case['body'], 0, 280, '...')) ?></p>
                    <div class="d-flex gap-2">
                        <a href="/view_case.php?id=<?= $case['id'] ?>" class="btn btn-sm btn-outline-primary">Detay</a>
                        <a href="/toggle_favorite.php?id=<?= $case['id'] ?>" class="btn btn-sm btn-outline-danger" data-toggle="favorite">Favorilerden Çıkar</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
