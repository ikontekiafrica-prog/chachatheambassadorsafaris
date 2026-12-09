<?php
declare(strict_types=1);

if (!defined('APP_ROOT')) {
    require_once __DIR__ . '/app/bootstrap.php';
}
http_response_code(404);

$e = [Security::class, 'e'];

View::renderHead([
    'title'       => 'Page Not Found | Chacha The Ambassador Safaris',
    'description' => 'The requested tour or travel story could not be found. Browse all 60 Zanzibar tours and Tanzania safaris.',
    'canonical'   => app_canonical(''),
]);
View::renderHeader('');
?>

    <section class="safari-hero-area subpage-banner" style="background-image: url('<?= $e(app_asset('img/safari/hero-safari.jpg')) ?>');">
        <div class="safari-hero-overlay"></div>
        <div class="container position-relative">
            <div class="row">
                <div class="col-lg-9 safari-hero-content">
                    <div class="eyebrow-pill"><span class="dot"></span> HTTP 404 &bull; ROUTE NOT FOUND</div>
                    <h1 class="safari-hero-title">We Couldn’t Locate That Trail</h1>
                    <p class="safari-hero-subtitle">The page or unpublished package you requested isn’t available. Jump back into our live 60-tour catalogue below.</p>
                    <div class="hero-btn-group mt-4 mb-0">
                        <a href="<?= $e(app_url('safaris/')) ?>" class="btn-luxury-primary">Explore All 60 Tours</a>
                        <a href="<?= $e(app_url('')) ?>" class="btn-luxury-outline">Back Home</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php View::renderFooter(); ?>
