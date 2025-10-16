<?php

namespace App;

use App\Repositories\UserRepository;
use Exception;

class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function isAdmin(): bool
    {
        return static::check() && ($_SESSION['user']['role'] ?? 'user') === 'admin';
    }

    public static function attempt(string $email, string $password): bool
    {
        $repo = new UserRepository(Database::connection());
        $user = $repo->findByEmail($email);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        unset($user['password']);
        $_SESSION['user'] = $user;
        return true;
    }

    public static function logout(): void
    {
        unset($_SESSION['user']);
    }

    public static function requireAuth(): void
    {
        if (!static::check()) {
            header('Location: /login.php');
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        if (!static::isAdmin()) {
            header('Location: /login.php');
            exit;
        }
    }
}
