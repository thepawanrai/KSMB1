# KSMB The Royal Retreat - Production PHP Website (Hostinger Deployment Guide)

Pure **PHP, HTML5, CSS3, and Vanilla JavaScript** landing page and lead-capture backend built for **KSMB The Royal Retreat** (`GH-07, Shalimar OneWorld Township, Gomti Nagar Extension, Lucknow, Uttar Pradesh – 226010`).

Zero Node.js, npm, Composer, Vite, or framework dependencies are required.

---

## 1. How to Upload to Hostinger

1. Log in to **Hostinger hPanel** → **Files** → **File Manager** (or connect via FTP/SFTP).
2. Open your domain's `public_html` directory.
3. Upload **the entire contents inside `/public_html`** directly into your Hostinger `public_html` root so that `index.php`, `thank-you.php`, `.htaccess`, `api/`, `includes/`, `storage/`, and `assets/` sit at the top level of `public_html/`.
4. Ensure PHP version **8.1 or 8.2** is selected in **hPanel → Advanced → PHP Configuration**.
5. Confirm directory permissions: `storage/` should be writable by PHP (`0750` or `0755`), while `.htaccess` blocks all direct browser access to `storage/` and `includes/`.

---

## 2. How to Configure the Business Email

Open `/includes/config.php` and update `$contact_config`:

```php
'business_email'  => 'your-actual-inbox@yourdomain.com',
'mail_from_email' => 'noreply@yourdomain.com', // Must match your Hostinger domain
```

- **Important**: By default, `business_email` is intentionally blank so no fake address is used. If `business_email` is empty, leads are still safely saved to CSV, and email delivery accurately reports `not_configured` internally rather than pretending delivery succeeded.
- **Recommended on Hostinger (SMTP)**: Create an email account in Hostinger hPanel (e.g., `noreply@yourdomain.com`), set `$smtp_config['enabled'] = true;` in `/includes/config.php`, and enter `smtp.hostinger.com`, port `465` (`ssl`), and your mailbox credentials. No Composer packages are needed-`includes/mailer.php` includes a native PHP socket SMTP client.

---

## 3. How to Configure Google Ads Tracking

Open `/includes/config.php` and update `$tracking_config`:

```php
'google_ads_conversion_id'    => 'AW-XXXXXXXXXX',
'google_ads_conversion_label' => 'AbCdEfGhIjKlMnOpQrSt',
```

- Conversion events are fired **only on `/thank-you.php`** after verified server-side persistence, and guarded by `$_SESSION['last_lead']['conversion_fired']` so refreshing `/thank-you.php` **never** fires duplicate conversions.
- No PII (names, mobile numbers, or emails) is ever sent to Google Ads or Google Analytics.
- Alternatively, configure `gtm_container_id` (`GTM-XXXXXXX`) if managing Google Ads tags through Google Tag Manager.

---

## 4. How to Configure GA4

Open `/includes/config.php` and set your GA4 Measurement ID:

```php
'ga4_measurement_id' => 'G-XXXXXXXXXX',
```

The following non-PII events are automatically wired:
- `lead_form_submit` (on confirmed server submission via `thank-you.php`)
- `brochure_request` / `floor_plan_request` / `site_visit_request` (when matching `enquiry_type` is confirmed)
- `phone_call_click` (clicks on `tel:+919235621921`)
- `whatsapp_click` (clicks on `https://wa.me/919235621921`)

---

## 5. How to Test the Enquiry Form

1. Visit your live domain with sample campaign parameters:
   `https://yourdomain.com/?utm_source=google&utm_medium=cpc&utm_campaign=royal_retreat_test&gclid=test123`
2. Test validation errors (empty name, invalid 10-digit mobile, unchecked consent).
3. Submit a valid enquiry using either the hero form or main enquiry form.
4. Confirm redirect to `/thank-you.php` displaying your Reference ID and enquiry context.
5. Refresh `/thank-you.php` and verify no duplicate lead row or duplicate conversion event fires.
6. Attempt direct browser access to `https://yourdomain.com/storage/leads/enquiries.csv` - verify Apache returns **403 Forbidden**.

---

## 6. Where Leads Are Stored

- Leads are stored in **`/storage/leads/enquiries.csv`** using exclusive file locking (`LOCK_EX`), formula-injection neutralization, and Apache `.htaccess` + `index.php` 403 protection.
- Download `enquiries.csv` securely via **Hostinger File Manager** or **SFTP**.
- **Optional MySQL Database**: To also persist leads to MySQL, create a table matching the columns in `includes/lead_handler.php` (`store_lead_db()`) and set `$storage_config['db_enabled'] = true` with your Hostinger DB credentials in `/includes/config.php`.

---

## 7. How to Replace or Update Project Images

The project includes WebP architectural renders (`assets/images/hero/slider-1.webp`, `about.webp`, `logo.webp`, `favicon.webp`, `mobile.webp`, and `assets/images/gallery/gallery-1.webp` through `gallery-3.webp`), costing sheet preview (`assets/images/floor-plans/costing.jpeg`), UI icons, and floor-plan schematic plates in `/assets/images/floor-plans/`.
1. Upload any updated WebP/JPG project renders or dimensioned floor plans into the matching subfolder.
2. Update the image filenames in `/includes/config.php` under `$project_assets`, `$configurations`, and `$gallery_items` (and ensure `$site_config['og_image_path']` points to your preferred `1200×630` JPG/PNG/WebP render).

---

## 8. How to Update Prices & Project Details

Edit `/includes/config.php`:
- **Configurations & Pricing**: Update `$configurations['3bhk']` and `$configurations['4bhk']`.
- **Specifications & Verification Flags**: Update `$project_specs` (`total_apartments`, `land_area`, `floors`, `blocks_structure`, `launch_date`, `possession_date`).
- **Contact Phone / WhatsApp**: Update `$contact_config` (`phone_display`, `phone_tel`, `whatsapp_url`).
- **Marketing Partner Identity**: Update `$entities_config['marketing_partner']`.

---

## 9. How to Configure the Canonical Domain

1. In `/includes/config.php`, set:
   ```php
   'canonical_base_url' => 'https://yourdomain.com',
   ```
2. Update `https://yourdomain.com` inside `/sitemap.xml` and `/robots.txt`.

---

## 10. How to Enable HTTPS

1. In **Hostinger hPanel → Security → SSL**, install/enable Free SSL (Let's Encrypt) for your domain.
2. Open `/public_html/.htaccess` and uncomment lines 8–13 (`RewriteEngine On` → `RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]`) to enforce HTTPS across all traffic.
