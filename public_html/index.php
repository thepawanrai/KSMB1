<?php
require_once __DIR__ . '/includes/config.php';

$is_home          = true;
$page_path        = '';
$page_title       = 'KSMB The Royal Retreat | Luxury 3 & 4 BHK Apartments in Lucknow';
$page_description = 'Explore KSMB The Royal Retreat at Shalimar OneWorld, Gomti Nagar Extension, Lucknow. Luxury 3 BHK + Servant (1,558 sq. ft.) & 4 BHK + Servant (2,147 sq. ft.) apartments starting ₹2.60 Cr*.';

// Build Schema.org JSON-LD matching ONLY visible verified content
$schema_faq_entities = [];
foreach ($faq_items as $faq) {
    $schema_faq_entities[] = [
        '@type'          => 'Question',
        'name'           => $faq['q'],
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text'  => $faq['a'],
        ],
    ];
}

$structured_data_json = json_encode([
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'       => 'ApartmentComplex',
            'name'        => $site_config['project_name'],
            'description' => $page_description,
            'url'         => get_canonical_url(),
            'telephone'   => $contact_config['phone_display'],
            'address'     => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'GH-07, Shalimar OneWorld Township, Gomti Nagar Extension',
                'addressLocality' => 'Lucknow',
                'addressRegion'   => 'Uttar Pradesh',
                'postalCode'      => '226010',
                'addressCountry'  => 'IN',
            ],
        ],
        [
            '@type'      => 'FAQPage',
            'mainEntity' => $schema_faq_entities,
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

require_once __DIR__ . '/includes/header.php';

$flashError  = $_SESSION['form_flash_error'] ?? '';
$flashErrors = $_SESSION['form_flash_errors'] ?? [];
$flashOld    = $_SESSION['form_flash_old'] ?? [];
unset($_SESSION['form_flash_error'], $_SESSION['form_flash_errors'], $_SESSION['form_flash_old']);

$whatsapp_href = $contact_config['whatsapp_url'] . '?text=' . rawurlencode($contact_config['whatsapp_prefill']);

/**
 * Helper to render consistent, PHP-validated enquiry forms across Hero, Contact, and Modals.
 */
function render_enquiry_form(array $opts): void
{
    global $site_config, $allowed_configurations, $allowed_enquiry_types, $allowed_timelines, $csrf_token, $session_attribution, $canonical_url;

    $idPrefix        = $opts['id_prefix'];
    $formId          = $opts['form_id'];
    $formLocation    = $opts['form_location'];
    $submitLabel     = $opts['submit_label'] ?? 'Submit Enquiry';
    $defaultType     = $opts['default_type'] ?? 'Request Callback';
    $defaultConfig   = $opts['default_config'] ?? '3 BHK + Servant';
    $compact         = !empty($opts['compact']);
    $flashOld        = $opts['flash_old'] ?? [];
    $flashErrors     = $opts['flash_errors'] ?? [];
    $flashError      = $opts['flash_error'] ?? '';
    $inputClass      = $compact ? 'form-control' : 'form-control form-control-box';
    ?>
    <form class="enquiry-form js-enquiry-form" id="<?php echo e($formId); ?>" action="<?php echo e($site_config['form_endpoint']); ?>" method="POST" novalidate data-form-location="<?php echo e($formLocation); ?>">
        <div class="<?php echo $compact ? '' : 'form-grid-two'; ?>">
            <div class="form-group form-field">
                <?php if (!$compact): ?>
                    <label for="<?php echo e($idPrefix); ?>-name" class="form-label-small">Full Name *</label>
                <?php endif; ?>
                <input type="text" id="<?php echo e($idPrefix); ?>-name" name="full_name" class="<?php echo e($inputClass); ?>" placeholder="Enter Full Name *" required autocomplete="name" value="<?php echo e($flashOld['full_name'] ?? ''); ?>">
                <span class="field-error" id="<?php echo e($idPrefix); ?>-name-error" role="alert"><?php echo e($flashErrors['full_name'] ?? ''); ?></span>
            </div>

            <div class="form-group form-field">
                <?php if (!$compact): ?>
                    <label for="<?php echo e($idPrefix); ?>-phone" class="form-label-small">Mobile Number *</label>
                <?php endif; ?>
                <input type="tel" id="<?php echo e($idPrefix); ?>-phone" name="mobile_number" class="<?php echo e($inputClass); ?>" placeholder="Enter Mobile No. *" required autocomplete="tel" inputmode="tel" value="<?php echo e($flashOld['mobile_number'] ?? ''); ?>">
                <span class="field-error" id="<?php echo e($idPrefix); ?>-phone-error" role="alert"><?php echo e($flashErrors['mobile_number'] ?? ''); ?></span>
            </div>
        </div>

        <div class="form-group form-field">
            <?php if (!$compact): ?>
                <label for="<?php echo e($idPrefix); ?>-email" class="form-label-small">Email Address (Optional)</label>
            <?php endif; ?>
            <input type="email" id="<?php echo e($idPrefix); ?>-email" name="email" class="<?php echo e($inputClass); ?>" placeholder="Enter Email Address (Optional)" autocomplete="email" value="<?php echo e($flashOld['email'] ?? ''); ?>">
            <span class="field-error" id="<?php echo e($idPrefix); ?>-email-error" role="alert"><?php echo e($flashErrors['email'] ?? ''); ?></span>
        </div>

        <input type="hidden" id="<?php echo e($idPrefix); ?>-config" name="configuration" value="<?php echo e($flashOld['configuration'] ?? $defaultConfig); ?>">
        <input type="hidden" id="<?php echo e($idPrefix); ?>-type" name="enquiry_type" value="<?php echo e($flashOld['enquiry_type'] ?? $defaultType); ?>">
        <input type="hidden" id="<?php echo e($idPrefix); ?>-timeline" name="purchase_timeline" value="<?php echo e($flashOld['purchase_timeline'] ?? $allowed_timelines[0]); ?>">

        <div class="form-field form-consent">
            <label class="checkbox-label">
                <input type="checkbox" name="consent" id="<?php echo e($idPrefix); ?>-consent" required>
                <span>I consent to receive project updates via Call, SMS, WhatsApp, or Email and accept the <a href="privacy-policy.php" class="inline-policy-link">Privacy Policy</a>.</span>
            </label>
            <span class="field-error" id="<?php echo e($idPrefix); ?>-consent-error" role="alert"><?php echo e($flashErrors['consent'] ?? ''); ?></span>
        </div>

        <div class="hp-field" aria-hidden="true">
            <label for="<?php echo e($idPrefix); ?>-company-website">Website</label>
            <input type="text" id="<?php echo e($idPrefix); ?>-company-website" name="company_website" tabindex="-1" autocomplete="off" value="">
        </div>
        <input type="hidden" name="csrf_token" value="<?php echo e($csrf_token); ?>">

        <input type="hidden" name="utm_source" value="<?php echo e($session_attribution['utm_source'] ?? ''); ?>">
        <input type="hidden" name="utm_medium" value="<?php echo e($session_attribution['utm_medium'] ?? ''); ?>">
        <input type="hidden" name="utm_campaign" value="<?php echo e($session_attribution['utm_campaign'] ?? ''); ?>">
        <input type="hidden" name="utm_term" value="<?php echo e($session_attribution['utm_term'] ?? ''); ?>">
        <input type="hidden" name="utm_content" value="<?php echo e($session_attribution['utm_content'] ?? ''); ?>">
        <input type="hidden" name="gclid" value="<?php echo e($session_attribution['gclid'] ?? ''); ?>">
        <input type="hidden" name="page_url" value="<?php echo e($session_attribution['landing_url'] ?? $canonical_url); ?>">
        <input type="hidden" name="form_location" value="<?php echo e($formLocation); ?>">

        <button type="submit" class="btn-dark-solid btn-block"><?php echo e($submitLabel); ?></button>
        <div class="form-feedback <?php echo $flashError !== '' ? 'is-error' : ''; ?>" role="status" aria-live="polite" <?php echo $flashError !== '' ? '' : 'hidden'; ?>><?php echo e($flashError); ?></div>
    </form>
    <?php
}
?>

<main id="main-content">

    <!-- ================================================================
         1. HERO SECTION (Carousel + Left Floating Enquiry Form Card)
    ================================================================= -->
    <section class="hero" id="top" aria-label="Project Introduction">
        <div class="hero-carousel">
            <div class="hero-slides">
                <?php foreach ($project_assets['hero_slides'] as $idx => $slide): ?>
                    <figure class="hero-slide <?php echo $idx === 0 ? 'is-active' : ''; ?>">
                        <img
                            src="<?php echo e($slide['src']); ?>"
                            alt="<?php echo e($slide['alt']); ?>"
                            width="1600"
                            height="900"
                            <?php echo $idx === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?>
                        >
                    </figure>
                <?php endforeach; ?>
            </div>

            <button type="button" class="hero-arrow-btn prev" id="hero-prev" aria-label="Previous slide">
                <img src="<?php echo e($project_assets['arrow_left']); ?>" alt="" aria-hidden="true">
            </button>
            <button type="button" class="hero-arrow-btn next" id="hero-next" aria-label="Next slide">
                <img src="<?php echo e($project_assets['arrow_right']); ?>" alt="" aria-hidden="true">
            </button>

            <div class="hero-dots" aria-label="Hero slide selectors">
                <?php foreach ($project_assets['hero_slides'] as $idx => $slide): ?>
                    <button type="button" class="hero-dot <?php echo $idx === 0 ? 'is-active' : ''; ?>" aria-label="Show slide <?php echo (int)($idx + 1); ?>" aria-current="<?php echo $idx === 0 ? 'true' : 'false'; ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Left Floating Enquiry Card (Replicates royalretreatlucknow.com .form-content) -->
        <div class="form-content">
            <h1 class="banner-title"><?php echo e($site_config['project_name']); ?></h1>
            <p class="banner-location"><?php echo e($site_config['location_short']); ?></p>
            <div class="rera_box">
                UP-RERA No. : <strong><?php echo e($site_config['rera_number']); ?></strong>
            </div>
            <p class="banner-config-heading">3 BHK + Servant &amp; 4 BHK + Servant</p>
            <p class="banner-price-tag tabular-nums">Starts ₹2.60 Cr*</p>
            <h2 class="form-heading">Request Instant Callback</h2>

            <?php
            render_enquiry_form([
                'id_prefix'      => 'hero',
                'form_id'        => 'hero-enquiry-form',
                'form_location'  => 'hero',
                'submit_label'   => 'Request A Callback',
                'default_type'   => 'Request Callback',
                'default_config' => '3 BHK + Servant',
                'compact'        => true,
            ]);
            ?>
        </div>
    </section>

    <!-- ================================================================
         2. EDITABLE PROJECT HIGHLIGHTS STRIP
    ================================================================= -->
    <section class="highlights-band" id="highlights" aria-labelledby="highlights-heading">
        <div class="container">
            <h2 class="sr-only" id="highlights-heading">Key Project Highlights</h2>
            <div class="highlights-strip">
                <?php foreach ($project_specs as $spec): ?>
                    <article class="highlight-card <?php echo $spec['verified'] ? 'is-verified' : ''; ?>">
                        <p class="highlight-value tabular-nums"><?php echo e($spec['value']); ?></p>
                        <p class="highlight-label"><?php echo e($spec['label']); ?></p>
                        <p class="highlight-flag"><?php echo $spec['verified'] ? 'Confirmed' : 'To Be Verified'; ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="verification-footnote">
                <strong>Specification Notice:</strong> Official KSMB literature (<a href="<?php echo e($site_config['official_project_url']); ?>" target="_blank" rel="noopener noreferrer" class="inline-policy-link">ksmb.in/the_royal_retreat</a>) mentions 162 apartments across 4 blocks (S+18 floors), 6 sky villas &amp; 2 clubhouses, while supplied project documentation specifies 1 building (G+18 floors), 3.6 acres, Nov 2025 launch &amp; Dec 2030 expected possession. Structural figures remain editable in configuration for final UP-RERA verification.
            </p>
        </div>
    </section>

    <!-- ================================================================
         3. PROJECT OVERVIEW SECTION (#overview)
    ================================================================= -->
    <section class="section-block section-surface-white" id="overview" aria-labelledby="overview-heading">
        <div class="container">
            <div class="section-tab-row">
                <h2>Overview</h2>
                <div class="devider" aria-hidden="true"></div>
            </div>
            <h3 class="title-heading" id="overview-heading">
                KSMB The Royal Retreat, Gomti Nagar Extension, Lucknow
            </h3>

            <div class="overview-grid">
                <div class="overview-copy">
                    <p>
                        KSMB The Royal Retreat is an ultra-luxury residential address nestled inside Shalimar OneWorld Township at GH-07, Gomti Nagar Extension, Lucknow. Designed for discerning families seeking spacious residences near Amar Shaheed Path, the development offers expansive 3 BHK + Servant (1,558 sq. ft. carpet area) and 4 BHK + Servant (2,147 sq. ft. carpet area) homes.
                    </p>
                    <p>
                        Featuring wide private balconies, double-height entrance lobbies, an elevated 14th-level Sky Garden, VRF air-conditioning provisions, and curated clubhouse amenities, every detail blends refined architectural character with peaceful landscaped open spaces.
                    </p>

                    <div class="read-more-extra" id="overview-extra-copy" hidden>
                        <p>
                            Surrounded by established social infrastructure including Ekana International Cricket Stadium, Phoenix Palassio Mall, Medanta Hospital, and CG City Wetland, residents enjoy effortless connectivity across Lucknow while living inside a gated residential sanctuary.
                        </p>
                        <p>
                            The development carries UP-RERA registration <strong><?php echo e($site_config['rera_number']); ?></strong>. Indicative residences begin at ₹2.60 Crore* for 3 BHK + Servant and ₹3.40 Crore* for 4 BHK + Servant apartments.
                        </p>
                    </div>

                    <button type="button" class="read-more-btn" id="read-more-toggle" aria-expanded="false" aria-controls="overview-extra-copy">
                        Read More
                    </button>

                    <div class="overview-actions">
                        <button
                            type="button"
                            class="btn-dark-solid js-open-modal"
                            data-modal-target="brochureModal"
                            data-enquiry-type="Request Brochure"
                            data-cta-source="overview_brochure"
                        >
                            Download Brochure
                        </button>
                        <button
                            type="button"
                            class="btn-outline-dark js-open-modal"
                            data-modal-target="pickupModal"
                            data-enquiry-type="Schedule Site Visit"
                            data-cta-source="overview_visit"
                        >
                            Schedule Site Visit
                        </button>
                    </div>
                </div>

                <div class="overview-media">
                    <figure class="abt_img">
                        <img
                            src="<?php echo e($project_assets['overview_img']); ?>"
                            alt="<?php echo e($project_assets['overview_alt']); ?>"
                            width="1200"
                            height="900"
                            loading="lazy"
                        >
                    </figure>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================
         4. ARCHITECTURAL FEATURES & CONNECTIVITY HIGHLIGHTS
    ================================================================= -->
    <section class="section-block section-surface-gray" id="features" aria-labelledby="features-heading">
        <div class="container">
            <div class="section-tab-row">
                <h2>Highlights</h2>
                <div class="devider" aria-hidden="true"></div>
            </div>
            <h3 class="title-heading" id="features-heading">
                Project Features &amp; Connectivity Highlights
            </h3>

            <div class="features-strip-grid">
                <?php foreach ($project_features as $feature): ?>
                    <article class="feature-row-card">
                        <span class="feature-num tabular-nums"><?php echo e($feature['number']); ?></span>
                        <div>
                            <h4><?php echo e($feature['title']); ?></h4>
                            <p><?php echo e($feature['detail']); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="connectivity-grid">
                <div class="table-grid-card">
                    <table>
                        <thead>
                            <tr>
                                <th>Key Landmark / Destination</th>
                                <th>Approx. Drive Time*</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($location_landmarks as $item): ?>
                                <tr>
                                    <td><?php echo e($item['landmark']); ?></td>
                                    <td class="tabular-nums"><strong><?php echo e($item['time']); ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="connectivity-summary-box">
                    <h4>Why Choose Gomti Nagar Extension?</h4>
                    <ul>
                        <li>Located within the integrated Shalimar OneWorld Township near Amar Shaheed Path.</li>
                        <li>4 minutes from Ekana International Cricket Stadium &amp; Phoenix Palassio Mall.</li>
                        <li>10 minutes from Medanta Hospital &amp; Lulu Mall Lucknow.</li>
                        <li>Seamless signal-free access toward Lucknow Airport (20 mins).</li>
                    </ul>
                    <p class="connectivity-note">
                        *Approximate developer-published travel times, subject to traffic conditions.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================
         5. AMENITIES SECTION (#amenities)
    ================================================================= -->
    <section class="section-block section-surface-white" id="amenities" aria-labelledby="amenities-heading">
        <div class="container">
            <div class="section-tab-row">
                <h2>Amenities</h2>
                <div class="devider" aria-hidden="true"></div>
            </div>
            <h3 class="title-heading" id="amenities-heading">
                15 Curated Lifestyle &amp; Club Facilities
            </h3>

            <div class="filter-bar" role="tablist" aria-label="Filter amenities by category">
                <button type="button" class="filter-btn is-active" data-filter="all" role="tab" aria-selected="true">All Amenities (15)</button>
                <button type="button" class="filter-btn" data-filter="wellness" role="tab" aria-selected="false">Wellness &amp; Leisure</button>
                <button type="button" class="filter-btn" data-filter="sports" role="tab" aria-selected="false">Sports &amp; Outdoors</button>
                <button type="button" class="filter-btn" data-filter="social" role="tab" aria-selected="false">Social &amp; Business</button>
                <button type="button" class="filter-btn" data-filter="security" role="tab" aria-selected="false">Security &amp; Parking</button>
            </div>

            <div class="amenities-grid" id="amenities-grid">
                <?php foreach ($amenities as $amenity): ?>
                    <article class="our_aminities_box" data-category="<?php echo e($amenity['category']); ?>">
                        <span class="amenity-icon" aria-hidden="true">
                            <?php if ($amenity['category'] === 'wellness'): ?>
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>
                                </svg>
                            <?php elseif ($amenity['category'] === 'sports'): ?>
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M3.6 9h16.8M3.6 15h16.8"/>
                                </svg>
                            <?php elseif ($amenity['category'] === 'social'): ?>
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                            <?php else: ?>
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                </svg>
                            <?php endif; ?>
                        </span>
                        <h4><?php echo e($amenity['name']); ?></h4>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ================================================================
         6. PROJECT GALLERY CAROUSEL (#gallery)
    ================================================================= -->
    <section class="section-block section-surface-gray" id="gallery" aria-labelledby="gallery-heading">
        <div class="container">
            <div class="section-tab-row">
                <h2>Gallery</h2>
                <div class="devider" aria-hidden="true"></div>
            </div>
            <h3 class="title-heading" id="gallery-heading">
                Architectural Perspectives &amp; Lifestyle Views
            </h3>

            <div class="gallery-wrapper">
                <div class="gallery-track" id="gallery-track">
                    <?php foreach ($gallery_items as $index => $item): ?>
                        <figure class="gallery-card">
                            <button
                                type="button"
                                class="gallery-trigger"
                                data-gallery-index="<?php echo (int)$index; ?>"
                                data-gallery-src="<?php echo e($item['src']); ?>"
                                data-gallery-title="<?php echo e($item['title']); ?>"
                                data-gallery-caption="<?php echo e($item['caption']); ?>"
                                aria-label="Open <?php echo e($item['title']); ?> in lightbox"
                            >
                                <img
                                    src="<?php echo e($item['src']); ?>"
                                    alt="<?php echo e($item['title']); ?> - <?php echo e($item['caption']); ?>"
                                    width="1200"
                                    height="900"
                                    loading="lazy"
                                >
                                <div class="gallery-caption-bar">
                                    <span class="gallery-title-text"><?php echo e($item['title']); ?></span>
                                    <span class="gallery-cat-badge"><?php echo e($item['category']); ?></span>
                                </div>
                            </button>
                        </figure>
                    <?php endforeach; ?>
                </div>

                <div class="gallery-controls">
                    <span class="price-disclaimer">Click any photograph to enlarge in full-screen gallery mode.</span>
                    <div class="gallery-nav-group">
                        <button type="button" class="gallery-arrow-btn" id="gallery-prev" aria-label="Previous gallery photos">
                            <img src="<?php echo e($project_assets['arrow_left']); ?>" alt="" aria-hidden="true">
                        </button>
                        <button type="button" class="gallery-arrow-btn" id="gallery-next" aria-label="Next gallery photos">
                            <img src="<?php echo e($project_assets['arrow_right']); ?>" alt="" aria-hidden="true">
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================
         7. CALL TO ACTION BANNER (.call-action)
    ================================================================= -->
    <section class="call-action" aria-label="Consultation Call to Action">
        <div class="container">
            <div class="call-action-grid">
                <div>
                    <h2>Looking for Your Dream Luxury Residence?</h2>
                    <p>Connect with our dedicated advisory team to receive priority unit availability, detailed payment plans &amp; private site visit scheduling.</p>
                    <div class="overview-actions">
                        <button
                            type="button"
                            class="btn-dark-solid js-open-modal"
                            data-modal-target="exampleModal"
                            data-enquiry-type="Request Callback"
                            data-cta-source="cta_band_enquire"
                        >
                            Enquire Now
                        </button>
                        <button
                            type="button"
                            class="btn-outline-dark js-open-modal"
                            data-modal-target="pickupModal"
                            data-enquiry-type="Schedule Site Visit"
                            data-cta-source="cta_band_visit"
                        >
                            Book Free Site Visit
                        </button>
                    </div>
                </div>

                <div class="call-action-media">
                    <img
                        src="<?php echo e($project_assets['cta_mobile']); ?>"
                        alt="Speak directly with KSMB The Royal Retreat Sales Advisor"
                        width="240"
                        height="220"
                        loading="lazy"
                    >
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================
         8. PRICE LIST & COST SHEET SECTION (#price)
    ================================================================= -->
    <section class="section-block section-surface-white" id="price" aria-labelledby="price-heading">
        <div class="container">
            <div class="section-tab-row">
                <h2>Price List</h2>
                <div class="devider" aria-hidden="true"></div>
            </div>
            <h3 class="title-heading" id="price-heading">
                Indicative Price Plan &amp; Cost Sheet
            </h3>

            <div class="price-grid">
                <div>
                    <div class="table-responsive-wrap">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>Configuration</th>
                                    <th>Carpet Area</th>
                                    <th>Indicative Price</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($configurations as $cfg): ?>
                                    <tr>
                                        <td><strong><?php echo e($cfg['title']); ?></strong></td>
                                        <td class="tabular-nums"><?php echo e($cfg['carpet_area']); ?></td>
                                        <td class="tabular-nums"><strong><?php echo e($cfg['indicative_price']); ?></strong></td>
                                        <td>
                                            <button
                                                type="button"
                                                class="btn-dark-solid js-open-modal"
                                                data-modal-target="exampleModal"
                                                data-config="<?php echo e($cfg['short_title']); ?>"
                                                data-enquiry-type="Request Price Details"
                                                data-cta-source="price_table_<?php echo e($cfg['id']); ?>"
                                            >
                                                Price Breakup
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <p class="price-disclaimer"><?php echo e($pricing_disclaimer); ?></p>
                </div>

                <div class="plan-box">
                    <img
                        src="<?php echo e($project_assets['cost_sheet']); ?>"
                        alt="KSMB The Royal Retreat Cost Sheet & Payment Schedule Preview"
                        width="600"
                        height="360"
                        loading="lazy"
                    >
                    <div class="plan-box-overlay">
                        <button
                            type="button"
                            class="plan-box-trigger js-open-modal"
                            data-modal-target="exampleModal"
                            data-enquiry-type="Request Price Details"
                            data-cta-source="cost_sheet_preview"
                        >
                            Request Complete Cost Sheet
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================
         9. FLOOR PLANS SECTION (#floor-plan)
    ================================================================= -->
    <section class="section-block section-surface-gray" id="floor-plan" aria-labelledby="floor-plans-heading">
        <div class="container">
            <div class="section-tab-row">
                <h2>Floor Plans</h2>
                <div class="devider" aria-hidden="true"></div>
            </div>
            <h3 class="title-heading" id="floor-plans-heading">
                Spacious 3 &amp; 4 BHK + Servant Unit Layouts
            </h3>

            <div class="floor-plans-grid">
                <?php foreach ($configurations as $cfg): ?>
                    <article class="floor-plan-card" id="floor-plan-<?php echo e($cfg['id']); ?>">
                        <div class="floor-plan-preview">
                            <img
                                src="<?php echo e($cfg['floor_plan_img']); ?>"
                                alt="<?php echo e($cfg['floor_plan_alt']); ?>"
                                width="1200"
                                height="800"
                                loading="lazy"
                            >
                            <div class="plan-box-overlay">
                                <button
                                    type="button"
                                    class="plan-box-trigger js-open-modal"
                                    data-modal-target="exampleModal"
                                    data-config="<?php echo e($cfg['short_title']); ?>"
                                    data-enquiry-type="Request Floor Plans"
                                    data-cta-source="floorplan_overlay_<?php echo e($cfg['id']); ?>"
                                >
                                    View <?php echo e($cfg['short_title']); ?> Plan
                                </button>
                            </div>
                        </div>

                        <div class="floor-plan-info">
                            <div>
                                <h4><?php echo e($cfg['title']); ?></h4>
                                <p class="floor-plan-meta tabular-nums">
                                    Carpet Area: <strong><?php echo e($cfg['carpet_area']); ?></strong> · Starts <?php echo e($cfg['indicative_price']); ?>
                                </p>
                            </div>
                            <button
                                type="button"
                                class="btn-outline-dark js-open-modal"
                                data-modal-target="exampleModal"
                                data-config="<?php echo e($cfg['short_title']); ?>"
                                data-enquiry-type="Request Floor Plans"
                                data-cta-source="floorplan_btn_<?php echo e($cfg['id']); ?>"
                            >
                                Request Plan
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ================================================================
         10. LOCATION MAP SECTION (#location)
    ================================================================= -->
    <section class="section-block section-surface-white" id="location" aria-labelledby="location-heading">
        <div class="container">
            <div class="section-tab-row">
                <h2>Location Map</h2>
                <div class="devider" aria-hidden="true"></div>
            </div>
            <h3 class="title-heading" id="location-heading">
                Prime Address in Shalimar OneWorld, Gomti Nagar Extension
            </h3>

            <div class="location-grid">
                <div class="location-details-box">
                    <div class="location-address-card">
                        <strong>Registered Site Address</strong>
                        <p><?php echo e($site_config['location_full']); ?></p>
                    </div>

                    <ul class="location-points">
                        <?php foreach ($location_landmarks as $item): ?>
                            <li>
                                <span><?php echo e($item['landmark']); ?></span>
                                <span class="landmark-time tabular-nums"><?php echo e($item['time']); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="overview-actions">
                        <a href="<?php echo e($site_config['map_query_url']); ?>" target="_blank" rel="noopener noreferrer" class="btn-dark-solid">
                            Open in Google Maps
                        </a>
                        <button
                            type="button"
                            class="btn-outline-dark js-open-modal"
                            data-modal-target="pickupModal"
                            data-enquiry-type="Schedule Site Visit"
                            data-cta-source="location_visit"
                        >
                            Book Site Visit
                        </button>
                    </div>
                </div>

                <div class="map-frame-box">
                    <?php if (!empty($site_config['google_maps_embed'])): ?>
                        <iframe
                            src="<?php echo e($site_config['google_maps_embed']); ?>"
                            title="Location Map - <?php echo e($site_config['project_name']); ?>"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        ></iframe>
                    <?php else: ?>
                        <div class="location-details-box">
                            <p><strong><?php echo e($site_config['project_name']); ?></strong></p>
                            <p><?php echo e($site_config['location_full']); ?></p>
                            <a href="<?php echo e($site_config['map_query_url']); ?>" target="_blank" rel="noopener noreferrer" class="btn-dark-solid">View Map</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================
         11. DEVELOPER PROFILE SECTION (#developer)
    ================================================================= -->
    <section class="section-block section-surface-gray" id="developer" aria-labelledby="developer-heading">
        <div class="container">
            <div class="section-tab-row">
                <h2>About Developer</h2>
                <div class="devider" aria-hidden="true"></div>
            </div>
            <h3 class="title-heading" id="developer-heading">
                <?php echo e($entities_config['developer']['name']); ?>
            </h3>

            <div class="developer-grid">
                <div>
                    <figure class="abt_img">
                        <img
                            src="<?php echo e($project_assets['developer_img']); ?>"
                            alt="<?php echo e($project_assets['developer_alt']); ?>"
                            width="1200"
                            height="900"
                            loading="lazy"
                        >
                    </figure>
                </div>

                <div class="overview-copy">
                    <p>
                        Backed by <strong><?php echo e($entities_config['developer']['name']); ?></strong>, KSMB The Royal Retreat draws on over seven decades of engineering, infrastructure, and large-scale civil construction excellence across India.
                    </p>

                    <div class="developer-stats-grid">
                        <div class="dev-stat-card">
                            <span class="dev-stat-num tabular-nums"><?php echo e($entities_config['developer']['experience_years']); ?></span>
                            <span class="dev-stat-label">Years Legacy</span>
                        </div>
                        <div class="dev-stat-card">
                            <span class="dev-stat-num tabular-nums"><?php echo e($entities_config['developer']['cities_count']); ?></span>
                            <span class="dev-stat-label">Cities</span>
                        </div>
                        <div class="dev-stat-card">
                            <span class="dev-stat-num tabular-nums"><?php echo e($entities_config['developer']['states_count']); ?></span>
                            <span class="dev-stat-label">States</span>
                        </div>
                        <div class="dev-stat-card">
                            <span class="dev-stat-num tabular-nums"><?php echo e($entities_config['developer']['projects_count']); ?></span>
                            <span class="dev-stat-label">Projects</span>
                        </div>
                    </div>

                    <p class="verification-footnote">
                        <?php echo e($entities_config['developer']['verification_note']); ?> · Official UP-RERA portal: <a href="<?php echo e($site_config['up_rera_url']); ?>" target="_blank" rel="noopener noreferrer" class="inline-policy-link">up-rera.in/projects</a>.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================
         12. FAQ SECTION (#faq)
    ================================================================= -->
    <section class="section-block section-surface-white" id="faq" aria-labelledby="faq-heading">
        <div class="container container-narrow">
            <div class="section-tab-row">
                <h2>FAQ</h2>
                <div class="devider" aria-hidden="true"></div>
            </div>
            <h3 class="title-heading" id="faq-heading">
                Frequently Asked Questions
            </h3>

            <div class="accordion" id="faq-accordion">
                <?php foreach ($faq_items as $idx => $faq): ?>
                    <div class="accordion-item">
                        <button
                            type="button"
                            class="accordion-trigger"
                            id="faq-btn-<?php echo (int)$idx; ?>"
                            aria-expanded="<?php echo $idx === 0 ? 'true' : 'false'; ?>"
                            aria-controls="faq-panel-<?php echo (int)$idx; ?>"
                        >
                            <span><?php echo e(($idx + 1) . '. ' . $faq['q']); ?></span>
                            <span class="accordion-icon" aria-hidden="true"></span>
                        </button>
                        <div
                            class="accordion-panel"
                            id="faq-panel-<?php echo (int)$idx; ?>"
                            role="region"
                            aria-labelledby="faq-btn-<?php echo (int)$idx; ?>"
                            <?php echo $idx === 0 ? '' : 'hidden'; ?>
                        >
                            <p><?php echo e($faq['a']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ================================================================
         13. BOTTOM ENQUIRY SECTION (#enquiry)
    ================================================================= -->
    <section class="section-block section-surface-gray" id="enquiry" aria-labelledby="enquiry-heading">
        <div class="container">
            <div class="section-tab-row">
                <h2>Contact Us</h2>
                <div class="devider" aria-hidden="true"></div>
            </div>
            <h3 class="title-heading" id="enquiry-heading">
                Schedule Your Private Site Visit &amp; Consultation
            </h3>

            <div class="contact-layout">
                <div class="contact-info-box">
                    <h3>Direct Property Advisory Desk</h3>
                    <p>Speak directly with our senior sales advisor for unit availability, official brochures, floor plans, or private site visits at Shalimar OneWorld.</p>

                    <div class="contact-channel-item">
                        <span class="contact-channel-label">Call Directly</span>
                        <a href="<?php echo e($contact_config['phone_tel']); ?>" class="contact-channel-value tabular-nums js-track-call"><?php echo e($contact_config['phone_display']); ?></a>
                    </div>

                    <div class="contact-channel-item">
                        <span class="contact-channel-label">WhatsApp Instant Support</span>
                        <a href="<?php echo e($whatsapp_href); ?>" target="_blank" rel="noopener noreferrer" class="contact-channel-value tabular-nums js-track-whatsapp"><?php echo e($contact_config['whatsapp_display']); ?></a>
                    </div>

                    <div class="contact-channel-item">
                        <span class="contact-channel-label">UP-RERA Registration</span>
                        <span class="contact-channel-value tabular-nums"><?php echo e($site_config['rera_number']); ?></span>
                    </div>

                    <div class="contact-channel-item">
                        <span class="contact-channel-label">Site Location</span>
                        <span><?php echo e($site_config['location_full']); ?></span>
                    </div>
                </div>

                <div class="contact-form-card">
                    <?php
                    render_enquiry_form([
                        'id_prefix'      => 'main',
                        'form_id'        => 'main-enquiry-form',
                        'form_location'  => 'main_section',
                        'submit_label'   => 'Request A Private Consultation',
                        'default_type'   => 'Request Brochure',
                        'default_config' => '3 BHK + Servant',
                        'compact'        => false,
                        'flash_old'      => $flashOld,
                        'flash_errors'   => $flashErrors,
                        'flash_error'    => $flashError,
                    ]);
                    ?>
                </div>
            </div>
        </div>
    </section>

</main>

<!-- ========================================================================
     GALLERY LIGHTBOX MODAL
========================================================================= -->
<div class="lightbox-modal" id="gallery-lightbox" role="dialog" aria-modal="true" aria-labelledby="lightbox-title" hidden>
    <div class="lightbox-backdrop" data-lightbox-close></div>
    <div class="lightbox-dialog">
        <button type="button" class="lightbox-close" id="lightbox-close" aria-label="Close gallery">&times;</button>
        <figure class="lightbox-figure">
            <img src="" alt="" id="lightbox-img">
            <button type="button" class="lightbox-nav-btn lightbox-nav-prev" id="lightbox-prev" aria-label="Previous image">&lsaquo;</button>
            <button type="button" class="lightbox-nav-btn lightbox-nav-next" id="lightbox-next" aria-label="Next image">&rsaquo;</button>
        </figure>
        <div class="lightbox-caption-bar">
            <div>
                <h3 class="lightbox-title" id="lightbox-title"></h3>
                <p class="lightbox-desc" id="lightbox-desc"></p>
            </div>
            <p class="lightbox-counter tabular-nums" id="lightbox-counter"></p>
        </div>
    </div>
</div>

<!-- ========================================================================
     REPLICATED 3 MODALS (Enquire Now, Download Brochure, Schedule Site Visit)
========================================================================= -->
<!-- Modal 1: Enquire Now / Price Breakup / Floor Plans -->
<div class="modal-backdrop-wrap" id="exampleModal" role="dialog" aria-modal="true" aria-labelledby="exampleModalLabel" hidden>
    <div class="modal-card">
        <button type="button" class="modal-close-btn" aria-label="Close modal">&times;</button>
        <div class="modal-grid">
            <div class="enquiry-popup-left">
                <h3 class="modal-title" id="exampleModalLabel"><?php echo e($site_config['project_name']); ?></h3>
                <p class="modal-subtitle">
                    <span>Get Priority Allotment Benefits &amp; Floor Plans</span>
                </p>
                <?php
                render_enquiry_form([
                    'id_prefix'      => 'modal',
                    'form_id'        => 'modal-enquiry-form',
                    'form_location'  => 'enquire_modal',
                    'submit_label'   => 'Get Instant Details',
                    'default_type'   => 'Request Price Details',
                    'default_config' => '3 BHK + Servant',
                    'compact'        => true,
                ]);
                ?>
            </div>
            <div class="enquiry-popup-right">
                <h4>We Assure</h4>
                <div class="assure-grid">
                    <div class="assure-item">
                        <img src="<?php echo e($project_assets['icon_callback']); ?>" alt="" width="48" height="48">
                        <p>Instant Callback</p>
                    </div>
                    <div class="assure-item">
                        <img src="<?php echo e($project_assets['icon_visit']); ?>" alt="" width="48" height="48">
                        <p>Guided Site Visit</p>
                    </div>
                    <div class="assure-item">
                        <img src="<?php echo e($project_assets['icon_price']); ?>" alt="" width="48" height="48">
                        <p>Direct Price Sheet</p>
                    </div>
                </div>
                <div class="modal-direct-phone">
                    <span>Or call our Sales Desk directly</span>
                    <a href="<?php echo e($contact_config['phone_tel']); ?>" class="js-track-call tabular-nums"><?php echo e($contact_config['phone_display']); ?></a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 2: Download Brochure -->
<div class="modal-backdrop-wrap" id="brochureModal" role="dialog" aria-modal="true" aria-labelledby="brochureModalLabel" hidden>
    <div class="modal-card">
        <button type="button" class="modal-close-btn" aria-label="Close modal">&times;</button>
        <div class="modal-grid">
            <div class="enquiry-popup-left">
                <h3 class="modal-title" id="brochureModalLabel">Request E-Brochure</h3>
                <p class="modal-subtitle">
                    <span>Receive Brochure, Floor Plans &amp; Costing Sheet</span>
                </p>
                <?php
                render_enquiry_form([
                    'id_prefix'      => 'brochure',
                    'form_id'        => 'brochure-enquiry-form',
                    'form_location'  => 'brochure_modal',
                    'submit_label'   => 'Request Brochure Now',
                    'default_type'   => 'Request Brochure',
                    'default_config' => '3 BHK + Servant',
                    'compact'        => true,
                ]);
                ?>
            </div>
            <div class="enquiry-popup-right">
                <h4>We Assure</h4>
                <div class="assure-grid">
                    <div class="assure-item">
                        <img src="<?php echo e($project_assets['icon_callback']); ?>" alt="" width="48" height="48">
                        <p>Instant Callback</p>
                    </div>
                    <div class="assure-item">
                        <img src="<?php echo e($project_assets['icon_visit']); ?>" alt="" width="48" height="48">
                        <p>Guided Site Visit</p>
                    </div>
                    <div class="assure-item">
                        <img src="<?php echo e($project_assets['icon_price']); ?>" alt="" width="48" height="48">
                        <p>Direct Price Sheet</p>
                    </div>
                </div>
                <div class="modal-direct-phone">
                    <span>WhatsApp / Direct Line</span>
                    <a href="<?php echo e($contact_config['phone_tel']); ?>" class="js-track-call tabular-nums"><?php echo e($contact_config['phone_display']); ?></a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 3: Schedule Site Visit -->
<div class="modal-backdrop-wrap" id="pickupModal" role="dialog" aria-modal="true" aria-labelledby="pickupModalLabel" hidden>
    <div class="modal-card">
        <button type="button" class="modal-close-btn" aria-label="Close modal">&times;</button>
        <div class="modal-grid">
            <div class="enquiry-popup-left">
                <h3 class="modal-title" id="pickupModalLabel">Book Guided Site Visit</h3>
                <p class="modal-subtitle">
                    <span>Experience Sample Residences &amp; Township Greens</span>
                </p>
                <?php
                render_enquiry_form([
                    'id_prefix'      => 'pickup',
                    'form_id'        => 'pickup-enquiry-form',
                    'form_location'  => 'site_visit_modal',
                    'submit_label'   => 'Confirm Site Visit',
                    'default_type'   => 'Schedule Site Visit',
                    'default_config' => '3 BHK + Servant',
                    'compact'        => true,
                ]);
                ?>
            </div>
            <div class="enquiry-popup-right">
                <h4>We Assure</h4>
                <div class="assure-grid">
                    <div class="assure-item">
                        <img src="<?php echo e($project_assets['icon_callback']); ?>" alt="" width="48" height="48">
                        <p>Instant Callback</p>
                    </div>
                    <div class="assure-item">
                        <img src="<?php echo e($project_assets['icon_visit']); ?>" alt="" width="48" height="48">
                        <p>Priority Tour</p>
                    </div>
                    <div class="assure-item">
                        <img src="<?php echo e($project_assets['icon_price']); ?>" alt="" width="48" height="48">
                        <p>Direct Price Sheet</p>
                    </div>
                </div>
                <div class="modal-direct-phone">
                    <span>Book by Phone</span>
                    <a href="<?php echo e($contact_config['phone_tel']); ?>" class="js-track-call tabular-nums"><?php echo e($contact_config['phone_display']); ?></a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
