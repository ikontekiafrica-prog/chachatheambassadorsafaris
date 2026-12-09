<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$settings = SiteSettingsRepo::all();
$e = [Security::class, 'e'];

View::renderHead([
    'title'       => 'Terms & Conditions | Chacha The Ambassador Safaris',
    'description' => 'Booking deposits, TANAPA park conservation fee rules, cancellation policies, and travel insurance requirements for Tanzania & Zanzibar tours.',
    'canonical'   => app_canonical('terms-and-conditions/'),
]);

View::renderHeader('');
?>

    <section class="safari-hero-area subpage-banner" style="background-image: url('<?= $e(app_asset('img/safari/hero-safari.jpg')) ?>');">
        <div class="safari-hero-overlay"></div>
        <div class="container position-relative">
            <div class="row">
                <div class="col-lg-10 safari-hero-content">
                    <h1 class="safari-hero-title">Booking Terms &amp; Conditions</h1>
                    <p class="safari-hero-subtitle">Transparent booking policies covering Zanzibar excursions, Kilimanjaro permits &amp; Mainland safaris.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="legal-policy-section">
        <div class="container">
            <div class="legal-policy-card">
                <h2 class="h4 font-weight-bold mb-3">1. Reservations &amp; Confirmation</h2>
                <p>Submitting a booking form sends a non-binding availability inquiry directly to <?= $e($settings['booking_email']) ?>. Written confirmation and lodge/boat holds become binding once agreed deposit terms are completed.</p>
                <h2 class="h4 font-weight-bold mt-4 mb-3">2. Park Conservation Fees &amp; Flights</h2>
                <p>All Tanzania government conservation tariffs (TANAPA, NCAA, KINAPA, Menai Marine Reserve) are pass-through statutory charges regulated by authorities. Domestic flights follow airline luggage rules (typically 15–20 kg soft duffel on light aircraft).</p>
                <h2 class="h4 font-weight-bold mt-4 mb-3">3. Travel Insurance</h2>
                <p>All international visitors entering Zanzibar are subject to mandatory Zanzibar travel insurance regulations alongside recommended comprehensive medical evacuation coverage for Kilimanjaro climbs and wilderness treks.</p>
            </div>
        </div>
    </section>

<?php View::renderFooter(); ?>
