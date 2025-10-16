<?php
require_once __DIR__ . '/includes/bootstrap.php';
App\Auth::requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

$user = App\Auth::user();
$caseId = (int)($_GET['id'] ?? 0);

if ($caseId <= 0) {
    http_response_code(400);
    exit('Geçersiz karar');
}

$favRepo = new App\Repositories\FavoriteRepository(App\Database::connection());
$exists = $favRepo->exists($user['id'], $caseId);
$favRepo->toggle($user['id'], $caseId);

$status = $exists ? 'removed' : 'added';

if (strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest') {
    header('Content-Type: application/json');
    echo json_encode(['status' => $status]);
    exit;
}

flash('success', $status === 'added' ? 'Karar favorilere eklendi.' : 'Karar favorilerden çıkarıldı.');
redirect('/favorites.php');
