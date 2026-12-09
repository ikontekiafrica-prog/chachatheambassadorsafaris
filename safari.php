<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$slug = Security::slugify((string)($_GET['slug'] ?? ''));
$pkg  = $slug !== '' ? PackagesRepo::findBySlug($slug, true) : null;

if (!$pkg) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$relatedPackages = PackagesRepo::findBySlugs($pkg['related_slugs'] ?? []);
$flash = $_SESSION['booking_flash'] ?? null;
unset($_SESSION['booking_flash']);

$e = [Security::class, 'e'];
$csrf = Security::csrfToken();
$settings = SiteSettingsRepo::all();
$currentUri = $_SERVER['REQUEST_URI'] ?? app_url('safari/' . $pkg['slug'] . '/');
$waBase = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $settings['whatsapp_num']);
$pkgFaqs = [
    [
        'q' => 'How much deposit is required to inquire about ' . $pkg['title'] . '?',
        'a' => 'Zero deposit ($0 due today) is required to check lodge rooms, vessel availability, or customize this itinerary. A 30% confirmation deposit applies only after you approve our written invoice from ' . $settings['booking_email'] . '.',
    ],
    [
        'q' => 'Can we customize accommodation tiers or departure dates for this route?',
        'a' => 'Yes — every Chacha Safaris itinerary adapts privately around your flight arrival, preferred comfort level (classic tented, luxury eco-lodge, or ocean villa), and dietary requests.',
    ],
    [
        'q' => 'Is pickup from Zanzibar hotels or Arusha included in this package?',
        'a' => 'Yes — hotel, port, or airport pickups listed under Start / End are handled directly by our local drivers and boat crew.',
    ],
];

View::renderHead([
    'title'       => $pkg['meta_title'],
    'description' => $pkg['meta_description'],
    'canonical'   => app_canonical('safari/' . $pkg['slug'] . '/'),
    'og_image'    => app_canonical($pkg['image_path']),
    'schemas'     => [
        [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => app_canonical('')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $pkg['category_label'], 'item' => app_canonical('safaris/?category=' . $pkg['category'])],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $pkg['title'], 'item' => app_canonical('safari/' . $pkg['slug'] . '/')],
            ],
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'TouristTrip',
            'name' => $pkg['title'],
            'description' => $pkg['meta_description'],
            'image' => app_canonical($pkg['image_path']),
            'provider' => ['@type' => 'TravelAgency', 'name' => $settings['site_name'], 'url' => app_canonical('')],
            'offers' => ['@type' => 'Offer', 'priceCurrency' => 'USD', 'price' => (string)$pkg['price_usd'], 'availability' => 'https://schema.org/InStock'],
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(static function (array $fq): array {
                return ['@type' => 'Question', 'name' => $fq['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $fq['a']]];
            }, $pkgFaqs),
        ],
    ],
]);

View::renderHeader('safaris');
?>

    <section class="safari-hero-area subpage-banner" style="background-image: url('<?= $e(app_asset($pkg['image_path'])) ?>');">
        <div class="safari-hero-overlay"></div>
        <div class="container position-relative">
            <div class="row">
                <div class="col-lg-11 safari-hero-content">
                    <ul class="safari-breadcrumb">
                        <li><a href="<?= $e(app_url('')) ?>">Home</a></li>
                        <li>/</li>
                        <li><a href="<?= $e(app_url('safaris/?category=' . $pkg['category'])) ?>"><?= $e($pkg['category_label']) ?></a></li>
                        <li>/</li>
                        <li class="active"><?= $e($pkg['title']) ?></li>
                    </ul>
                    <div class="eyebrow-pill"><span class="dot"></span> <?= $e(strtoupper($pkg['category_label'])) ?> &bull; <?= $e(strtoupper($pkg['duration'])) ?></div>
                    <h1 class="safari-hero-title"><?= $e($pkg['h1']) ?></h1>
                    <p class="safari-hero-tagline"><?= $e($pkg['tagline']) ?></p>

                    <div class="hero-btn-group mb-0">
                        <a href="#book-tour" class="btn-luxury-primary"><span>Book This Package Now</span> <i class="fa fa-arrow-down"></i></a>
                        <a href="<?= $e(app_url('safaris/?category=' . $pkg['category'])) ?>" class="btn-luxury-outline"><span>All <?= $e($pkg['category_label']) ?></span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="itinerary-main-section py-5">
        <div class="container">
            <div class="row">

                <!-- LEFT: FULL DETAILS, ITINERARY & INTERNAL LINKS -->
                <div class="col-lg-8 mb-5 mb-lg-0">
                    <div class="tour-quick-specs mb-4">
                        <div class="spec-item"><span class="spec-label">Duration</span><span class="spec-val"><?= $e($pkg['duration']) ?></span></div>
                        <div class="spec-item"><span class="spec-label">Starting Rate</span><span class="spec-val text-ochre">$<?= number_format((int)$pkg['price_usd']) ?> USD pp</span></div>
                        <div class="spec-item"><span class="spec-label">Start / End</span><span class="spec-val"><?= $e($pkg['start_end']) ?></span></div>
                        <div class="spec-item"><span class="spec-label">Optimal Timing</span><span class="spec-val"><?= $e($pkg['best_time']) ?></span></div>
                    </div>

                    <div class="bg-white p-4 border mb-4" style="border-radius:var(--radius-md);">
                        <img src="<?= $e(app_asset($pkg['image_path'])) ?>" alt="<?= $e($pkg['image_alt']) ?>" class="img-fluid mb-4" style="width:100%;max-height:420px;object-fit:cover;border-radius:var(--radius-sm);">

                        <h2 class="h4 font-weight-bold mb-3">Tour Overview &amp; Highlights</h2>
                        <p><?= $e($pkg['body_copy']) ?></p>

                        <div class="mt-3">
                            <?php foreach ($pkg['highlights'] as $hl): ?>
                            <div class="mb-2 d-flex align-items-start" style="gap:9px;">
                                <i class="fa fa-check-circle text-success mt-1"></i>
                                <span><?= $e($hl) ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="bg-white p-4 border mb-4" style="border-radius:var(--radius-md);">
                        <h2 class="h4 font-weight-bold mb-4">Schedule &amp; Route Breakdown</h2>
                        <?php foreach ($pkg['itinerary'] as $step): ?>
                        <div class="itinerary-day-card p-3 mb-3 border" style="background:var(--c-sand);border-radius:var(--radius-sm);">
                            <span class="badge mb-2" style="background:var(--c-obsidian);color:var(--c-gold);font-size:11px;"><?= $e($step['badge'] ?? 'Stage') ?></span>
                            <h3 class="h6 font-weight-bold mb-1"><?= $e($step['title'] ?? '') ?></h3>
                            <p class="mb-2 small"><?= $e($step['desc'] ?? '') ?></p>
                            <?php if (!empty($step['meta'])): ?>
                            <div class="small font-weight-bold" style="color:var(--c-ochre);"><i class="fa fa-info-circle mr-1"></i> <?= $e($step['meta']) ?></div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <div class="bg-white p-4 border h-100" style="border-radius:var(--radius-md);">
                                <h3 class="h5 font-weight-bold mb-3 text-success"><i class="fa fa-check mr-2"></i>What Is Included</h3>
                                <ul class="list-unstyled mb-0">
                                    <?php foreach ($pkg['inclusions'] as $inc): ?>
                                    <li class="mb-2 small d-flex" style="gap:8px;"><i class="fa fa-check text-success mt-1"></i><span><?= $e($inc) ?></span></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-white p-4 border h-100" style="border-radius:var(--radius-md);">
                                <h3 class="h5 font-weight-bold mb-3 text-danger"><i class="fa fa-times mr-2"></i>Exclusions</h3>
                                <ul class="list-unstyled mb-0">
                                    <?php foreach ($pkg['exclusions'] as $exc): ?>
                                    <li class="mb-2 small d-flex" style="gap:8px;"><i class="fa fa-minus text-muted mt-1"></i><span><?= $e($exc) ?></span></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Direct WhatsApp Desk Strip -->
                    <div class="chacha-concierge-lounge mb-4" style="padding:24px 26px;">
                        <div class="concierge-body">
                            <div class="concierge-live-tag">
                                <span class="concierge-square-dot" aria-hidden="true"></span>
                                <span>Ask Our Team Directly</span>
                            </div>
                            <h2 class="h4 font-weight-bold text-white mb-2">Have Specific Questions About <?= $e($pkg['title']) ?>?</h2>
                            <p class="small mb-0" style="color:rgba(255,255,255,0.84);">Message Master Guide Chacha directly to check lodge availability, dietary preferences, or add private Stone Town / Mnemba beach extensions.</p>
                        </div>
                        <div class="concierge-cta-stack" style="min-width:210px;">
                            <a href="<?= $e($waBase . '?text=' . urlencode('Hello Chacha Safaris! I am viewing "' . $pkg['title'] . '" (' . $pkg['duration'] . ') and have a few questions.')) ?>" target="_blank" rel="noopener" class="btn-whatsapp-direct">
                                <i class="fa fa-whatsapp"></i>
                                <span>Ask on WhatsApp</span>
                            </a>
                        </div>
                    </div>

                    <!-- Package FAQ Accordion (Matches Schema.org FAQPage 1:1) -->
                    <div class="bg-white p-4 border mb-4" style="border-radius:var(--radius-md);">
                        <span class="section-eyebrow">Booking &amp; Permit Clarity</span>
                        <h2 class="h4 font-weight-bold mb-3">Frequently Asked Questions About This Package</h2>
                        <?php View::renderFaqAccordion($pkgFaqs); ?>
                    </div>

                    <?php if ($relatedPackages): ?>
                    <div class="bg-white p-4 border" style="border-radius:var(--radius-md);">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:10px;">
                            <h2 class="h5 font-weight-bold mb-0">Related Tours &amp; Pairings</h2>
                            <a href="<?= $e(app_url('safaris/?category=' . $pkg['category'])) ?>" class="small font-weight-bold" style="color:var(--c-ochre);">Browse all <?= $e($pkg['category_label']) ?> &rarr;</a>
                        </div>
                        <div class="row">
                            <?php foreach ($relatedPackages as $rel): ?>
                            <div class="col-md-4 mb-3 mb-md-0">
                                <article class="safari-package-card h-100 mb-0">
                                    <a href="<?= $e(app_url('safari/' . $rel['slug'] . '/')) ?>" class="safari-card-thumb">
                                        <img src="<?= $e(app_asset($rel['image_path'])) ?>" alt="<?= $e($rel['image_alt']) ?>" loading="lazy">
                                        <span class="safari-thumb-bar"><span><?= $e($rel['duration']) ?></span><span class="price">$<?= number_format((int)$rel['price_usd']) ?> pp</span></span>
                                    </a>
                                    <div class="safari-card-body">
                                        <h3 style="font-size:0.95rem;"><a href="<?= $e(app_url('safari/' . $rel['slug'] . '/')) ?>"><?= $e($rel['title']) ?></a></h3>
                                        <a href="<?= $e(app_url('safari/' . $rel['slug'] . '/')) ?>" class="safari-card-link"><span>Explore package</span> <i class="fa fa-arrow-right"></i></a>
                                    </div>
                                </article>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- RIGHT: PRE-FILLED DIRECT BOOKING FORM -->
                <div class="col-lg-4" id="book-tour">
                    <div class="bg-white p-4 border" style="border-radius:var(--radius-md);border-top:4px solid var(--c-ochre) !important;position:sticky;top:92px;">
                        <span class="section-eyebrow">Direct Operator Booking</span>
                        <h2 class="h4 font-weight-bold mb-2">Reserve This Package</h2>

                        <div class="booking-steps-strip">
                            <div class="booking-step-pill"><strong>1. Inquire</strong>Send dates</div>
                            <div class="booking-step-pill"><strong>2. Tailor</strong>Quote 2&ndash;12h</div>
                            <div class="booking-step-pill"><strong>3. Confirm</strong>$0 Today</div>
                        </div>

                        <?php if ($flash): ?>
                        <div class="alert alert-<?= !empty($flash['ok']) ? 'success' : 'danger' ?> small">
                            <?= $e($flash['message'] ?? '') ?>
                        </div>
                        <?php endif; ?>

                        <form method="post" action="<?= $e(app_url('api/book.php')) ?>" class="js-booking-form" novalidate>
                            <div class="booking-estimate-box" data-unit-price="<?= (int)$pkg['price_usd'] ?>">
                                <span class="booking-due-pill"><i class="fa fa-shield" aria-hidden="true"></i> $0 Due Today &mdash; Inquiry Only</span>
                                <div class="booking-estimate-row">
                                    <span>Est. Guide (<span data-est-party-label>2 adults</span>)</span>
                                    <strong data-est-total>$<?= number_format((int)$pkg['price_usd'] * 2) ?> USD</strong>
                                </div>
                                <div class="booking-estimate-row small text-muted mb-0">
                                    <span>30% confirmation once approved:</span>
                                    <span data-est-deposit>$<?= number_format((int)round((int)$pkg['price_usd'] * 2 * 0.3)) ?> USD (30% later)</span>
                                </div>
                                <ul class="booking-trust-checklist">
                                    <li><i class="fa fa-check-circle" aria-hidden="true"></i><span>Private vehicle / skipper only</span></li>
                                    <li><i class="fa fa-check-circle" aria-hidden="true"></i><span>Quote sent from <?= $e($settings['booking_email']) ?></span></li>
                                    <li><i class="fa fa-check-circle" aria-hidden="true"></i><span>Child discounts verified manually in quote</span></li>
                                </ul>
                            </div>
                            <input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>">
                            <input type="hidden" name="package_id" value="<?= (int)$pkg['id'] ?>">
                            <input type="hidden" name="return_url" value="<?= $e($currentUri) ?>">
                            <div style="position:absolute;left:-9999px;" aria-hidden="true">
                                <input type="text" name="website_hp" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label class="small font-weight-bold text-uppercase" for="bk_package">Selected Package</label>
                                <input id="bk_package" type="text" name="package_title" class="form-control font-weight-bold" value="<?= $e($pkg['title']) ?>" readonly required style="background:var(--c-sand);">
                                <div class="text-danger small mt-1" data-field-error="package_title" style="display:none;"></div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-6">
                                    <label class="small font-weight-bold text-uppercase" for="bk_adults">Adults *</label>
                                    <input id="bk_adults" type="number" name="adults" min="1" max="60" value="2" class="form-control" required>
                                    <div class="text-danger small mt-1" data-field-error="adults" style="display:none;"></div>
                                </div>
                                <div class="form-group col-6">
                                    <label class="small font-weight-bold text-uppercase" for="bk_kids">Kids</label>
                                    <input id="bk_kids" type="number" name="kids" min="0" max="60" value="0" class="form-control" required>
                                    <div class="text-danger small mt-1" data-field-error="kids" style="display:none;"></div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="small font-weight-bold text-uppercase" for="bk_date">Preferred Travel Date *</label>
                                <input id="bk_date" type="date" name="travel_date" class="form-control" required>
                                <div class="text-danger small mt-1" data-field-error="travel_date" style="display:none;"></div>
                            </div>

                            <div class="form-group">
                                <label class="small font-weight-bold text-uppercase" for="bk_name">Full Name *</label>
                                <input id="bk_name" type="text" name="full_name" class="form-control" placeholder="e.g. Sarah Jenkins" required>
                                <div class="text-danger small mt-1" data-field-error="full_name" style="display:none;"></div>
                            </div>

                            <div class="form-group">
                                <label class="small font-weight-bold text-uppercase" for="bk_country">Country *</label>
                                <input id="bk_country" type="text" name="country" list="country-list" class="form-control" placeholder="Type or select country..." required>
                                <div class="text-danger small mt-1" data-field-error="country" style="display:none;"></div>
                            </div>

                            <div class="form-group">
                                <label class="small font-weight-bold text-uppercase" for="bk_whatsapp">WhatsApp Number *</label>
                                <input id="bk_whatsapp" type="tel" name="whatsapp" class="form-control" placeholder="+44 7700 900077" required>
                                <div class="text-danger small mt-1" data-field-error="whatsapp" style="display:none;"></div>
                            </div>

                            <div class="form-group">
                                <label class="small font-weight-bold text-uppercase" for="bk_email">Email Address *</label>
                                <input id="bk_email" type="email" name="email" class="form-control" placeholder="you@example.com" required>
                                <div class="text-danger small mt-1" data-field-error="email" style="display:none;"></div>
                            </div>

                            <div class="form-group">
                                <label class="small font-weight-bold text-uppercase" for="bk_message">Additional Message (Optional)</label>
                                <textarea id="bk_message" name="message" rows="3" class="form-control" placeholder="Hotel pick-up location, dietary needs, or custom upgrades..."></textarea>
                                <div class="text-danger small mt-1" data-field-error="message" style="display:none;"></div>
                            </div>

                            <button type="submit" class="btn-luxury-primary w-100 justify-content-center mb-2">
                                <span>Request Booking ($0 Due Today)</span> <i class="fa fa-arrow-right"></i>
                            </button>

                            <a href="<?= $e($waBase . '?text=' . urlencode('Hello Chacha Safaris! I am inquiring about "' . $pkg['title'] . '" for 2 adults. Please share availability and quote.')) ?>"
                               target="_blank"
                               rel="noopener"
                               data-wa-base="<?= $e($waBase) ?>"
                               class="btn-whatsapp-direct w-100 js-wa-quick-book">
                                <i class="fa fa-whatsapp"></i>
                                <span>Quick-Book via WhatsApp</span>
                            </a>

                            <div class="js-booking-feedback" style="display:none;" role="status" aria-live="polite"></div>
                        </form>
                        <?php require __DIR__ . '/app/countries.php'; ?>
                    </div>
                </div>

            </div>
        </div>
    </section>

<?php View::renderFooter(); ?>
