<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$stories = StoriesRepo::all(true);
$dbDown  = StoriesRepo::lastDbFailed();
if ($dbDown) {
    http_response_code(503);
}
$e = [Security::class, 'e'];

View::renderHead([
    'title'       => 'Zanzibar & Serengeti Field Guides | Chacha Safaris',
    'description' => 'Read first-hand Tanzanian field notes, Migration timing tips, wildlife photography advice, and Zanzibar tide advice from Chacha.',
    'canonical'   => app_canonical('stories/'),
    'og_image'    => app_canonical('img/safari/hero-bush-walk.jpg'),
]);

View::renderHeader('stories');
?>

    <section class="safari-hero-area subpage-banner" style="background-image: url('<?= $e(app_asset('img/safari/hero-bush-walk.jpg')) ?>');">
        <div class="safari-hero-overlay"></div>
        <div class="container position-relative">
            <div class="row">
                <div class="col-lg-10 safari-hero-content">
                    <ul class="safari-breadcrumb">
                        <li><a href="<?= $e(app_url('')) ?>">Home</a></li>
                        <li>/</li>
                        <li class="active">Bush Stories &amp; Travel Guides</li>
                    </ul>
                    <div class="eyebrow-pill"><span class="dot"></span> FIELD NOTES &bull; MIGRATION TIMING &bull; ZANZIBAR TIPS</div>
                    <h1 class="safari-hero-title">Chacha's Safari Guides &amp; Bush Stories</h1>
                    <p class="safari-hero-subtitle">First-hand accounts from the Serengeti, Unguja coastline, and armed walking trails by Master Guide Chacha.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="guides-grid-section">
        <div class="container">
            <?php if ($dbDown): ?>
                <div class="alert alert-warning">Articles could not be loaded because the database connection is currently unavailable. Please verify your MySQL settings in <code>.env</code>.</div>
            <?php elseif (!$stories): ?>
                <div class="alert alert-info">No articles have been published yet. <a href="<?= $e(app_url('safaris/')) ?>">Browse our 60 static tours &rarr;</a></div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($stories as $st): ?>
                    <div class="col-lg-4 col-md-6">
                        <article class="safari-package-card">
                            <a href="<?= $e(app_url('stories/' . $st['slug'] . '/')) ?>" class="safari-card-thumb">
                                <img src="<?= $e(app_asset($st['image_path'])) ?>" alt="<?= $e($st['image_alt']) ?>" loading="lazy" decoding="async">
                                <span class="safari-thumb-bar">
                                    <span><?= $e($st['category']) ?></span>
                                    <span class="price"><?= $e($st['read_time']) ?></span>
                                </span>
                            </a>
                            <div class="safari-card-body">
                                <h3><a href="<?= $e(app_url('stories/' . $st['slug'] . '/')) ?>"><?= $e($st['title']) ?></a></h3>
                                <a href="<?= $e(app_url('stories/' . $st['slug'] . '/')) ?>" class="safari-card-link"><span>Read article</span> <i class="fa fa-arrow-right"></i></a>
                            </div>
                        </article>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

<?php View::renderFooter(); ?>
