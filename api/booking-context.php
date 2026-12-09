<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('X-Content-Type-Options: nosniff');

$settings = SiteSettingsRepo::all();

echo json_encode([
    'ok'         => true,
    'csrf_token' => Security::csrfToken(),
    'email'      => $settings['booking_email'],
    'whatsapp'   => preg_replace('/[^0-9]/', '', (string)$settings['whatsapp_num']),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
