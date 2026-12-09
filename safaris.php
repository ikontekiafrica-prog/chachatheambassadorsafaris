<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$category = trim((string)($_GET['category'] ?? ''));
if (!isset(PackagesRepo::CATEGORIES[$category])) {
    $category = '';
}
$search = trim((string)($_GET['q'] ?? ''));

$packages = PackagesRepo::filter($category, $search, true);
$counts   = PackagesRepo::categoryCounts(true);
$totalAll = array_sum($counts);

$catTitles = [
    '' => ['title' => '60 Zanzibar Tours, Treks & Safaris | Chacha Safaris', 'h1' => 'Explore All Zanzibar Tours, Treks & Safaris', 'desc' => 'Browse 60 private trips across Zanzibar Day Tours, Island Villas, Kilimanjaro Hiking, Zanzibar Culture, and Northern Circuit Safaris.'],
    'day-tours' => ['title' => 'Zanzibar Day Tours (12 Private Excursions) | Chacha Safaris', 'h1' => 'Zanzibar Day Tours & Marine Excursions', 'desc' => 'Book private Zanzibar day excursions including Stone Town, Prison Island giant tortoises, Safari Blue, Mnemba snorkeling, Nakupenda & Jozani Forest.'],
    'luxury-experiences' => ['title' => 'Zanzibar & Serengeti Luxury Stays | Chacha Safaris', 'h1' => 'Luxury Island Villas & Fly-In Safari Retreats', 'desc' => 'Private Mnemba villas, Nungwi yacht charters, Pemba & Mafia island resorts, and light-aircraft Serengeti-to-Zanzibar itineraries.'],
    'hiking-trekking' => ['title' => 'Kilimanjaro, Meru & Bush Walking Treks | Chacha Safaris', 'h1' => 'Kilimanjaro Climbs, Highland Hikes & Armed Walking Safaris', 'desc' => 'Guided trekking: Machame, Lemosho, Marangu huts, Rongai, Mount Meru, Usambara, Udzungwa & armed TAWA walking safaris.'],
    'zanzibar-culture' => ['title' => 'Zanzibar Cultural & Spice Tours | Chacha Safaris', 'h1' => 'Zanzibar Heritage, Spice Farms & Cultural Trails', 'desc' => 'Explore Kizimbani spice cooking classes, Stone Town doors, Nungwi dhow shipyards, Forodhani food tours, Jambiani seaweed & Chumbe eco island.'],
    'northern-circuit' => ['title' => 'Northern Circuit Big 5 Safaris | Chacha Safaris', 'h1' => 'Northern Circuit Big 5 & Great Migration Safaris', 'desc' => 'Private 4x4 safaris across Serengeti Migration routes, Ngorongoro Crater, Tarangire elephants, Lake Eyasi & bush-to-beach combinations.'],
];

$metaInfo = $catTitles[$category];
$canonSuffix = $category !== '' ? 'safaris/?category=' . urlencode($category) : 'safaris/';
$e = [Security::class, 'e'];

View::renderHead([
    'title'       => $metaInfo['title'],
    'description' => $metaInfo['desc'],
    'canonical'   => app_canonical($canonSuffix),
    'og_image'    => app_canonical('img/safari/tour-serengeti-elephants.jpg'),
]);

View::renderHeader('safaris');
?>

    <section class="safari-hero-area subpage-banner" style="background-image: url('<?= $e(app_asset('img/safari/tour-serengeti-elephants.jpg')) ?>');">
        <div class="safari-hero-overlay"></div>
        <div class="container position-relative">
            <div class="row">
                <div class="col-lg-10 safari-hero-content">
                    <ul class="safari-breadcrumb">
                        <li><a href="<?= $e(app_url('')) ?>">Home</a></li>
                        <li>/</li>
                        <?php if ($category !== ''): ?>
                        <li><a href="<?= $e(app_url('safaris/')) ?>">All Packages</a></li>
                        <li>/</li>
                        <li class="active"><?= $e(PackagesRepo::CATEGORIES[$category]) ?></li>
                        <?php else: ?>
                        <li class="active">All Tour Packages</li>
                        <?php endif; ?>
                    </ul>
                    <div class="eyebrow-pill"><span class="dot"></span> <?= count($packages) ?> PRIVATE TOURS &bull; ZANZIBAR &amp; MAINLAND TANZANIA</div>
                    <h1 class="safari-hero-title"><?= $e($metaInfo['h1']) ?></h1>
                    <p class="safari-hero-subtitle"><?= $e($metaInfo['desc']) ?></p>
                </div>
            </div>
        </div>
    </section>

    <?php View::renderConfidenceRibbon(); ?>

    <section class="safari-circuits-area">
        <div class="container">
            <!-- Category Filter Pills + Live Server Filter Form -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4" style="gap:14px;">
                <div class="safari-filter-bar mb-0">
                    <a href="<?= $e(app_url('safaris/')) ?>" class="safari-filter-btn <?= $category === '' ? 'active' : '' ?>">All (<?= (int)$totalAll ?>)</a>
                    <?php foreach (PackagesRepo::CATEGORIES as $ck => $cLabel): ?>
                    <a href="<?= $e(app_url('safaris/?category=' . $ck)) ?>" class="safari-filter-btn <?= $category === $ck ? 'active' : '' ?>">
                        <?= $e($cLabel) ?> (<?= (int)($counts[$ck] ?? 0) ?>)
                    </a>
                    <?php endforeach; ?>
                </div>

                <form method="get" action="<?= $e(app_url('safaris/')) ?>" class="d-flex align-items-center" style="gap:8px;">
                    <?php if ($category !== ''): ?><input type="hidden" name="category" value="<?= $e($category) ?>"><?php endif; ?>
                    <input type="search" name="q" value="<?= $e($search) ?>" class="form-control" style="height:40px;width:240px;" placeholder="Search Stone Town, Serengeti, hike...">
                    <button type="submit" class="btn-luxury-primary" style="padding:9px 16px;">Search</button>
                    <?php if ($search !== ''): ?><a href="<?= $e(app_url('safaris/' . ($category ? '?category=' . $category : ''))) ?>" class="btn btn-sm btn-outline-secondary">Clear</a><?php endif; ?>
                </form>
            </div>

            <?php if (!$packages): ?>
                <div class="alert alert-warning">No published packages matched "<strong><?= $e($search) ?></strong>". <a href="<?= $e(app_url('safaris/')) ?>">Reset filters &rarr;</a></div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($packages as $pkg): ?>
                    <div class="col-lg-4 col-md-6">
                        <article class="safari-package-card">
                            <a href="<?= $e(app_url('safari/' . $pkg['slug'] . '/')) ?>" class="safari-card-thumb">
                                <img src="<?= $e(app_asset($pkg['image_path'])) ?>" alt="<?= $e($pkg['image_alt']) ?>" loading="lazy" decoding="async">
                                <span class="safari-thumb-bar">
                                    <span><?= $e($pkg['duration']) ?></span>
                                    <span class="price">From $<?= number_format((int)$pkg['price_usd']) ?> pp</span>
                                </span>
                            </a>
                            <div class="safari-card-body">
                                <span style="font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:1.1px;color:var(--c-ochre);margin-bottom:5px;"><?= $e($pkg['category_label']) ?></span>
                                <h3><a href="<?= $e(app_url('safari/' . $pkg['slug'] . '/')) ?>"><?= $e($pkg['title']) ?></a></h3>
                                <div class="safari-card-meta-line"><?= $e($pkg['parks_summary']) ?></div>
                                <a href="<?= $e(app_url('safari/' . $pkg['slug'] . '/')) ?>" class="safari-card-link"><span>View details &amp; book</span> <i class="fa fa-arrow-right"></i></a>
                            </div>
                        </article>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

<?php View::renderFooter(); ?>
