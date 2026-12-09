<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

header('Content-Type: application/xml; charset=UTF-8');

$e = static fn(string $v): string => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
$today = date('Y-m-d');

$urls = [
    ['loc' => app_canonical(''), 'priority' => '1.0', 'changefreq' => 'weekly'],
    ['loc' => app_canonical('safaris/'), 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => app_canonical('stories/'), 'priority' => '0.8', 'changefreq' => 'weekly'],
    ['loc' => app_canonical('about/'), 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => app_canonical('contact/'), 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => app_canonical('privacy-policy/'), 'priority' => '0.3', 'changefreq' => 'yearly'],
    ['loc' => app_canonical('terms-and-conditions/'), 'priority' => '0.3', 'changefreq' => 'yearly'],
];

foreach (array_keys(PackagesRepo::CATEGORIES) as $cat) {
    $urls[] = ['loc' => app_canonical('safaris/?category=' . $cat), 'priority' => '0.8', 'changefreq' => 'weekly'];
}

foreach (PackagesRepo::filter('', '', true) as $p) {
    $urls[] = [
        'loc' => app_canonical('safari/' . $p['slug'] . '/'),
        'lastmod' => substr((string)($p['updated_at'] ?? $today), 0, 10),
        'priority' => '0.8',
        'changefreq' => 'monthly',
    ];
}

foreach (StoriesRepo::all(true) as $s) {
    $urls[] = [
        'loc' => app_canonical('stories/' . $s['slug'] . '/'),
        'lastmod' => substr((string)($s['updated_at'] ?? $today), 0, 10),
        'priority' => '0.7',
        'changefreq' => 'monthly',
    ];
}

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $u): ?>
  <url>
    <loc><?= $e($u['loc']) ?></loc>
    <lastmod><?= $e($u['lastmod'] ?? $today) ?></lastmod>
    <changefreq><?= $e($u['changefreq']) ?></changefreq>
    <priority><?= $e($u['priority']) ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
