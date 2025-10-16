<?php
require_once __DIR__ . '/../includes/bootstrap.php';
App\Auth::requireAuth();

header('Content-Type: application/json');

$caseId = (int)($_GET['id'] ?? 0);
$caseRepo = new App\Repositories\CaseRepository(App\Database::connection());
$case = $caseRepo->find($caseId);

if (!$case) {
    echo json_encode(['error' => 'Karar bulunamadı.']);
    exit;
}

// Burada gerçek bir yapay zekâ servisine istek atabilirsiniz. Demo amaçlı statik özet dönüyoruz.
$summary = sprintf('%s kararına ilişkin özet: %s mahkemesinin %s dairesi tarafından %s tarihinde verilen kararın anahtar kelimeleri %s olarak öne çıkmaktadır.',
    $case['title'],
    $case['court'],
    $case['chamber'],
    date('d.m.Y', strtotime($case['decision_date'])),
    $case['keywords']
);

echo json_encode([
    'case_id' => $case['id'],
    'summary' => $summary,
]);
