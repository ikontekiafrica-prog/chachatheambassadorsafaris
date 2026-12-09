/* ==========================================================================
   CHACHA THE AMBASSADOR SAFARIS — INTERACTIVE UX & DYNAMIC SEO ENGINE
   Features (gmsafaris.com UX art + 2026 SEO Framework):
     1. Mega-Menu Hover/Click Controller
     2. Live Site Search across Safaris, Parks, Bush Stories & Info Pages
     3. Interactive "Why Us" Photo Slideshow (dots, pause-on-hover, auto-cycle)
     4. Dynamic Tour Itinerary & Blog Article Renderer + AEO Quick-Answer Box
     5. Category Filtering, Accessible FAQ Accordion & Smart Quote Prefill
   ========================================================================== */

(function () {
  'use strict';

  var WHATSAPP_NUMBER = '255754000000';
  var CONTACT_EMAIL = 'info@chachatheambassadorsafaris.com';
  var ASSET_BASE = window.SAFARI_ASSET_BASE || '';

  /* --------------------------------------------------------------------------
     SAFARI PACKAGES CATALOG (Consistent USD Pricing, Parks & Full Itineraries)
     -------------------------------------------------------------------------- */
  var SAFARI_PACKAGES = {
    '7day-northern-circuit': {
      slug: '7-day-northern-circuit-big-5',
      title: '7-Day Northern Circuit Big 5 Safari',
      eyebrow: 'NORTHERN CIRCUIT • 7 DAYS / 6 NIGHTS • PRIVATE 4x4',
      subtitle: 'Private 4x4 Northern Tanzania safari through Tarangire, Lake Manyara, Serengeti National Park, and Ngorongoro Crater with Master Guide Chacha.',
      aeoAnswer: 'Quick Answer: $1,980 USD per person (all-inclusive private 4x4 cruiser, TANAPA park & crater fees, full-board lodges/camps, and AMREF cover). Best for first-time Big 5 & Serengeti visitors.',
      heroImage: 'img/safari/tour-serengeti-elephants.jpg',
      price: '$1,980',
      priceNum: '1980',
      duration: '7 Days / 6 Nights',
      parks: 'Tarangire · Lake Manyara · Serengeti · Ngorongoro',
      startEnd: 'Arusha / JRO Airport',
      bestTime: 'Year-round (Peak: Jun–Oct & Jan–Mar)',
      rating: '5.0 (48 Reviews)',
      highlights: [
        'Private extended 4x4 Toyota Land Cruiser with pop-up photography roof',
        'Two full days tracking big cats across Seronera & Northern Serengeti',
        'Full-day descent into Ngorongoro Crater to spot endangered black rhinos',
        'Colossal elephant herds and ancient baobab forests in Tarangire',
        'Authentic Maasai Boma cultural visit led personally by Chacha'
      ],
      days: [
        {
          badge: 'Day 01',
          title: 'Arusha to Tarangire National Park • The Realm of Elephants',
          desc: 'Following morning safari briefing in Arusha, drive southwest across the Maasai steppe into Tarangire National Park. Famous for ancient baobab monoliths and elephant herds numbering up to 300 along the Tarangire River.',
          meta: 'Overnight: Tarangire Safari Lodge / Tented Camp • Meals: Lunch & Dinner'
        },
        {
          badge: 'Day 02',
          title: 'Tarangire to Lake Manyara & Great Rift Valley Escarpment',
          desc: 'After a sunrise game drive, ascend the Great Rift Valley wall toward Lake Manyara. Explore groundwater mahogany forests, spot tree-climbing lions, and watch pink flamingos along the soda shoreline.',
          meta: 'Overnight: Rift Valley Escarpment Lodge • Meals: Breakfast, Lunch & Dinner'
        },
        {
          badge: 'Day 03 & 04',
          title: 'Central Serengeti • Seronera Big Cat Kingdom',
          desc: 'Cross the Ngorongoro highlands onto the endless golden plains of the Serengeti ("Siringit"). Spend two full days positioned patiently for cheetah hunts, leopards draped in sausage trees, and lion prides on granite kopjes.',
          meta: 'Overnight: Serengeti Heritage Luxury Tented Camp • Meals: All Meals Included'
        },
        {
          badge: 'Day 05',
          title: 'Northern Serengeti • Great Migration Corridor',
          desc: 'Track herds of wildebeest, zebra, and Thomson’s gazelle shadowed by predators across the northern acacia woodlands. Unwind by the evening bushfire with Chacha’s Maasai storytelling.',
          meta: 'Overnight: Serengeti Wilderness Tented Camp • Meals: All Meals Included'
        },
        {
          badge: 'Day 06',
          title: 'Ngorongoro Crater Floor • The Lost World',
          desc: 'Descend 600 meters into the world’s largest unbroken volcanic caldera. Home to over 25,000 large mammals, including endangered black rhinos, hippos, and black-maned crater lions.',
          meta: 'Overnight: Ngorongoro Caldera Rim Lodge • Meals: All Meals Included'
        },
        {
          badge: 'Day 07',
          title: 'Authentic Maasai Boma & Return to Arusha / JRO',
          desc: 'Dignified morning visit to a living Maasai Boma guided personally by Chacha in his traditional Rubega shuka before transferring to Arusha or Kilimanjaro International Airport (JRO).',
          meta: 'Meals: Breakfast & Bush Picnic Lunch Included'
        }
      ],
      included: [
        '100% Private 4x4 Toyota Land Cruiser with pop-up roof & power inverters',
        'Chacha or Senior Makuyuni Academy English-speaking Master Guide',
        'All TANAPA National Park, Serengeti & Ngorongoro Crater transit/descent fees',
        '6 nights handpicked safari lodges & luxury under-canvas tented camps',
        'Full-board safari cuisine & unlimited chilled mineral water onboard',
        'Complimentary Nikon/Bushnell binoculars in vehicle',
        'AMREF Flying Doctors emergency evacuation coverage',
        'Private transfers from/to Kilimanjaro International Airport (JRO)'
      ],
      excluded: [
        'International airfare & Tanzania entry visa',
        'Optional Serengeti sunrise hot air balloon safari ($599/person)',
        'Mandatory personal travel insurance & premium spirits',
        'Customary safari guide & camp staff gratuities'
      ]
    },

    '5day-bush-walking': {
      slug: '5-day-bush-walking-safari',
      title: '5-Day Bush Walking "No Risk No Reward"',
      eyebrow: 'SIGNATURE WALKING SAFARI • 5 DAYS / 4 NIGHTS • ARMED RANGER ESCORT',
      subtitle: 'Step out of the 4x4 cruiser and walk on foot across wild Tanzanian acacia savanna escorted by Chacha and armed TAWA wildlife rangers.',
      aeoAnswer: 'Quick Answer: $1,450 USD per person (all-inclusive private 4x4 support, special TAWA/TANAPA armed walking permits, full-board lodges/camps, and AMREF evacuation cover).',
      heroImage: 'img/safari/hero-bush-walk.jpg',
      price: '$1,450',
      priceNum: '1450',
      duration: '5 Days / 4 Nights',
      parks: 'Arusha NP · Tarangire Concession · Empakaai Crater',
      startEnd: 'Arusha / JRO Airport',
      bestTime: 'Jun–Oct & Dec–Mar (Dry Trails)',
      rating: '5.0 (32 Reviews)',
      highlights: [
        'Official TAWA & TANAPA armed ranger escorts on every bush walk',
        'Hands-on Maasai animal tracking, spoor reading & medicinal botany',
        'Foot approach to giraffes, buffalo, zebras & highland crater rims',
        'Combined with private 4x4 game drives in Tarangire & Ngorongoro Highlands',
        'Fireside bushcraft storytelling under untouched African night skies'
      ],
      days: [
        {
          badge: 'Day 01',
          title: 'Arusha National Park • Walking Among Giraffes & Momella Lakes',
          desc: 'Meet your armed park ranger at Momella Gate and walk beneath Mount Meru. Approach peaceful towers of giraffe and waterbuck on foot while learning wind awareness and silent bush etiquette.',
          meta: 'Overnight: Arusha Safari Eco-Lodge • Meals: Lunch & Dinner'
        },
        {
          badge: 'Day 02',
          title: 'Tarangire Wildlife Concession • Dawn Spoor & Tracking Walk',
          desc: 'Head south to wildlife concessions bordering Tarangire National Park. Spend the morning tracking fresh lion, hyena, and elephant spoor in red volcanic dust with Chacha.',
          meta: 'Overnight: Tarangire Wilderness Tented Camp • Meals: All Meals Included'
        },
        {
          badge: 'Day 03',
          title: 'Tarangire Riverbed Game Drive & Sundowner Bush Walk',
          desc: 'Combine a private 4x4 game drive along the baobab-studded Tarangire River with a late-afternoon guided walk to a scenic escarpment overlook for sunset.',
          meta: 'Overnight: Tarangire Wilderness Tented Camp • Meals: All Meals Included'
        },
        {
          badge: 'Day 04',
          title: 'Ngorongoro Highlands • Empakaai Crater Rim & Floor Trek',
          desc: 'Hike down the forested walls of Empakaai Crater in the emerald Ngorongoro Highlands — teeming with flamingos, bushbuck, and views toward Ol Doinyo Lengai.',
          meta: 'Overnight: Highlands Boutique Lodge • Meals: All Meals Included'
        },
        {
          badge: 'Day 05',
          title: 'Rift Valley Cultural Walk & Transfer to Arusha / JRO',
          desc: 'Conclude with a morning botanical walk along the Great Rift Valley ridge learning Maasai medicinal remedies before returning comfortably to Arusha or JRO.',
          meta: 'Meals: Breakfast & Picnic Lunch Included'
        }
      ],
      included: [
        'Special TANAPA & TAWA walking safari permits & armed ranger fees',
        'Private 4x4 Toyota Land Cruiser support vehicle & Chacha Master Guide',
        '4 nights boutique safari lodges & wilderness tented camps (Full Board)',
        'Trail snacks, unlimited bottled water & Nikon binoculars',
        'AMREF Flying Doctors evacuation insurance & JRO airport transfers'
      ],
      excluded: [
        'International flights, personal travel insurance & Tanzania visa',
        'Personal hiking boots & neutral walking attire',
        'Gratuities for guide, armed rangers & camp crew'
      ]
    },

    '8day-great-migration': {
      slug: '8-day-great-migration-mara-river',
      title: '8-Day Great Migration & Mara River Safari',
      eyebrow: 'GREAT MIGRATION EXPEDITION • 8 DAYS / 7 NIGHTS • MOBILE CAMPS',
      subtitle: 'Witness over 1.5 million wildebeest and zebras braving crocodile-filled Mara River waters from front-row seasonal mobile luxury tented camps.',
      aeoAnswer: 'Quick Answer: $2,450 USD per person (all-inclusive private 4x4 Land Cruiser, mobile migration camps in Northern Serengeti, Ngorongoro Crater & Tarangire park fees, and AMREF cover).',
      heroImage: 'img/safari/chacha-driving-cruiser.jpg',
      price: '$2,450',
      priceNum: '2450',
      duration: '8 Days / 7 Nights',
      parks: 'Tarangire · Ngorongoro · Central & Northern Serengeti',
      startEnd: 'Arusha / JRO (Optional Bush Flight)',
      bestTime: 'Jul–Oct (Mara Crossings) • Jan–Mar (Ndutu Calving)',
      rating: '5.0 (54 Reviews)',
      highlights: [
        'Three dedicated full days along Mara River crossing points (Kogatende/Lamai)',
        'Seasonal mobile luxury tented camps positioned minutes from the herds',
        'Unhurried photographic patience at active crossing bends',
        'Includes Central Serengeti big cats, Ngorongoro Crater & Tarangire',
        'Optional scenic bush flight from Kogatende Airstrip to Arusha or Zanzibar'
      ],
      days: [
        {
          badge: 'Day 01',
          title: 'Arrival & Tarangire National Park Elephant Sanctuary',
          desc: 'Depart Arusha early for Tarangire National Park to photograph large elephant herds beneath towering ancient baobabs along the Tarangire River.',
          meta: 'Overnight: Tarangire Luxury Tented Lodge • Meals: Lunch & Dinner'
        },
        {
          badge: 'Day 02',
          title: 'Ngorongoro Crater • Full-Day Caldera Exploration',
          desc: 'Early descent into Ngorongoro Crater before peak crowds. Track black rhinos, golden jackals, hippos, and lion prides across the emerald caldera floor.',
          meta: 'Overnight: Ngorongoro Rim Lodge • Meals: All Meals Included'
        },
        {
          badge: 'Day 03',
          title: 'Ngorongoro to Central Serengeti (Seronera Valley)',
          desc: 'Drive across the dramatic Malanja depression onto the Serengeti plains for an afternoon game drive along the Seronera River valley.',
          meta: 'Overnight: Central Serengeti Tented Camp • Meals: All Meals Included'
        },
        {
          badge: 'Day 04',
          title: 'Central to Northern Serengeti • Following the Herds',
          desc: 'Journey north past Lobo kopjes into the Northern Serengeti as dense columns of wildebeest and zebra stream toward the Mara River.',
          meta: 'Overnight: Mara River Mobile Luxury Camp • Meals: All Meals Included'
        },
        {
          badge: 'Day 05 & 06',
          title: 'Mara River Crossings • Two Full Days of Unhurried Tracking',
          desc: 'With full-day picnic hampers, position patiently at key Mara River crossing bends. Chacha reads herd tension, wind, and bank terrain for front-row river plunge viewing.',
          meta: 'Overnight: Mara River Mobile Luxury Camp • Meals: All Meals Included'
        },
        {
          badge: 'Day 07',
          title: 'Northern Serengeti Sunrise & Return South / Karatu',
          desc: 'Final sunrise game drive in the Northern Serengeti before flying back or driving south through the Serengeti heartland to the coffee highlands of Karatu.',
          meta: 'Overnight: Karatu Coffee Plantation Lodge • Meals: All Meals Included'
        },
        {
          badge: 'Day 08',
          title: 'Coffee Highlands Morning & Transfer to Arusha / JRO',
          desc: 'Relaxed highland breakfast, optional coffee estate walk, and private transfer to Kilimanjaro Airport or your Zanzibar flight.',
          meta: 'Meals: Breakfast & Lunch Included'
        }
      ],
      included: [
        'Private extended 4x4 Land Cruiser with beanbags, 220V inverter & cooler box',
        'Master Migration Tracker Guide (Chacha or Senior Specialist)',
        'All TANAPA Park Fees, Serengeti Concession Fees & Crater Fees',
        '7 nights migration mobile camps & rim lodges (Full Board)',
        'AMREF Flying Doctors cover & private JRO airport transfers'
      ],
      excluded: [
        'International airfare, Tanzania visa & personal travel insurance',
        'Optional Kogatende–Arusha domestic flight (~$295/person)',
        'Optional sunrise hot air balloon safari & staff gratuities'
      ]
    },

    '4day-cultural-safari': {
      slug: '4-day-maasai-hadzabe-culture',
      title: '4-Day Maasai & Hadzabe Ancient Culture',
      eyebrow: 'LIVING HERITAGE • 4 DAYS / 3 NIGHTS • CULTURAL & WILDLIFE',
      subtitle: 'Forage at dawn with ancient Hadzabe hunter-gatherers, meet Datoga artisans, share Maasai Rubega heritage with Chacha, and explore Ngorongoro Crater.',
      aeoAnswer: 'Quick Answer: $1,150 USD per person (all-inclusive private 4x4 cruiser, direct community fees to Hadzabe, Datoga & Maasai elders, Ngorongoro Crater fees, and full-board lodges).',
      heroImage: 'img/safari/tour-hadzabe-bushmen.jpg',
      price: '$1,150',
      priceNum: '1150',
      duration: '4 Days / 3 Nights',
      parks: 'Lake Eyasi · Hadzabe Lands · Ngorongoro Crater',
      startEnd: 'Arusha / JRO Airport',
      bestTime: 'Year-round',
      rating: '5.0 (27 Reviews)',
      highlights: [
        'Dawn bow-and-arrow foraging walk with indigenous Hadzabe bushmen',
        'Visit Datoga pastoralists & traditional brass-and-iron smithies',
        'Intimate Maasai Boma immersion personally hosted by Chacha',
        'Full-day Big 5 game drive inside the iconic Ngorongoro Crater',
        '100% ethical direct community fees — zero staged tourist traps'
      ],
      days: [
        {
          badge: 'Day 01',
          title: 'Arusha to Lake Eyasi • Rift Valley Arrival & Sundowner',
          desc: 'Travel through vibrant Mto wa Mbu markets down into the palm-fringed basin of Lake Eyasi for a tranquil sunset walk along the soda shoreline.',
          meta: 'Overnight: Lake Eyasi Safari Lodge • Meals: Lunch & Dinner'
        },
        {
          badge: 'Day 02',
          title: 'Hadzabe Bushmen Morning Foraging & Datoga Blacksmiths',
          desc: 'Rise before dawn to join the Hadzabe — one of Earth’s last true hunter-gatherer communities. Learn hand-drilled fire-making, wild honey gathering, and archery before visiting skilled Datoga artisans.',
          meta: 'Overnight: Karatu Highlands Lodge • Meals: All Meals Included'
        },
        {
          badge: 'Day 03',
          title: 'Ngorongoro Crater Floor • Big 5 Wildlife Sanctuary',
          desc: 'Descend 600 meters into the prehistoric Ngorongoro Caldera for a full day of Big 5 wildlife photography among black rhinos, lions, hippos, and crowned cranes.',
          meta: 'Overnight: Ngorongoro Rim / Highlands Lodge • Meals: All Meals Included'
        },
        {
          badge: 'Day 04',
          title: 'Maasai Boma Ceremony with Chacha & Return to Arusha',
          desc: 'Spend an unhurried morning at an authentic Maasai homestead guided personally by Chacha, sharing warrior songs, beadwork heritage, and fireside wisdom before returning to Arusha.',
          meta: 'Meals: Breakfast & Picnic Lunch Included'
        }
      ],
      included: [
        'Private 4x4 Land Cruiser & Chacha / Senior Cultural Guide',
        'All community fees (Hadzabe, Datoga, Maasai) paid directly to elders',
        'Ngorongoro Conservation Area & Crater descent fees',
        '3 nights handpicked lodges (Full Board) & unlimited drinking water',
        'AMREF Flying Doctors coverage & Arusha/JRO transfers'
      ],
      excluded: [
        'International flights, visa & personal travel insurance',
        'Personal crafts/souvenirs & optional gratuities'
      ]
    },

    '6day-crater-giants': {
      slug: '6-day-ngorongoro-tarangire',
      title: '6-Day Ngorongoro Caldera & Tarangire Giants',
      eyebrow: 'CLASSIC TANZANIA • 6 DAYS / 5 NIGHTS • PRIVATE 4x4',
      subtitle: 'Perfectly paced Northern Circuit blueprint combining Tarangire baobab elephant herds, Lake Manyara, Central Serengeti big cats, and Ngorongoro Crater.',
      aeoAnswer: 'Quick Answer: $1,680 USD per person (all-inclusive private 4x4 Land Cruiser, TANAPA park & crater fees, 5 nights quality lodges/tented camps on full board, and AMREF cover).',
      heroImage: 'img/safari/tour-ngorongoro-crater.jpg',
      price: '$1,680',
      priceNum: '1680',
      duration: '6 Days / 5 Nights',
      parks: 'Tarangire · Lake Manyara · Serengeti · Ngorongoro',
      startEnd: 'Arusha / JRO Airport',
      bestTime: 'Year-round',
      rating: '5.0 (39 Reviews)',
      highlights: [
        'Ideal 6-day rhythm for first-time safari travelers and families',
        'Highest wildlife density parks in Northern Tanzania',
        'Two days of game drives across Central Serengeti big cat plains',
        'Black rhino and big cat tracking on the Ngorongoro Crater floor',
        'Available in Mid-Range Comfort or Luxury Lodge tiers'
      ],
      days: [
        {
          badge: 'Day 01',
          title: 'Arusha to Tarangire National Park • Land of Baobabs',
          desc: 'Depart Arusha for Tarangire National Park, renowned for massive elephant families, riverfront wildlife concentrations, and 500+ bird species.',
          meta: 'Overnight: Tarangire Lodge / Camp • Meals: Lunch & Dinner'
        },
        {
          badge: 'Day 02',
          title: 'Lake Manyara National Park • Forest & Flamingos',
          desc: 'Explore Lake Manyara’s lush groundwater forest and soda lake shores in search of tree-climbing lions, hippo pools, and vast flamingo flocks.',
          meta: 'Overnight: Karatu Highlands Lodge • Meals: All Meals Included'
        },
        {
          badge: 'Day 03 & 04',
          title: 'Central Serengeti National Park • Endless Plains',
          desc: 'Drive via the Ngorongoro highlands into the heart of the Serengeti. Spend two unforgettable days tracking lions, cheetahs, leopards, and grazing herds across Seronera.',
          meta: 'Overnight: Serengeti Tented Camp • Meals: All Meals Included'
        },
        {
          badge: 'Day 05',
          title: 'Serengeti Sunrise to Ngorongoro Crater Rim',
          desc: 'Dawn game drive in Serengeti before ascending to the scenic Ngorongoro Crater rim for sunset views over the 20km-wide caldera.',
          meta: 'Overnight: Ngorongoro Crater Rim Lodge • Meals: All Meals Included'
        },
        {
          badge: 'Day 06',
          title: 'Ngorongoro Crater Floor & Return to Arusha / JRO',
          desc: 'Descend at first light for 5–6 hours on the crater floor encountering black rhinos, buffalo, zebras, and lions before returning to Arusha or JRO.',
          meta: 'Meals: Breakfast & Picnic Lunch Included'
        }
      ],
      included: [
        'Private 4x4 Land Cruiser with pop-up roof & dedicated master guide',
        'All TANAPA national park & Ngorongoro Crater fees',
        '5 nights quality lodges & tented camps (Full Board)',
        'Unlimited drinking water, binoculars & AMREF Flying Doctors cover'
      ],
      excluded: [
        'International airfare, Tanzania visa & personal travel insurance',
        'Optional balloon safari, alcoholic beverages & gratuities'
      ]
    },

    '10day-bush-to-beach': {
      slug: '10-day-serengeti-zanzibar',
      title: '10-Day Bush to Beach: Serengeti & Zanzibar',
      eyebrow: 'BUSH & BEACH COMBINATION • 10 DAYS / 9 NIGHTS • HONEYMOON & FAMILY',
      subtitle: '6 thrilling days tracking Big 5 wildlife across Northern Tanzania followed by a direct bush flight to Zanzibar’s Stone Town and Indian Ocean beaches.',
      aeoAnswer: 'Quick Answer: $2,890 USD per person (all-inclusive 6-day private Northern Circuit 4x4 safari + domestic bush flight to Zanzibar + 4 nights Stone Town & oceanfront beach resorts).',
      heroImage: 'img/safari/bg_2.jpg',
      price: '$2,890',
      priceNum: '2890',
      duration: '10 Days / 9 Nights',
      parks: 'Tarangire · Serengeti · Ngorongoro · Zanzibar Island',
      startEnd: 'Arrive JRO • Depart Zanzibar (ZNZ)',
      bestTime: 'Jun–Oct & Dec–Mar (Ideal Bush + Beach Weather)',
      rating: '5.0 (61 Reviews)',
      highlights: [
        'Seamless door-to-door logistics from Serengeti bush airstrip to Zanzibar resort',
        'Full Big 5 safari across Tarangire, Serengeti & Ngorongoro Crater',
        'Direct domestic flight from Serengeti/Arusha to Zanzibar included',
        '4 blissful nights in Zanzibar: Stone Town heritage & Nungwi/Paje oceanfront',
        'Top-rated itinerary for honeymoons, anniversaries & multi-gen families'
      ],
      days: [
        {
          badge: 'Day 01',
          title: 'Arusha to Tarangire National Park',
          desc: 'Begin your Tanzanian adventure in Tarangire among colossal elephant herds and centuries-old baobabs, unwinding at a serene safari lodge at sunset.',
          meta: 'Overnight: Tarangire Tented Lodge • Meals: Lunch & Dinner'
        },
        {
          badge: 'Day 02 & 03',
          title: 'Serengeti National Park • Two Full Days of Big Cats',
          desc: 'Journey into the iconic Serengeti plains for two full days tracking lions, leopards, cheetahs, and seasonal migration herds in your private 4x4 Land Cruiser.',
          meta: 'Overnight: Serengeti Luxury Tented Camp • Meals: All Meals Included'
        },
        {
          badge: 'Day 04',
          title: 'Serengeti to Ngorongoro Caldera Rim',
          desc: 'Final morning game drive across the savanna before climbing to the cool highlands of Ngorongoro Conservation Area for crater sunset views.',
          meta: 'Overnight: Ngorongoro Rim Lodge • Meals: All Meals Included'
        },
        {
          badge: 'Day 05',
          title: 'Ngorongoro Crater Floor & Arusha',
          desc: 'Descend into the crater floor at first light to photograph endangered black rhinos, hippos, and lion prides before returning to Arusha.',
          meta: 'Overnight: Arusha Boutique Hotel • Meals: All Meals Included'
        },
        {
          badge: 'Day 06',
          title: 'Flight to Zanzibar & Historic Stone Town',
          desc: 'Morning flight to Zanzibar Island. Explore UNESCO-listed Stone Town’s carved wooden doors, aromatic spice markets, and oceanfront rooftops.',
          meta: 'Overnight: Stone Town Heritage Boutique Hotel • Meals: Breakfast & Dinner'
        },
        {
          badge: 'Day 07 – 09',
          title: 'Zanzibar Turquoise Beaches • Nungwi / Kendwa / Paje',
          desc: 'Three unhurried days on powdery white coral sands — swim in warm Indian Ocean lagoons, snorkel Mnemba Atoll, or sail on a sunset dhow.',
          meta: 'Overnight: Zanzibar Oceanfront Resort • Meals: Half Board / All-Inclusive'
        },
        {
          badge: 'Day 10',
          title: 'Departure from Zanzibar International Airport (ZNZ)',
          desc: 'Relaxed seaside breakfast before your private transfer to Zanzibar Airport for your flight home.',
          meta: 'Meals: Breakfast Included'
        }
      ],
      included: [
        '6-day private 4x4 Northern Circuit safari with Master Guide & all park fees',
        'Direct domestic flight from Arusha/Serengeti to Zanzibar Island',
        '4 nights boutique Stone Town & oceanfront Zanzibar beach resort',
        'All private ground transfers in mainland Tanzania & Zanzibar',
        'AMREF Flying Doctors cover & 24/7 Arusha concierge support'
      ],
      excluded: [
        'International airfare, Tanzania visa & Zanzibar mandatory travel insurance',
        'Optional ocean excursions (Mnemba snorkeling, Jozani Forest, spice farm)',
        'Personal expenses & gratuities'
      ]
    }
  };

  var PKG_ALIASES = {
    '7-day-northern-circuit-big-5': '7day-northern-circuit',
    '5-day-bush-walking-safari': '5day-bush-walking',
    '8-day-great-migration-mara-river': '8day-great-migration',
    '4-day-maasai-hadzabe-culture': '4day-cultural-safari',
    '6-day-ngorongoro-tarangire': '6day-crater-giants',
    '10-day-serengeti-zanzibar': '10day-bush-to-beach'
  };

  function resolveSlug(raw, aliases) {
    return raw ? (aliases[raw] || raw) : '';
  }

  function getPathSlug(prefix) {
    var path = window.location.pathname || '';
    var idx = path.indexOf('/' + prefix + '/');
    if (idx === -1) return '';
    return path.slice(idx + prefix.length + 2).replace(/\/+$/, '');
  }

  /* --------------------------------------------------------------------------
     1. MEGA-MENU CONTROLLER (gmsafaris.com Header UX)
     -------------------------------------------------------------------------- */
  function initMegaMenus() {
    var items = Array.prototype.slice.call(document.querySelectorAll('.nav-mega-item'));
    if (!items.length) return;

    function closeAll(except) {
      items.forEach(function (item) {
        if (item !== except) {
          item.classList.remove('mega-open');
          var btn = item.querySelector('.nav-mega-toggle');
          if (btn) btn.setAttribute('aria-expanded', 'false');
        }
      });
    }

    items.forEach(function (item) {
      var btn = item.querySelector('.nav-mega-toggle');
      var timer = null;
      if (!btn) return;

      function openMenu() {
        clearTimeout(timer);
        closeAll(item);
        item.classList.add('mega-open');
        btn.setAttribute('aria-expanded', 'true');
      }

      function scheduleClose() {
        clearTimeout(timer);
        timer = setTimeout(function () {
          item.classList.remove('mega-open');
          btn.setAttribute('aria-expanded', 'false');
        }, 140);
      }

      btn.addEventListener('click', function (e) {
        e.stopPropagation();
        if (item.classList.contains('mega-open')) {
          closeAll(null);
        } else {
          openMenu();
        }
      });
      item.addEventListener('mouseenter', openMenu);
      item.addEventListener('mouseleave', scheduleClose);
    });

    document.addEventListener('click', function (e) {
      if (!e.target.closest('.nav-mega-item')) closeAll(null);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeAll(null);
    });
  }

  /* --------------------------------------------------------------------------
     2. LIVE INSTANT SITE SEARCH (gmsafaris.com Header Search)
     -------------------------------------------------------------------------- */
  function initSiteSearch() {
    var wrap = document.querySelector('[data-header-search]');
    if (!wrap) return;

    var toggle = wrap.querySelector('[data-search-toggle]');
    var popover = wrap.querySelector('[data-search-popover]');
    var input = wrap.querySelector('input[type="search"]');
    var resultsBox = wrap.querySelector('[data-search-results]');
    if (!toggle || !popover || !input || !resultsBox) return;

    var index = [];
    Object.keys(SAFARI_PACKAGES).forEach(function (k) {
      var p = SAFARI_PACKAGES[k];
      index.push({
        type: 'Safari',
        label: p.title,
        meta: p.duration + ' · From ' + p.price + ' USD',
        href: ASSET_BASE + 'safari/' + p.slug + '/',
        keywords: (p.title + ' ' + p.parks + ' ' + p.subtitle).toLowerCase()
      });
    });
    [
      { type: 'Park', label: 'Serengeti National Park', meta: 'Great Migration & Big Cats', href: ASSET_BASE + 'safari/8-day-great-migration-mara-river/', keywords: 'serengeti wildebeest migration mara river lions cheetahs' },
      { type: 'Park', label: 'Ngorongoro Crater', meta: 'UNESCO Caldera & Black Rhinos', href: ASSET_BASE + 'safari/6-day-ngorongoro-tarangire/', keywords: 'ngorongoro crater black rhino caldera safari' },
      { type: 'Park', label: 'Tarangire National Park', meta: 'Giant Elephants & Baobabs', href: ASSET_BASE + 'safari/7-day-northern-circuit-big-5/', keywords: 'tarangire elephants baobab northern circuit' },
      { type: 'Park', label: 'Zanzibar Beaches & Stone Town', meta: 'Indian Ocean Extension', href: ASSET_BASE + 'safari/10-day-serengeti-zanzibar/', keywords: 'zanzibar beach honeymoon stone town flight' },
      { type: 'Page', label: 'Meet Master Guide Chacha', meta: '20+ Years Experience · Makuyuni Academy', href: ASSET_BASE + 'about/', keywords: 'about chacha ambassador guide maasai makuyuni academy fleet' },
      { type: 'Page', label: 'Request Free Custom Safari Quote', meta: 'Arusha Direct Booking · 12h Response', href: ASSET_BASE + 'contact/', keywords: 'contact book quote price cost inquiry whatsapp' },
      { type: 'Policy', label: 'Privacy Policy & Terms', meta: 'Booking Conditions & Data Protection', href: ASSET_BASE + 'terms-and-conditions/', keywords: 'privacy terms booking cancellation policy insurance' }
    ].forEach(function (item) { index.push(item); });

    var timer = null;
    function paintMatches(matches) {
      if (!matches.length) {
        resultsBox.innerHTML = '<div class="small text-muted py-2 px-1">No matching packages found. <a href="' + ASSET_BASE + 'safaris/">Browse all 60 tours &rarr;</a></div>';
        return;
      }
      resultsBox.innerHTML = matches.map(function (m) {
        return (
          '<a class="search-result-item" href="' + (m.url || m.href) + '">' +
            '<span class="search-result-badge">' + m.type + '</span>' +
            '<span>' +
              '<span class="search-result-label">' + m.label + '</span>' +
              '<span class="search-result-meta">' + m.meta + '</span>' +
            '</span>' +
          '</a>'
        );
      }).join('');
    }

    function renderResults(q) {
      var term = (q || '').trim().toLowerCase();
      if (!term) {
        resultsBox.innerHTML = '<div class="small text-muted py-2 px-1">Try <strong>Stone Town</strong>, <strong>Mnemba</strong>, <strong>Kilimanjaro</strong>, or <strong>Serengeti</strong>.</div>';
        return;
      }
      if (window.SAFARI_API_BASE) {
        clearTimeout(timer);
        timer = setTimeout(function () {
          fetch(window.SAFARI_API_BASE + '/search.php?q=' + encodeURIComponent(term), { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (payload) {
              if (payload && Array.isArray(payload.results)) {
                paintMatches(payload.results.slice(0, 8));
              }
            })
            .catch(function () {});
        }, 120);
        return;
      }
      var terms = term.split(/\s+/);
      var matches = index.filter(function (entry) {
        return terms.every(function (t) { return entry.keywords.indexOf(t) !== -1; });
      }).slice(0, 6);
      paintMatches(matches);
    }

    toggle.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = wrap.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(open));
      if (open) {
        renderResults(input.value);
        setTimeout(function () { input.focus(); }, 30);
      }
    });

    input.addEventListener('input', function () {
      renderResults(input.value);
    });

    document.addEventListener('click', function (e) {
      if (!wrap.contains(e.target)) {
        wrap.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  /* --------------------------------------------------------------------------
     3. WHY BOOK WITH US INTERACTIVE PHOTO SLIDESHOW (gmsafaris.com)
     -------------------------------------------------------------------------- */
  function initWhySlideshow() {
    var root = document.querySelector('[data-why-slideshow]');
    if (!root) return;

    var slides = Array.prototype.slice.call(root.querySelectorAll('.why-slide'));
    var dots = Array.prototype.slice.call(root.querySelectorAll('.why-slide-dot'));
    if (slides.length < 2) return;

    var current = 0;
    var timer = null;

    function goTo(idx) {
      current = (idx + slides.length) % slides.length;
      slides.forEach(function (s, i) { s.classList.toggle('is-active', i === current); });
      dots.forEach(function (d, i) {
        var active = (i === current);
        d.classList.toggle('is-active', active);
        if (active) d.setAttribute('aria-current', 'true');
        else d.removeAttribute('aria-current');
      });
    }

    function stop() {
      if (timer) { clearInterval(timer); timer = null; }
    }

    function start() {
      stop();
      if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      timer = setInterval(function () { goTo(current + 1); }, 4500);
    }

    dots.forEach(function (dot, i) {
      dot.addEventListener('click', function () { goTo(i); start(); });
    });
    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    start();
  }

  /* --------------------------------------------------------------------------
     4. DYNAMIC ITINERARY RENDERER (/safari/<slug>/)
     -------------------------------------------------------------------------- */
  function initItineraryDetailPage() {
    var root = document.getElementById('itinerary-dynamic-root');
    if (!root) return;

    var params = new URLSearchParams(window.location.search);
    var rawPkg = params.get('pkg') || getPathSlug('safari') || '7-day-northern-circuit-big-5';
    var pkgKey = resolveSlug(rawPkg, PKG_ALIASES);
    var pkg = SAFARI_PACKAGES[pkgKey] || SAFARI_PACKAGES['7day-northern-circuit'];

    document.title = pkg.title + ' | Chacha The Ambassador Safaris';
    var metaDesc = document.querySelector('meta[name="description"]');
    if (metaDesc) metaDesc.setAttribute('content', pkg.subtitle);

    var hero = document.getElementById('pkg-hero-banner');
    if (hero) hero.style.backgroundImage = "url('" + ASSET_BASE + pkg.heroImage + "')";

    var setText = function (id, val) {
      var el = document.getElementById(id);
      if (el) el.textContent = val;
    };

    setText('pkg-breadcrumb-title', pkg.title);
    setText('pkg-eyebrow', pkg.eyebrow);
    setText('pkg-title', pkg.title);
    setText('pkg-subtitle', pkg.subtitle);
    setText('pkg-aeo-answer', pkg.aeoAnswer);
    setText('pkg-spec-duration', pkg.duration);
    setText('pkg-spec-parks', pkg.parks);
    setText('pkg-spec-start', pkg.startEnd);
    setText('pkg-spec-best', pkg.bestTime);
    setText('pkg-price', pkg.price);
    setText('pkg-rating', pkg.rating);

    var hiddenTour = document.getElementById('pkg-form-tour');
    if (hiddenTour) hiddenTour.value = pkg.slug;

    var waLink = document.getElementById('pkg-wa-link');
    if (waLink) {
      var waMsg = encodeURIComponent('Hello Chacha, I am interested in the ' + pkg.title + ' (' + pkg.price + '/person). Could you share a customized private quote?');
      waLink.href = 'https://wa.me/' + WHATSAPP_NUMBER + '?text=' + waMsg;
    }

    var hlEl = document.getElementById('pkg-highlights-list');
    if (hlEl) {
      hlEl.innerHTML = pkg.highlights.map(function (h) {
        return '<li><i class="fa fa-check-circle"></i><span>' + h + '</span></li>';
      }).join('');
    }

    var daysEl = document.getElementById('pkg-days-container');
    if (daysEl) {
      daysEl.innerHTML = pkg.days.map(function (d) {
        return (
          '<article class="itinerary-day-card">' +
            '<span class="day-badge">' + d.badge + '</span>' +
            '<h3 class="font-serif font-weight-bold" style="font-size: 1.28rem; color: var(--c-obsidian);">' + d.title + '</h3>' +
            '<p class="mb-2">' + d.desc + '</p>' +
            '<div class="small text-muted font-weight-bold"><i class="fa fa-bed text-warning mr-1"></i> ' + d.meta + '</div>' +
          '</article>'
        );
      }).join('');
    }

    var incEl = document.getElementById('pkg-included-list');
    if (incEl) {
      incEl.innerHTML = pkg.included.map(function (item) {
        return '<li><i class="fa fa-check-circle text-success"></i><span>' + item + '</span></li>';
      }).join('');
    }

    var excEl = document.getElementById('pkg-excluded-list');
    if (excEl) {
      excEl.innerHTML = pkg.excluded.map(function (item) {
        return '<li><i class="fa fa-times-circle text-muted"></i><span>' + item + '</span></li>';
      }).join('');
    }
  }

  /* --------------------------------------------------------------------------
     5. STATIC SAFARI CATALOGUE FILTERING (/safaris.html & /safaris/)
     -------------------------------------------------------------------------- */
  function initPackageFilters() {
    var filterBar = document.querySelector('[data-static-filter-bar]');
    var cards = Array.prototype.slice.call(document.querySelectorAll('.safari-package-col'));
    if (!filterBar || !cards.length) return;

    var buttons = Array.prototype.slice.call(filterBar.querySelectorAll('[data-filter]'));
    var searchForm = document.querySelector('[data-static-search-form]');
    var searchInput = searchForm ? searchForm.querySelector('input[name="q"]') : null;
    var clearBtn = searchForm ? searchForm.querySelector('[data-static-search-clear]') : null;
    var emptyBanner = document.querySelector('[data-static-empty]');
    var countBadge = document.querySelector('[data-static-count-pill]');
    var h1El = document.querySelector('[data-static-cat-h1]');
    var descEl = document.querySelector('[data-static-cat-desc]');
    var crumbEl = document.querySelector('[data-static-cat-crumb]');

    var catMeta = {
      '': { h1: 'Explore All Zanzibar Tours, Treks & Safaris', desc: 'Browse 60 private trips across Zanzibar Day Tours, Island Villas, Kilimanjaro Hiking, Zanzibar Culture, and Northern Circuit Safaris.', crumb: 'All Tour Packages' },
      'day-tours': { h1: 'Zanzibar Day Tours & Marine Excursions', desc: 'Book private Zanzibar day excursions including Stone Town, Prison Island giant tortoises, Safari Blue, Mnemba snorkeling, Nakupenda & Jozani Forest.', crumb: 'Zanzibar Day Tours' },
      'luxury-experiences': { h1: 'Luxury Island Villas & Fly-In Safari Retreats', desc: 'Private Mnemba villas, Nungwi yacht charters, Pemba & Mafia island resorts, and light-aircraft Serengeti-to-Zanzibar itineraries.', crumb: 'Luxury Experiences' },
      'hiking-trekking': { h1: 'Kilimanjaro Climbs, Highland Hikes & Armed Walking Safaris', desc: 'Guided trekking: Machame, Lemosho, Marangu huts, Rongai, Mount Meru, Usambara, Udzungwa & armed TAWA walking safaris.', crumb: 'Hiking & Trekking' },
      'zanzibar-culture': { h1: 'Zanzibar Heritage, Spice Farms & Cultural Trails', desc: 'Explore Kizimbani spice cooking classes, Stone Town doors, Nungwi dhow shipyards, Forodhani food tours, Jambiani seaweed & Chumbe eco island.', crumb: 'Zanzibar Culture' },
      'northern-circuit': { h1: 'Northern Circuit Big 5 & Great Migration Safaris', desc: 'Private 4x4 safaris across Serengeti Migration routes, Ngorongoro Crater, Tarangire elephants, Lake Eyasi & bush-to-beach combinations.', crumb: 'Northern Circuit' }
    };

    var activeCat = '';
    var activeQ = '';

    function syncUrl() {
      if (!window.history || !window.history.replaceState) return;
      var p = new URLSearchParams();
      if (activeCat) p.set('category', activeCat);
      if (activeQ) p.set('q', activeQ);
      var base = window.location.pathname;
      var qs = p.toString();
      window.history.replaceState(null, '', qs ? (base + '?' + qs) : base);
    }

    function applyFilter() {
      var qLower = activeQ.trim().toLowerCase();
      var visible = 0;

      buttons.forEach(function (btn) {
        var f = btn.getAttribute('data-filter') || '';
        btn.classList.toggle('active', f === activeCat);
      });

      cards.forEach(function (card) {
        var cat = card.getAttribute('data-category') || '';
        var hay = (card.getAttribute('data-search') || card.textContent || '').toLowerCase();
        var okCat = (!activeCat || cat === activeCat);
        var okQ = (!qLower || qLower.split(/\s+/).every(function (t) { return hay.indexOf(t) !== -1; }));
        var show = okCat && okQ;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
      });

      if (emptyBanner) emptyBanner.style.display = visible === 0 ? 'block' : 'none';
      if (countBadge) countBadge.textContent = visible + ' PRIVATE TOURS · ZANZIBAR & MAINLAND TANZANIA';
      if (clearBtn) clearBtn.style.display = activeQ ? '' : 'none';

      var info = catMeta[activeCat] || catMeta[''];
      if (h1El) h1El.textContent = info.h1;
      if (descEl) descEl.textContent = info.desc;
      if (crumbEl) crumbEl.textContent = info.crumb;
    }

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        activeCat = btn.getAttribute('data-filter') || '';
        applyFilter();
        syncUrl();
      });
    });

    if (searchForm && searchInput) {
      searchForm.addEventListener('submit', function (e) {
        e.preventDefault();
        activeQ = searchInput.value || '';
        applyFilter();
        syncUrl();
      });
      searchInput.addEventListener('input', function () {
        activeQ = searchInput.value || '';
        applyFilter();
      });
    }

    if (clearBtn && searchInput) {
      clearBtn.addEventListener('click', function (e) {
        e.preventDefault();
        searchInput.value = '';
        activeQ = '';
        applyFilter();
        syncUrl();
      });
    }

    var params = new URLSearchParams(window.location.search);
    var initCat = params.get('category') || params.get('style') || '';
    if (catMeta[initCat]) activeCat = initCat;
    var initQ = params.get('q') || '';
    if (initQ && searchInput) {
      searchInput.value = initQ;
      activeQ = initQ;
    }
    applyFilter();
  }

  /* --------------------------------------------------------------------------
     7. ACCESSIBLE FAQ ACCORDION
     -------------------------------------------------------------------------- */
  function initFaqAccordion() {
    var items = document.querySelectorAll('.faq-item-box');
    if (!items.length) return;

    items.forEach(function (item) {
      var btn = item.querySelector('.faq-question-btn');
      if (!btn) return;
      btn.addEventListener('click', function () {
        var isOpen = item.classList.contains('open');
        items.forEach(function (other) {
          other.classList.remove('open');
          var ob = other.querySelector('.faq-question-btn');
          if (ob) ob.setAttribute('aria-expanded', 'false');
        });
        if (!isOpen) {
          item.classList.add('open');
          btn.setAttribute('aria-expanded', 'true');
        }
      });
    });
  }

  /* --------------------------------------------------------------------------
     8. CONTACT FORM PREFILL & SMART SUBMISSION HANDLER
     -------------------------------------------------------------------------- */
  function initContactForm() {
    var form = document.getElementById('safari-inquiry-form');
    if (!form) return;

    var params = new URLSearchParams(window.location.search);

    var fillField = function (name, value) {
      if (!value) return;
      var el = form.querySelector('[name="' + name + '"]');
      if (!el) return;
      el.value = value;
      if (window.jQuery && window.jQuery.fn.niceSelect && el.tagName === 'SELECT') {
        window.jQuery(el).niceSelect('update');
      }
    };

    fillField('name', params.get('name'));
    fillField('email', params.get('email'));
    fillField('phone', params.get('phone'));
    fillField('travel_dates', params.get('travel_date') || params.get('travel_dates'));
    fillField('selected_package', params.get('tour') || params.get('selected_tour') || params.get('pkg'));

    var extraNotes = [];
    if (params.get('destination')) extraNotes.push('Preferred Region: ' + params.get('destination'));
    if (params.get('safari_style')) extraNotes.push('Safari Style: ' + params.get('safari_style'));
    if (params.get('guide') === 'chacha') extraNotes.push('Requested Master Guide: Chacha The Ambassador');
    if (params.get('notes')) extraNotes.push(params.get('notes'));

    if (extraNotes.length) fillField('message', extraNotes.join('\n'));

    var feedback = document.getElementById('safari-form-feedback');
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var formData = new FormData(form);
      var name = formData.get('name') || '';
      var email = formData.get('email') || '';
      var phone = formData.get('phone') || '';
      var travelers = formData.get('travelers') || '';
      var pkg = formData.get('selected_package') || '';
      var dates = formData.get('travel_dates') || '';
      var message = formData.get('message') || '';

      var summaryText =
        'Safari Inquiry from ' + name +
        '\nEmail: ' + email +
        (phone ? '\nPhone/WhatsApp: ' + phone : '') +
        (travelers ? '\nTravelers: ' + travelers : '') +
        (pkg ? '\nPackage: ' + pkg : '') +
        (dates ? '\nPreferred Dates: ' + dates : '') +
        (message ? '\nNotes: ' + message : '');

      var waHref = 'https://wa.me/' + WHATSAPP_NUMBER + '?text=' + encodeURIComponent(summaryText);
      var mailHref = 'mailto:' + CONTACT_EMAIL + '?subject=' + encodeURIComponent('Safari Inquiry — ' + (pkg || 'Tailor-Made Tanzania Safari')) + '&body=' + encodeURIComponent(summaryText);

      var submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn) submitBtn.disabled = true;

      fetch(form.getAttribute('action') || (ASSET_BASE + 'contact_process.php'), {
        method: 'POST',
        body: formData,
        headers: { 'Accept': 'application/json' }
      })
        .then(function (res) {
          return res.ok ? res.json().catch(function () { return { ok: true }; }) : { ok: false };
        })
        .catch(function () { return { ok: false }; })
        .then(function (result) {
          if (submitBtn) submitBtn.disabled = false;
          if (feedback) {
            feedback.className = 'safari-form-feedback success';
            feedback.innerHTML =
              '<strong><i class="fa fa-check-circle text-success mr-1"></i> ' +
              (result && result.ok
                ? 'Asante! Your safari inquiry has been received by our Arusha desk.'
                : 'Your custom safari brief is ready!') +
              '</strong>' +
              '<p class="mb-2 mt-1 small">Chacha and our Arusha expedition team typically respond within 12 hours. For an immediate reply, send your brief directly on WhatsApp or Email below:</p>' +
              '<div class="d-flex flex-wrap" style="gap:10px;">' +
                '<a href="' + waHref + '" target="_blank" rel="noopener" class="btn-card-inquire" style="background:#25d366;"><i class="fa fa-whatsapp mr-1"></i> Send via WhatsApp</a>' +
                '<a href="' + mailHref + '" class="btn-card-inquire"><i class="fa fa-envelope mr-1"></i> Open in Email App</a>' +
              '</div>';
            feedback.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
          }
          if (result && result.ok) form.reset();
        });
    });
  }

  function initMobileDrawerDropdowns() {
    var nav = document.querySelector('.mobile_menu .slicknav_nav');
    if (!nav || nav.getAttribute('data-mobile-enhanced') === '1') return;
    nav.setAttribute('data-mobile-enhanced', '1');

    var megaItems = Array.prototype.slice.call(nav.querySelectorAll('li.nav-mega-item'));
    megaItems.forEach(function (li) {
      var rawBtn = li.querySelector('.nav-mega-toggle');
      var panel = li.querySelector('.nav-mega-panel');
      if (!rawBtn || !panel) return;

      var labelText = (rawBtn.textContent || '').replace(/\s+/g, ' ').trim();
      var htmlParts = [];

      var allLink = panel.querySelector('.nav-mega-all');
      if (allLink) {
        var allText = (allLink.textContent || '').replace(/\s*(?:->|\u2192)\s*$/, '').trim();
        htmlParts.push(
          '<li><a class="mobile-sub-all" href="' + allLink.getAttribute('href') + '"><span>' + allText + ' &rarr;</span></a></li>'
        );
      }

      Array.prototype.forEach.call(panel.querySelectorAll('.nav-mega-grid > div'), function (col) {
        var list = col.querySelector('.nav-mega-list');
        if (!list) return;
        var kickerEl = col.querySelector('.nav-mega-kicker');
        if (kickerEl) {
          htmlParts.push('<li class="mobile-sub-group-label" aria-hidden="true">' + kickerEl.textContent.trim() + '</li>');
        }
        Array.prototype.forEach.call(list.querySelectorAll('a'), function (a) {
          var strong = a.querySelector('strong');
          var small = a.querySelector('small');
          var title = strong ? strong.textContent.trim() : a.textContent.trim();
          var sub = small ? small.textContent.trim() : '';
          htmlParts.push(
            '<li><a href="' + a.getAttribute('href') + '"><span>' + title + '</span>' + (sub ? '<small>' + sub + '</small>' : '') + '</a></li>'
          );
        });
      });

      li.innerHTML = '';
      var accBtn = document.createElement('button');
      accBtn.type = 'button';
      accBtn.className = 'mobile-acc-toggle';
      accBtn.setAttribute('aria-expanded', 'false');
      accBtn.innerHTML = '<span>' + labelText + '</span><i class="fa fa-angle-down" aria-hidden="true"></i>';

      var subUl = document.createElement('ul');
      subUl.className = 'mobile-sub-links';
      subUl.innerHTML = htmlParts.join('');

      li.appendChild(accBtn);
      li.appendChild(subUl);

      accBtn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var isOpen = li.classList.contains('mobile-acc-open');
        megaItems.forEach(function (other) {
          other.classList.remove('mobile-acc-open');
          var ob = other.querySelector('.mobile-acc-toggle');
          if (ob) ob.setAttribute('aria-expanded', 'false');
        });
        if (!isOpen) {
          li.classList.add('mobile-acc-open');
          accBtn.setAttribute('aria-expanded', 'true');
        }
      });
    });

    // Close mobile dropdown cleanly on outside tap or Escape
    document.addEventListener('click', function (e) {
      var mobileMenu = document.querySelector('.mobile_menu');
      var btn = mobileMenu ? mobileMenu.querySelector('.slicknav_btn') : null;
      if (mobileMenu && btn && !mobileMenu.contains(e.target) && btn.classList.contains('slicknav_open')) {
        btn.click();
      }
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        var btn = document.querySelector('.mobile_menu .slicknav_btn.slicknav_open');
        if (btn) btn.click();
      }
    });
  }

  function initCopyrightYear() {
    var year = new Date().getFullYear();
    document.querySelectorAll('.js-current-year, #current-year').forEach(function (el) {
      el.textContent = year;
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initMegaMenus();
    initSiteSearch();
    initWhySlideshow();
    initItineraryDetailPage();
    initPackageFilters();
    initFaqAccordion();
    initContactForm();
    initCopyrightYear();
    setTimeout(initMobileDrawerDropdowns, 0);
  });
  window.addEventListener('load', initMobileDrawerDropdowns);
})();
