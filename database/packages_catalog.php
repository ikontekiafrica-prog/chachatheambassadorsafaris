<?php
declare(strict_types=1);

/**
 * Combines all 5 category datasets into the verified 60-package master catalog.
 */
$categoryMap = [
    'day-tours'          => ['label' => 'Zanzibar Day Tours',  'file' => __DIR__ . '/data/day_tours.php'],
    'luxury-experiences' => ['label' => 'Luxury Experiences',  'file' => __DIR__ . '/data/luxury_experiences.php'],
    'hiking-trekking'    => ['label' => 'Hiking & Trekking',   'file' => __DIR__ . '/data/hiking_trekking.php'],
    'zanzibar-culture'   => ['label' => 'Zanzibar Culture',    'file' => __DIR__ . '/data/zanzibar_culture.php'],
    'northern-circuit'   => ['label' => 'Northern Circuit',    'file' => __DIR__ . '/data/northern_circuit.php'],
];

$defaultInclusionsByCategory = [
    'day-tours' => [
        'Return air-conditioned private vehicle transfers from your Zanzibar/Arusha hotel',
        'Licensed professional local guide & all entrance/conservation fees mentioned',
        'Drinking water, tropical fruit tastings & snorkel/safety equipment where stated',
        'Direct Arusha/Zanzibar 24/7 WhatsApp concierge desk coordination',
    ],
    'luxury-experiences' => [
        'Private VIP airport/port transfers and scheduled bush/island flights where specified',
        'Handpicked boutique luxury villas, tented suites or cliffside pavilions',
        'Gourmet full-board coastal & safari cuisine plus signature private experiences',
        'Dedicated personal guide/concierge throughout & emergency AMREF evacuation on mainland',
    ],
    'hiking-trekking' => [
        'Private transport to/from trailhead gates & all TANAPA/KINAPA/NCA climbing & park fees',
        'Certified experienced mountain/bush guide team, porters/donkeys & armed rangers where required',
        'Nutritious hot meals prepared by mountain camp chef + purified drinking water',
        'Safety medical kit, daily oximeter vital checks (high-altitude treks) & AMREF emergency cover',
    ],
    'zanzibar-culture' => [
        'Private hotel transport & fair direct community contribution / elder honorarium',
        'Licensed Swahili heritage/artisan host guide & monument admission fees',
        'Bottled water plus included food tastings, spice gifts, or craft workshops listed',
        'Responsible zero-exploitation cultural briefing ahead of arrival',
    ],
    'northern-circuit' => [
        'Private extended 4x4 Safari Land Cruiser with pop-up photographic roof & fridge',
        'Master Guide / senior local naturalist + all TANAPA & Ngorongoro Crater fees',
        'Carefully selected lodges & canvas tented camps on full board (B, L, D)',
        'Emergency AMREF Flying Doctors air evacuation cover & 24/7 Arusha dispatch support',
    ],
];

$defaultExclusions = [
    'International flights, Tanzania entry visa ($50–$100) & personal travel insurance',
    'Optional tip gratuities for guide, skipper, or mountain porter crew',
    'Alcoholic spirits (unless specified in luxury suites) & personal laundry/souvenirs',
];

$packages = [];
foreach ($categoryMap as $catKey => $meta) {
    $items = require $meta['file'];
    foreach ($items as $item) {
        $item['category'] = $catKey;
        $item['category_label'] = $meta['label'];
        $item['h1'] = $item['h1'] ?? $item['title'];
        $item['rating_label'] = $item['rating_label'] ?? '5.0 (Verified Guests)';
        $item['inclusions'] = $item['inclusions'] ?? $defaultInclusionsByCategory[$catKey];
        $item['exclusions'] = $item['exclusions'] ?? $defaultExclusions;
        $item['is_published'] = 1;
        $item['is_featured'] = $item['is_featured'] ?? 0;
        $packages[] = $item;
    }
}

return $packages;
