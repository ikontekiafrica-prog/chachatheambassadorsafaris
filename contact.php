<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$settings = SiteSettingsRepo::all();
$allPackages = PackagesRepo::filter('', '', true);
$prefillPkg = trim((string)($_GET['tour'] ?? $_GET['pkg'] ?? 'Custom Tailor-Made Tanzania & Zanzibar Package'));
$flash = $_SESSION['booking_flash'] ?? null;
unset($_SESSION['booking_flash']);

$e = [Security::class, 'e'];
$csrf = Security::csrfToken();

View::renderHead([
    'title'       => 'Book Zanzibar Tours & Tanzania Safaris | Chacha Safaris',
    'description' => 'Send a direct trip inquiry to info@chachatheambassadorsafaris.com for private Zanzibar boat trips, Kilimanjaro treks, or Serengeti safaris.',
    'canonical'   => app_canonical('contact/'),
    'og_image'    => app_canonical('img/safari/clients-safari-briefing.jpg'),
]);

View::renderHeader('contact');
?>

    <section class="safari-hero-area subpage-banner" style="background-image: url('<?= $e(app_asset('img/safari/clients-safari-briefing.jpg')) ?>');">
        <div class="safari-hero-overlay"></div>
        <div class="container position-relative">
            <div class="row">
                <div class="col-lg-10 safari-hero-content">
                    <ul class="safari-breadcrumb">
                        <li><a href="<?= $e(app_url('')) ?>">Home</a></li>
                        <li>/</li>
                        <li class="active">Contact &amp; Direct Booking</li>
                    </ul>
                    <div class="eyebrow-pill"><span class="dot"></span> ARUSHA &amp; ZANZIBAR DISPATCH DESK</div>
                    <h1 class="safari-hero-title">Book Directly With Chacha’s Desk</h1>
                    <p class="safari-hero-subtitle">Send your preferred travel dates, party size, and itinerary choice directly to <?= $e($settings['booking_email']) ?>.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <div class="bg-white p-4 p-md-5 border" style="border-radius:var(--radius-md);border-top:4px solid var(--c-ochre) !important;">
                        <h2 class="h4 font-weight-bold mb-2">Safari &amp; Zanzibar Booking Form</h2>
                        <p class="small text-muted mb-3">All required fields below are saved securely and dispatched automatically straight to <?= $e($settings['booking_email']) ?><?= trim((string)$settings['alt_email']) !== '' ? ' (with ' . $e($settings['alt_email']) . ' copied)' : '' ?>.</p>

                        <div class="booking-steps-strip">
                            <div class="booking-step-pill"><strong>Step 1 &bull; Inquire</strong>Share dates &amp; guests ($0 due)</div>
                            <div class="booking-step-pill"><strong>Step 2 &bull; Quote</strong>Custom plan in 2&ndash;12 hours</div>
                            <div class="booking-step-pill"><strong>Step 3 &bull; Confirm</strong>Lock permits with 30% later</div>
                        </div>

                        <?php if ($flash): ?>
                        <div class="alert alert-<?= !empty($flash['ok']) ? 'success' : 'danger' ?>">
                            <?= $e($flash['message'] ?? '') ?>
                        </div>
                        <?php endif; ?>

                        <form method="post" action="<?= $e(app_url('api/book.php')) ?>" class="js-booking-form" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>">
                            <input type="hidden" name="return_url" value="<?= $e(app_url('contact/')) ?>">
                            <div style="position:absolute;left:-9999px;" aria-hidden="true">
                                <input type="text" name="website_hp" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label class="small font-weight-bold text-uppercase" for="ct_pkg">Package Title *</label>
                                <select id="ct_pkg" name="package_title" class="form-control" required>
                                    <option value="Custom Tailor-Made Tanzania & Zanzibar Package" <?= $prefillPkg === 'Custom Tailor-Made Tanzania & Zanzibar Package' ? 'selected' : '' ?>>Custom Tailor-Made Tanzania &amp; Zanzibar Package</option>
                                    <?php foreach ($allPackages as $p): ?>
                                    <option value="<?= $e($p['title']) ?>" <?= $prefillPkg === $p['title'] ? 'selected' : '' ?>>
                                        <?= $e($p['title']) ?> (<?= $e($p['duration']) ?> — $<?= number_format((int)$p['price_usd']) ?> pp)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="text-danger small mt-1" data-field-error="package_title" style="display:none;"></div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label class="small font-weight-bold text-uppercase" for="ct_adults">Adults *</label>
                                    <input id="ct_adults" type="number" name="adults" min="1" max="60" value="2" class="form-control" required>
                                    <div class="text-danger small mt-1" data-field-error="adults" style="display:none;"></div>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="small font-weight-bold text-uppercase" for="ct_kids">Kids</label>
                                    <input id="ct_kids" type="number" name="kids" min="0" max="60" value="0" class="form-control" required>
                                    <div class="text-danger small mt-1" data-field-error="kids" style="display:none;"></div>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="small font-weight-bold text-uppercase" for="ct_date">Travel Date *</label>
                                    <input id="ct_date" type="date" name="travel_date" class="form-control" required>
                                    <div class="text-danger small mt-1" data-field-error="travel_date" style="display:none;"></div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label class="small font-weight-bold text-uppercase" for="ct_name">Full Name *</label>
                                    <input id="ct_name" type="text" name="full_name" class="form-control" placeholder="Your Full Name" required>
                                    <div class="text-danger small mt-1" data-field-error="full_name" style="display:none;"></div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="small font-weight-bold text-uppercase" for="ct_country">Country *</label>
                                    <input id="ct_country" type="text" name="country" list="country-list" class="form-control" placeholder="Type or select country..." required>
                                    <div class="text-danger small mt-1" data-field-error="country" style="display:none;"></div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label class="small font-weight-bold text-uppercase" for="ct_wa">WhatsApp Number *</label>
                                    <input id="ct_wa" type="tel" name="whatsapp" class="form-control" placeholder="+1 555 234 5678" required>
                                    <div class="text-danger small mt-1" data-field-error="whatsapp" style="display:none;"></div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="small font-weight-bold text-uppercase" for="ct_email">Email Address *</label>
                                    <input id="ct_email" type="email" name="email" class="form-control" placeholder="you@example.com" required>
                                    <div class="text-danger small mt-1" data-field-error="email" style="display:none;"></div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="small font-weight-bold text-uppercase" for="ct_msg">Additional Message (Optional)</label>
                                <textarea id="ct_msg" name="message" rows="4" class="form-control" placeholder="Hotel names in Stone Town / Nungwi / Arusha, dietary notes, honeymoon wishes..."></textarea>
                                <div class="text-danger small mt-1" data-field-error="message" style="display:none;"></div>
                            </div>

                            <div class="d-flex flex-wrap align-items-center" style="gap:12px;">
                                <button type="submit" class="btn-luxury-primary">
                                    <span>Submit Booking Request ($0 Today)</span> <i class="fa fa-arrow-right"></i>
                                </button>
                                <a href="<?= $e('https://wa.me/' . preg_replace('/[^0-9]/', '', $settings['whatsapp_num'])) ?>"
                                   target="_blank"
                                   rel="noopener"
                                   data-wa-base="<?= $e('https://wa.me/' . preg_replace('/[^0-9]/', '', $settings['whatsapp_num'])) ?>"
                                   class="btn-whatsapp-direct js-wa-quick-book">
                                    <i class="fa fa-whatsapp"></i>
                                    <span>Send via WhatsApp</span>
                                </a>
                            </div>

                            <div class="js-booking-feedback" style="display:none;" role="status" aria-live="polite"></div>
                        </form>
                        <?php require __DIR__ . '/app/countries.php'; ?>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="bg-white p-4 border" style="border-radius:var(--radius-md);border-top:4px solid var(--c-obsidian) !important;">
                        <span class="booking-due-pill mb-2"><i class="fa fa-shield" aria-hidden="true"></i> $0 Due Today &bull; 2&ndash;12h Reply</span>
                        <h3 class="h5 font-weight-bold mb-3">Direct Dispatch Channels</h3>
                        <p class="small mb-3">Speak directly with Master Guide Chacha and our ground operations coordinators.</p>
                        <ul class="booking-trust-checklist mb-3">
                            <li><i class="fa fa-check-circle" aria-hidden="true"></i><span>100% Private 4x4 Cruisers &amp; Boats</span></li>
                            <li><i class="fa fa-check-circle" aria-hidden="true"></i><span>Official TANAPA &amp; Marine Permits</span></li>
                            <li><i class="fa fa-check-circle" aria-hidden="true"></i><span>Written Quote Before You Pay</span></li>
                        </ul>
                        <div class="mb-3">
                            <strong class="small d-block text-uppercase" style="color:var(--c-ochre);">Direct Inquiries &amp; Replies</strong>
                            <a href="mailto:<?= $e($settings['booking_email']) ?>" class="font-weight-bold"><?= $e($settings['booking_email']) ?></a>
                        </div>
                        <?php if (trim((string)$settings['alt_email']) !== ''): ?>
                        <div class="mb-3">
                            <strong class="small d-block text-uppercase" style="color:var(--c-ochre);">Alternate Inquiries</strong>
                            <a href="mailto:<?= $e($settings['alt_email']) ?>" class="font-weight-bold"><?= $e($settings['alt_email']) ?></a>
                        </div>
                        <?php endif; ?>
                        <div class="mb-3">
                            <strong class="small d-block text-uppercase" style="color:var(--c-ochre);">Phone &amp; WhatsApp</strong>
                            <a href="https://wa.me/<?= $e(preg_replace('/[^0-9]/', '', $settings['whatsapp_num'])) ?>" target="_blank" rel="noopener" class="font-weight-bold"><?= $e($settings['phone_display']) ?></a>
                        </div>
                        <div>
                            <strong class="small d-block text-uppercase" style="color:var(--c-ochre);">Office Location</strong>
                            <span class="small"><?= $e($settings['address']) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php View::renderFooter(); ?>
