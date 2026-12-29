# Project Specification: Al Qiyama Jewel — Premium Old Gold Buying Website (WordPress)

## 0. Initial Environment & Workspace Inspection

- **Workspace Path**: `e:\al qiyama jewel` — currently empty (no pre-existing WordPress files or database).
- **PHP Runtime**: PHP 8.5.11 (`C:\php\php.exe`) with `mysqli`, `pdo_mysql`, `sqlite3`, `pdo_sqlite`, `gd`, `curl`, `mbstring`, `openssl`, `zip`, `zlib`.
- **Local Server Environment**: XAMPP detected at `C:\xampp` (`htdocs` contains only default XAMPP files; `mysqld` and `httpd` are not currently running).
- **Database Note**: No existing WordPress project or database was found in the workspace. A fresh WordPress core installation + custom theme (`alqiyama-gold`) + custom functionality plugin (`alqiyama-gold-core`) will be set up in `e:\al qiyama jewel` (with MySQL/MariaDB or SQLite database integration for local testing and full MySQL/WordPress `$wpdb` compatibility).

---

## 1. Project Objective

Build a premium, modern, luxury-looking **Old Gold Buying Website** using WordPress.

The business purchases old gold from customers. Customers must be able to:
- View today's gold rate.
- Enter their gold weight in grams.
- Instantly calculate the estimated total amount.
- Enter their name and mobile number.
- Select their preferred branch.
- Submit their old gold selling inquiry.
- Send their inquiry details to the admin through WhatsApp and Email.

> **Important Scope Constraint**: This is **NOT** an e-commerce website. Do **not** create shopping carts, online payments, product checkout, or unrelated modules.

---

## 2. Design Requirements

Create a premium luxury jewellery website tailored to an Indian gold jewellery business:
- **Colour Palette**: Premium black (`#0A0A0A`, `#121212`, `#1A1A1A`) and metallic gold (`#D4AF37`, `#F3E5AB`, `#AA8220`).
- **Typography**: Elegant gold/luxury serif display typography paired with clean modern sans-serif body text.
- **Visuals**: Luxury jewellery photography, old gold purchasing visual, gold weighing scale (*Tharasu*) visual with lightweight CSS/SVG balance-scale animation.
- **UX & Motion**: Smooth scrolling, subtle lightweight CSS animations, elegant hover effects, responsive mobile navigation. Avoid heavy animation libraries or video backgrounds.

### Required Visual Sections
1. Luxury gold jewellery hero banner
2. Old gold purchasing visual
3. Gold weighing scale / *Tharasu* visual (smooth CSS/SVG balance-scale movement)
4. Gold rate calculator
5. How to sell old gold section (step-by-step process)
6. Our branches section
7. Contact and footer section

---

## 3. Homepage Requirements

- Professional logo and navigation (desktop + mobile drawer)
- Hero banner with main heading: **"Sell Your Old Gold With Confidence"**
- Supporting text about transparent gold valuation
- Primary CTAs: **"Check Today's Gold Rate"** and **"Calculate Your Gold Value"**
- Gold weighing scale (*Tharasu*) CSS/SVG animation
- Old gold buying process steps
- Branch location cards
- Contact information and professional footer

---

## 4. Today's Gold Rate — Dynamic Admin Control

Admin-only Gold Rate Management section in WordPress Admin:
- Secure login (WordPress admin authentication + capability checks + nonce validation)
- Update today's gold rate per gram
- Save & edit the rate whenever necessary
- Set the applicable rate date
- View the currently active rate

### Rules
- Stored in the WordPress database (never hardcoded in frontend).
- Customer frontend and calculator automatically use the latest saved active rate.
- If today's rate is not configured, clearly display **"Gold Rate Currently Unavailable"** — never display an invented or outdated rate as today's rate.

---

## 5. Gold Calculator

Display:
```text
TODAY'S GOLD RATE
₹[Admin Updated Rate] / Gram
```

- **Input**: Enter Gold Weight (in grams) — supports decimal values, validated on input.
- **Formula**: `Estimated Total = Today's Gold Rate × Entered Gold Weight`
- **Formatting**: Indian Rupees (`₹` with Indian numbering format, e.g., `₹1,40,000`).
- **Behavior**: Instant client-side calculation without page refresh; customers cannot edit the gold rate.
- **Disclaimer**: Clearly explain that the final purchase amount will be confirmed after physical gold inspection and verification at the selected branch.
- Do not introduce extra purity or deduction calculators.

---

## 6. Customer Inquiry Form

### Required Fields
1. Customer Name
2. Mobile Number (Indian mobile number validation: 10 digits starting with 6–9, optional `+91` prefix)
3. Gold Weight (grams) — auto-populated from calculator
4. Today's Gold Rate — auto-populated from active DB rate (read-only)
5. Estimated Total Amount — auto-populated from calculator (read-only)
6. Selected Branch — dropdown of active branches

### On Submission
- Save inquiry in WordPress database (`wp_alqiyama_inquiries` table) with unique inquiry reference (e.g., `AQJ-YYYYMMDD-XXXX`), preserving the exact gold rate and calculation used at submission time.
- Send inquiry notification to configured admin email via server-side `wp_mail()`.
- Display success message with inquiry reference and a properly encoded **WhatsApp Inquiry** button/link to the configured admin WhatsApp number.
- If email delivery fails, preserve the saved inquiry and show an appropriate notice.
- Never expose admin credentials or private configuration in frontend JavaScript.

### WhatsApp Message Format
```text
OLD GOLD BUYING INQUIRY

Customer Name: [Name]
Mobile Number: [Phone]
Gold Weight: [Grams]
Today's Gold Rate: ₹[Rate]
Estimated Total: ₹[Amount]
Selected Branch: [Branch]
Inquiry Date: [Date]
Inquiry Reference: [Reference Number]
```

---

## 7. Branch Management

Preserve all **four** supplied location entries separately and make them editable from WordPress Admin (name, contact number, map URL, location/address details, latitude/longitude, enable/disable display):

| # | Branch Name | Coordinates | Google Maps Link | Supplied Phone |
|---|---|---|---|---|
| 1 | **SURANDAI** | — | `https://maps.app.goo.gl/o6k54skZHcGVZuUGA?g_st=awb` | `+91 4633 299 155` |
| 2 | **SANKARANKOVIL** | `9.169568, 77.535449` | `https://www.google.com/maps?q=9.169568,77.535449` | *(unassigned until confirmed)* |
| 3 | **KADAYANALLUR MAIN BRANCH** | `9.0838548, 77.3464964` | `https://www.google.com/maps?q=9.0838548,77.3464964` | *(unassigned until confirmed)* |
| 4 | **ALM BRANCH** | `8.8665655, 77.4936297` | `https://www.google.com/maps?q=8.8665655,77.4936297` | `4633 292 945` |

**Additional Supplied Contact Numbers** (displayed in general business contact section / editable in Business Contact Settings):
- `8220259345`
- `9342183447`
- ALM Branch No: `4633 292 945`

Each branch card includes:
- Branch name
- Branch contact number (if configured)
- Branch address/location
- Google Maps location / **Get Directions** button
- **Contact** button

---

## 8. Admin Dashboard

Clean, focused WordPress Admin menu (**Al Qiyama Gold**) with 4 sections only:
1. **Gold Rate Management**: Update today's rate, set rate date, save/edit, view active rate & recent history.
2. **Customer Inquiries**: View all inquiries (name, mobile, weight, rate at inquiry time, estimated total, selected branch, inquiry date, inquiry reference).
3. **Branch Management**: Edit branch name, contact number, map URL, location details, enable/disable display.
4. **Business Contact Settings**: Admin WhatsApp number, admin email address, business contact numbers.

---

## 9. WordPress Technical Architecture & Security

- **Custom Theme**: `wp-content/themes/alqiyama-gold` (lightweight HTML5, modern CSS, vanilla JS, no heavy page builders).
- **Custom Plugin**: `wp-content/plugins/alqiyama-gold-core` (database tables, admin pages, REST/AJAX inquiry handler, security, email & WhatsApp link generation).
- **Security**:
  - Nonce verification (`wp_nonce_field` / `check_admin_referer` / `check_ajax_referer`)
  - Capability checks (`manage_options`)
  - Input sanitization (`sanitize_text_field`, `sanitize_email`, `esc_url_raw`, `floatval`)
  - Output escaping (`esc_html`, `esc_attr`, `esc_url`)
  - Prepared SQL statements (`$wpdb->prepare`)
- **Performance**: Optimized WebP/SVG assets, lazy loading, minified CSS/JS, mobile-first layout, SEO-friendly semantic HTML.

---

## 10. Deliverables & Verification Plan

1. Complete WordPress implementation (core + custom theme + custom plugin + luxury visual assets)
2. Database structure documentation
3. Admin usage documentation
4. Customer inquiry workflow documentation
5. End-to-end testing report (admin login, rate update, calculator sync, validation, inquiry DB save, WhatsApp link, email handling, branch maps, responsive layout)
6. List of modified and newly created files
