<?php
/**
 * KSMB The Royal Retreat - Enquiry Form Submission Endpoint
 * Supports both Fetch/AJAX JSON responses and standard progressive POST redirects.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/lead_handler.php';
require_once dirname(__DIR__) . '/includes/mailer.php';

init_secure_session();
send_security_headers();

$isAjax = (
    strtolower((string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest' ||
    strpos(strtolower((string)($_SERVER['HTTP_ACCEPT'] ?? '')), 'application/json') !== false
);

function respond_enquiry(bool $isAjax, int $statusCode, array $payload, string $redirectPath = '../index.php#enquiry'): void
{
    if ($isAjax) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($payload);
        exit;
    }

    if ($statusCode >= 200 && $statusCode < 300) {
        header('Location: ../thank-you.php', true, 303);
        exit;
    }

    $_SESSION['form_flash_error'] = $payload['message'] ?? 'Unable to submit enquiry. Please review your details.';
    $_SESSION['form_flash_errors'] = $payload['errors'] ?? [];
    if (!empty($payload['old'])) {
        $_SESSION['form_flash_old'] = $payload['old'];
    }
    header('Location: ' . $redirectPath, true, 303);
    exit;
}

if (strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET')) !== 'POST') {
    respond_enquiry($isAjax, 405, [
        'success' => false,
        'message' => 'Method not allowed.',
    ]);
}

// 1. CSRF Token Verification
if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    respond_enquiry($isAjax, 403, [
        'success' => false,
        'message' => 'Your session expired. Please refresh the page and submit again.',
    ]);
}

// 2. Honeypot Anti-Spam Check
$honeypot = trim((string)($_POST['company_website'] ?? ''));
if ($honeypot !== '') {
    app_log_error('spam', 'Honeypot triggered from IP hash ' . hash('sha256', get_client_ip()));
    respond_enquiry($isAjax, 400, [
        'success' => false,
        'message' => 'Unable to process your submission. Please try again or call our advisory desk.',
    ]);
}

// 3. Rate Limiting Check
if (!check_submission_rate_limit()) {
    respond_enquiry($isAjax, 429, [
        'success' => false,
        'message' => 'Too many enquiry attempts in a short period. Please wait a few minutes or call ' . $contact_config['phone_display'] . '.',
    ]);
}

// 4. Server-Side Input Validation
$validation = validate_enquiry_payload($_POST);
if (!$validation['valid']) {
    respond_enquiry($isAjax, 422, [
        'success' => false,
        'message' => 'Please check the highlighted fields and try again.',
        'errors'  => $validation['errors'],
        'old'     => [
            'full_name'         => sanitize_plain_text($_POST['full_name'] ?? '', 100),
            'mobile_number'     => sanitize_plain_text($_POST['mobile_number'] ?? '', 30),
            'email'             => sanitize_plain_text($_POST['email'] ?? '', 150),
            'configuration'     => sanitize_plain_text($_POST['configuration'] ?? '', 60),
            'enquiry_type'      => sanitize_plain_text($_POST['enquiry_type'] ?? '', 60),
            'purchase_timeline' => sanitize_plain_text($_POST['purchase_timeline'] ?? '', 60),
        ],
    ]);
}

$clean = $validation['data'];

// 5. Duplicate Submission Protection
if (is_duplicate_submission($clean['mobile'], $clean['configuration'], $clean['enquiry_type'])) {
    respond_enquiry($isAjax, 409, [
        'success' => false,
        'message' => 'We have already received your enquiry for this configuration. Our advisor will contact you shortly, or you may call ' . $contact_config['phone_display'] . ' directly.',
    ]);
}

// 6. Generate Lead Record & Persist to Protected CSV (+ Optional DB)
date_default_timezone_set('Asia/Kolkata');
$leadId = 'KSMB-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
$lead   = array_merge($clean, [
    'lead_id'    => $leadId,
    'created_at' => date('Y-m-d H:i:s T'),
]);

$csvSaved = store_lead_csv($lead);
$dbSaved  = store_lead_db($lead);

if (!$csvSaved && !$dbSaved) {
    respond_enquiry($isAjax, 500, [
        'success' => false,
        'message' => 'We could not record your enquiry due to a temporary server issue. Please call ' . $contact_config['phone_display'] . ' directly.',
    ]);
}

mark_submission_recorded($lead['mobile'], $lead['configuration'], $lead['enquiry_type']);

// 7. Attempt Email Notification (Honest status - never falsely claims delivery if unconfigured)
$emailResult = send_enquiry_notification($lead);

// 8. Store Non-PII + Safe Context in Session for Thank-You Page & Single-Fire Conversion Tracking
$_SESSION['last_lead'] = [
    'lead_id'           => $lead['lead_id'],
    'first_name'        => strtok($lead['full_name'], ' ') ?: $lead['full_name'],
    'configuration'     => $lead['configuration'],
    'enquiry_type'      => $lead['enquiry_type'],
    'purchase_timeline' => $lead['purchase_timeline'],
    'submitted_at'      => $lead['created_at'],
    'email_status'      => $emailResult['status'],
    'conversion_fired'  => false,
];

// Rotate CSRF token after successful mutation
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

respond_enquiry($isAjax, 200, [
    'success'      => true,
    'lead_id'      => $lead['lead_id'],
    'redirect_url' => 'thank-you.php',
    'email_status' => $emailResult['status'],
    'message'      => 'Thank you for your interest in KSMB The Royal Retreat. Our property advisor will connect with you shortly.',
]);
