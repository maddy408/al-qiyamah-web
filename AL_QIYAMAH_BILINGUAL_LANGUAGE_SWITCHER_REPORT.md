# AL QIYAMAH GOLD — BILINGUAL LANGUAGE SWITCHER REPORT

**Date:** 2026-12-29  
**Project Path:** `E:\al qiyama jewel`  
**Local URL:** `http://127.0.0.1:8080/`  

---

## 1. Translation Architecture Implemented

- **Centralized Dictionary (`AlQiyama_I18n`):** Created `wp-content/plugins/alqiyama-gold-core/includes/class-alqiyama-i18n.php` containing separate `'en'` and `'ta'` dictionaries, branch name/address translation maps (`SURANDAI` ↔ `சுரண்டை`, `SANKARANKOVIL` ↔ `சங்கரன்கோவில்`, `ALANGULAM BRANCH` ↔ `ஆலங்குளம் கிளை`, `KADAYANALLUR MAIN BRANCH` ↔ `கடையநல்லூர் முதன்மைக் கிளை`), and `AlQiyama_I18n::get_lang()`.
- **Dual Persistence (Server + Client):**
  - **Client:** Clicking `English` or `தமிழ்` in the navbar switcher immediately updates `<html lang>`, `document.title`, all `[data-i18n]`, `[data-i18n-placeholder]`, `[data-i18n-aria]`, `[data-branch-raw]`, `[data-branch-addr-raw]`, calculator units/rates, and switcher active state without page reload, while saving `alqiyama_lang` in both `localStorage` and a 1-year `SameSite=Lax` cookie (`alqiyama_lang`).
  - **Server:** PHP (`functions.php`, `header.php`, `front-page.php`, `footer.php`, `class-alqiyama-ajax.php`) reads `$_GET['lang']` / `$_POST['lang']` / `$_COOKIE['alqiyama_lang']` (defaulting to `'en'` for first-time visitors) so reloads and direct requests render immediately in the persisted language.
- **Business Terminology Compliance:** Both English and Tamil translations strictly describe **Old Gold Purchase Only** (direct purchase + evaluation-based payment), with zero pledge, pawn, loan, or redemption wording.

---

## 2. Files Modified / Created

1. `wp-content/plugins/alqiyama-gold-core/includes/class-alqiyama-i18n.php` *(New)*
2. `wp-content/plugins/alqiyama-gold-core/alqiyama-gold-core.php` *(Loaded `class-alqiyama-i18n.php`)*
3. `wp-content/plugins/alqiyama-gold-core/includes/class-alqiyama-ajax.php` *(Localized AJAX validation/success messages, units, branch name, and Tamil WhatsApp inquiry message; preserved existing English admin email notification)*
4. `wp-content/themes/alqiyama-gold/functions.php` *(Filtered `language_attributes` & `pre_get_document_title`; localized `alqiyamaData.lang`, `i18n`, `branchMaps`)*
5. `wp-content/themes/alqiyama-gold/header.php` *(Added desktop & mobile navbar `.lang-switcher`, localized promo bar, nav links, and mobile drawer)*
6. `wp-content/themes/alqiyama-gold/front-page.php` *(Translated Hero, Showcase Strip, About Us, Today's Gold Rate, Gold Calculator, Inquiry Form, Success Summary, How It Works, Branches, and Contact sections)*
7. `wp-content/themes/alqiyama-gold/footer.php` *(Translated footer brand description, disclaimer, Quick Links, Contact Information, email label, and copyright bar)*
8. `wp-content/themes/alqiyama-gold/assets/css/main.css` & `main.min.css` *(Added `.lang-switcher`, `.lang-btn`, `.header-mobile-controls` styles; rebuilt `main.min.css` at `46268` bytes)*
9. `wp-content/themes/alqiyama-gold/assets/js/main.js` & `main.min.js` *(Added `applyLanguage()`, `t()`, cookie + `localStorage` persistence, and `lang` parameter in AJAX POST; preserved hidden estimated total before submission; rebuilt `main.min.js` at `14233` bytes)*

---

## 3. Verification Results

| Check | Status | Evidence |
|---|---|---|
| **PHP syntax lint (all 6 PHP files)** | **PASS** | `php -l` returned `No syntax errors detected` on `class-alqiyama-i18n.php`, `class-alqiyama-ajax.php`, `functions.php`, `header.php`, `front-page.php`, `footer.php` |
| **English completeness audit (`alqiyama_lang=en`)** | **PASS** | `EN_HTML_LANG: PASS`, `EN_ZERO_TAMIL: PASS` (zero Tamil Unicode characters anywhere in visible body outside the `தமிழ்` switcher button) |
| **Tamil completeness audit (`alqiyama_lang=ta`)** | **PASS** | `TA_HTML_LANG: PASS`, zero untranslated English words in visible body (only `AL QIYAMAH GOLD`, `English` switcher button, `i` info icon, email address, and date tokens) |
| **Language persistence (`alqiyama_lang` cookie)** | **PASS** | Server-side requests with `Cookie: alqiyama_lang=en` and `Cookie: alqiyama_lang=ta` rendered `<html lang="en">` and `<html lang="ta">` respectively |
| **Localized validation errors (EN & TA)** | **PASS** | `AJAX_EN_ERR` returned English mobile validation error; `AJAX_TA_ERR` returned Tamil mobile validation error (`HTTP 400`) |
| **Tamil inquiry submission, DB, Email & WhatsApp (`AQJ-20261229-SFMT`)** | **PASS** | `HTTP/1.1 200 OK`, returned `formatted_weight: "10 கி"`, `formatted_rate: "₹14,000 / கி"`, `formatted_total: "₹1,40,000"`, `branch_name: "சுரண்டை"`, `email_sent: true`, and Tamil `whatsapp_url` (`பழைய தங்கம் விற்பனை விசாரணை...`) |
| **Pre-submission hidden estimated total regression** | **PASS** | `#calcEstimatedRow`, `#inquirySuccessBox`, and `#inquiryTotalReadonly` remain `hidden` before submission in both languages |
| **Desktop & mobile Chrome visual check** | **NOT TESTED** | Chrome DevTools remote debugging unavailable in this environment |
