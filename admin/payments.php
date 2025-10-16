<?php
require_once __DIR__ . '/../includes/admin_header.php';

$db = App\Database::connection();
$paymentRepo = new App\Repositories\PaymentRepository($db);
$userRepo = new App\Repositories\UserRepository($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paymentId = (int)($_POST['payment_id'] ?? 0);
    $status = $_POST['status'] ?? 'pending';
    if ($paymentId) {
        $paymentRepo->updateStatus($paymentId, $status);
        if ($status === 'approved') {
            $payment = $db->prepare('SELECT * FROM payments WHERE id = :id');
            $payment->execute([':id' => $paymentId]);
            $paymentData = $payment->fetch();
            if ($paymentData) {
                $userRepo->update($paymentData['user_id'], [
                    'subscription_expires_at' => date('Y-m-d H:i:s', strtotime('+30 days')),
                ]);
            }
        }
        flash('success', 'Ödeme durumu güncellendi.');
        redirect('/admin/payments.php');
    }
}

$stmt = $db->query('SELECT payments.*, users.name, users.email FROM payments JOIN users ON users.id = payments.user_id ORDER BY payments.created_at DESC');
$payments = $stmt->fetchAll();
?>
<div class="card shadow-sm">
    <div class="card-header">Ödeme Yönetimi</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Kullanıcı</th>
                        <th>Tutar</th>
                        <th>Yöntem</th>
                        <th>Durum</th>
                        <th>Tarih</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td><?= htmlspecialchars($payment['name']) ?><br><small class="text-muted"><?= htmlspecialchars($payment['email']) ?></small></td>
                            <td><?= number_format($payment['amount'], 2) ?> <?= htmlspecialchars($payment['currency']) ?></td>
                            <td><?= strtoupper($payment['method']) ?></td>
                            <td><span class="badge bg-<?= $payment['status'] === 'approved' ? 'success' : ($payment['status'] === 'pending' ? 'warning' : 'secondary') ?>"><?= strtoupper($payment['status']) ?></span></td>
                            <td><?= date('d.m.Y H:i', strtotime($payment['created_at'])) ?></td>
                            <td>
                                <form method="post" class="d-flex gap-2">
                                    <input type="hidden" name="payment_id" value="<?= $payment['id'] ?>">
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="pending" <?= $payment['status'] === 'pending' ? 'selected' : '' ?>>Bekliyor</option>
                                        <option value="approved" <?= $payment['status'] === 'approved' ? 'selected' : '' ?>>Onayla</option>
                                        <option value="cancelled" <?= $payment['status'] === 'cancelled' ? 'selected' : '' ?>>İptal</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Güncelle</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
