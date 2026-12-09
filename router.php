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
    readfile(__DIR__ . '/about.html');
} elseif ($path === '/safaris') {
    readfile(__DIR__ . '/safaris.html');
} elseif ($path === '/safari') {
    header('Location: /safaris/', true, 301);
    exit;
} elseif (preg_match('#^/safari/([a-z0-9\-]+)$#', $path, $m)) {
    $pkgHtml = __DIR__ . '/safari/' . $m[1] . '/index.html';
    if (is_file($pkgHtml)) {
        readfile($pkgHtml);
    } else {
        http_response_code(404);
        readfile(__DIR__ . '/404.html');
    }
} elseif ($path === '/stories') {
    require __DIR__ . '/stories.php';
} elseif (preg_match('#^/stories/([a-z0-9\-]+)$#', $path, $m)) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/story.php';
} elseif ($path === '/contact') {
    require __DIR__ . '/contact.php';
} elseif ($path === '/privacy-policy') {
    readfile(__DIR__ . '/privacy-policy.html');
} elseif ($path === '/terms-and-conditions') {
    readfile(__DIR__ . '/terms-and-conditions.html');
} elseif ($path === '/sitemap.xml') {
    require __DIR__ . '/sitemap.php';
} elseif (preg_match('#^/admin/([a-z0-9_\-]+\.php)$#', $path, $m) && is_file(__DIR__ . '/admin/' . $m[1])) {
    require __DIR__ . '/admin/' . $m[1];
} elseif (preg_match('#^/api/([a-z0-9_\-]+\.php)$#', $path, $m) && is_file(__DIR__ . '/api/' . $m[1])) {
    require __DIR__ . '/api/' . $m[1];
} else {
    http_response_code(404);
    readfile(__DIR__ . '/404.html');
}
