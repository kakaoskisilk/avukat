<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (App\Auth::check()) {
    redirect('/dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $baroNo = trim($_POST['baro_no'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirmation = $_POST['password_confirmation'] ?? '';

    if ($password !== $passwordConfirmation) {
        $errors[] = 'Şifreler eşleşmiyor.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Geçerli bir e-posta giriniz.';
    }

    if (!$errors) {
        $repo = new App\Repositories\UserRepository(App\Database::connection());
        if ($repo->findByEmail($email)) {
            $errors[] = 'Bu e-posta ile kayıtlı kullanıcı zaten mevcut.';
        } else {
            $userId = $repo->create([
                'name' => $name,
                'baro_no' => $baroNo,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_BCRYPT),
            ]);

            $user = $repo->find($userId);
            unset($user['password']);
            $_SESSION['user'] = $user;
            flash('success', 'Üyeliğiniz oluşturuldu. Panelinize hoş geldiniz.');
            redirect('/dashboard.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - <?= htmlspecialchars(config('name')) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="h4 text-center mb-4">Yeni Üyelik</h1>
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
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Ad Soyad</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Baro No</label>
                                <input type="text" name="baro_no" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">E-posta</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Şifre</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Şifre (Tekrar)</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mt-4">Kayıt Ol</button>
                    </form>
                    <p class="mt-3 mb-0 text-center"><a href="/login.php">Zaten hesabınız var mı? Giriş yapın.</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
