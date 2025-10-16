<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/pdf.php';
App\Auth::requireAuth();

$db = App\Database::connection();
$caseRepo = new App\Repositories\CaseRepository($db);

$query = trim($_GET['q'] ?? '');
$filters = [
    'chamber' => trim($_GET['chamber'] ?? ''),
    'court' => trim($_GET['court'] ?? ''),
    'from_date' => trim($_GET['from_date'] ?? ''),
    'to_date' => trim($_GET['to_date'] ?? ''),
    'q' => $query,
];

$results = $query ? $caseRepo->search($filters, 50, 0) : [];

$body = "Arama: $query\nFiltreler: " . json_encode($filters, JSON_UNESCAPED_UNICODE) . "\nToplam Sonuç: " . count($results) . "\n\n";

foreach ($results as $index => $case) {
    $body .= ($index + 1) . ". " . $case['title'] . " - " . $case['court'] . " - " . date('d.m.Y', strtotime($case['decision_date'])) . "\n";
}

$pdf = generate_simple_pdf('Arama Raporu', $body);

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="arama-raporu.pdf"');
header('Content-Length: ' . strlen($pdf));
echo $pdf;
exit;
