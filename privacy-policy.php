<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$settings = SiteSettingsRepo::all();
$e = [Security::class, 'e'];

View::renderHead([
    'title'       => 'Privacy Policy | Chacha The Ambassador Safaris',
    'description' => 'Read how Chacha The Ambassador Safaris handles traveler booking inquiries, contact details, and private Tanzania tour communications.',
    'canonical'   => app_canonical('privacy-policy/'),
]);

View::renderHeader('');
?>

    <section class="safari-hero-area subpage-banner" style="background-image: url('<?= $e(app_asset('img/safari/clients-safari-briefing.jpg')) ?>');">
        <div class="safari-hero-overlay"></div>
        <div class="container position-relative">
            <div class="row">
                <div class="col-lg-10 safari-hero-content">
                    <h1 class="safari-hero-title">Privacy Policy</h1>
                    <p class="safari-hero-subtitle">How we protect guest booking details, contact numbers, and itinerary notes.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="legal-policy-section">
        <div class="container">
            <div class="legal-policy-card">
                <h2 class="h4 font-weight-bold mb-3">1. Information We Collect</h2>
                <p>When you submit a tour booking request on <?= $e($settings['site_name']) ?>, we collect only the travel planning details you voluntarily provide: package selection, group counts, travel dates, full name, country, WhatsApp number, email address, and optional notes.</p>
                <h2 class="h4 font-weight-bold mt-4 mb-3">2. How Booking Data Is Used</h2>
                <p>Your inquiry is stored privately to coordinate Tanzania National Parks (TANAPA), Ngorongoro (NCAA), Jozani Forest, hotel reservations, and private transfer schedules. We never sell or rent traveler contact data to third-party marketing brokers.</p>
                <h2 class="h4 font-weight-bold mt-4 mb-3">3. Data Requests &amp; Contact</h2>
                <p>To request deletion or amendment of your inquiry record, contact <a href="mailto:<?= $e($settings['booking_email']) ?>"><?= $e($settings['booking_email']) ?></a><?= trim((string)$settings['alt_email']) !== '' ? ' or <a href="mailto:' . $e($settings['alt_email']) . '">' . $e($settings['alt_email']) . '</a>' : '' ?>.</p>
            </div>
        </div>
    </section>

<?php View::renderFooter(); ?>
