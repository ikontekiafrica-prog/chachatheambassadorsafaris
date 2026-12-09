<?php
declare(strict_types=1);

/**
 * Shared Public Layout Renderer (Single source of truth for SEO <head>, Navbar, Header Search & Footer).
 */
final class View
{
    public static function renderHead(array $meta): void
    {
        $e = [Security::class, 'e'];
        $settings = SiteSettingsRepo::all();
        $siteName = $settings['site_name'];
        $rawTitle = $meta['title'] ?? ($siteName . ' | Private Tanzania & Zanzibar Tours');
        $rawDesc  = $meta['description'] ?? 'Private Zanzibar excursions, Kilimanjaro treks, and Northern Circuit safaris led by Chacha The Ambassador Guide.';
        $title       = Security::seoTitle((string)$rawTitle, '', 60);
        $description = Security::clampText((string)$rawDesc, 160);
        $canonical = $meta['canonical'] ?? app_canonical('');
        $ogImage = $meta['og_image'] ?? app_canonical('img/safari/hero-safari.jpg');
        $ogType = $meta['og_type'] ?? 'website';
        $logo = $settings['header_logo'];
        $schemas = $meta['schemas'] ?? [];
        ?>
<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?= $e($title) ?></title>
    <meta name="description" content="<?= $e($description) ?>">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#090a0a">
    <link rel="canonical" href="<?= $e($canonical) ?>">
    <link rel="manifest" href="<?= $e(app_asset('site.webmanifest')) ?>">
    <link rel="shortcut icon" type="image/png" href="<?= $e(app_asset($logo)) ?>">

    <meta property="og:type" content="<?= $e($ogType) ?>">
    <meta property="og:site_name" content="<?= $e($siteName) ?>">
    <meta property="og:url" content="<?= $e($canonical) ?>">
    <meta property="og:title" content="<?= $e($title) ?>">
    <meta property="og:description" content="<?= $e($description) ?>">
    <meta property="og:image" content="<?= $e($ogImage) ?>">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;0,900;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= $e(app_asset('css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= $e(app_asset('css/font-awesome.min.css')) ?>">
    <link rel="stylesheet" href="<?= $e(app_asset('css/themify-icons.css')) ?>">
    <link rel="stylesheet" href="<?= $e(app_asset('css/slicknav.css')) ?>">
    <link rel="stylesheet" href="<?= $e(app_asset('css/style.css')) ?>">
    <link rel="stylesheet" href="<?= $e(app_asset('css/safari-luxury.css')) ?>">

    <?php foreach ($schemas as $schema): ?>
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <?php endforeach; ?>
</head>
<body>
    <a href="#main-content" class="skip-to-content">Skip to main content</a>
        <?php
    }

    public static function renderHeader(string $activeNav = 'home'): void
    {
        $e = [Security::class, 'e'];
        $settings = SiteSettingsRepo::all();
        $phoneDisp = $settings['phone_display'];
        $telHref = 'tel:' . preg_replace('/[^0-9\+]/', '', $phoneDisp);
        $waHref = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $settings['whatsapp_num']);
        $emailDisp = $settings['booking_email'] ?: $settings['alt_email'];
        $headerLogo = $settings['header_logo'];
        ?>
    <!-- Top Utility Bar -->
    <div class="safari-topbar d-none d-lg-block">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="topbar-left">
                    <a href="<?= $e($telHref) ?>" class="mr-3"><i class="fa fa-phone text-warning mr-1"></i> <?= $e($phoneDisp) ?></a>
                    <a href="mailto:<?= $e($emailDisp) ?>"><i class="fa fa-envelope-o text-warning mr-1"></i> <?= $e($emailDisp) ?></a>
                </div>
                <nav class="topbar-utility-links" aria-label="Quick Links">
                    <a href="<?= $e(app_url('safaris/')) ?>"><i class="fa fa-compass text-warning"></i> All 60 Tours</a>
                    <a href="<?= $e(app_url('#why-chacha')) ?>"><i class="fa fa-certificate text-warning"></i> Why Chacha</a>
                    <a href="<?= $e(app_url('#migration-calendar')) ?>"><i class="fa fa-calendar text-warning"></i> Migration Calendar</a>
                    <a href="<?= $e(app_url('#faq')) ?>"><i class="fa fa-question-circle text-warning"></i> Travel FAQ</a>
                </nav>
                <div class="topbar-socials">
                    <a href="<?= $e($waHref) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa fa-whatsapp"></i></a>
                    <a href="mailto:<?= $e($settings['booking_email']) ?>" aria-label="Email"><i class="fa fa-envelope"></i></a>
                    <a href="<?= $e(app_url('about/')) ?>" aria-label="Master Guide"><i class="fa fa-compass"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Primary Sticky Navigation -->
    <header>
        <div class="header-area">
            <div id="sticky-header" class="main-header-area">
                <div class="container">
                    <div class="safari-nav-container">

                        <a href="<?= $e(app_url('')) ?>" class="safari-brand-logo" aria-label="<?= $e($settings['site_name']) ?> Home">
                            <img src="<?= $e(app_asset($headerLogo)) ?>" alt="<?= $e($settings['site_name']) ?> Logo">
                        </a>

                        <div class="main-menu d-none d-lg-block">
                            <nav aria-label="Primary Navigation">
                                <ul id="navigation">
                                    <li><a class="<?= $activeNav === 'home' ? 'active' : '' ?>" href="<?= $e(app_url('')) ?>">Home</a></li>

                                    <li class="nav-mega-item">
                                        <button type="button" class="nav-mega-toggle <?= $activeNav === 'safaris' ? 'active' : '' ?>" aria-expanded="false" aria-haspopup="true">
                                            Safaris <i class="fa fa-angle-down"></i>
                                        </button>
                                        <div class="nav-mega-panel">
                                            <div class="nav-mega-grid">
                                                <div class="nav-mega-intro">
                                                    <div class="nav-mega-kicker">60 Tanzania &amp; Zanzibar Trips</div>
                                                    <p>Private Zanzibar boat days, island stays, Kilimanjaro climbs, village visits, and Northern Circuit 4x4 safaris.</p>
                                                    <a class="nav-mega-all" href="<?= $e(app_url('safaris/')) ?>">Browse all 60 tours &rarr;</a>
                                                </div>
                                                <div>
                                                    <div class="nav-mega-kicker">Tour Categories</div>
                                                    <ul class="nav-mega-list">
                                                        <li><a href="<?= $e(app_url('safaris/?category=day-tours')) ?>"><i class="fa fa-sun-o nav-mega-icon"></i><span><strong>Zanzibar Day Tours</strong></span></a></li>
                                                        <li><a href="<?= $e(app_url('safaris/?category=luxury-experiences')) ?>"><i class="fa fa-diamond nav-mega-icon"></i><span><strong>Luxury Experiences</strong></span></a></li>
                                                        <li><a href="<?= $e(app_url('safaris/?category=hiking-trekking')) ?>"><i class="fa fa-compass nav-mega-icon"></i><span><strong>Hiking &amp; Trekking</strong></span></a></li>
                                                        <li><a href="<?= $e(app_url('safaris/?category=zanzibar-culture')) ?>"><i class="fa fa-users nav-mega-icon"></i><span><strong>Zanzibar Culture</strong></span></a></li>
                                                        <li><a href="<?= $e(app_url('safaris/?category=northern-circuit')) ?>"><i class="fa fa-paw nav-mega-icon"></i><span><strong>Northern Circuit</strong></span></a></li>
                                                    </ul>
                                                </div>
                                                <div>
                                                    <div class="nav-mega-kicker">Most Booked</div>
                                                    <ul class="nav-mega-list">
                                                        <li><a href="<?= $e(app_url('safari/7-day-northern-circuit-big-5/')) ?>"><i class="fa fa-star nav-mega-icon"></i><span><strong>7-Day Northern Circuit Big 5</strong><small>7 Days &middot; From $1,980 pp</small></span></a></li>
                                                        <li><a href="<?= $e(app_url('safari/8-day-great-migration-mara-river/')) ?>"><i class="fa fa-star nav-mega-icon"></i><span><strong>8-Day Great Migration &amp; Mara River</strong><small>8 Days &middot; From $2,450 pp</small></span></a></li>
                                                        <li><a href="<?= $e(app_url('safari/stone-town-prison-island-day-tour/')) ?>"><i class="fa fa-star nav-mega-icon"></i><span><strong>Stone Town &amp; Prison Island Tour</strong><small>1 Day &middot; From $95 pp</small></span></a></li>
                                                        <li><a href="<?= $e(app_url('safari/10-day-serengeti-zanzibar/')) ?>"><i class="fa fa-star nav-mega-icon"></i><span><strong>10-Day Serengeti &amp; Zanzibar</strong><small>10 Days &middot; From $2,890 pp</small></span></a></li>
                                                    </ul>
                                                </div>
                                                <a class="nav-mega-feature" href="<?= $e(app_url('safari/7-day-northern-circuit-big-5/')) ?>">
                                                    <img src="<?= $e(app_asset('img/safari/tour-serengeti-elephants.jpg')) ?>" alt="7-Day Northern Circuit Big 5 Safari" loading="lazy">
                                                    <span class="nav-mega-feature-caption">
                                                        <small>Bestseller Route</small>
                                                        <strong>7-Day Northern Circuit Big 5</strong>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </li>

                                    <li class="nav-mega-item">
                                        <button type="button" class="nav-mega-toggle" aria-expanded="false" aria-haspopup="true">
                                            Destinations <i class="fa fa-angle-down"></i>
                                        </button>
                                        <div class="nav-mega-panel">
                                            <div class="nav-mega-grid">
                                                <div class="nav-mega-intro">
                                                    <div class="nav-mega-kicker">Zanzibar &amp; Tanzania</div>
                                                    <p>From Unguja's turquoise reefs and historic Stone Town to Kilimanjaro peaks and the endless Serengeti plains.</p>
                                                    <a class="nav-mega-all" href="<?= $e(app_url('safaris/')) ?>">Explore all destinations &rarr;</a>
                                                </div>
                                                <div>
                                                    <div class="nav-mega-kicker">Zanzibar Archipelago</div>
                                                    <ul class="nav-mega-list">
                                                        <li><a href="<?= $e(app_url('safari/stone-town-private-walking-tour/')) ?>"><i class="fa fa-map-marker nav-mega-icon"></i><span><strong>Stone Town UNESCO Quarter</strong><small>Swahili Carved Doors &amp; History</small></span></a></li>
                                                        <li><a href="<?= $e(app_url('safari/mnemba-atoll-snorkeling-day-trip/')) ?>"><i class="fa fa-map-marker nav-mega-icon"></i><span><strong>Mnemba Atoll &amp; Nungwi</strong><small>Coral Reefs &amp; Northern Coast</small></span></a></li>
                                                        <li><a href="<?= $e(app_url('safari/jozani-forest-red-colobus-tour/')) ?>"><i class="fa fa-map-marker nav-mega-icon"></i><span><strong>Jozani Forest &amp; Chwaka Bay</strong><small>Endemic Red Colobus Reserve</small></span></a></li>
                                                    </ul>
                                                </div>
                                                <div>
                                                    <div class="nav-mega-kicker">Mainland &amp; Peaks</div>
                                                    <ul class="nav-mega-list">
                                                        <li><a href="<?= $e(app_url('safari/8-day-great-migration-mara-river/')) ?>"><i class="fa fa-map-marker nav-mega-icon"></i><span><strong>Serengeti &amp; Ngorongoro</strong><small>Big 5 &amp; Great Migration</small></span></a></li>
                                                        <li><a href="<?= $e(app_url('safari/kilimanjaro-7-day-machame-route/')) ?>"><i class="fa fa-map-marker nav-mega-icon"></i><span><strong>Mount Kilimanjaro</strong><small>Machame, Lemosho &amp; Marangu</small></span></a></li>
                                                        <li><a href="<?= $e(app_url('safari/5-day-bush-walking-safari/')) ?>"><i class="fa fa-map-marker nav-mega-icon"></i><span><strong>Armed Ranger Concessions</strong><small>Guided Foot Trails &amp; Empakaai</small></span></a></li>
                                                    </ul>
                                                </div>
                                                <a class="nav-mega-feature" href="<?= $e(app_url('safari/kendwa-sunset-dhow-cruise/')) ?>">
                                                    <img src="<?= $e(app_asset('img/safari/zanzibar-sunset-dhow.jpg')) ?>" alt="Zanzibar Kendwa Sunset Dhow" loading="lazy">
                                                    <span class="nav-mega-feature-caption">
                                                        <small>Zanzibar Signature</small>
                                                        <strong>Kendwa Sunset Dhow</strong>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </li>

                                    <li><a class="<?= $activeNav === 'about' ? 'active' : '' ?>" href="<?= $e(app_url('about/')) ?>">The Master Guide</a></li>
                                    <li><a class="<?= $activeNav === 'stories' ? 'active' : '' ?>" href="<?= $e(app_url('stories/')) ?>">Bush Stories</a></li>
                                    <li><a class="<?= $activeNav === 'contact' ? 'active' : '' ?>" href="<?= $e(app_url('contact/')) ?>">Contact</a></li>
                                </ul>
                            </nav>
                        </div>

                        <div class="safari-header-actions">
                            <div class="header-search-wrap" data-header-search>
                                <button type="button" class="header-search-btn" data-search-toggle aria-label="Search packages, parks, and stories" aria-expanded="false">
                                    <i class="fa fa-search"></i>
                                </button>
                                <div class="header-search-popover" data-search-popover>
                                    <label class="sr-only" for="site-live-search">Search Zanzibar tours, Kilimanjaro, Serengeti, or stories</label>
                                    <input id="site-live-search" type="search" class="header-search-input" placeholder="Search Stone Town, Kilimanjaro, Serengeti..." autocomplete="off">
                                    <div class="search-results-list" data-search-results aria-live="polite"></div>
                                </div>
                            </div>

                            <a href="<?= $e($waHref) ?>" target="_blank" rel="noopener" class="header-quick-call d-none d-xl-flex">
                                <i class="fa fa-whatsapp"></i> <span><?= $e($phoneDisp) ?></span>
                            </a>
                            <a href="<?= $e(app_url('contact/')) ?>" class="header-book-btn d-none d-sm-inline-flex">
                                <span>Plan My Trip</span> <i class="fa fa-arrow-right"></i>
                            </a>
                            <a href="<?= $e($waHref) ?>" target="_blank" rel="noopener" class="mobile-quick-wa d-inline-flex d-xl-none" aria-label="WhatsApp Chacha">
                                <i class="fa fa-whatsapp"></i>
                            </a>
                            <div class="mobile_menu d-block d-lg-none"></div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </header>
    <main id="main-content">
        <?php
    }

    /**
     * Renders the 4-item direct booking assurance strip (clean single-line labels).
     */
    public static function renderConfidenceRibbon(): void
    {
        $items = [
            ['icon' => 'fa-shield', 'title' => '$0 Due Today — Inquiry Only'],
            ['icon' => 'fa-compass', 'title' => '100% Private Vehicles & Boats'],
            ['icon' => 'fa-check-circle', 'title' => 'Official Park & Marine Permits'],
            ['icon' => 'fa-clock-o', 'title' => 'Direct Replies Within Hours'],
        ];
        $e = [Security::class, 'e'];
        ?>
    <section class="chacha-confidence-ribbon" aria-label="Direct Booking Assurances">
        <div class="container">
            <div class="confidence-ribbon-grid">
                <?php foreach ($items as $item): ?>
                <div class="confidence-ribbon-item">
                    <span class="confidence-ribbon-icon" aria-hidden="true"><i class="fa <?= $e($item['icon']) ?>"></i></span>
                    <strong><?= $e($item['title']) ?></strong>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
        <?php
    }

    /**
     * Renders accessible FAQ accordion items matching FAQPage JSON-LD 1:1.
     *
     * @param array<int, array{q: string, a: string}> $items
     */
    public static function renderFaqAccordion(array $items): void
    {
        $e = [Security::class, 'e'];
        foreach ($items as $idx => $fq):
        ?>
        <div class="faq-item-box <?= $idx === 0 ? 'open' : '' ?>">
            <button type="button" class="faq-question-btn" aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>">
                <span><?= $e($fq['q']) ?></span>
                <i class="fa fa-angle-down"></i>
            </button>
            <div class="faq-answer-body"><?= $e($fq['a']) ?></div>
        </div>
        <?php
        endforeach;
    }

    public static function renderFooter(): void
    {
        $e = [Security::class, 'e'];
        $settings = SiteSettingsRepo::all();
        $phoneDisp = $settings['phone_display'];
        $telHref = 'tel:' . preg_replace('/[^0-9\+]/', '', $phoneDisp);
        $waHref = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $settings['whatsapp_num']);
        $footerLogo = $settings['footer_logo'] ?: $settings['header_logo'];
        ?>
    </main>

    <footer class="footer-luxury">
        <div class="container">
            <div class="row">

                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="<?= $e(app_url('')) ?>" class="d-inline-block mb-3">
                        <img src="<?= $e(app_asset($footerLogo)) ?>" alt="<?= $e($settings['site_name']) ?> Footer Logo" class="footer-logo-img">
                    </a>
                    <p>
                        Locally owned Tanzanian safari &amp; Zanzibar tour operator led by Chacha. Private Stone Town boat excursions, Kilimanjaro climbs, and Northern Circuit game drives with local guides and crew.
                    </p>
                </div>

                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-widget-title">Tour Categories</div>
                    <ul class="footer-links-list">
                        <li><a href="<?= $e(app_url('safaris/?category=day-tours')) ?>">Zanzibar Day Tours</a></li>
                        <li><a href="<?= $e(app_url('safaris/?category=luxury-experiences')) ?>">Luxury Experiences</a></li>
                        <li><a href="<?= $e(app_url('safaris/?category=hiking-trekking')) ?>">Hiking &amp; Trekking</a></li>
                        <li><a href="<?= $e(app_url('safaris/?category=zanzibar-culture')) ?>">Zanzibar Culture</a></li>
                        <li><a href="<?= $e(app_url('safaris/?category=northern-circuit')) ?>">Northern Circuit</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-widget-title">Explore</div>
                    <ul class="footer-links-list">
                        <li><a href="<?= $e(app_url('safaris/')) ?>">All 60 Tour Packages</a></li>
                        <li><a href="<?= $e(app_url('stories/')) ?>">Bush Stories &amp; Guides</a></li>
                        <li><a href="<?= $e(app_url('about/')) ?>">Meet Chacha The Guide</a></li>
                        <li><a href="<?= $e(app_url('contact/')) ?>">Custom Trip Quote</a></li>
                        <li><a href="<?= $e(app_url('privacy-policy/')) ?>">Privacy Policy</a></li>
                        <li><a href="<?= $e(app_url('terms-and-conditions/')) ?>">Terms &amp; Conditions</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-widget-title">Bookings &amp; Operations Desk</div>
                    <div class="footer-contact-item">
                        <i class="fa fa-map-marker"></i>
                        <span><?= $e($settings['address']) ?></span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fa fa-phone"></i>
                        <a href="<?= $e($telHref) ?>"><?= $e($phoneDisp) ?></a>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fa fa-envelope"></i>
                        <a href="mailto:<?= $e($settings['booking_email']) ?>"><?= $e($settings['booking_email']) ?></a>
                    </div>
                    <?php if (trim((string)$settings['alt_email']) !== ''): ?>
                    <div class="footer-contact-item">
                        <i class="fa fa-envelope-o"></i>
                        <a href="mailto:<?= $e($settings['alt_email']) ?>"><?= $e($settings['alt_email']) ?></a>
                    </div>
                    <?php endif; ?>
                    <div class="footer-contact-item">
                        <i class="fa fa-whatsapp"></i>
                        <a href="<?= $e($waHref) ?>" target="_blank" rel="noopener">WhatsApp Direct Concierge</a>
                    </div>
                </div>

            </div>

            <div class="footer-discovery-bar">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="footer-widget-title">Top Zanzibar Tours</div>
                        <ul class="footer-links-list">
                            <li><a href="<?= $e(app_url('safari/stone-town-prison-island-day-tour/')) ?>">Stone Town &amp; Prison Island Tour</a></li>
                            <li><a href="<?= $e(app_url('safari/safari-blue-fumba-lagoon-dhow/')) ?>">Safari Blue Fumba Lagoon Dhow</a></li>
                            <li><a href="<?= $e(app_url('safari/mnemba-atoll-snorkeling-day-trip/')) ?>">Mnemba Atoll Snorkeling Charter</a></li>
                        </ul>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="footer-widget-title">Signature Safaris</div>
                        <ul class="footer-links-list">
                            <li><a href="<?= $e(app_url('safari/7-day-northern-circuit-big-5/')) ?>">7-Day Northern Circuit Big 5</a></li>
                            <li><a href="<?= $e(app_url('safari/8-day-great-migration-mara-river/')) ?>">8-Day Great Migration &amp; Mara River</a></li>
                            <li><a href="<?= $e(app_url('safari/10-day-serengeti-zanzibar/')) ?>">10-Day Bush to Beach Serengeti &amp; Zanzibar</a></li>
                        </ul>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="footer-widget-title">Kilimanjaro &amp; Walking</div>
                        <ul class="footer-links-list">
                            <li><a href="<?= $e(app_url('safari/kilimanjaro-7-day-machame-route/')) ?>">Kilimanjaro 7-Day Machame Route</a></li>
                            <li><a href="<?= $e(app_url('safari/5-day-bush-walking-safari/')) ?>">5-Day Armed Bush Walking Safari</a></li>
                            <li><a href="<?= $e(app_url('safari/kizimbani-organic-spice-cooking-tour/')) ?>">Kizimbani Spice &amp; Swahili Cooking</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="footer-bottom-bar">
                <div>&copy; <?= date('Y') ?> <?= $e($settings['site_name']) ?>. All rights reserved.</div>
                <div>Stone Town &bull; Arusha &bull; Serengeti &bull; Kilimanjaro</div>
            </div>
        </div>
    </footer>

    <div class="site-fab" aria-label="Quick Contact Shortcuts">
        <a href="mailto:<?= $e($settings['booking_email']) ?>" class="site-fab-item site-fab-mail" title="Email Booking Desk" aria-label="Email <?= $e($settings['booking_email']) ?>">
            <i class="fa fa-envelope"></i>
        </a>
        <a href="<?= $e($telHref) ?>" class="site-fab-item site-fab-call" title="Call Dispatch" aria-label="Call <?= $e($phoneDisp) ?>">
            <i class="fa fa-phone"></i>
        </a>
        <a href="<?= $e($waHref) ?>" target="_blank" rel="noopener" class="site-fab-main" title="Chat on WhatsApp" aria-label="Chat on WhatsApp">
            <i class="fa fa-whatsapp"></i>
        </a>
    </div>

    <script>
      window.SAFARI_ASSET_BASE = <?= json_encode(APP_BASE_PATH !== '' ? APP_BASE_PATH . '/' : '/', JSON_UNESCAPED_SLASHES) ?>;
      window.SAFARI_API_BASE = <?= json_encode(APP_BASE_PATH . '/api', JSON_UNESCAPED_SLASHES) ?>;
    </script>
    <script src="<?= $e(app_asset('js/vendor/jquery-1.12.4.min.js')) ?>"></script>
    <script src="<?= $e(app_asset('js/popper.min.js')) ?>"></script>
    <script src="<?= $e(app_asset('js/bootstrap.min.js')) ?>"></script>
    <script src="<?= $e(app_asset('js/jquery.slicknav.min.js')) ?>"></script>
    <script src="<?= $e(app_asset('js/safari-data.js')) ?>"></script>
    <script src="<?= $e(app_asset('js/booking.js')) ?>"></script>
    <script src="<?= $e(app_asset('js/main.js')) ?>"></script>
</body>
</html>
        <?php
    }
}
