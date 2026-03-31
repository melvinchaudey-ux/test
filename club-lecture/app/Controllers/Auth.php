<?php
// app/Controllers/Auth.php
// ============================================================
// Helper d'authentification et de contrôle des droits
// ============================================================

class Auth
{
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function user(): array|null
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): int
    {
        return (int)($_SESSION['user_id'] ?? 0);
    }

    public static function role(): string
    {
        return $_SESSION['user']['role'] ?? '';
    }

    public static function isAdmin(): bool
    {
        return self::role() === 'admin';
    }

    public static function isModo(): bool
    {
        return in_array(self::role(), ['admin', 'moderateur']);
    }

    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            header('Location: ' . BASE_URL . 'login');
            exit;
        }
        if ((self::user()['statut'] ?? '') === 'banni') {
            session_destroy();
            header('Location: ' . BASE_URL . 'login?err=banned');
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            http_response_code(403);
            include ROOT_PATH . 'app/Views/errors/403.php';
            exit;
        }
    }

    public static function requireModo(): void
    {
        self::requireLogin();
        if (!self::isModo()) {
            http_response_code(403);
            include ROOT_PATH . 'app/Views/errors/403.php';
            exit;
        }
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user']    = $user;
    }

    public static function logout(): void
    {
        session_unset();
        session_destroy();
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function checkCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(403);
            die('Token CSRF invalide.');
        }
    }
}
