<?php
declare(strict_types=1);

/**
 * Session management, CSRF protection, XSS escaping, and password hashing.
 */
final class Security
{
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['SERVER_PORT'] ?? '') === '443');

        session_name(Env::get('SESSION_NAME', 'CHACHA_SAFARI_SESS'));
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        ini_set('session.use_strict_mode', '1');
        session_start();
    }

    public static function e(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function csrfToken(): string
    {
        self::startSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return (string)$_SESSION['csrf_token'];
    }

    public static function verifyCsrf(?string $token): bool
    {
        self::startSession();
        $expected = $_SESSION['csrf_token'] ?? '';
        return is_string($token) && $expected !== '' && hash_equals($expected, $token);
    }

    public static function slugify(string $text): string
    {
        $slug = strtolower(trim($text));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
        return trim($slug, '-');
    }

    /**
     * Clamp SEO text at a clean word boundary within the SERP character budget.
     */
    public static function clampText(string $text, int $max): string
    {
        $clean = trim(preg_replace('/\s+/', ' ', strip_tags($text)) ?? '');
        if ($clean === '' || mb_strlen($clean) <= $max) {
            return $clean;
        }
        $slice = mb_substr($clean, 0, max(1, $max));
        $lastSpace = mb_strrpos($slice, ' ');
        if ($lastSpace !== false && $lastSpace > (int)($max * 0.6)) {
            $slice = mb_substr($slice, 0, $lastSpace);
        }
        return rtrim($slice, " \t\n\r\0\x0B,;:-");
    }

    /**
     * Build a clean <= 60-char SEO title preserving an optional brand suffix when space permits.
     */
    public static function seoTitle(string $rawTitle, string $suffix = ' | Chacha Safaris', int $max = 60): string
    {
        $base = trim(preg_replace('/\s+/', ' ', strip_tags($rawTitle)) ?? '');
        if ($base === '') {
            return 'Chacha The Ambassador Safaris';
        }
        if (mb_strlen($base) <= $max) {
            if ($suffix !== '' && stripos($base, 'chacha') === false && mb_strlen($base . $suffix) <= $max) {
                return $base . $suffix;
            }
            return $base;
        }
        return self::clampText($base, $max);
    }

    public static function headerSafe(string $value): string
    {
        return trim(str_replace(["\r", "\n", "\0"], '', $value));
    }

    public static function isAdminLoggedIn(): bool
    {
        self::startSession();
        return !empty($_SESSION['admin_id']) && !empty($_SESSION['admin_username']);
    }

    public static function requireAdmin(): void
    {
        if (!self::isAdminLoggedIn()) {
            $base = defined('APP_BASE_PATH') ? APP_BASE_PATH : '';
            header('Location: ' . $base . '/admin/login.php');
            exit;
        }
    }

    public static function loginAdmin(array $admin): void
    {
        self::startSession();
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_username'] = (string)$admin['username'];
        $_SESSION['admin_email'] = (string)$admin['email'];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    public static function logoutAdmin(): void
    {
        self::startSession();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }
}
