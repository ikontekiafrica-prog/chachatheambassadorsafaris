<?php
declare(strict_types=1);

/**
 * Database Schema Installer, Keyword Cannibalisation Auditor & Idempotent Seeder.
 * Run via CLI: php database/seed.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only');
}

require_once dirname(__DIR__) . '/app/Env.php';
Env::load(dirname(__DIR__) . '/.env');
require_once dirname(__DIR__) . '/app/Security.php';
require_once dirname(__DIR__) . '/app/Repositories.php';

$host = Env::get('DB_HOST', '127.0.0.1');
$port = Env::get('DB_PORT', '3306');
$dbName = Env::get('DB_NAME', 'chachatheambassadorsafaris_db');
$dbUser = Env::get('DB_USER', 'root');
$dbPass = Env::get('DB_PASS', '');

// 1. Apply schema.sql safely (create database + tables)
$rootPdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $dbUser, $dbPass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
$schemaSql = file_get_contents(__DIR__ . '/schema.sql');
$rootPdo->exec($schemaSql);
require_once dirname(__DIR__) . '/app/Database.php';

$pdo = Database::connection();

// 2. Load & Audit 60 Packages (strict non-cannibalisation check)
$packages = require __DIR__ . '/packages_catalog.php';
$stories  = require __DIR__ . '/stories_catalog.php';

$seenSlugs = [];
$seenKeywords = [];
$seenMetaTitles = [];
$seenTitles = [];
$catCounts = [];

foreach ($packages as $idx => $p) {
    $slug = $p['slug'];
    $kw   = strtolower(trim($p['primary_keyword']));
    $mt   = strtolower(trim($p['meta_title']));
    $ti   = strtolower(trim($p['title']));

    if (isset($seenSlugs[$slug])) {
        throw new RuntimeException("Duplicate slug found: {$slug}");
    }
    if (isset($seenKeywords[$kw])) {
        throw new RuntimeException("Keyword cannibalisation detected on '{$kw}': {$slug} vs {$seenKeywords[$kw]}");
    }
    if (isset($seenMetaTitles[$mt])) {
        throw new RuntimeException("Duplicate meta_title: {$mt}");
    }
    if (isset($seenTitles[$ti])) {
        throw new RuntimeException("Duplicate title: {$ti}");
    }
    $imgFile = dirname(__DIR__) . '/' . ltrim($p['image_path'], '/');
    if (!is_file($imgFile)) {
        throw new RuntimeException("Missing package image: {$imgFile}");
    }
    if (filesize($imgFile) > 250000) {
        throw new RuntimeException("Package image exceeds 250 KB: {$imgFile} (" . filesize($imgFile) . " bytes)");
    }

    $seenSlugs[$slug] = $idx;
    $seenKeywords[$kw] = $slug;
    $seenMetaTitles[$mt] = $slug;
    $seenTitles[$ti] = $slug;
    $catCounts[$p['category']] = ($catCounts[$p['category']] ?? 0) + 1;
}

foreach ($packages as $p) {
    foreach ($p['related_slugs'] as $rSlug) {
        if (!isset($seenSlugs[$rSlug])) {
            throw new RuntimeException("Broken related_slug '{$rSlug}' referenced in '{$p['slug']}'");
        }
    }
}

echo "Audited " . count($packages) . " packages cleanly (0 duplicate keywords, 0 missing/oversized images):\n";
foreach ($catCounts as $cat => $c) {
    echo "  - {$cat}: {$c}\n";
}

// 3. Emit Keyword Audit Index (data/keyword-index.json)
$keywordIndex = [
    'generated_at' => date(DATE_ATOM),
    'total_packages' => count($packages),
    'categories' => $catCounts,
    'keyword_map' => array_map(static fn($p) => [
        'slug' => $p['slug'],
        'url' => '/safari/' . $p['slug'] . '/',
        'category' => $p['category'],
        'primary_keyword' => $p['primary_keyword'],
        'search_intent' => $p['search_intent'],
        'meta_title' => $p['meta_title'],
        'h1' => $p['h1'],
        'price_usd' => $p['price_usd'],
    ], $packages),
];
$dataDir = dirname(__DIR__) . '/data';
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}
file_put_contents(
    $dataDir . '/keyword-index.json',
    json_encode($keywordIndex, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
);
echo "Generated data/keyword-index.json\n";

// 4. Seed Admin User (only insert if username doesn't exist so existing password changes are preserved)
$seedUser = Env::get('ADMIN_SEED_USER', 'admin');
$seedMail = Env::get('ADMIN_SEED_EMAIL', 'info@chachatheambassadorsafaris.com');
$seedPass = Env::get('ADMIN_SEED_PASS', '');
if ($seedPass === '') {
    $seedPass = bin2hex(random_bytes(8));
}
$existingAdmin = AdminRepo::findByUsernameOrEmail($seedUser);
if (!$existingAdmin) {
    $stmt = $pdo->prepare('INSERT INTO admins (username, email, password_hash) VALUES (:u, :e, :h)');
    $stmt->execute([
        ':u' => $seedUser,
        ':e' => $seedMail,
        ':h' => password_hash($seedPass, PASSWORD_DEFAULT),
    ]);
    echo "Created initial admin account '{$seedUser}' ({$seedMail}). (Change password in /admin/settings.php)\n";
} else {
    if ($existingAdmin['email'] !== $seedMail && $existingAdmin['email'] === 'booking@chachatheambassadorsafaris.com') {
        $upd = $pdo->prepare('UPDATE admins SET email = :e WHERE id = :id');
        $upd->execute([':e' => $seedMail, ':id' => (int)$existingAdmin['id']]);
    }
    echo "Admin account '{$seedUser}' verified ({$seedMail}, password preserved).\n";
}

// 5. Seed Site Settings (preserve already updated values)
foreach (SiteSettingsRepo::DEFAULTS as $k => $v) {
    $stmt = $pdo->prepare('INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES (:k, :v)');
    $stmt->execute([':k' => $k, ':v' => $v]);
}

// 6. Ensure stories.primary_keyword column exists & seed Stories idempotently (packages remain purely static)
$colExists = $pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'stories' AND COLUMN_NAME = 'primary_keyword'")->fetchColumn();
if ((int)$colExists === 0) {
    $pdo->exec("ALTER TABLE `stories` ADD COLUMN `primary_keyword` VARCHAR(160) NOT NULL DEFAULT '' AFTER `slug`");
}

$storyStmt = $pdo->prepare(
    'INSERT INTO stories (
        slug, primary_keyword, category, title, h1, meta_title, meta_description, aeo_answer,
        author_name, author_role, read_time, excerpt, body_blocks_json,
        image_path, image_alt, is_published
    ) VALUES (
        :slug, :primary_keyword, :category, :title, :h1, :meta_title, :meta_description, :aeo_answer,
        :author_name, :author_role, :read_time, :excerpt, :body_blocks_json,
        :image_path, :image_alt, 1
    ) ON DUPLICATE KEY UPDATE
        primary_keyword = VALUES(primary_keyword),
        category = VALUES(category),
        title = VALUES(title),
        h1 = VALUES(h1),
        meta_title = VALUES(meta_title),
        meta_description = VALUES(meta_description),
        aeo_answer = VALUES(aeo_answer),
        author_name = VALUES(author_name),
        author_role = VALUES(author_role),
        read_time = VALUES(read_time),
        excerpt = VALUES(excerpt),
        body_blocks_json = VALUES(body_blocks_json),
        image_path = VALUES(image_path),
        image_alt = VALUES(image_alt)'
);

foreach ($stories as $s) {
    $storyStmt->execute([
        ':slug'             => $s['slug'],
        ':primary_keyword'  => $s['primary_keyword'] ?? '',
        ':category'         => $s['category'],
        ':title'            => $s['title'],
        ':h1'               => $s['h1'],
        ':meta_title'       => $s['meta_title'],
        ':meta_description' => $s['meta_description'],
        ':aeo_answer'       => $s['aeo_answer'],
        ':author_name'      => $s['author_name'],
        ':author_role'      => $s['author_role'],
        ':read_time'        => $s['read_time'],
        ':excerpt'          => $s['excerpt'],
        ':body_blocks_json' => json_encode($s['body_blocks'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ':image_path'       => $s['image_path'],
        ':image_alt'        => $s['image_alt'],
    ]);
}
echo "Seeded " . count($stories) . " travel stories into MySQL.\n";

// 7. Export standalone SQL seed file for dynamic tables (site_settings & stories; packages remain static in PHP)
$q = static fn(string $v): string => $pdo->quote($v);
$sqlDump = "-- Generated Dynamic Seed Data (Site Settings & Stories; Tour Packages are static PHP in database/data/)\nUSE `{$dbName}`;\n\n";
foreach (SiteSettingsRepo::DEFAULTS as $k => $v) {
    $sqlDump .= "INSERT IGNORE INTO `site_settings` (`setting_key`, `setting_value`) VALUES ({$q($k)}, {$q($v)});\n";
}
$sqlDump .= "\n";
foreach ($stories as $s) {
    $vals = [
        $q($s['slug']), $q($s['primary_keyword'] ?? ''), $q($s['category']), $q($s['title']), $q($s['h1']), $q($s['meta_title']), $q($s['meta_description']), $q($s['aeo_answer']),
        $q($s['author_name']), $q($s['author_role']), $q($s['read_time']), $q($s['excerpt']),
        $q(json_encode($s['body_blocks'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)),
        $q($s['image_path']), $q($s['image_alt']), '1'
    ];
    $sqlDump .= "INSERT IGNORE INTO `stories` (`slug`,`primary_keyword`,`category`,`title`,`h1`,`meta_title`,`meta_description`,`aeo_answer`,`author_name`,`author_role`,`read_time`,`excerpt`,`body_blocks_json`,`image_path`,`image_alt`,`is_published`) VALUES (" . implode(',', $vals) . ");\n";
}
file_put_contents(__DIR__ . '/seed.sql', $sqlDump);
echo "Exported database/seed.sql (" . round(filesize(__DIR__ . '/seed.sql') / 1024, 1) . " KB)\n";
