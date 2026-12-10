<?php
/**
 * KSMB The Royal Retreat - Central Configuration File
 *
 * Editable single source of truth for project details, pricing,
 * verification flags, contact channels, email delivery, Google Ads/GA4/GTM
 * tracking identifiers, canonical SEO URL, lead storage, and security.
 * Compatible with PHP 7.4+ / 8.x on Hostinger shared hosting.
 */

declare(strict_types=1);

if (basename($_SERVER['PHP_SELF'] ?? '') === 'config.php') {
    http_response_code(403);
    exit('Direct access forbidden.');
}

/**
 * 1. BRAND, PROJECT IDENTITY & SEO
 */
$site_config = [
    'project_name'         => 'KSMB The Royal Retreat',
    'short_brand'          => 'The Royal Retreat',
    'brand_parent'         => 'KSMB',
    'project_type'         => 'Luxury Residential Apartments',
    'tagline'              => 'The Epitome of Refined Living',
    'rera_number'          => 'UPRERAPRJ957933/10/2025',
    'promoter_rera'        => 'UPRERAPRM361402', // Verify against official UP-RERA certificate
    'up_rera_url'          => 'https://www.up-rera.in/projects',
    'official_project_url' => 'https://ksmb.in/the_royal_retreat',
    'location_short'       => 'Shalimar OneWorld, Gomti Nagar Extension, Lucknow',
    'location_full'        => 'GH-07, Shalimar OneWorld Township, Gomti Nagar Extension, Lucknow, Uttar Pradesh – 226010',
    'map_query_url'        => 'https://www.google.com/maps/search/?api=1&query=GH-07+Shalimar+OneWorld+Township+Gomti+Nagar+Extension+Lucknow+226010',
    'google_maps_embed'    => 'https://maps.google.com/maps?q=Shalimar+OneWorld,+Gomti+Nagar+Extension,+Lucknow+226010&t=&z=14&ie=UTF8&iwloc=&output=embed',
    'canonical_base_url'   => '', // CONFIGURE FOR PRODUCTION: e.g. 'https://www.example.com' (no trailing slash)
    'og_image_path'        => 'assets/images/hero/about.webp',
    'backend_ready'        => true,
    'form_endpoint'        => 'api/submit-enquiry.php',
];

/**
 * 2. CONFIGURABLE CONTACT & EMAIL NOTIFICATION SETTINGS
 *
 * IMPORTANT: Do not invent a live email address. Set 'business_email' to your
 * actual receiving inbox before going live on Hostinger.
 */
$contact_config = [
    'phone_display'        => '+91 92356 21921',
    'phone_tel'            => 'tel:+919235621921',
    'whatsapp_display'     => '+91 92356 21921',
    'whatsapp_url'         => 'https://wa.me/919235621921',
    'whatsapp_prefill'     => 'Hello, I would like to enquire about KSMB The Royal Retreat at Shalimar OneWorld, Lucknow.',
    'business_email'       => '', // CONFIGURE BEFORE LAUNCH: e.g. 'enquiries@yourdomain.com'
    'mail_from_email'      => '', // CONFIGURE BEFORE LAUNCH: e.g. 'noreply@yourdomain.com' (must match hosting domain on Hostinger)
    'mail_from_name'       => 'KSMB The Royal Retreat Advisory Desk',
    'email_subject'        => 'New KSMB The Royal Retreat Enquiry',
    'office_hours'         => 'Monday – Sunday, 10:00 AM – 7:00 PM IST',
];

/**
 * Optional SMTP Configuration (Native PHP Sockets - Zero Composer packages)
 * Set 'enabled' => true and provide Hostinger SMTP credentials if native mail() is disabled.
 */
$smtp_config = [
    'enabled'    => false,
    'host'       => '', // e.g. 'smtp.hostinger.com'
    'port'       => 465, // 465 (ssl) or 587 (tls)
    'encryption' => 'ssl', // 'ssl' or 'tls'
    'username'   => '',
    'password'   => '',
];

/**
 * 3. GOOGLE ADS, GA4 & GTM TRACKING IDENTIFIERS (Keep configurable)
 * Leave empty until real campaign IDs are supplied.
 */
$tracking_config = [
    'gtm_container_id'            => '', // Placeholder: e.g. 'GTM-XXXXXXX'
    'ga4_measurement_id'          => '', // Placeholder: e.g. 'G-XXXXXXXXXX'
    'google_ads_conversion_id'    => '', // Placeholder: e.g. 'AW-XXXXXXXXXX'
    'google_ads_conversion_label' => '', // Placeholder: e.g. 'AbCdEfGhIjKlMnOpQrSt'
];

/**
 * 4. LEAD STORAGE & SECURITY SETTINGS
 */
$storage_config = [
    'leads_dir'            => dirname(__DIR__) . '/storage/leads',
    'leads_csv_file'       => dirname(__DIR__) . '/storage/leads/enquiries.csv',
    'ratelimit_dir'        => dirname(__DIR__) . '/storage/ratelimit',
    'logs_dir'             => dirname(__DIR__) . '/storage/logs',
    'rate_limit_max'       => 5,    // Max submissions per IP per window
    'rate_limit_window'    => 600,  // 10 minutes in seconds
    'duplicate_window'     => 900,  // 15 minutes duplicate check window
    // Optional MySQL PDO (disabled by default; CSV storage active out-of-the-box)
    'db_enabled'           => false,
    'db_host'              => 'localhost',
    'db_name'              => '',
    'db_user'              => '',
    'db_pass'              => '',
];

/**
 * 5. DEVELOPER VS MARKETING / ADVISORY ENTITY DISTINCTION
 */
$entities_config = [
    'developer' => [
        'name'             => 'KSMB Group (K.S.M. Bashir Mohd. & Sons) / Z.M. Enterprises Pvt. Ltd.',
        'short_name'       => 'KSMB Group',
        'role_label'       => 'Promoter & Developer',
        'experience_years' => '75+',
        'cities_count'     => '30',
        'states_count'     => '7',
        'projects_count'   => '500+',
        'verification_note'=> 'Legacy figures reflect corporate disclosures on ksmb.in and require final verification prior to ad publication.',
    ],
    'marketing_partner' => [
        'name'             => 'GreenNest Realtors',
        'tagline'          => 'Selective Homes. Exclusive Living',
        'managed_by'       => 'Realty Experts',
        'website_url'      => 'https://greennestrealtors.com/',
        'website_label'    => 'greennestrealtors.com',
        'rera_agent_id'    => 'UPRERAAGT000016/07/2025',
        'office_address'   => 'FF 27 River View Arcade, Gomtinagar Extension, Lucknow (UP) 226010',
        'role_label'       => 'Authorized Channel Partner',
        'disclosure'       => 'This website is managed by an authorized channel partner (GreenNest Realtors) managed by Realty Experts.',
    ],
];

/**
 * 6. EDITABLE PROJECT SPECIFICATIONS & VERIFICATION FLAGS
 *
 * IMPORTANT DISCREPANCY LOG:
 * - Official KSMB website (ksmb.in/the_royal_retreat) states: 162 luxury apartments,
 *   4 exclusive blocks, S+18 floors, 6 sky villas, 2 grand clubhouses.
 * - Supplied project brief states: 162 apartments, 3.6 acres land area,
 *   1 building, G+18 floors, Launch November 2025, Expected possession December 2030.
 */
$project_specs = [
    'total_apartments' => [
        'value'    => '162',
        'label'    => 'Luxury Residences',
        'verified' => true,
        'note'     => 'Confirmed across official KSMB project details and supplied brief.',
    ],
    'land_area' => [
        'value'    => '3.6 Acres',
        'label'    => 'Total Land Area',
        'verified' => false,
        'note'     => 'As supplied; verify exact registered parcel area against UP-RERA sanctioned layout.',
    ],
    'floors' => [
        'value'    => 'G+18 / S+18',
        'label'    => 'Elevation Floors',
        'verified' => false,
        'note'     => 'Confirmation required: Supplied brief states G+18; official KSMB site states S+18.',
    ],
    'blocks_structure' => [
        'value'    => '4 Blocks / 1 Building*',
        'label'    => 'Tower Structure',
        'verified' => false,
        'note'     => 'Confirmation required: Official KSMB site describes 4 exclusive blocks & 6 sky villas; brief states 1 building.',
    ],
    'launch_date' => [
        'value'    => 'Nov 2025',
        'label'    => 'Project Launch',
        'verified' => false,
        'note'     => 'As supplied; confirm against UP-RERA registration date.',
    ],
    'possession_date' => [
        'value'    => 'Dec 2030',
        'label'    => 'Expected Possession',
        'verified' => false,
        'note'     => 'As supplied; confirm against UP-RERA completion timeline.',
    ],
];

/**
 * 7. EDITABLE CONFIGURATIONS, CARPET AREA & INDICATIVE PRICING
 */
$configurations = [
    '3bhk' => [
        'id'               => '3bhk-servant',
        'title'            => '3 BHK + Servant',
        'short_title'      => '3 BHK + Servant',
        'carpet_area'      => '1,558 sq. ft.',
        'indicative_price' => '₹2.60 Cr*',
        'price_full'       => '₹2.60 Crore*',
        'cta_label'        => 'ENQUIRE FOR 3 BHK',
        'floor_plan_cta'   => 'REQUEST FLOOR PLAN',
        'floor_plan_img'   => 'assets/images/floor-plans/floor-plan-3bhk-servant-placeholder.svg',
        'floor_plan_alt'   => '3 BHK + Servant residence floor plan schematic placeholder (1,558 sq. ft. carpet area)',
        'highlights'       => [
            'Expansive living & dining suite opening onto wide balcony',
            'Dedicated servant room with separate utility access',
            'VRF air-conditioning provision & cross-ventilated layout',
        ],
    ],
    '4bhk' => [
        'id'               => '4bhk-servant',
        'title'            => '4 BHK + Servant',
        'short_title'      => '4 BHK + Servant',
        'carpet_area'      => '2,147 sq. ft.',
        'indicative_price' => '₹3.40 Cr*',
        'price_full'       => '₹3.40 Crore*',
        'cta_label'        => 'ENQUIRE FOR 4 BHK',
        'floor_plan_cta'   => 'REQUEST FLOOR PLAN',
        'floor_plan_img'   => 'assets/images/floor-plans/floor-plan-4bhk-servant-placeholder.svg',
        'floor_plan_alt'   => '4 BHK + Servant residence floor plan schematic placeholder (2,147 sq. ft. carpet area)',
        'highlights'       => [
            'Corner-oriented grand living room with panoramic balcony deck',
            'Four well-proportioned bedrooms with attached baths & servant suite',
            'VRF air-conditioning provision & private foyer sensibility',
        ],
    ],
];

$allowed_configurations = [
    '3 BHK + Servant',
    '4 BHK + Servant',
    'Both / Need Guidance',
];

$allowed_enquiry_types = [
    'Request Brochure',
    'Request Price Details',
    'Request Floor Plans',
    'Schedule Site Visit',
    'Request Callback',
];

$allowed_timelines = [
    'Immediately',
    'Within 3 Months',
    'Within 6 Months',
    'Within 12 Months',
    'Exploring Options',
];

$pricing_disclaimer = '*Indicative prices are subject to change and confirmation. Final pricing, taxes, charges and availability will be confirmed by the sales team.';

/**
 * 8. PROJECT FEATURES
 */
$project_features = [
    [
        'number' => '01',
        'title'  => 'Large and Wide Balconies',
        'detail' => 'Generously proportioned private decks extending living spaces toward landscaped township greens.',
    ],
    [
        'number' => '02',
        'title'  => 'Double-Height Entrance Lobbies',
        'detail' => 'Refined arrival experience with soaring architectural proportions and curated reception lounges.',
    ],
    [
        'number' => '03',
        'title'  => 'Sky Garden on the 14th Level',
        'detail' => 'Elevated landscaped sanctuary positioned at the 14th level for open-sky calm and city vistas.',
    ],
    [
        'number' => '04',
        'title'  => 'Two Grand Clubhouses',
        'detail' => 'Dedicated social, wellness, and private gathering spaces (subject to final block/clubhouse verification).',
    ],
    [
        'number' => '05',
        'title'  => 'Landscaped Greens & Open Spaces',
        'detail' => 'Thoughtfully planned open-air lawns, shaded pathways, and calm botanical courts within the enclave.',
    ],
    [
        'number' => '06',
        'title'  => 'VRF Air-Conditioning in Flats',
        'detail' => 'Energy-efficient Variable Refrigerant Flow climate control engineered for multi-zone residential comfort.',
    ],
    [
        'number' => '07',
        'title'  => 'High-Speed Elevators',
        'detail' => 'Swift vertical circulation with dedicated passenger and service lift cores for reduced wait times.',
    ],
    [
        'number' => '08',
        'title'  => 'EV Charging Infrastructure',
        'detail' => 'Future-ready electric vehicle charging provisions integrated into residential parking bays.',
    ],
    [
        'number' => '09',
        'title'  => '24×7 CCTV Surveillance',
        'detail' => 'Continuous perimeter and common-area electronic monitoring supported by controlled entry.',
    ],
    [
        'number' => '10',
        'title'  => 'Premium Interior Finishes',
        'detail' => 'Selected natural-inspired surfaces, refined hardware, and durable architectural detailing.',
    ],
];

/**
 * 9. OFFICIAL KSMB AMENITIES (All 15 official items)
 */
$amenities = [
    ['id' => 1,  'name' => "Swimming Pool with Kids' Pool", 'category' => 'wellness', 'featured' => true,  'image' => 'assets/images/amenities/amenity-swimming-pool-placeholder.svg'],
    ['id' => 2,  'name' => 'Gym',                          'category' => 'wellness', 'featured' => true,  'image' => 'assets/images/amenities/amenity-gym-placeholder.svg'],
    ['id' => 3,  'name' => 'Indoor Kids Zone',             'category' => 'social',   'featured' => false, 'image' => 'assets/images/amenities/amenity-indoor-kids-zone-placeholder.svg'],
    ['id' => 4,  'name' => 'Entertainment Area',           'category' => 'social',   'featured' => false, 'image' => 'assets/images/amenities/amenity-entertainment-area-placeholder.svg'],
    ['id' => 5,  'name' => 'Cards Room',                   'category' => 'social',   'featured' => false, 'image' => 'assets/images/amenities/amenity-cards-room-placeholder.svg'],
    ['id' => 6,  'name' => 'Banquet Hall',                 'category' => 'social',   'featured' => true,  'image' => 'assets/images/amenities/amenity-banquet-hall-placeholder.svg'],
    ['id' => 7,  'name' => 'Business Lounge',              'category' => 'social',   'featured' => false, 'image' => 'assets/images/amenities/amenity-business-lounge-placeholder.svg'],
    ['id' => 8,  'name' => 'Yoga and Meditation Room',     'category' => 'wellness', 'featured' => true,  'image' => 'assets/images/amenities/amenity-yoga-meditation-placeholder.svg'],
    ['id' => 9,  'name' => 'Cricket Practice Pitch',       'category' => 'sports',   'featured' => false, 'image' => 'assets/images/amenities/amenity-cricket-pitch-placeholder.svg'],
    ['id' => 10, 'name' => 'Pickleball Court',             'category' => 'sports',   'featured' => true,  'image' => 'assets/images/amenities/amenity-pickleball-court-placeholder.svg'],
    ['id' => 11, 'name' => 'Badminton Court',              'category' => 'sports',   'featured' => false, 'image' => 'assets/images/amenities/amenity-badminton-court-placeholder.svg'],
    ['id' => 12, 'name' => 'Kids Play Area',               'category' => 'sports',   'featured' => false, 'image' => 'assets/images/amenities/amenity-kids-play-area-placeholder.svg'],
    ['id' => 13, 'name' => 'Jogging Trail',                'category' => 'wellness', 'featured' => false, 'image' => 'assets/images/amenities/amenity-jogging-trail-placeholder.svg'],
    ['id' => 14, 'name' => 'CCTV Surveillance',            'category' => 'security', 'featured' => false, 'image' => 'assets/images/amenities/amenity-cctv-surveillance-placeholder.svg'],
    ['id' => 15, 'name' => 'Parking',                      'category' => 'security', 'featured' => false, 'image' => 'assets/images/amenities/amenity-parking-placeholder.svg'],
];

/**
 * 10. PROJECT GALLERY ITEMS
 */
$gallery_items = [
    [
        'title'    => 'Sky Garden & Curved Balcony Facade',
        'caption'  => 'KSMB The Royal Retreat - Elevated terrace and balcony perspective.',
        'category' => 'Architecture',
        'src'      => 'assets/images/gallery/gallery-1.webp',
    ],
    [
        'title'    => 'Aerial Township & Lake View',
        'caption'  => 'Located inside Shalimar OneWorld Township, Gomti Nagar Extension, Lucknow.',
        'category' => 'Township',
        'src'      => 'assets/images/gallery/gallery-2.webp',
    ],
    [
        'title'    => 'Luxury Living Lounge Interior',
        'caption'  => 'Contemporary living & entertaining suite concept.',
        'category' => 'Interiors',
        'src'      => 'assets/images/gallery/gallery-3.webp',
    ],
    [
        'title'    => 'Twilight Elevation & Pool Courtyard',
        'caption'  => 'Evening perspective featuring landscaped central greens and swimming pool.',
        'category' => 'Elevation',
        'src'      => 'assets/images/hero/about.webp',
    ],
    [
        'title'    => 'Front Facade Panorama',
        'caption'  => 'Full-width architectural elevation of KSMB The Royal Retreat.',
        'category' => 'Architecture',
        'src'      => 'assets/images/hero/slider-1.webp',
    ],
];

/**
 * 11. HERO, OVERVIEW, DEVELOPER & FINAL CTA ASSETS
 */
$project_assets = [
    'logo'          => 'assets/images/hero/logo.webp',
    'favicon'       => 'assets/images/hero/favicon.webp',
    'hero_slides'   => [
        [
            'src' => 'assets/images/hero/slider-1.webp',
            'alt' => 'KSMB The Royal Retreat Lucknow - Front Elevation',
        ],
        [
            'src' => 'assets/images/hero/about.webp',
            'alt' => 'KSMB The Royal Retreat Lucknow - Pool Courtyard Elevation',
        ],
        [
            'src' => 'assets/images/gallery/gallery-1.webp',
            'alt' => 'KSMB The Royal Retreat Lucknow - Sky Garden & Balconies',
        ],
    ],
    'hero_bg'       => 'assets/images/hero/slider-1.webp',
    'hero_alt'      => 'KSMB The Royal Retreat Lucknow exterior architectural elevation',
    'overview_img'  => 'assets/images/hero/about.webp',
    'overview_alt'  => 'KSMB The Royal Retreat twilight facade and swimming pool courtyard',
    'cta_mobile'    => 'assets/images/hero/mobile.webp',
    'cost_sheet'    => 'assets/images/floor-plans/costing.jpeg',
    'arrow_left'    => 'assets/images/hero/left-arrow.svg',
    'arrow_right'   => 'assets/images/hero/right-arrow.svg',
    'icon_callback' => 'assets/images/amenities/call-back.png',
    'icon_visit'    => 'assets/images/amenities/sitevisit.png',
    'icon_price'    => 'assets/images/amenities/price.png',
    'developer_img' => 'assets/images/gallery/gallery-2.webp',
    'developer_alt' => 'KSMB The Royal Retreat aerial township view in Shalimar OneWorld',
];

/**
 * 12. LOCATION DRIVE TIMES
 */
$location_landmarks = [
    ['landmark' => 'Ekana International Cricket Stadium and Phoenix Palassio', 'time' => '4 minutes'],
    ['landmark' => 'CG City Wetland',                                         'time' => '7 minutes'],
    ['landmark' => 'Lulu Mall',                                               'time' => '10 minutes'],
    ['landmark' => 'Medanta Hospital',                                        'time' => '10 minutes'],
    ['landmark' => 'Ayodhya Road',                                            'time' => '15 minutes'],
    ['landmark' => 'Lucknow Airport',                                         'time' => '20 minutes'],
    ['landmark' => 'Hazratganj',                                              'time' => '25 minutes'],
    ['landmark' => 'Charbagh Railway Station',                                'time' => '30 minutes'],
];

/**
 * 13. FAQ ITEMS
 */
$faq_items = [
    [
        'q' => 'Where is KSMB The Royal Retreat located?',
        'a' => 'KSMB The Royal Retreat is located at GH-07, Shalimar OneWorld Township, Gomti Nagar Extension, Lucknow, Uttar Pradesh – 226010, with convenient connectivity near Amar Shaheed Path.',
    ],
    [
        'q' => 'What configurations are available?',
        'a' => 'The residences featured on this page include spacious 3 BHK + Servant and 4 BHK + Servant apartments. Official project documentation also references select sky villa offerings; availability of specific layouts can be confirmed with our sales advisor.',
    ],
    [
        'q' => 'What is the carpet area of the 3 BHK residence?',
        'a' => 'The 3 BHK + Servant configuration offers a carpet area of 1,558 sq. ft. (subject to confirmation against the final allotted unit plan).',
    ],
    [
        'q' => 'What is the carpet area of the 4 BHK residence?',
        'a' => 'The 4 BHK + Servant configuration offers a carpet area of 2,147 sq. ft. (subject to confirmation against the final allotted unit plan).',
    ],
    [
        'q' => 'What are the indicative prices?',
        'a' => 'Indicative starting prices are ₹2.60 Crore* for the 3 BHK + Servant residence and ₹3.40 Crore* for the 4 BHK + Servant residence. Indicative prices are subject to change and confirmation; final pricing, taxes, charges and availability will be confirmed by the sales team.',
    ],
    [
        'q' => 'What amenities are available?',
        'a' => 'Amenities include a Swimming Pool with Kids\' Pool, Gym, Indoor Kids Zone, Entertainment Area, Cards Room, Banquet Hall, Business Lounge, Yoga and Meditation Room, Cricket Practice Pitch, Pickleball Court, Badminton Court, Kids Play Area, Jogging Trail, 24×7 CCTV Surveillance, and Resident Parking.',
    ],
    [
        'q' => 'Does the project have a clubhouse?',
        'a' => 'Yes. The project features dedicated clubhouse facilities for leisure, wellness, and private gatherings. Official KSMB project literature references two grand clubhouses, which is flagged for final verification against approved specifications.',
    ],
    [
        'q' => 'What are the nearby landmarks?',
        'a' => 'Approximate developer-published travel times include Ekana International Cricket Stadium and Phoenix Palassio (4 mins), CG City Wetland (7 mins), Lulu Mall (10 mins), Medanta Hospital (10 mins), Ayodhya Road (15 mins), Lucknow Airport (20 mins), Hazratganj (25 mins), and Charbagh Railway Station (30 mins), subject to traffic conditions.',
    ],
    [
        'q' => 'Can I request a brochure?',
        'a' => 'Yes. Select "Request Brochure" in the enquiry form above or below, or contact our property advisor via phone or WhatsApp at ' . $contact_config['phone_display'] . ' to receive the official project brochure.',
    ],
    [
        'q' => 'Can I schedule a site visit?',
        'a' => 'Yes. You can book a private consultation and guided site visit by choosing "Schedule Site Visit" in the enquiry form or calling ' . $contact_config['phone_display'] . '.',
    ],
    [
        'q' => 'What is the RERA number?',
        'a' => 'The project UP-RERA registration number is UPRERAPRJ957933/10/2025. Official registration details can be verified directly on the UP-RERA portal (' . $site_config['up_rera_url'] . ').',
    ],
    [
        'q' => 'What is the expected possession date?',
        'a' => 'Based on supplied project details, the expected possession timeline is December 2030 (following a November 2025 launch). Please verify the statutory completion date directly against the UP-RERA registration certificate.',
    ],
];

// Load shared security & URL helpers
require_once __DIR__ . '/security.php';
