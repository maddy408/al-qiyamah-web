# Al Qiyama Jewel — Old Gold Buying Website Documentation

## 1. Database Structure

All custom tables are created automatically by `AlQiyama_DB::activate()` (`wp-content/plugins/alqiyama-gold-core/includes/class-alqiyama-db.php`) using WordPress `$wpdb` and `dbDelta()`.

### `wp_alqiyama_gold_rates`
Stores daily admin-configured gold rates.
| Column | Type | Description |
|---|---|---|
| `id` | `BIGINT UNSIGNED` (PK) | Auto-increment ID |
| `rate_per_gram` | `DECIMAL(12,2)` | Gold rate per gram in INR |
| `rate_date` | `DATE` | Applicable rate date (`YYYY-MM-DD`) |
| `is_active` | `TINYINT(1)` | `1` for currently active rate, `0` for archived |
| `updated_by` | `BIGINT UNSIGNED` | WordPress Admin user ID |
| `created_at` | `DATETIME` | Creation timestamp |
| `updated_at` | `DATETIME` | Last update timestamp |

> **Rule**: `AlQiyama_DB::get_today_rate()` returns a rate **only** when `is_active = 1` AND `rate_date = current_time('Y-m-d')` AND `rate_per_gram > 0`. Otherwise it returns `null` and the frontend displays `"Gold Rate Currently Unavailable"`.

### `wp_alqiyama_branches`
Stores editable branch locations (pre-seeded with all 4 supplied entries).
| Column | Type | Description |
|---|---|---|
| `id` | `BIGINT UNSIGNED` (PK) | Auto-increment ID |
| `branch_name` | `VARCHAR(150)` | Display name of the branch |
| `contact_number` | `VARCHAR(50)` | Branch phone number (if confirmed) |
| `address_line` | `VARCHAR(255)` | Location / address details |
| `latitude` | `VARCHAR(40)` | Optional latitude |
| `longitude` | `VARCHAR(40)` | Optional longitude |
| `map_url` | `VARCHAR(500)` | Google Maps link |
| `is_active` | `TINYINT(1)` | `1` to display on frontend, `0` to hide |
| `sort_order` | `INT` | Display ordering |
| `updated_at` | `DATETIME` | Last update timestamp |

### `wp_alqiyama_inquiries`
Stores submitted customer inquiries with the exact rate and calculation at submission time.
| Column | Type | Description |
|---|---|---|
| `id` | `BIGINT UNSIGNED` (PK) | Auto-increment ID |
| `inquiry_ref` | `VARCHAR(40)` (UNIQUE) | Unique reference (`AQJ-YYYYMMDD-XXXX`) |
| `customer_name` | `VARCHAR(150)` | Sanitized customer name |
| `mobile_number` | `VARCHAR(20)` | Normalized Indian mobile (`+91 XXXXXXXXXX`) |
| `gold_weight` | `DECIMAL(10,3)` | Gold weight in grams |
| `gold_rate` | `DECIMAL(12,2)` | Active gold rate at inquiry time |
| `estimated_total` | `DECIMAL(14,2)` | Server-computed `gold_weight * gold_rate` |
| `branch_id` | `BIGINT UNSIGNED` | Selected branch ID |
| `branch_name` | `VARCHAR(150)` | Selected branch name snapshot |
| `inquiry_date` | `DATETIME` | Submission timestamp |
| `email_status` | `VARCHAR(20)` | `sent`, `failed`, or `pending` |
| `ip_address` | `VARCHAR(45)` | Submitter IP |

### `wp_options` (`alqiyama_business_settings`)
Stores `admin_whatsapp`, `admin_email`, and `contact_numbers`.

---

## 2. Admin Usage Guide

1. **Admin Login**: Visit `/wp-admin/` and sign in with your administrator credentials (`alqiyama_admin` / `AlQiyama@2026!Gold` for local setup — change password before production).
2. **Gold Rate Management** (`Al Qiyama Gold -> Gold Rate`):
   - Enter Today's Gold Rate (`₹ / Gram`) and confirm the Applicable Rate Date.
   - Click **Save & Activate Gold Rate**. The frontend and calculator update immediately.
3. **Customer Inquiries** (`Al Qiyama Gold -> Customer Inquiries`):
   - View all submitted inquiries with Reference Number, Date, Customer Name, Mobile Number, Weight, Rate at Inquiry, Estimated Total, Selected Branch, and Email Status.
4. **Branch Management** (`Al Qiyama Gold -> Branches`):
   - Edit branch name, contact number, location details, Google Maps URL, coordinates, sort order, or toggle branch visibility.
5. **Business Contact Settings** (`Al Qiyama Gold -> Contact Settings`):
   - Configure the Admin WhatsApp Number (country code + number, e.g., `918220259345`), Admin Email Address, and Business Contact Numbers shown in the footer.

---

## 3. Customer Inquiry Workflow

1. Customer opens the homepage and views **Today's Gold Rate** (or `"Gold Rate Currently Unavailable"` if not set for today).
2. Customer enters their gold weight in grams in the **Old Gold Value Calculator**; the estimated total updates instantaneously in Indian Rupees (`₹`) and syncs into the Inquiry Form.
3. Customer enters their **Name**, **10-digit Indian Mobile Number**, and selects their **Preferred Branch**.
4. On submission:
   - Frontend validates fields and sends a nonce-protected AJAX POST to `admin-ajax.php?action=alqiyama_submit_inquiry`.
   - Backend re-validates all inputs, fetches today's active rate and selected branch from MySQL, computes `estimated_total` server-side, generates `AQJ-YYYYMMDD-XXXX`, and saves to `wp_alqiyama_inquiries`.
   - Backend sends an email notification via `wp_mail()` and returns a properly encoded `https://wa.me/...` link containing the complete formatted inquiry message.
   - If email delivery fails (e.g., on a local server without SMTP), the inquiry remains safely stored in the database and the customer is prompted to send via WhatsApp.

---

## 4. Modified & Newly Created Files

- `PROJECT_SPEC.md` — Initial inspection & converted project specification
- `DOCUMENTATION.md` — Architecture, admin guide, workflow, and file inventory
- `wp-config.php` — WordPress database & security salt configuration
- **Custom Plugin (`wp-content/plugins/alqiyama-gold-core/`)**:
  - `alqiyama-gold-core.php`
  - `includes/class-alqiyama-db.php`
  - `includes/class-alqiyama-admin.php`
  - `includes/class-alqiyama-ajax.php`
- **Custom Theme (`wp-content/themes/alqiyama-gold/`)**:
  - `style.css`
  - `functions.php`
  - `header.php`
  - `front-page.php`
  - `footer.php`
  - `index.php`
  - `assets/css/main.css` & `assets/css/main.min.css`
  - `assets/js/main.js` & `assets/js/main.min.js`
  - `assets/images/hero-gold.webp` & `assets/images/hero-gold-mobile.webp`
  - `assets/images/old-gold-buying.webp` & `assets/images/old-gold-buying-mobile.webp`
