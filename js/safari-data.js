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

  /* --------------------------------------------------------------------------
     BUSH STORIES & FIELD ARTICLES CATALOG
     -------------------------------------------------------------------------- */
  var BLOG_ARTICLES = {
    'reading-the-dust': {
      slug: 'reading-the-dust-maasai-lion-tracking',
      category: 'Wildlife Tracking • Serengeti',
      title: 'Reading the Dust: How a Maasai Guide Tracks Lions in the Serengeti',
      meta: 'By Chacha The Ambassador Guide • 20+ Years Master Guide • 6 Min Read',
      aeoAnswer: 'Key Takeaway: Authentic Maasai lion tracking starts at dawn before vehicle tracks disturb red volcanic clay — combining pugmark spacing, guinea fowl & impala alarm calls, and patient downwind positioning.',
      heroImage: 'img/safari/gallery-chacha-bush.jpg',
      lead: 'To the untrained eye, the red volcanic dust of the Central Serengeti is just dirt. To a Maasai who has lived alongside apex predators for generations, it is an open ledger of life and death written under the acacia thorn trees.',
      body: [
        'At dawn, before the morning sun bakes the earth into hard clay, animal tracks remain crisp and honest. As a guide, the first thing I look for is not the animal itself, but the language of the ground. Has a pride of lions walked past during the night? Did cubs tumble behind the lionesses? Or are the pugmarks spaced wide and deep in a determined hunt?',
        'QUOTE::In the wild, there is no room for ego. Nature reveals its secrets only to those who have the patience to sit still, listen to the oxpecker birds, and read the ground.',
        'H3::The Rhythm of the Acacia Savanna',
        'Many travelers arrive on safari expecting their driver to race from one radio call to another. Yet speeding through the bush guarantees you miss its soul. When we switch off the Land Cruiser engine beneath a lone umbrella acacia, the savanna slowly resumes its private conversation.',
        'First, the helmeted guinea fowl erupt in sharp metallic chatter — warning that a spotted predator is moving through the lugga. Moments later, impalas pivot their ears toward the long grass, white tails flashing. By reading these micro-cues, we do not merely stumble upon lions; we anticipate where they will step into golden morning light five minutes before they appear.',
        'IMAGES::img/safari/tour-serengeti-elephants.jpg|Serengeti wildlife along open plains::img/safari/chacha-maasai-rubega-portrait.jpg|Chacha in traditional Maasai Rubega',
        'H3::Carrying Ancestral Bushcraft Forward',
        'When I wear my traditional red Rubega shuka in the wilderness, it is never a costume. It is my living identity as a proud Tanzanian Maasai. Today we carry cameras and Nikon binoculars rather than spears, yet the ancient bond of respect between tracker, wildlife, and guest remains timeless.'
      ]
    },
    'armed-ranger-bush-walks': {
      slug: 'armed-ranger-bush-walks',
      category: 'Conservation & TAWA • Walking Safaris',
      title: 'Why Armed Ranger Bush Walks Are The Ultimate Sensory Safari',
      meta: 'By Chacha The Ambassador Guide • TAWA Permitted Specialist • 5 Min Read',
      aeoAnswer: 'Key Takeaway: Licensed walking safaris in Arusha National Park, Tarangire concessions, and Empakaai Crater are escorted by armed TAWA/TANAPA rangers and reveal tracking, medicinal botany, and silent foot encounters.',
      heroImage: 'img/safari/tour-ranger-patrol.jpg',
      lead: 'Stepping outside the protective steel frame of a 4x4 Land Cruiser reawakens instincts modern life has put to sleep. Suddenly you feel the crunch of red earth, smell crushed wild sage, and hear every wingbeat across the savanna.',
      body: [
        'On a driving safari, you observe wildlife from an elevated window. On a guided walking safari — what we proudly call "No Risk No Reward" — you become a respectful participant inside the ecosystem itself. Every walk is conducted in strict partnership with military-trained, armed TAWA and TANAPA rangers who know these valleys intimately.',
        'QUOTE::Rangers are the silent guardians of Tanzania’s wilderness, and guides are the living voice of nature. Walking beside them changes how you see the wild forever.',
        'H3::What You Discover Only on Foot',
        'From a vehicle, you rarely notice the miniature wonders sustaining the Serengeti: dung beetles navigating by the Milky Way, weaver bird architecture, medicinal acacia resins used by Maasai elders for centuries, or the warm scent of a fresh giraffe trail.',
        'Before every walk we check wind direction with dry dust, brief our single-file hand signals, and move quietly along game trails. Standing fifty meters downwind of a towering giraffe or watching buffalo graze across an open glade delivers a humbling stillness no vehicle can replicate.',
        'IMAGES::img/safari/hero-bush-walk.jpg|Guided bush walk across Tanzanian acacia plains::img/safari/gallery-safari-walk.jpg|Tracking wildlife on foot with Chacha and rangers'
      ]
    },
    'maasai-rubega-heritage': {
      slug: 'maasai-rubega-shuka-heritage',
      category: 'Living Heritage • Cultural Identity',
      title: 'The Maasai Rubega: Why I Wear My Traditional Shúkà With Pride',
      meta: 'By Chacha The Ambassador Guide • Cultural Ambassador • 5 Min Read',
      aeoAnswer: 'Key Takeaway: The Maasai Rubega shuka symbolizes courage, rain, and stewardship of East Africa’s savannas — grounding our ethical, non-exploitative cultural visits directly in local kinship.',
      heroImage: 'img/safari/chacha-maasai-adumu.jpg',
      lead: 'Vibrant crimson woven with ochre and obsidian stripes — the Maasai Rubega shúkà is far more than cloth. It is a living emblem of courage, unity, and ancestral stewardship over East Africa’s great savannas.',
      body: [
        'For centuries, the Maasai people have coexisted with lions, elephants, and wildebeest without fences or industrial exploitation. Our pastoral traditions teach that wildlife and humanity share one fragile land. Wearing the shúkà honors the elders who taught me my very first animal tracks as a boy.',
        'QUOTE::Red stands for bravery and protection; blue reflects the rains that feed the Serengeti grass; ochre remembers the soil that sustains every living creature.',
        'H3::Ethical Cultural Encounters Without Exploitation',
        'Too often, mass tourism reduces indigenous communities to hurried ten-minute photo stops. At Chacha The Ambassador Safaris, our visits to Maasai bomas and Lake Eyasi Hadzabe camps are built on kinship, dignity, and fair direct community support. Guests sit by the fire, ask genuine questions, and leave with lasting human friendships.',
        'IMAGES::img/safari/chacha-maasai-rubega-portrait.jpg|Chacha in traditional Maasai Rubega shuka::img/safari/tour-maasai-culture.jpg|Authentic Maasai cultural heritage in Northern Tanzania'
      ]
    },
    'great-migration-calendar': {
      slug: 'serengeti-great-migration-calendar',
      category: 'Seasonal Planning • Serengeti',
      title: 'The Great Migration Calendar: Timing River Crossings & Calving',
      meta: 'By Chacha The Ambassador Guide • Migration Specialist • 7 Min Read',
      aeoAnswer: 'Key Takeaway: Visit Ndutu (Southern Serengeti) Jan–Mar for calving season (8,000 calves/day), Grumeti Jun–Jul for western crossings, and Kogatende (Northern Serengeti) Aug–Oct for iconic Mara River crossings.',
      heroImage: 'img/safari/chacha-driving-cruiser.jpg',
      lead: 'Over 1.5 million wildebeest, 400,000 zebras, and 200,000 gazelles move in an eternal clockwise circle across the Serengeti ecosystem. Knowing exactly where to stay each month makes all the difference.',
      body: [
        'The Great Migration never actually stops — it responds directly to rainfall and fresh mineral-rich grass. Because the Serengeti spans nearly 15,000 square kilometers, choosing the right camp region for your travel dates is essential.',
        'H3::January – March: Calving Season in Southern Serengeti & Ndutu',
        'During February, up to 8,000 wildebeest calves are born every single day on the short-grass southern plains. This abundance triggers intense predator activity — making Ndutu the single best place in Africa to witness cheetahs and lions hunting in open daylight.',
        'H3::June – July: Western Corridor & Grumeti River',
        'As southern plains dry out, massive columns push northwest toward the Grumeti River, facing their first crocodile-lined water crossings amid golden dry-season skies.',
        'H3::August – October: Iconic Mara River Crossings (Northern Serengeti)',
        'The world-famous Mara River crossings unfold across Kogatende and Lamai. Staying in a mobile tented camp near the riverbanks allows us to reach crossing bends at dawn and wait patiently as thousands gather and plunge across.',
        'QUOTE::Because exact river crossing dates follow nature’s clock, we recommend booking peak migration camps 6 to 12 months ahead and allowing at least 3 nights in the Northern Serengeti.',
        'IMAGES::img/safari/tour-serengeti-elephants.jpg|Serengeti wilderness plains::img/safari/hero-safari.jpg|Private 4x4 cruiser on Northern Tanzania savanna'
      ]
    },
    'safari-photography-tips': {
      slug: 'african-wildlife-photography-tips',
      category: 'Field Craft • Wildlife Photography',
      title: 'Patience in the Golden Hour: African Wildlife Photography Tips',
      meta: 'By Chacha The Ambassador Guide • Photographic Safari Guide • 6 Min Read',
      aeoAnswer: 'Key Takeaway: Bring a 100–400mm or 200–600mm zoom plus a 24–70mm wide lens; our 4x4 cruisers feature pop-up roofs, beanbag supports, 220V power inverters, and golden-hour positioning ahead of moving wildlife.',
      heroImage: 'img/safari/hero-safari.jpg',
      lead: 'Great wildlife photography is 20% camera equipment and 80% anticipation, light angle, and vehicle positioning. Here is how we help photographers capture museum-grade images in Tanzania.',
      body: [
        'Nothing separates an average snapshot from a breathtaking wildlife portrait like golden-hour light and clean eye-level angles. That is why every Chacha The Ambassador Land Cruiser features wide pop-up roofs, padded lens beanbags, and 220V onboard power inverters.',
        'H3::Positioning for Light & Anticipated Movement',
        'Instead of parking directly behind a moving pride of lions, a master guide reads their trajectory and loops smoothly ahead — cutting the engine so the lions walk naturally toward your lens with warm sunrise illumination in their eyes.',
        'QUOTE::Wait ten more minutes after every other vehicle drives away. Nature rewards patience with the quiet moments no one else sees.',
        'H3::Essential Gear Checklist for Tanzania',
        'Bring a 100–400mm or 200–600mm telephoto zoom for portraits, a 24–70mm wide lens for dramatic Serengeti landscapes and Maasai storytelling, dust-seal covers, extra memory cards, and neutral khaki clothing that blends calmly into the bush.',
        'IMAGES::img/safari/chacha-driving-cruiser.jpg|Custom 4x4 safari cruiser built for photographers::img/safari/clients-crater-selfie.jpg|Memorable moments in Ngorongoro Crater'
      ]
    },
    'makuyuni-guide-academy': {
      slug: 'makuyuni-practical-guide-academy',
      category: 'Conservation & Community • Makuyuni',
      title: 'Mentoring the Next Generation at Makuyuni Practical Guide Academy',
      meta: 'By Chacha The Ambassador Guide • Academy Founder • 5 Min Read',
      aeoAnswer: 'Key Takeaway: Direct bookings with Chacha The Ambassador Safaris help fund hands-on field mentorship, wildlife ethics, and anti-poaching discipline for aspiring local guides at Makuyuni Practical Guide Academy.',
      heroImage: 'img/safari/clients-safari-briefing.jpg',
      lead: 'True conservation begins with local ownership. Through Makuyuni Practical Guide Academy, we mentor young Tanzanian men and women in ethical wildlife guiding, bushcraft, and environmental stewardship.',
      body: [
        'After more than twenty years guiding international travelers through Tanzania’s national parks, I realized that the future of the Serengeti depends on the integrity and skill of the next generation of local guides.',
        'Textbooks alone cannot teach a young guide how to read a nervous elephant matriarch, maintain respectful wildlife distance, or keep guests calm during an unexpected flat tire in remote bush country. Practical field mentorship is irreplaceable.',
        'QUOTE::When you book directly with a Tanzanian-owned operator, your safari directly funds local training, wildlife protection, and proud community livelihoods.',
        'H3::Direct Local Impact With Every Safari',
        'Every private expedition booked through Chacha The Ambassador Safaris contributes directly to practical training gear, field excursions, and conservation scholarships for aspiring guides in Northern Tanzania — ensuring our wilderness thrives for generations to come.',
        'IMAGES::img/safari/clients-safari-briefing.jpg|Field training and guest briefing with Master Guide Chacha::img/safari/chacha-radio-conservation.jpg|Field coordination and conservation leadership'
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

  var ARTICLE_ALIASES = {
    'reading-the-dust-maasai-lion-tracking': 'reading-the-dust',
    'armed-ranger-bush-walks': 'armed-ranger-bush-walks',
    'maasai-rubega-shuka-heritage': 'maasai-rubega-heritage',
    'serengeti-great-migration-calendar': 'great-migration-calendar',
    'african-wildlife-photography-tips': 'safari-photography-tips',
    'makuyuni-practical-guide-academy': 'makuyuni-guide-academy'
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
    Object.keys(BLOG_ARTICLES).forEach(function (k) {
      var a = BLOG_ARTICLES[k];
      index.push({
        type: 'Guide',
        label: a.title,
        meta: a.category,
        href: ASSET_BASE + 'stories/' + a.slug + '/',
        keywords: (a.title + ' ' + a.category + ' ' + a.lead).toLowerCase()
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
     5. DYNAMIC BLOG ARTICLE RENDERER (/stories/<slug>/)
     -------------------------------------------------------------------------- */
  function initBlogDetailPage() {
    var root = document.getElementById('blog-dynamic-root');
    if (!root) return;

    var params = new URLSearchParams(window.location.search);
    var rawArticle = params.get('article') || getPathSlug('stories') || 'reading-the-dust-maasai-lion-tracking';
    var slug = resolveSlug(rawArticle, ARTICLE_ALIASES);
    var article = BLOG_ARTICLES[slug] || BLOG_ARTICLES['reading-the-dust'];

    document.title = article.title + ' | Chacha The Ambassador Safaris';
    var metaDesc = document.querySelector('meta[name="description"]');
    if (metaDesc) metaDesc.setAttribute('content', article.lead);

    var hero = document.getElementById('article-hero-banner');
    if (hero) hero.style.backgroundImage = "url('" + ASSET_BASE + article.heroImage + "')";

    var setText = function (id, val) {
      var el = document.getElementById(id);
      if (el) el.textContent = val;
    };

    setText('article-breadcrumb', article.title);
    setText('article-category', article.category);
    setText('article-title', article.title);
    setText('article-meta', article.meta);
    setText('article-aeo-answer', article.aeoAnswer);
    setText('article-lead', article.lead);

    var leadImg = document.getElementById('article-lead-img');
    if (leadImg) {
      leadImg.src = ASSET_BASE + article.heroImage;
      leadImg.alt = article.title;
    }

    var bodyEl = document.getElementById('article-body-content');
    if (bodyEl) {
      bodyEl.innerHTML = article.body.map(function (block) {
        if (block.indexOf('QUOTE::') === 0) {
          return '<blockquote class="blog-quote-box">"' + block.replace('QUOTE::', '') + '"</blockquote>';
        }
        if (block.indexOf('H3::') === 0) {
          return '<h2 class="font-serif font-weight-bold" style="color: var(--c-obsidian); font-size: 1.5rem; margin-top: 26px; margin-bottom: 10px;">' + block.replace('H3::', '') + '</h2>';
        }
        if (block.indexOf('IMAGES::') === 0) {
          var parts = block.replace('IMAGES::', '').split('::');
          var cols = parts.map(function (p) {
            var seg = p.split('|');
            return '<div class="col-md-6 mb-3"><img src="' + ASSET_BASE + seg[0] + '" alt="' + (seg[1] || 'Tanzania Safari') + '" loading="lazy" style="width:100%;height:240px;object-fit:cover;border-radius:4px;"></div>';
          }).join('');
          return '<div class="row my-4">' + cols + '</div>';
        }
        return '<p>' + block + '</p>';
      }).join('');
    }
  }

  /* --------------------------------------------------------------------------
     6. SAFARI PACKAGE CATEGORY FILTER (/ & /safaris/)
     -------------------------------------------------------------------------- */
  function initPackageFilters() {
    var filterBar = document.querySelector('.safari-filter-bar');
    if (!filterBar) return;

    var buttons = filterBar.querySelectorAll('.safari-filter-btn');
    var cards = document.querySelectorAll('.safari-package-col');

    function applyFilter(category) {
      buttons.forEach(function (btn) {
        btn.classList.toggle('active', btn.getAttribute('data-filter') === category);
      });
      cards.forEach(function (card) {
        var cats = (card.getAttribute('data-category') || '').split(' ');
        card.style.display = (category === 'all' || cats.indexOf(category) !== -1) ? '' : 'none';
      });
    }

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        applyFilter(btn.getAttribute('data-filter'));
      });
    });

    var params = new URLSearchParams(window.location.search);
    var initialCat = params.get('category') || params.get('style');
    if (initialCat) {
      var matchingBtn = filterBar.querySelector('[data-filter="' + initialCat + '"]');
      if (matchingBtn) applyFilter(initialCat);
    }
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
    initBlogDetailPage();
    initPackageFilters();
    initFaqAccordion();
    initContactForm();
    initCopyrightYear();
    setTimeout(initMobileDrawerDropdowns, 0);
  });
  window.addEventListener('load', initMobileDrawerDropdowns);
})();
