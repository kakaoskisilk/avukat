<?php
require_once __DIR__ . '/includes/bootstrap.php';
App\Auth::requireAuth();
require_once __DIR__ . '/includes/header.php';

$db = App\Database::connection();
$caseRepo = new App\Repositories\CaseRepository($db);
$logRepo = new App\Repositories\SearchLogRepository($db);
$favRepo = new App\Repositories\FavoriteRepository($db);

$query = trim($_GET['q'] ?? '');
$filters = [
    'chamber' => trim($_GET['chamber'] ?? ''),
    'court' => trim($_GET['court'] ?? ''),
    'from_date' => trim($_GET['from_date'] ?? ''),
    'to_date' => trim($_GET['to_date'] ?? ''),
];

$results = [];
if ($query !== '') {
    $filters['q'] = $query;
    $results = $caseRepo->search($filters, 30, 0);
    $logRepo->log(App\Auth::user()['id'], $query, $filters);
}
?>
<div class="row">
    <div class="col-lg-3">
        <div class="card shadow-sm mb-4">
            <div class="card-header">Filtreler</div>
            <div class="card-body">
                <form method="get">
                    <div class="mb-3">
                        <label class="form-label">Anahtar Kelime</label>
                        <input type="text" name="q" value="<?= htmlspecialchars($query) ?>" class="form-control" placeholder="Örn. iş kazası">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mahkeme</label>
                        <input type="text" name="court" value="<?= htmlspecialchars($filters['court']) ?>" class="form-control" placeholder="Yargıtay">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Daire</label>
                        <input type="text" name="chamber" value="<?= htmlspecialchars($filters['chamber']) ?>" class="form-control" placeholder="11. Hukuk">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Başlangıç Tarihi</label>
                        <input type="date" name="from_date" value="<?= htmlspecialchars($filters['from_date']) ?>" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bitiş Tarihi</label>
                        <input type="date" name="to_date" value="<?= htmlspecialchars($filters['to_date']) ?>" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Ara</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">Hızlı Aksiyonlar</div>
            <div class="list-group list-group-flush">
                <a href="/favorites.php" class="list-group-item list-group-item-action">Favorilerim</a>
                <a href="/history.php" class="list-group-item list-group-item-action">Arama Geçmişim</a>
                <a href="/widgets.php" class="list-group-item list-group-item-action">Ofis Paneli</a>
            </div>
        </div>
    </div>
    <div class="col-lg-9">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <strong>Arama Sonuçları</strong>
                    <?php if ($query): ?>
                        <small class="text-muted">"<?= htmlspecialchars($query) ?>" için <?= count($results) ?> kayıt bulundu.</small>
                    <?php endif; ?>
                </div>
                <a href="/export_search.php?<?= http_build_query(array_merge(['q' => $query], $filters)) ?>" class="btn btn-sm btn-outline-secondary">PDF indir</a>
            </div>
            <div class="card-body">
                <?php if ($query === ''): ?>
                    <p class="text-muted">Arama yapmak için anahtar kelime giriniz.</p>
                <?php elseif (!$results): ?>
                    <p class="text-muted">Sonuç bulunamadı. Farklı filtreler deneyin.</p>
                <?php else: ?>
                    <?php foreach ($results as $case): ?>
                        <div class="border rounded-3 p-3 mb-3 card-highlight">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="mb-1"><a href="/view_case.php?id=<?= $case['id'] ?>" class="text-decoration-none"><?= htmlspecialchars($case['title']) ?></a></h5>
                                    <div class="text-muted small">
                                        <?= htmlspecialchars($case['court']) ?> • <?= htmlspecialchars($case['chamber']) ?> • <?= date('d.m.Y', strtotime($case['decision_date'])) ?>
                                    </div>
                                </div>
                                <a href="/toggle_favorite.php?id=<?= $case['id'] ?>" class="btn btn-sm <?= $favRepo->exists($user['id'], $case['id']) ? 'btn-success' : 'btn-outline-primary' ?>" data-toggle="favorite">
                                    <?= $favRepo->exists($user['id'], $case['id']) ? 'Favorilerden Çıkar' : 'Favorilere Ekle' ?>
                                </a>
                            </div>
                            <p class="mt-2 text-muted"><?= htmlspecialchars(mb_strimwidth($case['summary'] ?: $case['body'], 0, 240, '...')) ?></p>
                            <div class="d-flex gap-2">
                                <a href="/view_case.php?id=<?= $case['id'] ?>" class="btn btn-sm btn-link">Detayları Gör</a>
                                <a href="/export_case.php?id=<?= $case['id'] ?>" class="btn btn-sm btn-outline-secondary">PDF İndir</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
