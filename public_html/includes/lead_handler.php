<?php
/**
 * KSMB The Royal Retreat - Lead Validation, Rate Limiting & Protected Storage
 */

declare(strict_types=1);

if (basename($_SERVER['PHP_SELF'] ?? '') === 'lead_handler.php') {
    http_response_code(403);
    exit('Direct access forbidden.');
}

/**
 * Resolve client IP address safely
 */
function get_client_ip(): string
{
    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

/**
 * File-locked IP rate limiting
 */
function check_submission_rate_limit(): bool
{
    global $storage_config;

    $dir    = (string)$storage_config['ratelimit_dir'];
    $max    = (int)($storage_config['rate_limit_max'] ?? 5);
    $window = (int)($storage_config['rate_limit_window'] ?? 600);

    if (!is_dir($dir) && !@mkdir($dir, 0750, true)) {
        return true; // Fail open only if directory cannot be created
    }

    $ipHash = hash('sha256', get_client_ip());
    $file   = rtrim($dir, '/') . '/' . $ipHash . '.json';
    $now    = time();

    $fp = @fopen($file, 'c+');
    if (!$fp) {
        return true;
    }

    $allowed = true;
    if (flock($fp, LOCK_EX)) {
        $raw        = stream_get_contents($fp);
        $timestamps = $raw ? json_decode($raw, true) : [];
        if (!is_array($timestamps)) {
            $timestamps = [];
        }

        $timestamps = array_values(array_filter($timestamps, static function ($ts) use ($now, $window): bool {
            return is_int($ts) && ($now - $ts) < $window;
        }));

        if (count($timestamps) >= $max) {
            $allowed = false;
        } else {
            $timestamps[] = $now;
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, json_encode($timestamps));
            fflush($fp);
        }

        flock($fp, LOCK_UN);
    }

    fclose($fp);
    return $allowed;
}

/**
 * Detect duplicate submission within configured cooldown window
 */
function is_duplicate_submission(string $mobile, string $configuration, string $enquiryType): bool
{
    global $storage_config;
    init_secure_session();

    $window    = (int)($storage_config['duplicate_window'] ?? 900);
    $now       = time();
    $signature = hash('sha256', $mobile . '|' . $configuration . '|' . $enquiryType);

    if (isset($_SESSION['recent_submissions'][$signature])) {
        $lastTs = (int)$_SESSION['recent_submissions'][$signature];
        if (($now - $lastTs) < $window) {
            return true;
        }
    }

    // Secondary check against CSV storage in case cookies were cleared
    $csvFile = (string)$storage_config['leads_csv_file'];
    if (is_file($csvFile) && ($fp = @fopen($csvFile, 'r'))) {
        if (flock($fp, LOCK_SH)) {
            $header = fgetcsv($fp);
            while (($row = fgetcsv($fp)) !== false) {
                if (count($row) < 8) {
                    continue;
                }
                $rowTs     = strtotime((string)$row[1]);
                $rowMobile = preg_replace('/\D+/', '', (string)$row[3]);
                if (strlen($rowMobile) === 12 && strpos($rowMobile, '91') === 0) {
                    $rowMobile = substr($rowMobile, 2);
                }
                $rowCfg  = (string)$row[5];
                $rowType = (string)$row[6];

                if (
                    $rowTs !== false &&
                    ($now - $rowTs) < $window &&
                    $rowMobile === $mobile &&
                    $rowCfg === $configuration &&
                    $rowType === $enquiryType
                ) {
                    flock($fp, LOCK_UN);
                    fclose($fp);
                    return true;
                }
            }
            flock($fp, LOCK_UN);
        }
        fclose($fp);
    }

    return false;
}

function mark_submission_recorded(string $mobile, string $configuration, string $enquiryType): void
{
    init_secure_session();
    if (!isset($_SESSION['recent_submissions']) || !is_array($_SESSION['recent_submissions'])) {
        $_SESSION['recent_submissions'] = [];
    }
    $signature = hash('sha256', $mobile . '|' . $configuration . '|' . $enquiryType);
    $_SESSION['recent_submissions'][$signature] = time();
}

/**
 * Validate and normalize POST payload strictly on server
 */
function validate_enquiry_payload(array $post): array
{
    global $allowed_configurations, $allowed_enquiry_types, $allowed_timelines;

    $errors = [];

    $fullName      = sanitize_plain_text($post['full_name'] ?? '', 100);
    $mobileRaw     = sanitize_plain_text($post['mobile_number'] ?? '', 30);
    $email         = sanitize_plain_text($post['email'] ?? '', 150);
    $configuration = sanitize_plain_text($post['configuration'] ?? '', 60);
    $enquiryType   = sanitize_plain_text($post['enquiry_type'] ?? '', 60);
    $timeline      = sanitize_plain_text($post['purchase_timeline'] ?? '', 60);
    $consentRaw    = $post['consent'] ?? '';
    $formLocation  = sanitize_plain_text($post['form_location'] ?? 'landing_form', 40);

    if ($fullName === '' || mb_strlen($fullName, 'UTF-8') < 2 || !preg_match('/^[\p{L}\s.\'-]{2,100}$/u', $fullName)) {
        $errors['full_name'] = 'Please enter a valid full name (at least 2 characters).';
    }

    $normalizedMobile = normalize_indian_mobile($mobileRaw);
    if ($normalizedMobile === '') {
        $errors['mobile_number'] = 'Please enter a valid 10-digit Indian mobile number.';
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if ($configuration === '') {
        $configuration = 'Both / Need Guidance';
    } elseif (!in_array($configuration, $allowed_configurations, true)) {
        $errors['configuration'] = 'Please select a valid residence configuration.';
    }

    if ($enquiryType === '') {
        $enquiryType = 'Request Callback';
    } elseif (!in_array($enquiryType, $allowed_enquiry_types, true)) {
        $errors['enquiry_type'] = 'Please select a valid enquiry type.';
    }

    if ($timeline === '') {
        $timeline = 'Exploring Options';
    } elseif (!in_array($timeline, $allowed_timelines, true)) {
        $errors['purchase_timeline'] = 'Please select a valid purchase timeline.';
    }

    $consentAccepted = in_array(strtolower((string)$consentRaw), ['on', '1', 'true', 'yes'], true);
    if (!$consentAccepted) {
        $errors['consent'] = 'You must agree to the Privacy Policy consent before submitting.';
    }

    // Attribution: prefer explicit POST values, fallback to preserved PHP session attribution
    $sessionAttr = $_SESSION['attribution'] ?? [];
    $utmSource   = sanitize_plain_text($post['utm_source'] ?? ($sessionAttr['utm_source'] ?? ''), 150);
    $utmMedium   = sanitize_plain_text($post['utm_medium'] ?? ($sessionAttr['utm_medium'] ?? ''), 150);
    $utmCampaign = sanitize_plain_text($post['utm_campaign'] ?? ($sessionAttr['utm_campaign'] ?? ''), 150);
    $utmTerm     = sanitize_plain_text($post['utm_term'] ?? ($sessionAttr['utm_term'] ?? ''), 150);
    $utmContent  = sanitize_plain_text($post['utm_content'] ?? ($sessionAttr['utm_content'] ?? ''), 150);
    $gclid       = sanitize_plain_text($post['gclid'] ?? ($sessionAttr['gclid'] ?? ''), 180);

    $rawPageUrl = sanitize_plain_text($post['page_url'] ?? ($sessionAttr['landing_url'] ?? ''), 500);
    $landingUrl = '';
    if ($rawPageUrl !== '' && preg_match('/^https?:\/\//i', $rawPageUrl)) {
        $landingUrl = $rawPageUrl;
    } else {
        $landingUrl = get_canonical_url();
    }

    return [
        'valid'  => empty($errors),
        'errors' => $errors,
        'data'   => [
            'full_name'         => $fullName,
            'mobile'            => $normalizedMobile,
            'email'             => $email,
            'configuration'     => $configuration,
            'enquiry_type'      => $enquiryType,
            'purchase_timeline' => $timeline,
            'consent_status'    => $consentAccepted ? 'Accepted' : 'Declined',
            'utm_source'        => $utmSource,
            'utm_medium'        => $utmMedium,
            'utm_campaign'      => $utmCampaign,
            'utm_term'          => $utmTerm,
            'utm_content'       => $utmContent,
            'gclid'             => $gclid,
            'landing_url'       => $landingUrl,
            'form_location'     => $formLocation,
        ],
    ];
}

/**
 * Store verified enquiry into protected CSV file with exclusive file locking
 */
function store_lead_csv(array $lead): bool
{
    global $storage_config;

    $dir     = (string)$storage_config['leads_dir'];
    $csvFile = (string)$storage_config['leads_csv_file'];

    if (!is_dir($dir) && !@mkdir($dir, 0750, true)) {
        app_log_error('storage', 'Failed to create protected leads directory.');
        return false;
    }

    $fp = @fopen($csvFile, 'c+');
    if (!$fp) {
        app_log_error('storage', 'Unable to open leads CSV file for writing.');
        return false;
    }

    $written = false;
    if (flock($fp, LOCK_EX)) {
        $stat = fstat($fp);
        if (($stat['size'] ?? 0) === 0) {
            fputcsv($fp, [
                'Lead ID',
                'Date and Time',
                'Name',
                'Mobile',
                'Email',
                'Configuration',
                'Enquiry Type',
                'Purchase Timeline',
                'Consent Status',
                'UTM Source',
                'UTM Medium',
                'UTM Campaign',
                'UTM Term',
                'UTM Content',
                'Google Click ID (gclid)',
                'Landing Page URL',
                'Form Location',
            ]);
        } else {
            fseek($fp, 0, SEEK_END);
        }

        $row = [
            sanitize_csv_cell((string)$lead['lead_id']),
            sanitize_csv_cell((string)$lead['created_at']),
            sanitize_csv_cell((string)$lead['full_name']),
            sanitize_csv_cell((string)$lead['mobile']),
            sanitize_csv_cell((string)$lead['email']),
            sanitize_csv_cell((string)$lead['configuration']),
            sanitize_csv_cell((string)$lead['enquiry_type']),
            sanitize_csv_cell((string)$lead['purchase_timeline']),
            sanitize_csv_cell((string)$lead['consent_status']),
            sanitize_csv_cell((string)$lead['utm_source']),
            sanitize_csv_cell((string)$lead['utm_medium']),
            sanitize_csv_cell((string)$lead['utm_campaign']),
            sanitize_csv_cell((string)$lead['utm_term']),
            sanitize_csv_cell((string)$lead['utm_content']),
            sanitize_csv_cell((string)$lead['gclid']),
            sanitize_csv_cell((string)$lead['landing_url']),
            sanitize_csv_cell((string)$lead['form_location']),
        ];

        $written = fputcsv($fp, $row) !== false;
        fflush($fp);
        flock($fp, LOCK_UN);
    }

    fclose($fp);
    @chmod($csvFile, 0640);
    return $written;
}

/**
 * Optional MySQL PDO persistence (active only if db_enabled = true in config.php)
 */
function store_lead_db(array $lead): bool
{
    global $storage_config;
    if (empty($storage_config['db_enabled'])) {
        return true;
    }

    try {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            $storage_config['db_host'],
            $storage_config['db_name']
        );
        $pdo = new PDO($dsn, $storage_config['db_user'], $storage_config['db_pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);

        $stmt = $pdo->prepare(
            'INSERT INTO royal_retreat_leads
            (lead_id, created_at, full_name, mobile, email, configuration, enquiry_type, purchase_timeline, consent_status, utm_source, utm_medium, utm_campaign, utm_term, utm_content, gclid, landing_url, form_location)
            VALUES
            (:lead_id, :created_at, :full_name, :mobile, :email, :configuration, :enquiry_type, :purchase_timeline, :consent_status, :utm_source, :utm_medium, :utm_campaign, :utm_term, :utm_content, :gclid, :landing_url, :form_location)'
        );

        return $stmt->execute([
            ':lead_id'           => $lead['lead_id'],
            ':created_at'        => $lead['created_at'],
            ':full_name'         => $lead['full_name'],
            ':mobile'            => $lead['mobile'],
            ':email'             => $lead['email'],
            ':configuration'     => $lead['configuration'],
            ':enquiry_type'      => $lead['enquiry_type'],
            ':purchase_timeline' => $lead['purchase_timeline'],
            ':consent_status'    => $lead['consent_status'],
            ':utm_source'        => $lead['utm_source'],
            ':utm_medium'        => $lead['utm_medium'],
            ':utm_campaign'      => $lead['utm_campaign'],
            ':utm_term'          => $lead['utm_term'],
            ':utm_content'       => $lead['utm_content'],
            ':gclid'             => $lead['gclid'],
            ':landing_url'       => $lead['landing_url'],
            ':form_location'     => $lead['form_location'],
        ]);
    } catch (Throwable $ex) {
        app_log_error('database', $ex->getMessage());
        return false;
    }
}
