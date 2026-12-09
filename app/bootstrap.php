<?php
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));

// Determine web root base path automatically (works at `/` on vhost OR inside `/subfolder/`)
(static function (): void {
    $docRoot = realpath((string)($_SERVER['DOCUMENT_ROOT'] ?? ''));
    $appRoot = realpath(APP_ROOT);
    $base = '';
    if ($docRoot && $appRoot) {
        $docNorm = str_replace('\\', '/', $docRoot);
        $appNorm = str_replace('\\', '/', $appRoot);
        if (str_starts_with(strtolower($appNorm), strtolower($docNorm))) {
            $rel = trim(substr($appNorm, strlen($docNorm)), '/');
            $base = $rel !== '' ? '/' . $rel : '';
        }
    }
    define('APP_BASE_PATH', $base);
})();

require_once APP_ROOT . '/app/Env.php';
Env::load(APP_ROOT . '/.env');

require_once APP_ROOT . '/app/Database.php';
require_once APP_ROOT . '/app/Security.php';
require_once APP_ROOT . '/app/ImageOptimizer.php';
require_once APP_ROOT . '/app/Mailer.php';
require_once APP_ROOT . '/app/Repositories.php';
require_once APP_ROOT . '/app/View.php';

Security::startSession();

function app_url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    return APP_BASE_PATH . ($clean !== '' ? '/' . $clean : '/');
}

function app_asset(string $path): string
{
    $clean = ltrim($path, '/');
    return APP_BASE_PATH . '/' . $clean;
}

function app_canonical(string $path = ''): string
{
    $siteUrl = rtrim(Env::get('APP_URL', 'https://chachatheambassadorsafaris.com'), '/');
    $clean = ltrim($path, '/');
    return $siteUrl . ($clean !== '' ? '/' . $clean : '/');
}
