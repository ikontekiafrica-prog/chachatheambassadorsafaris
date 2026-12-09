<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$settings = SiteSettingsRepo::all();
$catCounts = PackagesRepo::categoryCounts(true);
$totalPkgs = array_sum($catCounts);
$featuredPkgs = PackagesRepo::featured(6);
$latestStories = StoriesRepo::all(true, 3);
$waHref = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $settings['whatsapp_num']);

$homeFaqs = [
    [
        'q' => 'How do Zanzibar day tours work with a Mainland safari?',
        'a' => 'Direct 1-hour flights connect Zanzibar Airport (ZNZ) daily with Arusha (ARK), Kilimanjaro (JRO), and Serengeti airstrips (SEU/KOG). We handle the bush flights, luggage transfers, 4x4 pickups, and island boats on one schedule.',
    ],
    [
        'q' => 'Are national park, crater, and marine reserve tickets included?',
        'a' => 'Yes. All required TANAPA park tickets, Ngorongoro Crater fees, Kilimanjaro KINAPA mountain permits, Jozani Forest tickets, and Menai Bay marine dues listed on a trip are built into the quoted rate.',
    ],
    [
        'q' => 'Do we pay a deposit just to ask questions or request a plan?',
        'a' => 'No. Sending an inquiry or asking us to adjust a Zanzibar-to-Serengeti route costs nothing. Only once you review and approve your lodges, flight times, and written quote from ' . $settings['booking_email'] . ' does a 30% deposit hold your permits and rooms.',
    ],
    [
        'q' => 'Are trips private for our group or shared with strangers?',
        'a' => 'Every multi-day Northern Circuit safari, honeymoon stay, Kilimanjaro trek, and private Zanzibar boat charter runs just for your group with your own driver-guide, vehicle, or boat captain.',
    ],
    [
        'q' => 'Can we change lodges, meal plans, or add beach days before booking?',
        'a' => 'Yes. Use any listed trip as a starting point. Tell us your group size, dates, preferred comfort level, and any dietary notes, and our Arusha or Stone Town desk will reply with adjustments within hours.',
    ],
];

$faqSchemaEntities = array_map(static function (array $item): array {
    return [
        '@type' => 'Question',
        'name' => $item['q'],
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => $item['a'],
        ],
    ];
}, $homeFaqs);

$e = [Security::class, 'e'];

View::renderHead([
    'title'       => 'Zanzibar Tours & Tanzania Safaris | Chacha Safaris',
    'description' => 'Private Zanzibar day tours, island stays, Kilimanjaro climbs, and Serengeti 4x4 safaris led directly by Chacha in Arusha & Stone Town.',
    'canonical'   => app_canonical(''),
    'og_image'    => app_canonical('img/safari/hero-safari.jpg'),
    'schemas'     => [
        [
            '@context' => 'https://schema.org',
            '@graph'   => [
                [
                    '@type'       => 'TravelAgency',
                    '@id'         => app_canonical('') . '#organization',
                    'name'        => $settings['site_name'],
                    'url'         => app_canonical(''),
                    'logo'        => app_canonical($settings['header_logo']),
                    'image'       => app_canonical('img/safari/hero-safari.jpg'),
                    'foundingDate'=> '2004',
                    'telephone'   => $settings['phone_display'],
                    'email'       => $settings['booking_email'],
                    'areaServed'  => ['Zanzibar', 'Serengeti National Park', 'Ngorongoro Crater', 'Mount Kilimanjaro', 'Tanzania'],
                    'address'     => [
                        '@type'           => 'PostalAddress',
                        'streetAddress'   => 'Sokoine Road',
                        'addressLocality' => 'Arusha',
                        'addressRegion'   => 'Northern Tanzania & Zanzibar',
                        'addressCountry'  => 'TZ',
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    'url'   => app_canonical(''),
                    'name'  => $settings['site_name'],
                    'potentialAction' => [
                        '@type'       => 'SearchAction',
                        'target'      => app_canonical('safaris/') . '?q={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
                [
                    '@type'      => 'FAQPage',
                    'mainEntity' => $faqSchemaEntities,
                ],
            ],
        ],
    ],
]);

View::renderHeader('home');
?>

    <!-- 1. HERO BANNER (PURE BLACK OVERLAY) -->
    <section class="safari-hero-area">
        <div class="safari-hero-overlay"></div>
        <div class="container position-relative">
            <div class="row align-items-center">
                <div class="col-12 safari-hero-content">

                    <div class="eyebrow-pill">
                        <span class="dot"></span> EST. 2004 &bull; ZANZIBAR &amp; ARUSHA, TANZANIA &bull; FOUNDER-LED OPERATOR
                    </div>

                    <h1 class="safari-hero-title">
                        Zanzibar Tours &amp; Tanzania Safaris
                        <span class="safari-hero-subline">Private Day Excursions, Luxury Island Retreats, Kilimanjaro Treks &amp; Serengeti 4x4 Safaris</span>
                    </h1>

                    <p class="safari-hero-tagline">
                        Led personally by Chacha The Ambassador Guide &mdash; 20+ years master tracker, cultural ambassador &amp; founder.
                    </p>

                    <div class="hero-btn-group">
                        <a href="<?= $e(app_url('safaris/')) ?>" class="btn-luxury-primary">
                            <span>Explore All <?= (int)$totalPkgs ?> Tours</span> <i class="fa fa-arrow-right"></i>
                        </a>
                        <a href="<?= $e(app_url('contact/')) ?>" class="btn-luxury-outline">
                            <span>Plan Custom Trip</span>
                        </a>
                        <a href="<?= $e(app_url('about/')) ?>" class="btn-luxury-outline">
                            <span>Meet Chacha The Guide</span>
                        </a>
                    </div>

                    <div class="hero-trust-bar">
                        <div class="trust-item">
                            <span class="value"><?= (int)$totalPkgs ?></span>
                            <span class="label">Verified Packages</span>
                        </div>
                        <div class="trust-item">
                            <span class="value">20+</span>
                            <span class="label">Years Field Experience</span>
                        </div>
                        <div class="trust-item">
                            <span class="value">100%</span>
                            <span class="label">Private Logistics</span>
                        </div>
                        <div class="trust-item">
                            <span class="value">5.0 / 5</span>
                            <span class="label">Guest Rating</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- 2. DIRECT CONFIDENCE & CONVERSION RIBBON (IKON-INSPIRED FLOW, CHACHA OBSIDIAN & GOLD) -->
    <?php View::renderConfidenceRibbon(); ?>

    <!-- 3. FEATURED PACKAGES + QUICK FILTER BAR & AUTHORITY CITATIONS -->
    <section class="safari-circuits-area" id="packages" style="background: var(--c-white);">
        <div class="container">
            <div class="row justify-content-between align-items-end section-headline-wrap">
                <div class="col-lg-8">
                    <span class="section-eyebrow">Popular Routes</span>
                    <h2 class="section-main-title">Most Requested Tanzania &amp; Zanzibar Trips</h2>
                    <p class="section-lead-text">
                        Clear per-person USD rates covering
                        <a href="https://www.tanzaniaparks.go.tz/" target="_blank" rel="noopener noreferrer" class="authority-link">Tanzania National Parks (TANAPA)</a>
                        and <a href="https://whc.unesco.org/en/list/173/" target="_blank" rel="noopener noreferrer" class="authority-link">UNESCO World Heritage Stone Town</a>
                        booked straight with our local team.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-right mb-3">
                    <a href="<?= $e(app_url('safaris/')) ?>" class="btn-luxury-primary"><span>See All <?= (int)$totalPkgs ?> Tours</span> <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Quick Collection Jump Filter Bar -->
            <div class="safari-filter-bar mb-4" aria-label="Filter itineraries by category">
                <a href="<?= $e(app_url('safaris/')) ?>" class="safari-filter-btn active">Top 6 Picks (<?= (int)$totalPkgs ?> Total)</a>
                <a href="<?= $e(app_url('safaris/?category=day-tours')) ?>" class="safari-filter-btn">Zanzibar Day Tours (<?= (int)($catCounts['day-tours'] ?? 0) ?>)</a>
                <a href="<?= $e(app_url('safaris/?category=luxury-experiences')) ?>" class="safari-filter-btn">Luxury Experiences (<?= (int)($catCounts['luxury-experiences'] ?? 0) ?>)</a>
                <a href="<?= $e(app_url('safaris/?category=hiking-trekking')) ?>" class="safari-filter-btn">Hiking &amp; Trekking (<?= (int)($catCounts['hiking-trekking'] ?? 0) ?>)</a>
                <a href="<?= $e(app_url('safaris/?category=zanzibar-culture')) ?>" class="safari-filter-btn">Zanzibar Culture (<?= (int)($catCounts['zanzibar-culture'] ?? 0) ?>)</a>
                <a href="<?= $e(app_url('safaris/?category=northern-circuit')) ?>" class="safari-filter-btn">Northern Circuit (<?= (int)($catCounts['northern-circuit'] ?? 0) ?>)</a>
            </div>

            <div class="row">
                <?php foreach ($featuredPkgs as $pkg): ?>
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
                            <a href="<?= $e(app_url('safari/' . $pkg['slug'] . '/')) ?>" class="safari-card-link"><span>View itinerary &amp; book</span> <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </article>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 4. SIX-TILE JOURNEY COLLECTIONS (5 CATEGORIES + CUSTOM ROUTE) -->
    <section class="why-split-section">
        <div class="container">
            <div class="row justify-content-between align-items-end section-headline-wrap">
                <div class="col-lg-8">
                    <span class="section-eyebrow">Browse By Trip Style</span>
                    <h2 class="section-main-title">Zanzibar Boats, Spice Towns, Mountain Trails &amp; Plains</h2>
                    <p class="section-lead-text">
                        Pick a starting route across coral sandbanks, historic Swahili alleys, Kilimanjaro slopes, or northern wildlife parks.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-right mb-3">
                    <a href="<?= $e(app_url('safaris/')) ?>" class="btn-luxury-outline-dark"><span>View Full Catalogue</span> <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="row">
                <?php
                $categoryCards = [
                    ['url' => 'safaris/?category=day-tours', 'badge' => ($catCounts['day-tours'] ?? 0) . ' Packages Available', 'title' => 'Zanzibar Day Tours', 'desc' => 'Stone Town, Prison Island, Mnemba Atoll, Nakupenda, Safari Blue & Jozani', 'img' => 'img/safari/zanzibar-prison-tortoise.jpg', 'alt' => 'Zanzibar day trips including Prison Island giant tortoises'],
                    ['url' => 'safaris/?category=luxury-experiences', 'badge' => ($catCounts['luxury-experiences'] ?? 0) . ' Packages Available', 'title' => 'Luxury Experiences', 'desc' => 'Mnemba private villas, yacht charters, Pemba, Mafia & fly-in Serengeti suites', 'img' => 'img/safari/sunset-bush-sundowner.jpg', 'alt' => 'Private luxury Tanzania sundowner and island villa escapes'],
                    ['url' => 'safaris/?category=hiking-trekking', 'badge' => ($catCounts['hiking-trekking'] ?? 0) . ' Packages Available', 'title' => 'Hiking & Trekking', 'desc' => 'Kilimanjaro Machame & Lemosho, Mount Meru, Empakaai & armed bush walks', 'img' => 'img/safari/kilimanjaro-uhuru-summit.jpg', 'alt' => 'Kilimanjaro glacier trails and Tanzania mountain expeditions'],
                    ['url' => 'safaris/?category=zanzibar-culture', 'badge' => ($catCounts['zanzibar-culture'] ?? 0) . ' Packages Available', 'title' => 'Zanzibar Culture', 'desc' => 'Spice farms, Swahili cooking, Nungwi dhow yards, Forodhani food & Chumbe', 'img' => 'img/safari/zanzibar-spice-tour.jpg', 'alt' => 'Zanzibar organic cloves spice farm and Stone Town traditions'],
                    ['url' => 'safaris/?category=northern-circuit', 'badge' => ($catCounts['northern-circuit'] ?? 0) . ' Packages Available', 'title' => 'Northern Circuit', 'desc' => 'Serengeti Migration, Ngorongoro Crater rhinos, Tarangire elephants & Ndutu', 'img' => 'img/safari/tour-serengeti-elephants.jpg', 'alt' => 'Private 4x4 Serengeti & Ngorongoro Northern Circuit game drives'],
                    ['url' => 'contact/', 'badge' => 'Tailor-Made Private Route', 'title' => 'Custom Bush-to-Beach Design', 'desc' => 'Pair Serengeti calving camps with your private Zanzibar bungalow under one guide team', 'img' => 'img/safari/clients-safari-briefing.jpg', 'alt' => 'Custom private Zanzibar and Mainland safari planning with Chacha'],
                ];
                foreach ($categoryCards as $cc):
                ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="<?= $e(app_url($cc['url'])) ?>" class="destination-editorial-card h-100" style="min-height: 255px;">
                        <img src="<?= $e(app_asset($cc['img'])) ?>" alt="<?= $e($cc['alt']) ?>" loading="lazy">
                        <div class="destination-editorial-overlay"></div>
                        <div class="destination-editorial-caption">
                            <span style="display:block;font-size:11px;font-weight:800;letter-spacing:1.2px;text-transform:uppercase;color:var(--c-gold);"><?= $e($cc['badge']) ?></span>
                            <h3 style="color:#fff;font-size:1.25rem;margin:4px 0 4px;"><?= $e($cc['title']) ?></h3>
                            <p style="color:rgba(255,255,255,0.84);font-size:12.5px;margin:0;line-height:1.45;"><?= $e($cc['desc']) ?></p>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 5. WHY BOOK DIRECT WITH CHACHA -->
    <section class="why-split-section" id="why-chacha" style="background: var(--c-white);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <span class="section-eyebrow">Led by Chacha &amp; Local Crew</span>
                    <h2 class="section-main-title">Why Travellers Book Straight With Chacha</h2>
                    <p class="section-lead-text mb-4">
                        Your trip is organized directly from our Arusha and Stone Town offices using our own pop-up roof 4x4 cruisers, experienced boat skippers, and fair local rates.
                    </p>
                    <ul class="why-checklist">
                        <li><i class="fa fa-check"></i><span><strong>Led by Chacha:</strong> 20+ years guiding across Northern Tanzania and teaching young Tanzanian guides at Makuyuni Academy.</span></li>
                        <li><i class="fa fa-check"></i><span><strong>No Outside Brokers:</strong> Bookings go directly to the local drivers, boat crews, and lodges actually running your trip.</span></li>
                        <li><i class="fa fa-check"></i><span><strong>Private 4x4 Cruisers &amp; Island Boats:</strong> Pop-up roof Land Cruisers with fridge and charging gear plus shaded Zanzibar dhow and motorboats.</span></li>
                        <li><i class="fa fa-check"></i><span><strong>Fast Personal Replies:</strong> Speak directly with our team at <?= $e($settings['booking_email']) ?> or on WhatsApp within hours.</span></li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="why-slideshow-box" data-why-slideshow>
                        <div class="why-slides-stage">
                            <div class="why-slide is-active">
                                <img src="<?= $e(app_asset('img/safari/clients-safari-briefing.jpg')) ?>" alt="Chacha briefing guests in Tanzania savanna" loading="lazy">
                                <div class="why-slide-caption"><span>Founder Briefing</span><strong>Private Morning Field Protocol</strong></div>
                            </div>
                            <div class="why-slide">
                                <img src="<?= $e(app_asset('img/safari/zanzibar-sunset-dhow.jpg')) ?>" alt="Traditional Zanzibar wooden dhow sailing at sunset" loading="lazy">
                                <div class="why-slide-caption"><span>Zanzibar Ocean</span><strong>Handcrafted Lateen Dhow Cruises</strong></div>
                            </div>
                            <div class="why-slide">
                                <img src="<?= $e(app_asset('img/safari/chacha-driving-cruiser.jpg')) ?>" alt="Chacha navigating Serengeti plains in 4x4 cruiser" loading="lazy">
                                <div class="why-slide-caption"><span>Serengeti Fleet</span><strong>Private Pop-Up 4x4 Cruisers</strong></div>
                            </div>
                        </div>
                        <div class="why-slideshow-dots">
                            <button type="button" class="why-slide-dot is-active" aria-label="Slide 1"></button>
                            <button type="button" class="why-slide-dot" aria-label="Slide 2"></button>
                            <button type="button" class="why-slide-dot" aria-label="Slide 3"></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. DIRECT CONCIERGE PLANNING LOUNGE BANNER -->
    <section class="chacha-concierge-section">
        <div class="container">
            <div class="chacha-concierge-lounge">
                <div class="concierge-body">
                    <div class="concierge-live-tag">
                        <span class="concierge-square-dot" aria-hidden="true"></span>
                        <span>Stone Town &amp; Arusha Desk &bull; Open Daily</span>
                    </div>
                    <h2 class="concierge-heading">Need Help Matching Flights With Beach &amp; Safari Dates?</h2>
                    <p class="concierge-copy">
                        Message Chacha's team with your arrival dates, group size, and budget. We will check lodge availability, boat schedules, and domestic flights at no cost.
                    </p>
                    <div class="concierge-perks-row">
                        <span><i class="fa fa-check-circle"></i> Private 4x4s</span>
                        <span><i class="fa fa-check-circle"></i> Airport &amp; Hotel Pickups</span>
                        <span><i class="fa fa-check-circle"></i> Written Day-by-Day Quote</span>
                    </div>
                </div>
                <div class="concierge-cta-stack">
                    <a href="<?= $e($waHref . '?text=' . urlencode('Hello Chacha Safaris! We would love help planning a private Zanzibar & Tanzania itinerary.')) ?>" target="_blank" rel="noopener" class="btn-whatsapp-direct">
                        <i class="fa fa-whatsapp"></i>
                        <span>Chat on WhatsApp Now</span>
                    </a>
                    <a href="<?= $e(app_url('contact/')) ?>" class="btn-luxury-primary justify-content-center">
                        <span>Request Free Custom Proposal</span>
                        <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. LATEST STORIES FROM THE FIELD -->
    <section class="guides-grid-section" id="guides" style="background: var(--c-white);">
        <div class="container">
            <div class="row justify-content-between align-items-end section-headline-wrap">
                <div class="col-lg-8">
                    <span class="section-eyebrow">Field Journal &amp; Planning Notes</span>
                    <h2 class="section-main-title">Latest Stories From Zanzibar &amp; The Bush</h2>
                </div>
                <div class="col-lg-4 text-lg-right mb-3">
                    <a href="<?= $e(app_url('stories/')) ?>" class="btn-luxury-outline-dark"><span>All Bush Stories</span> <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>

            <?php if (StoriesRepo::lastDbFailed()): ?>
                <div class="alert alert-warning">Field stories require an active MySQL database connection.</div>
            <?php elseif (!$latestStories): ?>
                <div class="alert alert-light border">No articles have been published yet. Visit <a href="<?= $e(app_url('safaris/')) ?>">All 60 Tour Packages</a> or check back soon.</div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($latestStories as $st): ?>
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

    <!-- 8. MIGRATION CALENDAR -->
    <section class="migration-calendar-section" id="migration-calendar">
        <div class="container">
            <div class="row align-items-center mb-4">
                <div class="col-lg-8">
                    <span class="section-eyebrow">Year-Round Timing Guide</span>
                    <h2 class="section-main-title">Tanzania Migration &amp; Zanzibar Seasons</h2>
                    <p class="section-lead-text">Match Northern Circuit wildlife timing with calm weather along the Zanzibar coast.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="calendar-month-card p-3 bg-white border" style="border-radius:var(--radius-md);height:100%;">
                        <div class="font-weight-bold text-uppercase small" style="color:var(--c-ochre);">Jan – Mar</div>
                        <h4 class="h6 font-weight-bold mt-1">Ndutu Calving &amp; Turquoise Seas</h4>
                        <p class="small mb-0">500,000 calves in Southern Serengeti + peak underwater visibility across Mnemba and Mafia Island.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="calendar-month-card p-3 bg-white border" style="border-radius:var(--radius-md);height:100%;">
                        <div class="font-weight-bold text-uppercase small" style="color:var(--c-ochre);">Jun – Jul</div>
                        <h4 class="h6 font-weight-bold mt-1">Grumeti River &amp; Cool Dry Breeze</h4>
                        <p class="small mb-0">Western Corridor Migration herds crossing Grumeti rivers while Kusi winds refresh coastal Paje kite beaches.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="calendar-month-card p-3 bg-white border" style="border-radius:var(--radius-md);height:100%;">
                        <div class="font-weight-bold text-uppercase small" style="color:var(--c-ochre);">Aug – Oct</div>
                        <h4 class="h6 font-weight-bold mt-1">Mara Crossings &amp; Peak Sunshine</h4>
                        <p class="small mb-0">Dramatic Northern Serengeti river crossings, giant Tarangire elephants &amp; crystal Zanzibar swimming tides.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="calendar-month-card p-3 bg-white border" style="border-radius:var(--radius-md);height:100%;">
                        <div class="font-weight-bold text-uppercase small" style="color:var(--c-ochre);">Nov – Dec</div>
                        <h4 class="h6 font-weight-bold mt-1">Short Rains &amp; Emerald Quiet</h4>
                        <p class="small mb-0">Lush green pastures, festive Stone Town nights, whale sharks in Mafia &amp; Rongai quiet slopes on Kilimanjaro.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. VISIBLE FAQ ACCORDION MATCHING SCHEMA.ORG FAQPAGE 1:1 -->
    <section class="safari-faq-section" id="faq" style="background: var(--c-white);">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 mb-4">
                    <span class="section-eyebrow">Direct Answers</span>
                    <h2 class="section-main-title">Frequently Asked Planning Questions</h2>
                    <p class="section-lead-text">Honest answers on direct operator pricing, TANAPA park fees, $0 inquiry terms, and tailored bookings.</p>
                    <a href="<?= $e(app_url('contact/')) ?>" class="btn-luxury-primary mt-2"><span>Ask Chacha Directly</span> <i class="fa fa-arrow-right"></i></a>
                </div>
                <div class="col-lg-7">
                    <?php View::renderFaqAccordion($homeFaqs); ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. DIRECT OPERATOR VERIFICATION & TRANSPARENCY BAND -->
    <section class="chacha-verification-band" aria-label="Operator Credentials and Verification">
        <div class="container">
            <div class="row justify-content-between align-items-end section-headline-wrap">
                <div class="col-lg-8">
                    <span class="section-eyebrow">Who Runs Your Trip</span>
                    <h2 class="section-main-title">Arusha &amp; Stone Town Offices Since 2004</h2>
                    <p class="section-lead-text">
                        Know who owns the vehicles, guides the trails, and looks after your booking in Tanzania.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-right mb-3">
                    <a href="<?= $e(app_url('about/')) ?>" class="btn-luxury-outline-dark"><span>About Our Team</span> <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="verification-grid">
                <div class="verification-card">
                    <div class="verification-card-icon"><i class="fa fa-map-marker"></i></div>
                    <h3>Arusha &amp; Stone Town Desk</h3>
                    <p>Run directly from Sokoine Road in Arusha with licensed marine captains working in Stone Town.</p>
                </div>
                <div class="verification-card">
                    <div class="verification-card-icon"><i class="fa fa-user"></i></div>
                    <h3>Guided &amp; Trained Locally</h3>
                    <p>Chacha works alongside our safari drivers, Kilimanjaro mountain leads, and boat skippers year-round.</p>
                </div>
                <div class="verification-card">
                    <div class="verification-card-icon"><i class="fa fa-file-text-o"></i></div>
                    <h3>Clear Written Breakdown</h3>
                    <p>Quotes from <?= $e($settings['booking_email']) ?> show exact lodges, park tickets, flights, and transport upfront.</p>
                </div>
                <div class="verification-card">
                    <div class="verification-card-icon"><i class="fa fa-lock"></i></div>
                    <h3>Free To Ask First</h3>
                    <p>Checking dates costs $0 today so you can compare lodges and flights at your own pace before booking.</p>
                </div>
            </div>
        </div>
    </section>

<?php View::renderFooter(); ?>
