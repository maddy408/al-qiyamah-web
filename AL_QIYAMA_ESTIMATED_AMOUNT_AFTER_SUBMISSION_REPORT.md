# AL QIYAMAH GOLD — ESTIMATED AMOUNT AFTER SUBMISSION REPORT

**Date:** 2026-12-29  
**Project Path:** `E:\al qiyama jewel`  
**Local URL:** `http://127.0.0.1:8080/`  

---

## 1. Files Modified

1. `wp-content/themes/alqiyama-gold/front-page.php`
   - Added `id="calcEstimatedRow" hidden` to `.breakdown-total` in the left-side calculator card and cleared pre-submission `₹0` text so no estimated total is visible before submission.
   - Added `hidden` to the right-side inquiry form's `Estimated Total Amount` `.form-row` (`#inquiryTotalReadonly`).
   - Updated `#inquirySuccessBox` (kept `hidden` until successful backend response) to display all 6 server-returned details: Customer Name (`#successName`), Inquiry Reference (`#successRef`), Gold Weight (`#successWeight`), Today's Gold Rate (`#successRate`), Estimated Gold Value (`#successTotal`), and Selected Branch (`#successBranch`), along with the branch inspection confirmation disclaimer.
2. `wp-content/plugins/alqiyama-gold-core/includes/class-alqiyama-ajax.php`
   - Added `customer_name` and `formatted_weight` to `wp_send_json_success()` and formatted `formatted_rate` as `'₹' . $formatted_rate . ' / g'`.
   - Preserved all server-side calculation (`$gold_weight * $rate_per_gram`), database persistence, inquiry reference generation, WhatsApp URL generation, and Gmail SMTP notification logic unchanged.
3. `wp-content/themes/alqiyama-gold/assets/js/main.js` & `wp-content/themes/alqiyama-gold/assets/js/main.min.js`
   - Removed frontend `weight * data.todayRate` calculation from `updateCalculation()`.
   - Added `hideEstimatedTotal()` so `#calcEstimatedRow` remains hidden on page load, weight changes, validation errors, backend errors, network failures, and `Calculate Another Weight` resets.
   - Populated `#successName`, `#successRef`, `#successWeight`, `#successRate`, `#successTotal`, `#successBranch`, and `#calcEstimatedTotal` (unhiding `#calcEstimatedRow` and `#inquirySuccessBox`) **only** when `payload && payload.success === true` from `admin-ajax.php`.
   - Rebuilt `main.min.js` (`10790` bytes).

---

## 2. Exact Behavior Changed

- **Before Submission:** Entering grams (e.g., `10`) updates only `Entered Weight` (`10 g`) and syncs the form's `Gold Weight (grams)` field. No estimated rupee total is calculated or displayed in the calculator summary, inquiry form, or anywhere else on the page.
- **On Failed Submission / Validation Error:** Invalid mobile numbers, missing fields, invalid nonces, or failed backend requests display only the error message; no estimated total is returned or revealed.
- **After Successful Submission:** The server calculates `gold_weight * rate_per_gram` using the database rate, saves the inquiry in `wp_alqiyama_inquiries`, sends the admin Gmail notification, and returns the authoritative JSON payload. Only then does the UI display the success card with Customer Name, Inquiry Reference, Gold Weight, Today's Gold Rate, Estimated Gold Value, Selected Branch, and the physical inspection disclaimer.

---

## 3. Test Results

| Test | Scope | Status | Evidence |
|---|---|---|---|
| **TEST 1 & 2** (Before submission — 10g & form fields) | Pre-submission DOM & JS check | **PASS** | `PRE_CALC_HIDDEN: PASS`, `PRE_SUCCESS_HIDDEN: PASS`, `PRE_FORM_TOTAL_HIDDEN: PASS`, `JS_NO_RATE_MULT: PASS` (no `weight * data.todayRate` in `main.min.js`) |
| **TEST 3 & 4** (Successful 10g submission & server-calculated total) | Live POST to `admin-ajax.php` (`E2E AfterSubmit Test`, `9876543210`, `10`, `branch_id=1`) | **PASS** | `HTTP/1.1 200 OK`, `inquiry_ref: "AQJ-20261229-BMGL"`, `formatted_weight: "10 g"`, `formatted_rate: "₹14,000 / g"`, `formatted_total: "₹1,40,000"`, `branch_name: "SURANDAI"` |
| **TEST 5** (Invalid mobile number) | Live POST with `mobile_number=12345` | **PASS** | `HTTP/1.1 400 Bad Request` (`{"success":false,"data":{"message":"Please enter a valid 10-digit Indian mobile number."}}`); no total returned |
| **TEST 6** (Failed backend request / invalid nonce) | Live POST with `nonce=badnonce123` | **PASS** | `HTTP/1.1 403 Forbidden` (`-1`); no total returned |
| **TEST 7** (Admin email delivery) | SMTP & `email_status` check for `AQJ-20261229-BMGL` | **PASS** | Response `"email_sent":true`; DB row `id=15` shows `email_status='sent'` (mailbox receipt not separately opened in this turn; SMTP pipeline unchanged) |
| **TEST 8** (Database save & no duplicates) | `wp_alqiyama_inquiries` query for `AQJ-20261229-BMGL` | **PASS** | `DB_COUNT: 1` (`id=15`, `gold_weight=10.000`, `gold_rate=14000.00`, `estimated_total=140000.00`, `branch_name='SURANDAI'`, `email_status='sent'`) |
| **WhatsApp regression** | `whatsapp_url` in AJAX JSON response | **PASS** | Returned `https://wa.me/918220259345?text=OLD%20GOLD%20BUYING%20INQUIRY...` with all inquiry fields intact |
| **TEST 9** (Desktop / Mobile live Chrome visual check) | Interactive Chrome DevTools viewport audit | **NOT TESTED** | Chrome DevTools remote debugging unavailable in this environment; no CSS/layout rules were modified |
