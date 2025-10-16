<?php
require_once __DIR__ . '/includes/bootstrap.php';
App\Auth::requireAuth();
require_once __DIR__ . '/includes/header.php';

$db = App\Database::connection();
$user = App\Auth::user();
$paymentRepo = new App\Repositories\PaymentRepository($db);
$payments = $paymentRepo->findLatestForUser($user['id']);

$paytrConfig = config('paytr');
$subscriptionPrice = 1299.00;
$merchantId = $paytrConfig['merchant_id'];
$merchantKey = $paytrConfig['merchant_key'];
$merchantSalt = $paytrConfig['merchant_salt'];

$paymentParams = [
    'merchant_id' => $merchantId,
    'user_ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
    'merchant_oid' => uniqid('sub_'),
    'email' => $user['email'],
    'payment_amount' => (int) ($subscriptionPrice * 100),
    'user_name' => $user['name'],
    'user_address' => 'Adres bilgisi güncellenmeli',
    'user_phone' => '0000000000',
    'merchant_ok_url' => base_url('subscription.php?status=success'),
    'merchant_fail_url' => base_url('subscription.php?status=failed'),
    'timeout_limit' => 30,
    'debug_on' => 1,
    'test_mode' => 1,
    'currency' => 'TL',
    'lang' => 'tr',
];

$hashStr = $paymentParams['merchant_id'] . $paymentParams['user_ip'] . $paymentParams['merchant_oid'] . $paymentParams['email'] . $paymentParams['payment_amount'] . $merchantSalt;
$paymentParams['paytr_token'] = base64_encode(hash_hmac('sha256', $hashStr, $merchantKey, true));
?>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm mb-4">
            <div class="card-header">Abonelik Durumu</div>
            <div class="card-body">
                <p><strong>Plan:</strong> Aylık Profesyonel Paket</p>
                <p><strong>Ücret:</strong> <?= number_format($subscriptionPrice, 2) ?> TL</p>
                <p><strong>Geçerlilik:</strong> <?= $user['subscription_expires_at'] ? date('d.m.Y', strtotime($user['subscription_expires_at'])) : 'Aktif abonelik bulunmuyor' ?></p>
                <form method="post" action="https://www.paytr.com/odeme/guvenli">
                    <?php foreach ($paymentParams as $key => $value): ?>
                        <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>">
                    <?php endforeach; ?>
                    <button type="submit" class="btn btn-primary btn-lg">Kredi Kartı ile Öde</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">Ödeme Geçmişi</div>
            <div class="card-body">
                <?php if (!$payments): ?>
                    <p class="text-muted">Ödeme kaydınız bulunmuyor.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Tarih</th>
                                    <th>Tutar</th>
                                    <th>Yöntem</th>
                                    <th>Durum</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($payments as $payment): ?>
                                    <tr>
                                        <td><?= date('d.m.Y H:i', strtotime($payment['created_at'])) ?></td>
                                        <td><?= number_format($payment['amount'], 2) ?> <?= htmlspecialchars($payment['currency']) ?></td>
                                        <td><?= strtoupper($payment['method']) ?></td>
                                        <td><span class="badge bg-<?= $payment['status'] === 'approved' ? 'success' : ($payment['status'] === 'pending' ? 'warning' : 'secondary') ?>"><?= strtoupper($payment['status']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm mb-4">
            <div class="card-header">Havale / EFT Bilgileri</div>
            <div class="card-body">
                <p>Havale/EFT ile ödeme yapmak için aşağıdaki hesap bilgilerini kullanabilirsiniz:</p>
                <ul class="list-unstyled">
                    <li><strong>Banka:</strong> Türkiye İş Bankası</li>
                    <li><strong>Şube:</strong> 1234 - Maslak</li>
                    <li><strong>Hesap Adı:</strong> Emsal Karar Teknoloji A.Ş.</li>
                    <li><strong>IBAN:</strong> TR00 0000 0000 0000 0000 0000 00</li>
                </ul>
                <p class="small text-muted">Ödeme dekontunuzu destek@emsalplatform.com adresine ilettiğinizde aboneliğiniz yönetici tarafından onaylanacaktır.</p>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">Sık Sorulan Sorular</div>
            <div class="card-body">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faqOne">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">Aboneliğim ne zaman yenilenir?</button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">Aboneliğiniz ödeme tarihinden itibaren 30 gün sonra otomatik olarak yenilenir.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faqTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">Fatura düzenleniyor mu?</button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">Ödeme sonrası kayıtlı e-posta adresinize elektronik fatura gönderilir.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
