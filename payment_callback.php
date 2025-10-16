<?php
require_once __DIR__ . '/includes/bootstrap.php';

$paytrConfig = config('paytr');
$post = $_POST;
$hash = base64_encode(hash_hmac('sha256', ($post['merchant_oid'] ?? '') . $paytrConfig['merchant_salt'] . ($post['status'] ?? ''), $paytrConfig['merchant_key'], true));

if (($post['hash'] ?? '') !== $hash) {
    http_response_code(403);
    exit('INVALID HASH');
}

$db = App\Database::connection();
$paymentRepo = new App\Repositories\PaymentRepository($db);
$userRepo = new App\Repositories\UserRepository($db);

$status = $post['status'] === 'success' ? 'approved' : 'cancelled';
$paymentRepo->create([
    'user_id' => (int)($post['user_id'] ?? 0),
    'amount' => ((int)($post['payment_amount'] ?? 0)) / 100,
    'currency' => 'TRY',
    'method' => 'paytr',
    'status' => $status,
    'reference' => $post['merchant_oid'] ?? '',
    'payload' => $post,
]);

if ($status === 'approved' && !empty($post['user_id'])) {
    $userRepo->update((int)$post['user_id'], [
        'subscription_expires_at' => date('Y-m-d H:i:s', strtotime('+30 days')),
    ]);
}

echo 'OK';
