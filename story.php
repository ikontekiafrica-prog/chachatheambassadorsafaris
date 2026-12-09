<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$slug  = Security::slugify((string)($_GET['slug'] ?? ''));
$story = $slug !== '' ? StoriesRepo::findBySlug($slug, true) : null;

if (StoriesRepo::lastDbFailed()) {
    http_response_code(503);
    View::renderHead([
        'title'       => 'Articles Unavailable | Chacha Safaris',
        'description' => 'Database connection required to load articles.',
        'canonical'   => app_canonical('stories/'),
    ]);
    View::renderHeader('stories');
    echo '<section class="py-5"><div class="container"><div class="alert alert-warning mb-0">This article cannot be loaded right now because the database connection is unavailable.</div></div></section>';
    View::renderFooter();
    exit;
}

if (!$story) {
    http_response_code(404);
    readfile(__DIR__ . '/404.html');
    exit;
}

$otherStories = array_slice(
    array_values(array_filter(StoriesRepo::all(true), static fn($s) => $s['slug'] !== $story['slug'])),
    0,
    3
);
$settings = SiteSettingsRepo::all();
$e = [Security::class, 'e'];

View::renderHead([
    'title'       => $story['meta_title'],
    'description' => $story['meta_description'],
    'canonical'   => app_canonical('stories/' . $story['slug'] . '/'),
    'og_image'    => app_canonical($story['image_path']),
    'og_type'     => 'article',
    'schemas'     => [
        [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => app_canonical('')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Bush Stories', 'item' => app_canonical('stories/')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $story['title'], 'item' => app_canonical('stories/' . $story['slug'] . '/')],
            ],
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $story['h1'],
            'description' => $story['meta_description'],
            'image' => app_canonical($story['image_path']),
            'author' => ['@type' => 'Person', 'name' => $story['author_name']],
            'publisher' => ['@type' => 'TravelAgency', 'name' => $settings['site_name'], 'url' => app_canonical('')],
            'mainEntityOfPage' => app_canonical('stories/' . $story['slug'] . '/'),
        ],
    ],
]);

View::renderHeader('stories');
?>

    <section class="safari-hero-area subpage-banner" style="background-image: url('<?= $e(app_asset($story['image_path'])) ?>');">
        <div class="safari-hero-overlay"></div>
        <div class="container position-relative">
            <div class="row">
                <div class="col-lg-10 safari-hero-content">
                    <ul class="safari-breadcrumb">
                        <li><a href="<?= $e(app_url('')) ?>">Home</a></li>
                        <li>/</li>
                        <li><a href="<?= $e(app_url('stories/')) ?>">Bush Stories</a></li>
                        <li>/</li>
                        <li class="active"><?= $e($story['title']) ?></li>
                    </ul>
                    <div class="eyebrow-pill"><span class="dot"></span> <?= $e($story['category']) ?></div>
                    <h1 class="safari-hero-title"><?= $e($story['h1']) ?></h1>
                    <p class="safari-hero-subtitle">By <?= $e($story['author_name']) ?> &bull; <?= $e($story['author_role']) ?> &bull; <?= $e($story['read_time']) ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <article class="bg-white p-4 p-md-5 border" style="border-radius:var(--radius-md);box-shadow:var(--shadow-sm);">
                        <img src="<?= $e(app_asset($story['image_path'])) ?>" alt="<?= $e($story['image_alt']) ?>" class="img-fluid mb-4" style="width:100%;max-height:430px;object-fit:cover;object-position:center 22%;border-radius:var(--radius-md);">

                        <?php if ($story['aeo_answer'] !== ''): ?>
                        <div class="p-3 mb-4 border" style="background:var(--c-sand);border-left:4px solid var(--c-gold) !important;border-radius:var(--radius-xs);">
                            <?= $e($story['aeo_answer']) ?>
                        </div>
                        <?php endif; ?>

                        <?php foreach ($story['body_blocks'] as $blk):
                            $type = $blk['type'] ?? 'p';
                            $txt  = (string)($blk['text'] ?? '');
                            if ($txt === '') continue;
                            if ($type === 'lead'): ?>
                                <p class="lead font-weight-bold" style="color:var(--c-obsidian);"><?= $e($txt) ?></p>
                            <?php elseif ($type === 'h3'): ?>
                                <h2 class="h4 font-weight-bold mt-4 mb-2"><?= $e($txt) ?></h2>
                            <?php elseif ($type === 'quote'): ?>
                                <blockquote class="p-4 my-4" style="background:var(--c-sand);border-left:4px solid var(--c-ochre);font-family:var(--font-serif);font-style:italic;font-size:1.15rem;color:var(--c-obsidian);">
                                    &ldquo;<?= $e($txt) ?>&rdquo;
                                </blockquote>
                            <?php else: ?>
                                <p><?= $e($txt) ?></p>
                            <?php endif;
                        endforeach; ?>

                        <div class="p-4 mt-5 border d-flex flex-column flex-sm-row align-items-center" style="background:var(--c-sand);border-radius:var(--radius-md);gap:18px;">
                            <img src="<?= $e(app_asset('img/safari/chacha-guide-portrait.jpg')) ?>" alt="Chacha The Ambassador Guide" style="width:84px;height:84px;object-fit:cover;border-radius:var(--radius-sm);border:2px solid var(--c-ochre);flex-shrink:0;">
                            <div>
                                <div class="font-weight-bold text-uppercase small" style="color:var(--c-ochre);letter-spacing:1px;">About the Author</div>
                                <h3 class="h5 font-weight-bold mb-1"><?= $e($story['author_name']) ?></h3>
                                <p class="small mb-2"><?= $e($story['author_role']) ?> — Leading private Zanzibar tours &amp; Tanzania safaris directly from Stone Town and Arusha.</p>
                                <a href="<?= $e(app_url('contact/')) ?>" class="btn-luxury-primary" style="padding:8px 16px;font-size:11px;">Plan With Chacha &rarr;</a>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="col-lg-4">
                    <div class="bg-white p-4 border mb-4" style="border-radius:var(--radius-md);">
                        <h3 class="h5 font-weight-bold mb-3">Ready To Explore Tanzania?</h3>
                        <p class="small">Turn these field insights into your tailored Zanzibar coastal stay or Serengeti game drive.</p>
                        <a href="<?= $e(app_url('safaris/')) ?>" class="btn-luxury-primary w-100 justify-content-center mb-2">Browse All 60 Packages</a>
                        <a href="<?= $e(app_url('contact/')) ?>" class="btn-luxury-outline-dark w-100 justify-content-center">Request Custom Quote</a>
                    </div>

                    <?php if ($otherStories): ?>
                    <div class="bg-white p-4 border" style="border-radius:var(--radius-md);">
                        <h3 class="h5 font-weight-bold mb-3">More Field Stories</h3>
                        <?php foreach ($otherStories as $os): ?>
                        <a href="<?= $e(app_url('stories/' . $os['slug'] . '/')) ?>" class="d-flex align-items-center mb-3 text-decoration-none" style="gap:12px;">
                            <img src="<?= $e(app_asset($os['image_path'])) ?>" alt="<?= $e($os['image_alt']) ?>" style="width:68px;height:52px;object-fit:cover;border-radius:var(--radius-xs);flex-shrink:0;">
                            <div>
                                <div class="small font-weight-bold" style="color:var(--c-obsidian);line-height:1.3;"><?= $e($os['title']) ?></div>
                                <div class="small" style="color:var(--c-ochre);font-size:11px;"><?= $e($os['read_time']) ?></div>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

<?php View::renderFooter(); ?>
