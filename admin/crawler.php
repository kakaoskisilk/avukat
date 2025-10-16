<?php
require_once __DIR__ . '/../includes/admin_header.php';

$db = App\Database::connection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $output = shell_exec('php ' . escapeshellarg(__DIR__ . '/../../cron/crawler.php'));
    flash('success', 'Crawler çalıştırıldı: ' . trim($output));
    redirect('/admin/crawler.php');
}

$stmt = $db->query('SELECT * FROM crawler_logs ORDER BY created_at DESC LIMIT 50');
$logs = $stmt->fetchAll();
?>
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Crawler Yönetimi</span>
        <form method="post">
            <button type="submit" class="btn btn-sm btn-primary">Şimdi Çalıştır</button>
        </form>
    </div>
    <div class="card-body">
        <p class="text-muted">Crawler ilgili kurum sitelerinden günlük olarak veri çeker. Cron job kurulumu ile <code>php cron/crawler.php</code> komutunu her gün 06:00’da çalıştırabilirsiniz.</p>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Kaynak</th>
                        <th>Durum</th>
                        <th>Mesaj</th>
                        <th>Tarih</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?= htmlspecialchars($log['source']) ?></td>
                            <td><span class="badge bg-success"><?= strtoupper($log['status']) ?></span></td>
                            <td><?= htmlspecialchars($log['message']) ?></td>
                            <td><?= date('d.m.Y H:i', strtotime($log['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
