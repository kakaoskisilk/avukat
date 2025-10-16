<?php
require_once __DIR__ . '/../includes/admin_header.php';

$userRepo = new App\Repositories\UserRepository(App\Database::connection());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = (int)($_POST['user_id'] ?? 0);
    $expiresAt = $_POST['subscription_expires_at'] ?? null;
    if ($userId) {
        $userRepo->update($userId, [
            'subscription_expires_at' => $expiresAt ? date('Y-m-d H:i:s', strtotime($expiresAt)) : null,
        ]);
        flash('success', 'Abonelik bilgisi güncellendi.');
        redirect('/admin/users.php');
    }
}

$users = $userRepo->all();
?>
<div class="card shadow-sm">
    <div class="card-header">Kullanıcı Yönetimi</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Ad Soyad</th>
                        <th>E-posta</th>
                        <th>Baro No</th>
                        <th>Rol</th>
                        <th>Abonelik Bitişi</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td><?= htmlspecialchars($item['email']) ?></td>
                            <td><?= htmlspecialchars($item['baro_no']) ?></td>
                            <td><span class="badge bg-<?= $item['role'] === 'admin' ? 'danger' : 'secondary' ?>"><?= strtoupper($item['role']) ?></span></td>
                            <td><?= $item['subscription_expires_at'] ? date('d.m.Y', strtotime($item['subscription_expires_at'])) : '-' ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#subscriptionModal" data-user='<?= json_encode($item, JSON_HEX_APOS | JSON_HEX_TAG) ?>'>Abonelik Güncelle</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="subscriptionModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="post">
      <div class="modal-header">
        <h5 class="modal-title">Abonelik Güncelle</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="user_id" id="modalUserId">
        <div class="mb-3">
            <label class="form-label">Abonelik Bitiş Tarihi</label>
            <input type="date" name="subscription_expires_at" id="modalExpires" class="form-control">
        </div>
        <p class="small text-muted">Havale/EFT ödemesi onaylandığında buradan manuel olarak abonelik süresini uzatabilirsiniz.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
        <button type="submit" class="btn btn-primary">Kaydet</button>
      </div>
    </form>
  </div>
</div>
<script>
const subscriptionModal = document.getElementById('subscriptionModal');
if (subscriptionModal) {
    subscriptionModal.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        const data = JSON.parse(button.getAttribute('data-user'));
        document.getElementById('modalUserId').value = data.id;
        document.getElementById('modalExpires').value = data.subscription_expires_at ? data.subscription_expires_at.substring(0,10) : '';
    });
}
</script>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
