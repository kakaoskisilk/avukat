<?php
require_once __DIR__ . '/includes/bootstrap.php';
App\Auth::requireAuth();
require_once __DIR__ . '/includes/header.php';

$userRepo = new App\Repositories\UserRepository(App\Database::connection());
$user = $userRepo->find(App\Auth::user()['id']);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['_token'] ?? '')) {
        $errors[] = 'Güvenlik doğrulaması başarısız.';
    }

    $name = trim($_POST['name'] ?? '');
    $baro = trim($_POST['baro_no'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Geçerli bir e-posta giriniz.';
    }

    if (!$errors) {
        $updateData = [
            'name' => $name,
            'baro_no' => $baro,
            'email' => $email,
        ];

        if ($password) {
            $updateData['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $userRepo->update($user['id'], $updateData);
        $user = $userRepo->find($user['id']);
        unset($user['password']);
        $_SESSION['user'] = $user;
        flash('success', 'Profil bilgileriniz güncellendi.');
        redirect('/profile.php');
    }
}
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header">Profil Bilgilerim</div>
            <div class="card-body">
                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <form method="post">
                    <input type="hidden" name="_token" value="<?= csrf_token() ?>">
                    <div class="mb-3">
                        <label class="form-label">Ad Soyad</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Baro Numarası</label>
                        <input type="text" name="baro_no" value="<?= htmlspecialchars($user['baro_no']) ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">E-posta</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Yeni Şifre <small class="text-muted">(Değiştirmek istemiyorsanız boş bırakın)</small></label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Kaydet</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
