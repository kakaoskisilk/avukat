<?php
require_once __DIR__ . '/../includes/bootstrap.php';

use App\Database;
use App\Repositories\CaseRepository;

$db = Database::connection();
$caseRepo = new CaseRepository($db);

$sources = [
    [
        'name' => 'Yargıtay',
        'url' => 'https://karararama.yargitay.gov.tr/',
    ],
    [
        'name' => 'Danıştay',
        'url' => 'https://kararlar.danistay.gov.tr/',
    ],
    [
        'name' => 'AYM',
        'url' => 'https://www.anayasa.gov.tr/tr/kararlar/',
    ],
];

$logStmt = $db->prepare('INSERT INTO crawler_logs (source, status, message, created_at) VALUES (:source, :status, :message, NOW())');

foreach ($sources as $source) {
    $cases = fetchCases($source['url'], $source['name']);
    $inserted = 0;

    foreach ($cases as $case) {
        $exists = $db->prepare('SELECT id FROM legal_cases WHERE source = :source AND case_no = :case_no LIMIT 1');
        $exists->execute([':source' => $case['source'], ':case_no' => $case['case_no']]);
        if ($exists->fetch()) {
            continue;
        }

        $caseRepo->create($case);
        $inserted++;
    }

    $logStmt->execute([
        ':source' => $source['name'],
        ':status' => 'success',
        ':message' => sprintf('%d yeni kayıt', $inserted),
    ]);
}

echo "Crawler tamamlandı\n";

function fetchCases(string $url, string $source): array
{
    $html = httpGet($url);

    if (!$html) {
        return [
            [
                'source' => $source,
                'title' => $source . ' örnek kararı',
                'court' => $source,
                'chamber' => 'Örnek Daire',
                'case_no' => uniqid('CASE_'),
                'decision_no' => uniqid('DEC_'),
                'decision_date' => date('Y-m-d'),
                'keywords' => 'örnek, karar',
                'summary' => 'Kaynak geçici olarak erişilemedi. Bu kayıt örnek olarak eklenmiştir.',
                'body' => 'Sistem dışı kaynaklardan veri alınamadı, bu nedenle örnek içerik eklendi.',
            ],
        ];
    }

    $dom = new DOMDocument();
    @$dom->loadHTML($html);
    $xpath = new DOMXPath($dom);

    $cases = [];
    $nodes = $xpath->query('//a');

    foreach ($nodes as $node) {
        $title = trim($node->textContent);
        if (mb_strlen($title) < 20) {
            continue;
        }
        $cases[] = [
            'source' => $source,
            'title' => mb_substr($title, 0, 180),
            'court' => $source,
            'chamber' => 'Belirtilmedi',
            'case_no' => uniqid('CASE_'),
            'decision_no' => uniqid('DEC_'),
            'decision_date' => date('Y-m-d'),
            'keywords' => 'otomatik, crawler',
            'summary' => 'Otomatik olarak toplanan karar başlığı: ' . $title,
            'body' => strip_tags($html),
        ];
        if (count($cases) >= 5) {
            break;
        }
    }

    if (!$cases) {
        $cases[] = [
            'source' => $source,
            'title' => $source . ' - veri bulunamadı',
            'court' => $source,
            'chamber' => 'Bilinmiyor',
            'case_no' => uniqid('CASE_'),
            'decision_no' => uniqid('DEC_'),
            'decision_date' => date('Y-m-d'),
            'keywords' => 'boş',
            'summary' => 'Kaynaktan veri çıkarılamadı.',
            'body' => 'Kaynak sayfada yeterli veri bulunamadı.',
        ];
    }

    return $cases;
}

function httpGet(string $url): ?string
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_USERAGENT => 'EmsalCrawler/1.0',
    ]);
    $result = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($result === false || $error) {
        return null;
    }

    return $result;
}
