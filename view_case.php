<?php
require_once __DIR__ . '/includes/bootstrap.php';
App\Auth::requireAuth();
require_once __DIR__ . '/includes/header.php';

$caseId = (int)($_GET['id'] ?? 0);
$caseRepo = new App\Repositories\CaseRepository(App\Database::connection());
$case = $caseRepo->find($caseId);

if (!$case) {
    flash('error', 'Karar bulunamadı.');
    redirect('/search.php');
}

$related = $caseRepo->suggestRelated($caseId, $case);
$favRepo = new App\Repositories\FavoriteRepository(App\Database::connection());
$isFavorite = $favRepo->exists(App\Auth::user()['id'], $caseId);
?>
<div class="row">
    <div class="col-lg-9">
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="h5 mb-0"><?= htmlspecialchars($case['title']) ?></h3>
                    <small class="text-muted"><?= htmlspecialchars($case['court']) ?> • <?= htmlspecialchars($case['chamber']) ?> • <?= date('d.m.Y', strtotime($case['decision_date'])) ?></small>
                </div>
                <div class="btn-group">
                    <a href="/export_case.php?id=<?= $case['id'] ?>" class="btn btn-outline-secondary btn-sm">PDF İndir</a>
                    <a href="/api/summary.php?id=<?= $case['id'] ?>" class="btn btn-outline-primary btn-sm">Yapay Zekâ Özeti</a>
                    <form action="/toggle_favorite.php?id=<?= $case['id'] ?>" method="post">
                        <button class="btn btn-sm <?= $isFavorite ? 'btn-success' : 'btn-outline-primary' ?>" type="submit"><?= $isFavorite ? 'Favorilerden Çıkar' : 'Favoriye Ekle' ?></button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">Esas / Karar No</dt>
                    <dd class="col-sm-9"><?= htmlspecialchars($case['case_no']) ?> / <?= htmlspecialchars($case['decision_no']) ?></dd>
                    <dt class="col-sm-3">Kaynak</dt>
                    <dd class="col-sm-9"><?= htmlspecialchars($case['source']) ?></dd>
                    <dt class="col-sm-3">Anahtar Kelimeler</dt>
                    <dd class="col-sm-9"><?= htmlspecialchars($case['keywords']) ?></dd>
                </dl>
                <hr>
                <div class="case-body">
                    <?= nl2br(htmlspecialchars($case['body'])) ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card shadow-sm mb-4">
            <div class="card-header">Benzer Kararlar</div>
            <div class="card-body">
                <?php if (!$related): ?>
                    <p class="text-muted mb-0">Benzer karar bulunamadı.</p>
                <?php else: ?>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($related as $item): ?>
                            <li class="mb-3">
                                <a href="/view_case.php?id=<?= $item['id'] ?>" class="text-decoration-none">
                                    <strong><?= htmlspecialchars($item['title']) ?></strong>
                                    <br><small class="text-muted"><?= htmlspecialchars($item['chamber']) ?> • <?= date('d.m.Y', strtotime($item['decision_date'])) ?></small>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-header">Hızlı Aksiyonlar</div>
            <div class="list-group list-group-flush">
                <a href="/search.php" class="list-group-item list-group-item-action">Yeni Arama</a>
                <a href="/widgets.php" class="list-group-item list-group-item-action">Ofis Paneli</a>
                <a href="/favorites.php" class="list-group-item list-group-item-action">Favorilerim</a>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
