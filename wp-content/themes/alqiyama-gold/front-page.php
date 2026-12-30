<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$theme_uri  = get_template_directory_uri();
$theme_dir  = get_template_directory();
$img_ver    = file_exists( $theme_dir . '/assets/images/jewel-1.webp' ) ? '?v=' . filemtime( $theme_dir . '/assets/images/jewel-1.webp' ) : '';
$today_rate = class_exists( 'AlQiyama_DB' ) ? AlQiyama_DB::get_today_rate() : null;
$branches   = class_exists( 'AlQiyama_DB' ) ? AlQiyama_DB::get_branches( true ) : [];
$settings   = class_exists( 'AlQiyama_DB' ) ? AlQiyama_DB::get_settings() : [];

$rate_available = ( $today_rate && (float) $today_rate->rate_per_gram > 0 );
$rate_formatted = $rate_available ? AlQiyama_DB::format_inr( $today_rate->rate_per_gram, 0 ) : '';
$rate_date_disp = $rate_available ? wp_date( 'd M Y', strtotime( $today_rate->rate_date ) ) : wp_date( 'd M Y' );
$rate_time_disp = $rate_available ? wp_date( 'h:i A', strtotime( $today_rate->updated_at ) ) : '';

$contact_lines = array_filter( array_map( 'trim', explode( "\n", $settings['contact_numbers'] ?? '' ) ) );
$wa_digits     = preg_replace( '/\D+/', '', $settings['admin_whatsapp'] ?? '' );

$aq_lang = class_exists( 'AlQiyama_I18n' ) ? AlQiyama_I18n::get_lang() : 'en';
$aq_t    = function ( $key ) use ( $aq_lang ) {
	return class_exists( 'AlQiyama_I18n' ) ? AlQiyama_I18n::t( $key, $aq_lang ) : $key;
};
$aq_branch_name = function ( $name ) use ( $aq_lang ) {
	return class_exists( 'AlQiyama_I18n' ) ? AlQiyama_I18n::branch_name( $name, $aq_lang ) : $name;
};
$aq_branch_addr = function ( $addr ) use ( $aq_lang ) {
	return class_exists( 'AlQiyama_I18n' ) ? AlQiyama_I18n::branch_address( $addr, $aq_lang ) : $addr;
};
?>

<main id="main-content">

	<!-- 1. HERO SECTION (TWO-COLUMN: CONTENT LEFT, JEWELLERY IMAGE RIGHT) -->
	<section class="hero-section">
		<div class="container hero-grid">
			<div class="hero-content">
				<span class="hero-eyebrow" data-i18n="hero_eyebrow"><?php echo esc_html( $aq_t( 'hero_eyebrow' ) ); ?></span>
				<h1 data-i18n="hero_title"><?php echo esc_html( $aq_t( 'hero_title' ) ); ?></h1>
				<p class="hero-subtitle" data-i18n="hero_subtitle">
					<?php echo esc_html( $aq_t( 'hero_subtitle' ) ); ?>
				</p>
				<p class="hero-tamil-line" data-i18n="hero_highlight_line">
					<?php echo esc_html( $aq_t( 'hero_highlight_line' ) ); ?>
				</p>
				<div class="hero-actions">
					<a href="#gold-rate" class="btn btn-pink" data-i18n="hero_cta_primary"><?php echo esc_html( $aq_t( 'hero_cta_primary' ) ); ?></a>
					<a href="#calculator" class="btn btn-outline-rose" data-i18n="hero_cta_secondary"><?php echo esc_html( $aq_t( 'hero_cta_secondary' ) ); ?></a>
				</div>
				<div class="hero-trust-strip">
					<div class="trust-item">
						<span class="mini-icon-badge" aria-hidden="true">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
						</span>
						<div class="trust-item-text"><strong data-i18n="hero_trust_1_val"><?php echo esc_html( $aq_t( 'hero_trust_1_val' ) ); ?></strong><span data-i18n="hero_trust_1_lbl"><?php echo esc_html( $aq_t( 'hero_trust_1_lbl' ) ); ?></span></div>
					</div>
					<div class="trust-item">
						<span class="mini-icon-badge" aria-hidden="true">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
						</span>
						<div class="trust-item-text"><strong data-i18n="hero_trust_2_val"><?php echo esc_html( $aq_t( 'hero_trust_2_val' ) ); ?></strong><span data-i18n="hero_trust_2_lbl"><?php echo esc_html( $aq_t( 'hero_trust_2_lbl' ) ); ?></span></div>
					</div>
					<div class="trust-item">
						<span class="mini-icon-badge" aria-hidden="true">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
						</span>
						<div class="trust-item-text"><strong data-i18n="hero_trust_3_val"><?php echo esc_html( $aq_t( 'hero_trust_3_val' ) ); ?></strong><span data-i18n="hero_trust_3_lbl"><?php echo esc_html( $aq_t( 'hero_trust_3_lbl' ) ); ?></span></div>
					</div>
				</div>
			</div>

			<div class="hero-visual-col">
				<div class="hero-video-showcase" aria-label="Al Qiyamah Gold Jewellery Showcase Video">
					<div class="hero-slides-stage hero-video-stage">
						<video class="hero-banner-video"
							autoplay muted loop playsinline preload="metadata"
							poster="<?php echo esc_url( $theme_uri . '/assets/images/jewel-1.webp' . $img_ver ); ?>">
							<source src="<?php echo esc_url( $theme_uri . '/assets/videos/hero-banner.mp4' ); ?>" type="video/mp4">
						</video>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 1B. EDITORIAL JEWELLERY SHOWCASE STRIP -->
	<section class="showcase-strip-section">
		<div class="container">
			<div class="showcase-strip-grid">
				<a href="#calculator" class="showcase-tile">
					<div class="showcase-tile-img">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/old-gold-cash-banner.webp' . $img_ver ); ?>"
							alt="AL QIYAMAH GOLD" width="1400" height="788" loading="lazy" decoding="async">
					</div>
					<div class="showcase-tile-body">
						<span class="tile-tag" data-i18n="tile_1_tag"><?php echo esc_html( $aq_t( 'tile_1_tag' ) ); ?></span>
						<h3 data-i18n="tile_1_title"><?php echo esc_html( $aq_t( 'tile_1_title' ) ); ?></h3>
						<p data-i18n="tile_1_desc"><?php echo esc_html( $aq_t( 'tile_1_desc' ) ); ?></p>
					</div>
				</a>

				<a href="#about-us" class="showcase-tile">
					<div class="showcase-tile-img">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/jewel-3.webp' . $img_ver ); ?>"
							alt="AL QIYAMAH GOLD" width="800" height="600" loading="lazy" decoding="async">
					</div>
					<div class="showcase-tile-body">
						<span class="tile-tag" data-i18n="tile_2_tag"><?php echo esc_html( $aq_t( 'tile_2_tag' ) ); ?></span>
						<h3 data-i18n="tile_2_title"><?php echo esc_html( $aq_t( 'tile_2_title' ) ); ?></h3>
						<p data-i18n="tile_2_desc"><?php echo esc_html( $aq_t( 'tile_2_desc' ) ); ?></p>
					</div>
				</a>

				<a href="#branches" class="showcase-tile">
					<div class="showcase-tile-img">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/jewel-5.webp' . $img_ver ); ?>"
							alt="AL QIYAMAH GOLD" width="800" height="600" loading="lazy" decoding="async">
					</div>
					<div class="showcase-tile-body">
						<span class="tile-tag" data-i18n="tile_3_tag"><?php echo esc_html( $aq_t( 'tile_3_tag' ) ); ?></span>
						<h3 data-i18n="tile_3_title"><?php echo esc_html( $aq_t( 'tile_3_title' ) ); ?></h3>
						<p data-i18n="tile_3_desc"><?php echo esc_html( $aq_t( 'tile_3_desc' ) ); ?></p>
					</div>
				</a>
			</div>
		</div>
	</section>

	<!-- 2. ABOUT US (BILINGUAL TWO-COLUMN LAYOUT) -->
	<section class="about-section" id="about-us">
		<div class="container">
			<div class="about-split-card">
				<div class="about-split-grid">
					<div class="about-left">
						<div class="about-eyebrow-row">
							<span class="about-diamond" aria-hidden="true">&#9670;</span>
							<span class="section-eyebrow" style="margin-bottom:0;" data-i18n="about_eyebrow"><?php echo esc_html( $aq_t( 'about_eyebrow' ) ); ?></span>
							<span class="about-eyebrow-line" aria-hidden="true"></span>
						</div>

						<h2 class="about-brand-title">AL QIYAMAH <span>GOLD</span></h2>
						<p class="about-tagline" data-i18n="about_tagline"><?php echo esc_html( $aq_t( 'about_tagline' ) ); ?></p>

						<div class="about-tamil-blocks">
							<div class="tamil-block">
								<p class="tamil-lead" data-i18n="about_lead"><?php echo esc_html( $aq_t( 'about_lead' ) ); ?></p>
								<p class="tamil-copy" data-i18n="about_copy">
									<?php echo esc_html( $aq_t( 'about_copy' ) ); ?>
								</p>
							</div>

							<div class="tamil-highlight-box">
								<strong data-i18n="about_hl_title"><?php echo esc_html( $aq_t( 'about_hl_title' ) ); ?></strong>
								<p data-i18n="about_hl_desc"><?php echo esc_html( $aq_t( 'about_hl_desc' ) ); ?></p>
							</div>

							<div class="tamil-block">
								<p class="tamil-motto" data-i18n="about_motto"><?php echo esc_html( $aq_t( 'about_motto' ) ); ?></p>
								<ul class="tamil-service-list">
									<li data-i18n="about_bullet_1"><?php echo esc_html( $aq_t( 'about_bullet_1' ) ); ?></li>
									<li data-i18n="about_bullet_2"><?php echo esc_html( $aq_t( 'about_bullet_2' ) ); ?></li>
									<li data-i18n="about_bullet_3"><?php echo esc_html( $aq_t( 'about_bullet_3' ) ); ?></li>
								</ul>
							</div>
						</div>

						<div class="about-actions">
							<a href="#gold-rate" class="btn btn-pink btn-sm" data-i18n="about_btn_rate"><?php echo esc_html( $aq_t( 'about_btn_rate' ) ); ?></a>
							<a href="#calculator" class="btn btn-outline-rose btn-sm" data-i18n="about_btn_calc"><?php echo esc_html( $aq_t( 'about_btn_calc' ) ); ?></a>
						</div>
					</div>

					<div class="about-right">
						<div class="about-image-frame">
							<img src="<?php echo esc_url( $theme_uri . '/assets/images/jewel-4.webp' . $img_ver ); ?>"
								alt="AL QIYAMAH GOLD"
								width="1000" height="900" loading="lazy" decoding="async">
						</div>
					</div>
				</div>

				<div class="about-trust-bar">
					<div class="trust-bar-item">
						<span class="trust-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
						</span>
						<div>
							<strong data-i18n="about_bar_1_t"><?php echo esc_html( $aq_t( 'about_bar_1_t' ) ); ?></strong>
							<span data-i18n="about_bar_1_s"><?php echo esc_html( $aq_t( 'about_bar_1_s' ) ); ?></span>
						</div>
					</div>
					<div class="trust-bar-item">
						<span class="trust-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
						</span>
						<div>
							<strong data-i18n="about_bar_2_t"><?php echo esc_html( $aq_t( 'about_bar_2_t' ) ); ?></strong>
							<span data-i18n="about_bar_2_s"><?php echo esc_html( $aq_t( 'about_bar_2_s' ) ); ?></span>
						</div>
					</div>
					<div class="trust-bar-item">
						<span class="trust-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v18"/><path d="M5 7h14"/><path d="M3 14l2-7 2 7a2 2 0 0 1-4 0z"/><path d="M17 14l2-7 2 7a2 2 0 0 1-4 0z"/></svg>
						</span>
						<div>
							<strong data-i18n="about_bar_3_t"><?php echo esc_html( $aq_t( 'about_bar_3_t' ) ); ?></strong>
							<span data-i18n="about_bar_3_s"><?php echo esc_html( $aq_t( 'about_bar_3_s' ) ); ?></span>
						</div>
					</div>
					<div class="trust-bar-item">
						<span class="trust-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
						</span>
						<div>
							<strong data-i18n="about_bar_4_t"><?php echo esc_html( $aq_t( 'about_bar_4_t' ) ); ?></strong>
							<span data-i18n="about_bar_4_s"><?php echo esc_html( $aq_t( 'about_bar_4_s' ) ); ?></span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 3. TODAY'S GOLD RATE & THARASU WEIGHING SCALE -->
	<section class="rate-showcase-section" id="gold-rate">
		<div class="container">
			<div class="section-header section-header-ornate">
				<div class="ornate-diamond-top" aria-hidden="true">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#D6AD55" stroke-width="1.8"><path d="M6 3h12l4 6-10 12L2 9z"/><path d="M2 9h20"/></svg>
				</div>
				<div class="ornate-divider" aria-hidden="true">
					<span></span>
					<span class="section-eyebrow" style="margin-bottom:0;" data-i18n="rate_eyebrow"><?php echo esc_html( $aq_t( 'rate_eyebrow' ) ); ?></span>
					<span></span>
				</div>
				<h2 data-i18n="rate_heading"><?php echo esc_html( $aq_t( 'rate_heading' ) ); ?></h2>
				<p class="section-subtitle-italic" data-i18n="rate_subtitle"><?php echo esc_html( $aq_t( 'rate_subtitle' ) ); ?></p>
			</div>

			<!-- TOP: Horizontal Split Live Rate Spotlight Card -->
			<div class="rate-spotlight-card">
				<div class="rate-spotlight-media">
					<img src="<?php echo esc_url( $theme_uri . '/assets/images/jewel-5.webp' . $img_ver ); ?>"
						alt="AL QIYAMAH GOLD" width="1000" height="1400" loading="lazy" decoding="async">
					<span class="rate-badge-clean">
						<span class="live-dot" aria-hidden="true"></span>
						<span data-i18n="<?php echo $rate_available ? 'rate_badge_live' : 'rate_badge_notice'; ?>"><?php echo esc_html( $rate_available ? $aq_t( 'rate_badge_live' ) : $aq_t( 'rate_badge_notice' ) ); ?></span>
					</span>
				</div>

				<div class="rate-spotlight-body">
					<div class="tharasu-flank-row" aria-hidden="true">
						<span class="tharasu-flank-line"></span>
						<div class="tharasu-wrapper tharasu-wrapper--compact">
							<svg class="tharasu-svg" viewBox="0 0 260 190" fill="none" xmlns="http://www.w3.org/2000/svg">
								<defs>
									<linearGradient id="tharasuGold" x1="0" y1="0" x2="260" y2="190" gradientUnits="userSpaceOnUse">
										<stop stop-color="#EAD8A8"/>
										<stop offset="0.5" stop-color="#D6AD55"/>
										<stop offset="1" stop-color="#A8863E"/>
									</linearGradient>
								</defs>
								<path d="M85 176H175L167 166H93L85 176Z" fill="url(#tharasuGold)"/>
								<rect x="126" y="34" width="8" height="132" rx="3" fill="url(#tharasuGold)"/>
								<circle cx="130" cy="26" r="9" stroke="url(#tharasuGold)" stroke-width="3" fill="#FFFFFF"/>
								<g class="tharasu-beam-group">
									<path d="M36 48C68 38 192 38 224 48" stroke="url(#tharasuGold)" stroke-width="4.5" stroke-linecap="round"/>
									<circle cx="130" cy="41" r="6" fill="url(#tharasuGold)"/>
									<g class="tharasu-pan-left">
										<line x1="42" y1="47" x2="24" y2="112" stroke="#D6AD55" stroke-width="1.6"/>
										<line x1="42" y1="47" x2="60" y2="112" stroke="#D6AD55" stroke-width="1.6"/>
										<path d="M18 112C18 126 66 126 66 112H18Z" fill="url(#tharasuGold)"/>
									</g>
									<g class="tharasu-pan-right">
										<line x1="218" y1="47" x2="200" y2="112" stroke="#D6AD55" stroke-width="1.6"/>
										<line x1="218" y1="47" x2="236" y2="112" stroke="#D6AD55" stroke-width="1.6"/>
										<path d="M194 112C194 126 242 126 242 112H194Z" fill="url(#tharasuGold)"/>
									</g>
								</g>
							</svg>
						</div>
						<span class="tharasu-flank-line"></span>
					</div>

					<span class="rate-label" data-i18n="rate_label"><?php echo esc_html( $aq_t( 'rate_label' ) ); ?></span>
					<?php if ( $rate_available ) : ?>
						<div class="rate-value" id="displayTodayRate">₹<?php echo esc_html( $rate_formatted ); ?> <span data-i18n="rate_unit_gram"><?php echo esc_html( $aq_t( 'rate_unit_gram' ) ); ?></span></div>
						<p class="rate-date-clean">
							<span data-i18n="rate_applicable"><?php echo esc_html( $aq_t( 'rate_applicable' ) ); ?></span> <?php echo esc_html( $rate_date_disp ); ?><?php if ( $rate_time_disp ) : ?> &bull; <span data-i18n="rate_updated"><?php echo esc_html( $aq_t( 'rate_updated' ) ); ?></span> <?php echo esc_html( $rate_time_disp ); ?><?php endif; ?>
						</p>
					<?php else : ?>
						<div class="rate-unavailable" id="displayTodayRate" data-i18n="rate_unavailable"><?php echo esc_html( $aq_t( 'rate_unavailable' ) ); ?></div>
						<p class="rate-date-clean" data-i18n="rate_unavailable_sub"><?php echo esc_html( $aq_t( 'rate_unavailable_sub' ) ); ?></p>
					<?php endif; ?>

					<a href="#calculator" class="btn btn-pink" data-i18n="rate_cta"><?php echo esc_html( $aq_t( 'rate_cta' ) ); ?></a>
				</div>
			</div>

			<!-- MIDDLE: 3-Column Equal Valuation Feature Cards -->
			<div class="rate-features-3col">
				<div class="rate-feature-card">
					<div class="rate-feature-head">
						<span class="rate-feature-icon-white" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2"><path d="M12 3v18"/><path d="M5 7h14"/><path d="M3 14l2-7 2 7a2 2 0 0 1-4 0z"/><path d="M17 14l2-7 2 7a2 2 0 0 1-4 0z"/></svg>
						</span>
						<span class="rate-pill-tag" data-i18n="rate_f1_tag"><?php echo esc_html( $aq_t( 'rate_f1_tag' ) ); ?></span>
					</div>
					<h3 data-i18n="rate_f1_title"><?php echo esc_html( $aq_t( 'rate_f1_title' ) ); ?></h3>
					<p data-i18n="rate_f1_desc">
						<?php echo esc_html( $aq_t( 'rate_f1_desc' ) ); ?>
					</p>
				</div>

				<div class="rate-feature-card">
					<div class="rate-feature-head">
						<span class="rate-feature-icon-white" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
						</span>
						<span class="rate-pill-tag" data-i18n="rate_f2_tag"><?php echo esc_html( $aq_t( 'rate_f2_tag' ) ); ?></span>
					</div>
					<h3 data-i18n="rate_f2_title"><?php echo esc_html( $aq_t( 'rate_f2_title' ) ); ?></h3>
					<p data-i18n="rate_f2_desc"><?php echo esc_html( $aq_t( 'rate_f2_desc' ) ); ?></p>
				</div>

				<div class="rate-feature-card">
					<div class="rate-feature-head">
						<span class="rate-feature-icon-white" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
						</span>
						<span class="rate-pill-tag" data-i18n="rate_f3_tag"><?php echo esc_html( $aq_t( 'rate_f3_tag' ) ); ?></span>
					</div>
					<h3 data-i18n="rate_f3_title"><?php echo esc_html( $aq_t( 'rate_f3_title' ) ); ?></h3>
					<p data-i18n="rate_f3_desc"><?php echo esc_html( $aq_t( 'rate_f3_desc' ) ); ?></p>
				</div>
			</div>

			<!-- BOTTOM: Clean Horizontal Benefit Strip -->
			<div class="rate-benefit-strip">
				<div class="rate-benefit-item">
					<span class="rate-benefit-dot" aria-hidden="true">&#10003;</span>
					<span data-i18n="rate_strip_1"><?php echo esc_html( $aq_t( 'rate_strip_1' ) ); ?></span>
				</div>
				<div class="rate-benefit-item">
					<span class="rate-benefit-dot" aria-hidden="true">&#10003;</span>
					<span data-i18n="rate_strip_2"><?php echo esc_html( $aq_t( 'rate_strip_2' ) ); ?></span>
				</div>
				<div class="rate-benefit-item">
					<span class="rate-benefit-dot" aria-hidden="true">&#10003;</span>
					<span data-i18n="rate_strip_3"><?php echo esc_html( $aq_t( 'rate_strip_3' ) ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<!-- 4. GOLD CALCULATOR & SELL GOLD INQUIRY FORM (EQUAL TWO-COLUMN) -->
	<section class="calculator-section" id="calculator">
		<div class="container">
			<div class="section-header section-header-ornate">
				<div class="ornate-divider" aria-hidden="true">
					<span></span>
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#D6AD55" stroke-width="1.8"><path d="M6 3h12l4 6-10 12L2 9z"/><path d="M2 9h20"/></svg>
					<span></span>
				</div>
				<h2 data-i18n="calc_heading"><?php echo esc_html( $aq_t( 'calc_heading' ) ); ?></h2>
				<p class="section-subtitle-italic" data-i18n="calc_subtitle"><?php echo esc_html( $aq_t( 'calc_subtitle' ) ); ?></p>
			</div>

			<div class="calculator-grid">
				<!-- Left: Gold Calculator -->
				<div class="luxury-card calculator-card">
					<div class="card-top-group">
						<div class="calc-rate-banner">
							<div class="calc-banner-thumb" aria-hidden="true">
								<img src="<?php echo esc_url( $theme_uri . '/assets/images/jewel-1.webp' . $img_ver ); ?>" alt="" width="60" height="60" loading="lazy" decoding="async">
							</div>
							<div class="calc-rate-text">
								<span class="calc-rate-title" data-i18n="rate_label"><?php echo esc_html( $aq_t( 'rate_label' ) ); ?></span>
								<?php if ( $rate_available ) : ?>
									<strong class="calc-rate-amount">₹<?php echo esc_html( $rate_formatted ); ?> <span data-i18n="rate_unit_gram"><?php echo esc_html( $aq_t( 'rate_unit_gram' ) ); ?></span></strong>
								<?php else : ?>
									<strong class="calc-rate-unavailable" data-i18n="rate_unavailable"><?php echo esc_html( $aq_t( 'rate_unavailable' ) ); ?></strong>
								<?php endif; ?>
							</div>
							<div class="calc-banner-bangles" aria-hidden="true">
								<img src="<?php echo esc_url( $theme_uri . '/assets/images/footer-bangles.webp' . $img_ver ); ?>" alt="" width="120" height="68" loading="lazy" decoding="async">
							</div>
						</div>

						<div class="calc-field">
							<label for="calcGoldWeight" class="icon-label">
								<span class="field-icon-badge" aria-hidden="true">
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 3v18"/><path d="M5 7h14"/><path d="M3 14l2-7 2 7a2 2 0 0 1-4 0z"/><path d="M17 14l2-7 2 7a2 2 0 0 1-4 0z"/></svg>
								</span>
								<span data-i18n="calc_enter_weight"><?php echo esc_html( $aq_t( 'calc_enter_weight' ) ); ?></span>
							</label>
							<div class="input-with-unit">
								<input type="number" id="calcGoldWeight" min="0.01" max="100000" step="0.01"
									data-i18n-placeholder="calc_weight_ph"
									placeholder="<?php echo esc_attr( $aq_t( 'calc_weight_ph' ) ); ?>"
									<?php echo $rate_available ? '' : 'disabled'; ?> />
								<span class="unit-badge">
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M12 3v18"/><path d="M5 7h14"/><path d="M3 14l2-7 2 7a2 2 0 0 1-4 0z"/><path d="M17 14l2-7 2 7a2 2 0 0 1-4 0z"/></svg>
									<span data-i18n="calc_unit_grams"><?php echo esc_html( $aq_t( 'calc_unit_grams' ) ); ?></span>
								</span>
							</div>
							<p class="field-error" id="calcWeightError" role="alert"></p>
						</div>

						<div class="calc-breakdown">
							<div class="breakdown-row">
								<span class="row-label-wrap">
									<span class="row-icon-badge" aria-hidden="true">
										<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 3h12l4 6-10 12L2 9z"/></svg>
									</span>
									<span data-i18n="calc_row_rate"><?php echo esc_html( $aq_t( 'calc_row_rate' ) ); ?></span>
								</span>
								<strong id="calcRateDisplay"><?php echo $rate_available ? '₹' . esc_html( $rate_formatted ) . ' ' . esc_html( $aq_t( 'rate_unit_g' ) ) : esc_html( $aq_t( 'unavailable_short' ) ); ?></strong>
							</div>
							<div class="breakdown-row">
								<span class="row-label-wrap">
									<span class="row-icon-badge" aria-hidden="true">
										<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M12 8v8"/><path d="M8 12h8"/></svg>
									</span>
									<span data-i18n="calc_row_weight"><?php echo esc_html( $aq_t( 'calc_row_weight' ) ); ?></span>
								</span>
								<strong id="calcWeightDisplay">0 <?php echo esc_html( $aq_t( 'unit_g_short' ) ); ?></strong>
							</div>
							<div class="breakdown-row">
								<span class="row-label-wrap">
									<span class="row-icon-badge" aria-hidden="true">
										<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
									</span>
									<span data-i18n="calc_row_purity"><?php echo esc_html( $aq_t( 'calc_row_purity' ) ); ?></span>
								</span>
								<span data-i18n="calc_row_purity_val"><?php echo esc_html( $aq_t( 'calc_row_purity_val' ) ); ?></span>
							</div>
							<div class="breakdown-total" id="calcEstimatedRow" hidden>
								<span>
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
										<ellipse cx="12" cy="7" rx="7" ry="3" fill="#D6AD55" stroke="#8C6715" stroke-width="1.2"/>
										<path d="M5 7v5c0 1.66 3.13 3 7 3s7-1.34 7-3V7" fill="#E5C57B" stroke="#8C6715" stroke-width="1.2"/>
										<path d="M5 12v5c0 1.66 3.13 3 7 3s7-1.34 7-3v-5" fill="#C99D3E" stroke="#8C6715" stroke-width="1.2"/>
									</svg>
									<span data-i18n="calc_row_est"><?php echo esc_html( $aq_t( 'calc_row_est' ) ); ?></span>
								</span>
								<strong id="calcEstimatedTotal"></strong>
							</div>
						</div>
					</div>

					<p class="calc-disclaimer">
						<span class="disclaimer-icon" aria-hidden="true">i</span>
						<span><strong data-i18n="calc_disclaimer_lbl"><?php echo esc_html( $aq_t( 'calc_disclaimer_lbl' ) ); ?></strong> <span data-i18n="calc_disclaimer_text"><?php echo esc_html( $aq_t( 'calc_disclaimer_text' ) ); ?></span></span>
					</p>
				</div>

				<!-- Right: Customer Inquiry Form -->
				<div class="luxury-card inquiry-card">
					<div class="inquiry-card-header">
						<div class="calc-banner-thumb" aria-hidden="true">
							<img src="<?php echo esc_url( $theme_uri . '/assets/images/jewel-3.webp' . $img_ver ); ?>" alt="" width="60" height="60" loading="lazy" decoding="async">
						</div>
						<div class="inquiry-header-text">
							<h3 data-i18n="form_title"><?php echo esc_html( $aq_t( 'form_title' ) ); ?></h3>
							<span data-i18n="form_subtitle"><?php echo esc_html( $aq_t( 'form_subtitle' ) ); ?></span>
						</div>
					</div>

					<form id="oldGoldInquiryForm" novalidate>
						<div class="form-row-split">
							<div class="form-row">
								<label for="inquiryName" class="icon-label">
									<span class="field-icon-badge" aria-hidden="true">
										<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
									</span>
									<span data-i18n="field_name"><?php echo esc_html( $aq_t( 'field_name' ) ); ?></span> <span class="req">*</span>
								</label>
								<input type="text" id="inquiryName" name="customer_name" required data-i18n-placeholder="field_name_ph" placeholder="<?php echo esc_attr( $aq_t( 'field_name_ph' ) ); ?>" autocomplete="name" />
								<p class="field-error" id="errName"></p>
							</div>
							<div class="form-row">
								<label for="inquiryMobile" class="icon-label">
									<span class="field-icon-badge" aria-hidden="true">
										<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
									</span>
									<span data-i18n="field_mobile"><?php echo esc_html( $aq_t( 'field_mobile' ) ); ?></span> <span class="req">*</span>
								</label>
								<input type="tel" id="inquiryMobile" name="mobile_number" required inputmode="numeric" maxlength="14" pattern="[0-9]{10}" data-i18n-placeholder="field_mobile_ph" placeholder="<?php echo esc_attr( $aq_t( 'field_mobile_ph' ) ); ?>" autocomplete="tel" />
								<p class="field-error" id="errMobile"></p>
							</div>
						</div>

						<div class="form-row-split">
							<div class="form-row">
								<label for="inquiryWeight" class="icon-label">
									<span class="field-icon-badge" aria-hidden="true">
										<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 3v18"/><path d="M5 7h14"/><path d="M3 14l2-7 2 7a2 2 0 0 1-4 0z"/><path d="M17 14l2-7 2 7a2 2 0 0 1-4 0z"/></svg>
									</span>
									<span data-i18n="field_weight"><?php echo esc_html( $aq_t( 'field_weight' ) ); ?></span> <span class="req">*</span>
								</label>
								<input type="number" id="inquiryWeight" name="gold_weight" step="0.01" min="0.01" required placeholder="0.00" />
								<p class="field-error" id="errWeight"></p>
							</div>
							<div class="form-row">
								<label for="inquiryPurity" class="icon-label">
									<span class="field-icon-badge" aria-hidden="true">
										<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
									</span>
									<span data-i18n="field_purity"><?php echo esc_html( $aq_t( 'field_purity' ) ); ?></span> <span class="req">*</span>
								</label>
								<select id="inquiryPurity" name="purity" required>
									<option value="" data-i18n="field_purity_opt"><?php echo esc_html( $aq_t( 'field_purity_opt' ) ); ?></option>
									<?php foreach ( AlQiyama_DB::get_purities() as $purity ) : ?>
										<option value="<?php echo esc_attr( $purity ); ?>"><?php echo esc_html( $purity ); ?></option>
									<?php endforeach; ?>
								</select>
								<p class="field-error" id="errPurity"></p>
							</div>
						</div>

						<div class="form-row-split">
							<div class="form-row">
								<label for="inquiryRateReadonly" class="icon-label">
									<span class="field-icon-badge" aria-hidden="true">
										<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 3h12l4 6-10 12L2 9z"/></svg>
									</span>
									<span data-i18n="field_rate"><?php echo esc_html( $aq_t( 'field_rate' ) ); ?></span>
								</label>
								<input type="text" id="inquiryRateReadonly" readonly
									value="<?php echo esc_attr( $aq_t( 'field_purity_opt' ) ); ?>" />
							</div>
							<div class="form-row">
								<label for="inquiryPurchaseReadonly" class="icon-label">
									<span class="field-icon-badge" aria-hidden="true">
										<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M9 8h6M9 12h6M11 12l4 5"/></svg>
									</span>
									<span data-i18n="field_purchase_price"><?php echo esc_html( $aq_t( 'field_purchase_price' ) ); ?></span>
								</label>
								<input type="text" id="inquiryPurchaseReadonly" readonly
									value="<?php echo esc_attr( $aq_t( 'field_purity_opt' ) ); ?>" />
							</div>
						</div>

						<div class="form-row-split">
							<div class="form-row">
								<label for="inquiryBranch" class="icon-label">
									<span class="field-icon-badge" aria-hidden="true">
										<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
									</span>
									<span data-i18n="field_branch"><?php echo esc_html( $aq_t( 'field_branch' ) ); ?></span> <span class="req">*</span>
								</label>
								<select id="inquiryBranch" name="branch_id" required>
									<option value="" data-i18n="field_branch_opt"><?php echo esc_html( $aq_t( 'field_branch_opt' ) ); ?></option>
									<?php foreach ( $branches as $branch ) : ?>
										<option value="<?php echo esc_attr( $branch->id ); ?>" data-branch-raw="<?php echo esc_attr( $branch->branch_name ); ?>">
											<?php echo esc_html( $aq_branch_name( $branch->branch_name ) ); ?>
										</option>
									<?php endforeach; ?>
								</select>
								<p class="field-error" id="errBranch"></p>
							</div>
						</div>

						<div class="form-feedback" id="inquiryFormError" role="alert" hidden></div>

						<button type="submit" class="btn btn-rose btn-full" id="inquirySubmitBtn" data-i18n="btn_submit" <?php echo $rate_available ? '' : 'disabled'; ?>>
							<?php echo esc_html( $aq_t( 'btn_submit' ) ); ?>
						</button>
					</form>

					<!-- Success State -->
					<div class="inquiry-success" id="inquirySuccessBox" hidden>
						<div class="success-badge" data-i18n="success_badge"><?php echo esc_html( $aq_t( 'success_badge' ) ); ?></div>
						<h4 data-i18n="success_title"><?php echo esc_html( $aq_t( 'success_title' ) ); ?></h4>
						<p id="inquirySuccessMsg"></p>
						<div class="success-summary">
							<div><span data-i18n="success_lbl_name"><?php echo esc_html( $aq_t( 'success_lbl_name' ) ); ?></span> <strong id="successName"></strong></div>
							<div><span data-i18n="success_lbl_ref"><?php echo esc_html( $aq_t( 'success_lbl_ref' ) ); ?></span> <strong id="successRef"></strong></div>
							<div><span data-i18n="success_lbl_weight"><?php echo esc_html( $aq_t( 'success_lbl_weight' ) ); ?></span> <strong id="successWeight"></strong></div>
							<div><span data-i18n="success_lbl_purity"><?php echo esc_html( $aq_t( 'success_lbl_purity' ) ); ?></span> <strong id="successPurity"></strong></div>
							<div><span data-i18n="success_lbl_rate"><?php echo esc_html( $aq_t( 'success_lbl_rate' ) ); ?></span> <strong id="successRate"></strong></div>
							<div><span data-i18n="success_lbl_purchase"><?php echo esc_html( $aq_t( 'success_lbl_purchase' ) ); ?></span> <strong id="successPurchase"></strong></div>
							<div><span data-i18n="success_lbl_total"><?php echo esc_html( $aq_t( 'success_lbl_total' ) ); ?></span> <strong id="successTotal"></strong></div>
							<div><span data-i18n="success_lbl_branch"><?php echo esc_html( $aq_t( 'success_lbl_branch' ) ); ?></span> <strong id="successBranch"></strong></div>
						</div>
						<p class="calc-disclaimer" style="margin-bottom:14px;" data-i18n="success_note">
							<?php echo esc_html( $aq_t( 'success_note' ) ); ?>
						</p>
						<button type="button" class="btn btn-pink btn-full" id="newInquiryBtn" data-i18n="btn_new_inquiry">
							<?php echo esc_html( $aq_t( 'btn_new_inquiry' ) ); ?>
						</button>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 5. HOW IT WORKS (4 EQUAL CARDS) -->
	<section class="process-section" id="process">
		<div class="container">
			<div class="section-header section-header-ornate">
				<div class="ornate-diamond-top" aria-hidden="true">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#D6AD55" stroke-width="1.8"><path d="M6 3h12l4 6-10 12L2 9z"/><path d="M2 9h20"/></svg>
				</div>
				<div class="ornate-divider" aria-hidden="true">
					<span></span>
					<span class="section-eyebrow" style="margin-bottom:0;" data-i18n="process_eyebrow"><?php echo esc_html( $aq_t( 'process_eyebrow' ) ); ?></span>
					<span></span>
				</div>
				<h2 data-i18n="process_heading"><?php echo esc_html( $aq_t( 'process_heading' ) ); ?></h2>
				<p class="section-subtitle-italic" data-i18n="process_subtitle"><?php echo esc_html( $aq_t( 'process_subtitle' ) ); ?></p>
			</div>

			<div class="process-grid">
				<div class="process-card">
					<div class="step-photo">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/step-1.webp' . $img_ver ); ?>"
							alt="AL QIYAMAH GOLD" width="800" height="880" loading="lazy" decoding="async">
					</div>
					<div class="step-head">
						<span class="step-num">01</span>
						<span class="step-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
						</span>
					</div>
					<h3 data-i18n="step_1_title"><?php echo esc_html( $aq_t( 'step_1_title' ) ); ?></h3>
					<p data-i18n="step_1_desc"><?php echo esc_html( $aq_t( 'step_1_desc' ) ); ?></p>
				</div>
				<div class="process-card">
					<div class="step-photo">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/step-2.webp' . $img_ver ); ?>"
							alt="AL QIYAMAH GOLD" width="800" height="960" loading="lazy" decoding="async">
					</div>
					<div class="step-head">
						<span class="step-num">02</span>
						<span class="step-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="8" y1="16" x2="12" y2="16"/></svg>
						</span>
					</div>
					<h3 data-i18n="step_2_title"><?php echo esc_html( $aq_t( 'step_2_title' ) ); ?></h3>
					<p data-i18n="step_2_desc"><?php echo esc_html( $aq_t( 'step_2_desc' ) ); ?></p>
				</div>
				<div class="process-card">
					<div class="step-photo">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/step-3.webp' . $img_ver ); ?>"
							alt="AL QIYAMAH GOLD" width="800" height="920" loading="lazy" decoding="async">
					</div>
					<div class="step-head">
						<span class="step-num">03</span>
						<span class="step-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
						</span>
					</div>
					<h3 data-i18n="step_3_title"><?php echo esc_html( $aq_t( 'step_3_title' ) ); ?></h3>
					<p data-i18n="step_3_desc"><?php echo esc_html( $aq_t( 'step_3_desc' ) ); ?></p>
				</div>
				<div class="process-card">
					<div class="step-photo">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/old-gold-cash-banner.webp' . $img_ver ); ?>"
							alt="AL QIYAMAH GOLD" width="600" height="338" loading="lazy" decoding="async">
					</div>
					<div class="step-head">
						<span class="step-num">04</span>
						<span class="step-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 5h12"/><path d="M6 10h12"/><path d="M9 5c3.5 0 5 1.8 5 4.5S12.5 14 9 14l6 6"/></svg>
						</span>
					</div>
					<h3 data-i18n="step_4_title"><?php echo esc_html( $aq_t( 'step_4_title' ) ); ?></h3>
					<p data-i18n="step_4_desc"><?php echo esc_html( $aq_t( 'step_4_desc' ) ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<!-- 6. OUR BRANCHES SECTION (EQUAL CARD HEIGHTS) -->
	<section class="branches-section" id="branches">
		<div class="container">
			<div class="section-header section-header-ornate">
				<div class="ornate-diamond-top" aria-hidden="true">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#D6AD55" stroke-width="1.8"><path d="M6 3h12l4 6-10 12L2 9z"/><path d="M2 9h20"/></svg>
				</div>
				<div class="ornate-divider" aria-hidden="true">
					<span></span>
					<span class="section-eyebrow" style="margin-bottom:0;" data-i18n="branches_eyebrow"><?php echo esc_html( $aq_t( 'branches_eyebrow' ) ); ?></span>
					<span></span>
				</div>
				<h2 data-i18n="branches_heading"><?php echo esc_html( $aq_t( 'branches_heading' ) ); ?></h2>
				<p class="section-subtitle-italic" data-i18n="branches_subtitle"><?php echo esc_html( $aq_t( 'branches_subtitle' ) ); ?></p>
			</div>

			<div class="branches-grid">
				<?php foreach ( $branches as $idx => $branch ) : ?>
					<?php
					$phone_digits = preg_replace( '/\D+/', '', $branch->contact_number );
					$b_upper      = strtoupper( trim( (string) $branch->branch_name ) );
					$map_img_file = 'map-surandai.webp';
					if ( strpos( $b_upper, 'SANKARANKOVIL' ) !== false ) {
						$map_img_file = 'map-sankarankovil.webp';
					} elseif ( strpos( $b_upper, 'KADAYANALLUR' ) !== false ) {
						$map_img_file = 'map-kadayanallur.webp';
					} elseif ( strpos( $b_upper, 'ALANGULAM' ) !== false ) {
						$map_img_file = 'map-alangulam.webp';
					}
					$map_img_path = $theme_dir . '/assets/images/' . $map_img_file;
					$map_img_url  = $theme_uri . '/assets/images/' . $map_img_file . ( file_exists( $map_img_path ) ? '?v=' . filemtime( $map_img_path ) : '' );
					?>
					<article class="branch-card">
						<div class="branch-card-info">
							<div class="branch-top">
								<div class="branch-header">
									<span class="branch-pin" aria-hidden="true">
										<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
											<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
											<circle cx="12" cy="10" r="3"/>
										</svg>
									</span>
									<h3 data-branch-raw="<?php echo esc_attr( $branch->branch_name ); ?>"><?php echo esc_html( $aq_branch_name( $branch->branch_name ) ); ?></h3>
								</div>

								<div class="branch-body">
									<?php if ( ! empty( $branch->address_line ) ) : ?>
										<p class="branch-location"><strong data-i18n="branch_loc_lbl"><?php echo esc_html( $aq_t( 'branch_loc_lbl' ) ); ?></strong> <span data-branch-addr-raw="<?php echo esc_attr( $branch->address_line ); ?>"><?php echo esc_html( $aq_branch_addr( $branch->address_line ) ); ?></span></p>
									<?php endif; ?>

									<?php if ( ! empty( $branch->contact_number ) ) : ?>
										<p class="branch-phone"><strong data-i18n="branch_contact_lbl"><?php echo esc_html( $aq_t( 'branch_contact_lbl' ) ); ?></strong> <?php echo esc_html( $branch->contact_number ); ?></p>
									<?php endif; ?>
								</div>
							</div>

							<div class="branch-actions">
								<?php if ( ! empty( $branch->map_url ) ) : ?>
									<a href="<?php echo esc_url( $branch->map_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-pink btn-sm" data-i18n="branch_btn_dir">
										<?php echo esc_html( $aq_t( 'branch_btn_dir' ) ); ?>
									</a>
								<?php endif; ?>

								<?php if ( strlen( $phone_digits ) >= 10 ) : ?>
									<a href="tel:<?php echo esc_attr( $phone_digits ); ?>" class="btn btn-outline-rose btn-sm" data-i18n="branch_btn_contact">
										<?php echo esc_html( $aq_t( 'branch_btn_contact' ) ); ?>
									</a>
								<?php else : ?>
									<a href="#contact" class="btn btn-outline-rose btn-sm" data-i18n="branch_btn_contact">
										<?php echo esc_html( $aq_t( 'branch_btn_contact' ) ); ?>
									</a>
								<?php endif; ?>
							</div>
						</div>

						<div class="branch-mini-map">
							<img src="<?php echo esc_url( $map_img_url ); ?>"
								alt="<?php echo esc_attr( $branch->branch_name ); ?>"
								class="branch-map-photo"
								width="280" height="280" loading="lazy" decoding="async">
							<span class="branch-map-pin-badge branch-map-pin-overlay" aria-hidden="true">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
									<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
									<circle cx="12" cy="10" r="3"/>
								</svg>
							</span>
							<?php if ( ! empty( $branch->map_url ) ) : ?>
								<a href="<?php echo esc_url( $branch->map_url ); ?>"
									target="_blank"
									rel="noopener noreferrer"
									class="branch-map-link"
									aria-label="<?php echo esc_attr( $branch->branch_name ); ?>"></a>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 7. CONTACT SECTION (TWO-COLUMN LAYOUT) -->
	<section class="contact-section" id="contact">
		<div class="container">
			<div class="section-header">
				<span class="section-eyebrow" data-i18n="contact_eyebrow"><?php echo esc_html( $aq_t( 'contact_eyebrow' ) ); ?></span>
				<h2 data-i18n="contact_heading"><?php echo esc_html( $aq_t( 'contact_heading' ) ); ?></h2>
				<p data-i18n="contact_subtitle"><?php echo esc_html( $aq_t( 'contact_subtitle' ) ); ?></p>
			</div>

			<div class="contact-grid">
				<div class="contact-info-card">
					<h3 data-i18n="contact_card_title"><?php echo esc_html( $aq_t( 'contact_card_title' ) ); ?></h3>
					<p class="contact-lead" data-i18n="contact_card_lead"><?php echo esc_html( $aq_t( 'contact_card_lead' ) ); ?></p>

					<?php if ( ! empty( $contact_lines ) ) : ?>
						<ul class="contact-card-list">
							<?php foreach ( $contact_lines as $line ) : ?>
								<?php $digits = preg_replace( '/\D+/', '', $line ); ?>
								<li>
									<span class="contact-dot" aria-hidden="true">
										<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
									</span>
									<?php if ( strlen( $digits ) >= 10 ) : ?>
										<a href="tel:<?php echo esc_attr( $digits ); ?>"><?php echo esc_html( $line ); ?></a>
									<?php else : ?>
										<span><?php echo esc_html( $line ); ?></span>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<?php if ( ! empty( $settings['admin_email'] ) ) : ?>
						<div class="contact-email-box">
							<strong data-i18n="contact_email_lbl"><?php echo esc_html( $aq_t( 'contact_email_lbl' ) ); ?></strong>
							<a href="mailto:<?php echo esc_attr( $settings['admin_email'] ); ?>"><?php echo esc_html( $settings['admin_email'] ); ?></a>
						</div>
					<?php endif; ?>
				</div>

				<div class="contact-cta-card">
					<span class="info-tag" data-i18n="contact_cta_tag"><?php echo esc_html( $aq_t( 'contact_cta_tag' ) ); ?></span>
					<h3 data-i18n="contact_cta_title"><?php echo esc_html( $aq_t( 'contact_cta_title' ) ); ?></h3>
					<p data-i18n="contact_cta_desc">
						<?php echo esc_html( $aq_t( 'contact_cta_desc' ) ); ?>
					</p>
					<div class="contact-cta-actions">
						<a href="#calculator" class="btn btn-pink" data-i18n="contact_cta_btn1"><?php echo esc_html( $aq_t( 'contact_cta_btn1' ) ); ?></a>
						<?php if ( $wa_digits ) : ?>
							<a href="<?php echo esc_url( 'https://wa.me/' . rawurlencode( $wa_digits ) ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-rose" data-i18n="contact_cta_btn2">
								<?php echo esc_html( $aq_t( 'contact_cta_btn2' ) ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

</main>

<?php
get_footer();
