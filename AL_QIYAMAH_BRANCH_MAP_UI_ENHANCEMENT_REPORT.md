# AL QIYAMAH GOLD — BRANCH CARDS MINI MAP UI ENHANCEMENT REPORT

**Date:** 2026-12-29  
**Project Path:** `E:\al qiyama jewel`  
**Local URL:** `http://127.0.0.1:8080/`  

---

## 1. Files Modified

1. `wp-content/themes/alqiyama-gold/front-page.php`
   - Wrapped the left-side branch details and action buttons inside `<div class="branch-card-info">`.
   - Added `<div class="branch-mini-map">` on the right side of each `.branch-card`:
     - Graceful street-grid + Champagne Gold/Baby Pink pin fallback (`.branch-map-fallback`) for every card.
     - Lazy-loaded Google Maps embed (`output=embed`) using each branch's verified database `latitude,longitude` for **SANKARANKOVIL** (`9.169568,77.535449`), **KADAYANALLUR MAIN BRANCH** (`9.0838331,77.3464334`), and **ALANGULAM BRANCH** (`8.8665655,77.4936297`).
     - **SURANDAI** (which has no stored coordinates in DB) displays the graceful map-thumbnail fallback with location pin and links directly to `https://maps.app.goo.gl/o6k54skZHcGVZuUGA?g_st=awb`.
     - Clickable `.branch-map-link` overlay opens the branch's exact `map_url` in a new tab (`target="_blank" rel="noopener noreferrer"`).
2. `wp-content/themes/alqiyama-gold/assets/css/main.css` & `main.min.css`
   - Updated `.branch-card` to a horizontal flex layout (`branch-card-info` left, `132×132px` `.branch-mini-map` right on desktop; `116×116px` on `<= 992px`; stacked `100% × 120px` below branch info on `<= 520px`).
   - Preserved Baby Pink, Ivory (`#FFF9ED`), Champagne Gold (`#D6B56D`), Rose Brown, and White palette.
   - Rebuilt `main.min.css` (`47662` bytes).
3. `wp-content/plugins/alqiyama-gold-core/includes/class-alqiyama-i18n.php`
   - Updated Tamil `branch_btn_dir` label to `வழிகாட்டுதலைப் பெற`.

---

## 2. Verification Results

| Check | Status | Evidence |
|---|---|---|
| **PHP syntax lint (`front-page.php`, `class-alqiyama-i18n.php`)** | **PASS** | `No syntax errors detected` |
| **4 Branch mini map containers rendered** | **PASS** | `MINI_MAP_COUNT: 4`, `FALLBACK_COUNT: 4`, `IFRAME_COUNT: 3` |
| **Individual branch map previews & links** | **PASS** | `SURANDAI_LINK: PASS`; decoded embeds `9.169568%2C77.535449: PASS`, `9.0838331%2C77.3464334: PASS`, `8.8665655%2C77.4936297: PASS` |
| **Tamil & English branch button labels** | **PASS** | `Get Directions` (EN/Default) and `வழிகாட்டுதலைப் பெற` (TA) verified on live homepage |
| **Minified CSS delivery** | **PASS** | `CSS_HTTP: HTTP/1.1 200 OK (ver=1798558809)` |
| **Desktop / Tablet / Mobile Chrome visual screenshots** | **NOT TESTED** | Chrome DevTools remote debugging unavailable in this environment; responsive CSS rules verified in `main.css` (`<= 992px` and `<= 520px`) |
