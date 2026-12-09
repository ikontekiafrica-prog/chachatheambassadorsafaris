<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

$q = trim((string)($_GET['q'] ?? ''));

try {
    $results = [];

    $pkgs = PackagesRepo::filter('', $q, true);
    foreach (array_slice($pkgs, 0, $q === '' ? 6 : 8) as $p) {
        $results[] = [
            'type'  => $p['category_label'],
            'label' => $p['title'],
            'meta'  => $p['duration'] . ' · From $' . number_format((int)$p['price_usd']) . ' pp',
            'url'   => app_url('safari/' . $p['slug'] . '/'),
        ];
    }

    $stories = StoriesRepo::all(true);
    foreach ($stories as $s) {
        if ($q !== '' && stripos($s['title'] . ' ' . $s['category'] . ' ' . $s['excerpt'], $q) === false) {
            continue;
        }
        $results[] = [
            'type'  => 'Story',
            'label' => $s['title'],
            'meta'  => $s['category'] . ' · ' . $s['read_time'],
            'url'   => app_url('stories/' . $s['slug'] . '/'),
        ];
        if (count($results) >= 12) {
            break;
        }
    }

    if ($q === '' || stripos('chacha master guide about makuyuni', $q) !== false) {
        $results[] = [
            'type'  => 'Guide Profile',
            'label' => 'Meet Chacha The Ambassador Guide (20+ Years Experience)',
            'meta'  => 'Founder, Master Tracker & Academy Mentor',
            'url'   => app_url('about/'),
        ];
    }

    echo json_encode(['ok' => true, 'results' => $results], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $ex) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'results' => []]);
}
