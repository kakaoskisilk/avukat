<?php
require_once __DIR__ . '/includes/bootstrap.php';
App\Auth::requireAuth();
require_once __DIR__ . '/includes/header.php';

$hearings = (new App\Repositories\HearingRepository(App\Database::connection()))->upcomingForUser(App\Auth::user()['id'], 100);
?>
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Duruşma Takvimi</h5>
        <a href="/widgets.php" class="btn btn-sm btn-outline-secondary">Widgetlara Dön</a>
    </div>
    <div class="card-body">
        <?php if (!$hearings): ?>
            <p class="text-muted mb-0">Yaklaşan duruşma bulunmuyor.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tarih</th>
                            <th>Müvekkil</th>
                            <th>Dosya No</th>
                            <th>Mahkeme</th>
                            <th>Not</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hearings as $hearing): ?>
                            <tr>
                                <td><?= date('d.m.Y H:i', strtotime($hearing['hearing_date'])) ?></td>
                                <td><?= htmlspecialchars($hearing['client_name']) ?></td>
                                <td><?= htmlspecialchars($hearing['case_no']) ?></td>
                                <td><?= htmlspecialchars($hearing['courtroom']) ?></td>
                                <td><?= nl2br(htmlspecialchars($hearing['notes'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
