<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$settings = SiteSettingsRepo::all();
$e = [Security::class, 'e'];

View::renderHead([
    'title'       => 'Meet Chacha | Master Safari Guide & Zanzibar Operator',
    'description' => 'Meet Chacha: 20+ years Tanzanian Maasai wildlife tracker, Makuyuni Academy mentor, and founder of Zanzibar & Northern Circuit tours.',
    'canonical'   => app_canonical('about/'),
    'og_image'    => app_canonical('img/safari/chacha-guide-portrait.jpg'),
    'og_type'     => 'profile',
]);

View::renderHeader('about');
?>

    <section class="safari-hero-area subpage-banner" style="background-image: url('<?= $e(app_asset('img/safari/clients-bush-experience.jpg')) ?>');">
        <div class="safari-hero-overlay"></div>
        <div class="container position-relative">
            <div class="row">
                <div class="col-lg-10 safari-hero-content">
                    <ul class="safari-breadcrumb">
                        <li><a href="<?= $e(app_url('')) ?>">Home</a></li>
                        <li>/</li>
                        <li class="active">The Master Guide</li>
                    </ul>
                    <div class="eyebrow-pill"><span class="dot"></span> FOUNDER-LED OPERATOR &bull; EST. 2004</div>
                    <h1 class="safari-hero-title">Chacha The Ambassador Guide</h1>
                    <p class="safari-hero-subtitle">Two decades guiding guests through the Serengeti, Ngorongoro Crater, Mount Kilimanjaro trails, and Zanzibar archipelago.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="why-split-section">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <img src="<?= $e(app_asset('img/safari/chacha-guide-portrait.jpg')) ?>" alt="Master Guide Chacha in field jacket in Tanzania" class="img-fluid border" style="border-radius:var(--radius-md);width:100%;max-height:520px;object-fit:cover;">
                </div>
                <div class="col-lg-7">
                    <span class="section-eyebrow">Maasai Naturalist &bull; Operator Founder</span>
                    <h2 class="section-main-title">Hospitality Rooted in Real Field Knowledge</h2>
                    <p>Raised across East Africa’s northern wildlife corridors, Chacha founded Chacha The Ambassador Safaris with one rule: eliminate foreign broker layers and connect guests directly to ethical Tanzanian field guides, captain skippers, and conservation rangers.</p>
                    <p>Beyond leading private 4x4 safaris and coastal Zanzibar escapes, Chacha mentors aspiring young Tanzanian guides through Makuyuni Practical Guide Academy — advancing wildlife ethics, bushcraft stewardship, and community fair-trade tourism.</p>
                    <div class="row mt-4">
                        <div class="col-sm-4 mb-2">
                            <div class="bg-white p-3 border text-center" style="border-radius:var(--radius-sm);">
                                <strong class="d-block h4 mb-0" style="color:var(--c-ochre);">20+ Yrs</strong>
                                <span class="small font-weight-bold">Master Guiding</span>
                            </div>
                        </div>
                        <div class="col-sm-4 mb-2">
                            <div class="bg-white p-3 border text-center" style="border-radius:var(--radius-sm);">
                                <strong class="d-block h4 mb-0" style="color:var(--c-ochre);">60+</strong>
                                <span class="small font-weight-bold">Private Trips</span>
                            </div>
                        </div>
                        <div class="col-sm-4 mb-2">
                            <div class="bg-white p-3 border text-center" style="border-radius:var(--radius-sm);">
                                <strong class="d-block h4 mb-0" style="color:var(--c-ochre);">100%</strong>
                                <span class="small font-weight-bold">Tanzanian Owned</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 d-flex flex-wrap" style="gap:12px;">
                        <a href="<?= $e(app_url('safaris/')) ?>" class="btn-luxury-primary">Explore All 60 Tours</a>
                        <a href="<?= $e(app_url('contact/')) ?>" class="btn-luxury-outline-dark">Message Chacha Directly</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php View::renderFooter(); ?>
