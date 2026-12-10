<?php
require_once __DIR__ . '/includes/config.php';

init_secure_session();
send_security_headers();

$is_home          = false;
$page_noindex     = true;
$page_path        = 'thank-you.php';
$page_title       = 'Thank You | ' . $site_config['project_name'];
$page_description = 'Enquiry confirmation for ' . $site_config['project_name'] . ', Lucknow.';

$leadContext = $_SESSION['last_lead'] ?? null;
$shouldFireConversion = false;
$conversionEventType  = '';

if (is_array($leadContext) && empty($leadContext['conversion_fired'])) {
    $shouldFireConversion = true;
    $_SESSION['last_lead']['conversion_fired'] = true;

    $etype = (string)($leadContext['enquiry_type'] ?? '');
    if ($etype === 'Request Brochure') {
        $conversionEventType = 'brochure_request';
    } elseif ($etype === 'Request Floor Plans') {
        $conversionEventType = 'floor_plan_request';
    } elseif ($etype === 'Schedule Site Visit') {
        $conversionEventType = 'site_visit_request';
    }
}

require_once __DIR__ . '/includes/header.php';
$whatsapp_href = $contact_config['whatsapp_url'] . '?text=' . rawurlencode($contact_config['whatsapp_prefill']);
?>

<main id="main-content" class="legal-page">
    <section class="legal-hero">
        <div class="container container-narrow">
            <p class="section-kicker section-kicker-gold">Private Consultation</p>
            <h1 class="legal-title">
                <?php echo $leadContext ? 'Enquiry Confirmed' : 'Advisory Consultation Desk'; ?>
            </h1>
            <p class="legal-meta">
                <?php echo e($site_config['project_name']); ?> · <?php echo e($site_config['location_short']); ?>
            </p>
        </div>
    </section>

    <section class="section section-white">
        <div class="container container-narrow">
            <div class="thank-you-card">
                <?php if ($leadContext): ?>
                    <p class="thank-you-message">
                        Thank you for your interest in KSMB The Royal Retreat. Our property advisor will connect with you shortly.
                    </p>

                    <dl class="thank-you-summary">
                        <div class="spec-pair">
                            <dt>Reference ID</dt>
                            <dd class="tabular-nums"><?php echo e((string)$leadContext['lead_id']); ?></dd>
                        </div>
                        <div class="spec-pair">
                            <dt>Applicant</dt>
                            <dd><?php echo e((string)$leadContext['first_name']); ?></dd>
                        </div>
                        <div class="spec-pair">
                            <dt>Preferred Configuration</dt>
                            <dd><?php echo e((string)$leadContext['configuration']); ?></dd>
                        </div>
                        <div class="spec-pair">
                            <dt>Enquiry Type</dt>
                            <dd><?php echo e((string)$leadContext['enquiry_type']); ?></dd>
                        </div>
                        <div class="spec-pair">
                            <dt>Purchase Timeline</dt>
                            <dd><?php echo e((string)$leadContext['purchase_timeline']); ?></dd>
                        </div>
                        <div class="spec-pair">
                            <dt>Recorded At</dt>
                            <dd class="tabular-nums"><?php echo e((string)$leadContext['submitted_at']); ?></dd>
                        </div>
                    </dl>
                <?php else: ?>
                    <p class="thank-you-message">
                        To request the official brochure, floor plans, indicative pricing, or a guided site visit for KSMB The Royal Retreat, please submit your enquiry on our project page or connect with our advisory desk directly.
                    </p>
                <?php endif; ?>

                <div class="thank-you-actions">
                    <a href="<?php echo e($contact_config['phone_tel']); ?>" class="btn btn-gold js-track-call">
                        CALL <?php echo e($contact_config['phone_display']); ?>
                    </a>
                    <a href="<?php echo e($whatsapp_href); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-navy js-track-whatsapp">
                        WHATSAPP ADVISORY
                    </a>
                    <a href="index.php" class="btn btn-outline-navy">
                        RETURN TO PROJECT HOME
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php if ($shouldFireConversion): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.RoyalRetreatTracking) {
        return;
    }
    var meta = {
        lead_id: <?php echo json_encode((string)$leadContext['lead_id']); ?>,
        configuration: <?php echo json_encode((string)$leadContext['configuration']); ?>,
        enquiry_type: <?php echo json_encode((string)$leadContext['enquiry_type']); ?>
    };

    // Fire primary conversion ONLY once after verified server-side submission (Zero PII)
    window.RoyalRetreatTracking.trackConversion('lead_form_submit', meta);

    <?php if ($conversionEventType !== ''): ?>
    window.RoyalRetreatTracking.trackEvent(<?php echo json_encode($conversionEventType); ?>, meta);
    <?php endif; ?>
});
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
