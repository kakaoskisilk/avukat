<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/pdf.php';
App\Auth::requireAuth();

$caseId = (int)($_GET['id'] ?? 0);
$caseRepo = new App\Repositories\CaseRepository(App\Database::connection());
$case = $caseRepo->find($caseId);

if (!$case) {
    flash('error', 'Karar bulunamadı.');
    redirect('/search.php');
}

$title = sprintf('%s - %s', $case['court'], $case['title']);
$body = "Mahkeme: {$case['court']}\nDaire: {$case['chamber']}\nKarar Tarihi: " . date('d.m.Y', strtotime($case['decision_date'])) . "\nEsas/Karar No: {$case['case_no']} / {$case['decision_no']}\nKaynak: {$case['source']}\nAnahtar Kelimeler: {$case['keywords']}\n\nMetin:\n" . $case['body'];

$pdf = generate_simple_pdf($title, $body);

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="karar-' . $case['id'] . '.pdf"');
header('Content-Length: ' . strlen($pdf));
echo $pdf;
exit;
