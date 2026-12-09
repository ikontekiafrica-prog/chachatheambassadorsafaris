<?php
declare(strict_types=1);

/**
 * Local development router mirroring Apache .htaccess rewrites cleanly.
 * Usage: php -S 127.0.0.1:8080 router.php
 */
$uri  = (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = '/' . trim($uri, '/');

if (preg_match('#^/(app|database|data|picha)(/|$)#i', $path) || basename($path) === '.env') {
    http_response_code(403);
    exit('Forbidden');
}

$file = __DIR__ . $uri;
if ($uri !== '/' && is_file($file)) {
    return false;
}

if ($path === '/') {
    require __DIR__ . '/index.php';
} elseif ($path === '/admin') {
    require __DIR__ . '/admin/index.php';
} elseif ($path === '/about') {
    require __DIR__ . '/about.php';
} elseif ($path === '/safaris') {
    require __DIR__ . '/safaris.php';
} elseif (preg_match('#^/safari/([a-z0-9\-]+)$#', $path, $m)) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/safari.php';
} elseif ($path === '/stories') {
    require __DIR__ . '/stories.php';
} elseif (preg_match('#^/stories/([a-z0-9\-]+)$#', $path, $m)) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/story.php';
} elseif ($path === '/contact') {
    require __DIR__ . '/contact.php';
} elseif ($path === '/privacy-policy') {
    require __DIR__ . '/privacy-policy.php';
} elseif ($path === '/terms-and-conditions') {
    require __DIR__ . '/terms-and-conditions.php';
} elseif ($path === '/sitemap.xml') {
    require __DIR__ . '/sitemap.php';
} elseif (preg_match('#^/admin/([a-z0-9_\-]+\.php)$#', $path, $m) && is_file(__DIR__ . '/admin/' . $m[1])) {
    require __DIR__ . '/admin/' . $m[1];
} elseif (preg_match('#^/api/([a-z0-9_\-]+\.php)$#', $path, $m) && is_file(__DIR__ . '/api/' . $m[1])) {
    require __DIR__ . '/api/' . $m[1];
} else {
    require __DIR__ . '/404.php';
}
