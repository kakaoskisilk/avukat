<?php
require_once __DIR__ . '/includes/bootstrap.php';
App\Auth::requireAuth();
require_once __DIR__ . '/includes/header.php';

$db = App\Database::connection();
$user = App\Auth::user();
$hearingRepo = new App\Repositories\HearingRepository($db);
$taskRepo = new App\Repositories\TaskRepository($db);
$noteRepo = new App\Repositories\NoteRepository($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'hearing') {
        $hearingRepo->create($user['id'], [
            'client_name' => trim($_POST['client_name'] ?? ''),
            'case_no' => trim($_POST['case_no'] ?? ''),
            'courtroom' => trim($_POST['courtroom'] ?? ''),
            'hearing_date' => $_POST['hearing_date'] ?? date('Y-m-d'),
            'notes' => trim($_POST['notes'] ?? ''),
        ]);
        flash('success', 'Duruşma kaydı oluşturuldu.');
    } elseif ($action === 'task') {
        $taskRepo->create($user['id'], [
            'title' => trim($_POST['title'] ?? ''),
            'due_date' => $_POST['due_date'] ?? date('Y-m-d'),
            'status' => $_POST['status'] ?? 'pending',
        ]);
        flash('success', 'Görev eklendi.');
    } elseif ($action === 'note') {
        $noteRepo->create($user['id'], [
            'title' => trim($_POST['title'] ?? ''),
            'body' => trim($_POST['body'] ?? ''),
        ]);
        flash('success', 'Not kaydedildi.');
    }
    redirect('/widgets.php');
}

if (isset($_GET['task']) && isset($_GET['status'])) {
    $taskRepo->updateStatus((int)$_GET['task'], $_GET['status']);
    flash('success', 'Görev durumu güncellendi.');
    redirect('/widgets.php');
}

$hearings = $hearingRepo->upcomingForUser($user['id']);
$tasks = $taskRepo->listForUser($user['id']);
$notes = $noteRepo->listForUser($user['id']);
?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm mb-4 widget-card">
            <div class="card-header">Yeni Duruşma Planla</div>
            <div class="card-body">
                <form method="post" class="vstack gap-3">
                    <input type="hidden" name="action" value="hearing">
                    <div>
                        <label class="form-label">Müvekkil</label>
                        <input type="text" name="client_name" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Dosya No</label>
                        <input type="text" name="case_no" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Mahkeme / Salon</label>
                        <input type="text" name="courtroom" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Tarih</label>
                        <input type="datetime-local" name="hearing_date" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Not</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>
                    <button class="btn btn-primary" type="submit">Kaydet</button>
                </form>
            </div>
        </div>
        <div class="card shadow-sm widget-card">
            <div class="card-header">Not Ekle</div>
            <div class="card-body">
                <form method="post" class="vstack gap-3">
                    <input type="hidden" name="action" value="note">
                    <div>
                        <label class="form-label">Başlık</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Not</label>
                        <textarea name="body" class="form-control" rows="4" required></textarea>
                    </div>
                    <button class="btn btn-secondary" type="submit">Kaydet</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Duruşma Takvimi</span>
                <a href="/calendar.php" class="btn btn-sm btn-outline-primary">Takvimi Aç</a>
            </div>
            <div class="card-body">
                <?php if (!$hearings): ?>
                    <p class="text-muted mb-0">Yaklaşan duruşma kaydı bulunmuyor.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Tarih</th>
                                    <th>Müvekkil</th>
                                    <th>Dosya</th>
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
                                        <td><?= htmlspecialchars($hearing['notes']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header">Görev Listesi</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <form method="post" class="card card-body h-100">
                            <input type="hidden" name="action" value="task">
                            <h6 class="mb-3">Yeni Görev</h6>
                            <div class="mb-2">
                                <label class="form-label">Görev</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Termin</label>
                                <input type="date" name="due_date" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Durum</label>
                                <select name="status" class="form-select">
                                    <option value="pending">Bekliyor</option>
                                    <option value="in_progress">Devam Ediyor</option>
                                    <option value="completed">Tamamlandı</option>
                                </select>
                            </div>
                            <button class="btn btn-success" type="submit">Ekle</button>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <?php if (!$tasks): ?>
                            <p class="text-muted">Görev bulunmuyor.</p>
                        <?php else: ?>
                            <ul class="list-group">
                                <?php foreach ($tasks as $task): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="fw-semibold"><?= htmlspecialchars($task['title']) ?></div>
                                            <small class="text-muted">Termin: <?= $task['due_date'] ? date('d.m.Y', strtotime($task['due_date'])) : '-' ?></small>
                                        </div>
                                        <div>
                                            <span class="badge bg-<?= $task['status'] === 'completed' ? 'success' : ($task['status'] === 'in_progress' ? 'warning text-dark' : 'secondary') ?> me-2"><?= strtoupper($task['status']) ?></span>
                                            <div class="btn-group btn-group-sm">
                                                <a class="btn btn-outline-secondary" href="?task=<?= $task['id'] ?>&status=pending">Bekliyor</a>
                                                <a class="btn btn-outline-warning" href="?task=<?= $task['id'] ?>&status=in_progress">Devam</a>
                                                <a class="btn btn-outline-success" href="?task=<?= $task['id'] ?>&status=completed">Bitti</a>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">Hızlı Notlarım</div>
            <div class="card-body">
                <?php if (!$notes): ?>
                    <p class="text-muted mb-0">Kayıtlı not bulunmuyor.</p>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($notes as $note): ?>
                            <div class="col-md-6">
                                <div class="border rounded-3 p-3 h-100">
                                    <h6><?= htmlspecialchars($note['title']) ?></h6>
                                    <p class="small text-muted mb-2"><?= date('d.m.Y H:i', strtotime($note['created_at'])) ?></p>
                                    <p class="mb-0"><?= nl2br(htmlspecialchars($note['body'])) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
