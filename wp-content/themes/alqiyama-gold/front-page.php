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
?>

<main id="main-content">

	<!-- 1. HERO SECTION (TWO-COLUMN: CONTENT LEFT, JEWELLERY IMAGE RIGHT) -->
	<section class="hero-section">
		<div class="container hero-grid">
			<div class="hero-content">
				<span class="hero-eyebrow">AL QIYAMAH GOLD &bull; TRUST IS OUR TREASURE</span>
				<h1>Sell Your Old Gold With Confidence</h1>
				<p class="hero-subtitle">
					Transparent daily gold rates, precision weighing, and courteous branch inspection. Unlock the true value of your gold ornaments with complete peace of mind.
				</p>
				<p class="hero-tamil-line" lang="ta">
					உங்கள் நம்பிக்கையின் நகை விற்பனை மையம் &mdash; உயர்ந்த விலை &amp; உடனடி பணம்!
				</p>
				<div class="hero-actions">
					<a href="#gold-rate" class="btn btn-pink">Check Today's Gold Rate</a>
					<a href="#calculator" class="btn btn-outline-rose">Calculate Your Gold Value</a>
				</div>
				<div class="hero-trust-strip">
					<div class="trust-item">
						<span class="mini-icon-badge" aria-hidden="true">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
						</span>
						<div class="trust-item-text"><strong>100%</strong><span>Transparent Valuation</span></div>
					</div>
					<div class="trust-item">
						<span class="mini-icon-badge" aria-hidden="true">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
						</span>
						<div class="trust-item-text"><strong>Live</strong><span>Daily Updated Rate</span></div>
					</div>
					<div class="trust-item">
						<span class="mini-icon-badge" aria-hidden="true">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
						</span>
						<div class="trust-item-text"><strong>4 Branches</strong><span>Direct Inspection</span></div>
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
							alt="Old Gold Buying Services - Turn Your Old Gold into Instant Cash" width="1400" height="788" loading="lazy" decoding="async">
					</div>
					<div class="showcase-tile-body">
						<span class="tile-tag">OLD GOLD BUYING</span>
						<h3>Sell Gold Ornaments</h3>
						<p>Instant value calculation at today's live rate.</p>
					</div>
				</a>

				<a href="#about-us" class="showcase-tile">
					<div class="showcase-tile-img">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/jewel-3.webp' . $img_ver ); ?>"
							alt="Pledged and auction gold jewellery release support" width="800" height="600" loading="lazy" decoding="async">
					</div>
					<div class="showcase-tile-body">
						<span class="tile-tag">PLEDGE RELEASE</span>
						<h3>Pledged &amp; Auction Gold Release</h3>
						<p>Transparent support to release &amp; value pledged gold.</p>
					</div>
				</a>

				<a href="#branches" class="showcase-tile">
					<div class="showcase-tile-img">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/jewel-5.webp' . $img_ver ); ?>"
							alt="Visit our 4 branches across Tenkasi district" width="800" height="600" loading="lazy" decoding="async">
					</div>
					<div class="showcase-tile-body">
						<span class="tile-tag">4 TRUSTED BRANCHES</span>
						<h3>In-Person Inspection</h3>
						<p>Surandai &bull; Sankarankovil &bull; Kadayanallur &bull; Alangulam</p>
					</div>
				</a>
			</div>
		</div>
	</section>

	<!-- 2. ABOUT US (TAMIL CONTENT IN STRUCTURED TWO-COLUMN LAYOUT) -->
	<section class="about-section" id="about-us" lang="ta">
		<div class="container">
			<div class="about-split-card">
				<div class="about-split-grid">
					<div class="about-left">
						<div class="about-eyebrow-row">
							<span class="about-diamond" aria-hidden="true">&#9670;</span>
							<span class="section-eyebrow" style="margin-bottom:0;">ABOUT US</span>
							<span class="about-eyebrow-line" aria-hidden="true"></span>
						</div>

						<h2 class="about-brand-title">Al Qiyamah <span>Gold</span></h2>
						<p class="about-tagline">Cash for Gold &ndash; Trust Our Treasure</p>

						<div class="about-tamil-blocks">
							<div class="tamil-block">
								<p class="tamil-lead">உங்கள் நம்பிக்கையின் நகை விற்பனை மையம்!</p>
								<p class="tamil-copy">
									பழைய தங்க நகைகளை விற்க வேண்டுமா? வங்கி அடகு அல்லது ஏல நகைகளை மீட்டுக்கொள்ள வேண்டுமா?
								</p>
							</div>

							<div class="tamil-highlight-box">
								<strong>கவலை வேண்டாம்!</strong>
								<p>உங்களுக்கு உயர்ந்த விலை மற்றும் உடனடி பணம் வழங்குகிறோம்!</p>
							</div>

							<div class="tamil-block">
								<p class="tamil-motto">நம்பிக்கை... நேர்மை... விரைவான சேவை...</p>
								<ul class="tamil-service-list">
									<li>பழைய தங்க நகைகள் கொள்முதல்</li>
									<li>வங்கி அடகு &amp; ஏல நகை மீட்பு உதவி</li>
									<li>துல்லியமான எடை &amp; உடனடி பணம்</li>
								</ul>
							</div>
						</div>

						<div class="about-actions">
							<a href="#gold-rate" class="btn btn-pink btn-sm">இன்றைய தங்க விலை</a>
							<a href="#calculator" class="btn btn-outline-rose btn-sm">மதிப்பை கணக்கிடுங்கள்</a>
						</div>
					</div>

					<div class="about-right">
						<div class="about-image-frame">
							<img src="<?php echo esc_url( $theme_uri . '/assets/images/jewel-4.webp' . $img_ver ); ?>"
								alt="Al Qiyamah Gold bridal ruby necklace and jhumkas"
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
							<strong>Trusted &amp; Transparent</strong>
							<span>100% Trust</span>
						</div>
					</div>
					<div class="trust-bar-item">
						<span class="trust-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
						</span>
						<div>
							<strong>Instant Payment</strong>
							<span>Quick &amp; Safe</span>
						</div>
					</div>
					<div class="trust-bar-item">
						<span class="trust-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v18"/><path d="M5 7h14"/><path d="M3 14l2-7 2 7a2 2 0 0 1-4 0z"/><path d="M17 14l2-7 2 7a2 2 0 0 1-4 0z"/></svg>
						</span>
						<div>
							<strong>Best Market Price</strong>
							<span>Get the Highest Value</span>
						</div>
					</div>
					<div class="trust-bar-item">
						<span class="trust-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
						</span>
						<div>
							<strong>Professional Service</strong>
							<span>Always With You</span>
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
					<span class="section-eyebrow" style="margin-bottom:0;">LIVE MARKET VALUATION</span>
					<span></span>
				</div>
				<h2>Today's Gold Rate</h2>
				<p class="section-subtitle-italic">Updated directly by our administration for fair, transparent old gold buying.</p>
			</div>

			<!-- TOP: Horizontal Split Live Rate Spotlight Card -->
			<div class="rate-spotlight-card">
				<div class="rate-spotlight-media">
					<img src="<?php echo esc_url( $theme_uri . '/assets/images/jewel-5.webp' . $img_ver ); ?>"
						alt="22K Temple Gold Necklace and Jhumkas" width="1000" height="1400" loading="lazy" decoding="async">
					<span class="rate-badge-clean">
						<span class="live-dot" aria-hidden="true"></span>
						<?php echo $rate_available ? 'LIVE ACTIVE RATE' : 'RATE NOTICE'; ?>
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

					<span class="rate-label">TODAY'S GOLD RATE</span>
					<?php if ( $rate_available ) : ?>
						<div class="rate-value" id="displayTodayRate">₹<?php echo esc_html( $rate_formatted ); ?> <span>/ Gram</span></div>
						<p class="rate-date-clean">
							Applicable Date: <?php echo esc_html( $rate_date_disp ); ?><?php echo $rate_time_disp ? ' &bull; Updated ' . esc_html( $rate_time_disp ) : ''; ?>
						</p>
					<?php else : ?>
						<div class="rate-unavailable" id="displayTodayRate">Gold Rate Currently Unavailable</div>
						<p class="rate-date-clean">Please check back shortly or contact your nearest branch.</p>
					<?php endif; ?>

					<a href="#calculator" class="btn btn-pink">Calculate Your Gold Value &rsaquo;</a>
				</div>
			</div>

			<!-- MIDDLE: 3-Column Equal Valuation Feature Cards -->
			<div class="rate-features-3col">
				<div class="rate-feature-card">
					<div class="rate-feature-head">
						<span class="rate-feature-icon-white" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2"><path d="M12 3v18"/><path d="M5 7h14"/><path d="M3 14l2-7 2 7a2 2 0 0 1-4 0z"/><path d="M17 14l2-7 2 7a2 2 0 0 1-4 0z"/></svg>
						</span>
						<span class="rate-pill-tag">PRECISION WEIGHING</span>
					</div>
					<h3>Honest Valuation for Every Gram of Your Gold</h3>
					<p>
						Whether you are selling antique ornaments, broken jewellery, or gold coins, our specialists weigh and verify your gold right in front of you with complete clarity.
					</p>
				</div>

				<div class="rate-feature-card">
					<div class="rate-feature-head">
						<span class="rate-feature-icon-white" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
						</span>
						<span class="rate-pill-tag">TRANSPARENT PRICING</span>
					</div>
					<h3>Zero Hidden Charges</h3>
					<p>Clear per-gram calculation based on today's published rate.</p>
				</div>

				<div class="rate-feature-card">
					<div class="rate-feature-head">
						<span class="rate-feature-icon-white" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
						</span>
						<span class="rate-pill-tag">BRANCH ASSURANCE</span>
					</div>
					<h3>In-Person Verification</h3>
					<p>Purity &amp; final purchase value confirmed transparently at our branch.</p>
				</div>
			</div>

			<!-- BOTTOM: Clean Horizontal Benefit Strip -->
			<div class="rate-benefit-strip">
				<div class="rate-benefit-item">
					<span class="rate-benefit-dot" aria-hidden="true">&#10003;</span>
					<span>100% Transparent Market Rate</span>
				</div>
				<div class="rate-benefit-item">
					<span class="rate-benefit-dot" aria-hidden="true">&#10003;</span>
					<span>Open &amp; Accurate Weighing</span>
				</div>
				<div class="rate-benefit-item">
					<span class="rate-benefit-dot" aria-hidden="true">&#10003;</span>
					<span>Direct Branch Inspection</span>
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
				<h2>Gold Calculator</h2>
				<p class="section-subtitle-italic">Know the Value of Your Gold Instantly</p>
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
								<span class="calc-rate-title">TODAY'S GOLD RATE</span>
								<?php if ( $rate_available ) : ?>
									<strong class="calc-rate-amount">₹<?php echo esc_html( $rate_formatted ); ?> / Gram</strong>
								<?php else : ?>
									<strong class="calc-rate-unavailable">Gold Rate Currently Unavailable</strong>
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
								Enter Gold Weight (in grams)
							</label>
							<div class="input-with-unit">
								<input type="number" id="calcGoldWeight" min="0.01" max="100000" step="0.01"
									placeholder="e.g. 10 or 12.50"
									<?php echo $rate_available ? '' : 'disabled'; ?> />
								<span class="unit-badge">
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M12 3v18"/><path d="M5 7h14"/><path d="M3 14l2-7 2 7a2 2 0 0 1-4 0z"/><path d="M17 14l2-7 2 7a2 2 0 0 1-4 0z"/></svg>
									Grams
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
									Today's Gold Rate
								</span>
								<strong id="calcRateDisplay"><?php echo $rate_available ? '₹' . esc_html( $rate_formatted ) . ' / g' : 'Unavailable'; ?></strong>
							</div>
							<div class="breakdown-row">
								<span class="row-label-wrap">
									<span class="row-icon-badge" aria-hidden="true">
										<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M12 8v8"/><path d="M8 12h8"/></svg>
									</span>
									Entered Weight
								</span>
								<strong id="calcWeightDisplay">0 g</strong>
							</div>
							<div class="breakdown-row">
								<span class="row-label-wrap">
									<span class="row-icon-badge" aria-hidden="true">
										<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
									</span>
									Purity &amp; Deductions
								</span>
								<span>Confirmed at branch inspection</span>
							</div>
							<div class="breakdown-total">
								<span>
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
										<ellipse cx="12" cy="7" rx="7" ry="3" fill="#D6AD55" stroke="#8C6715" stroke-width="1.2"/>
										<path d="M5 7v5c0 1.66 3.13 3 7 3s7-1.34 7-3V7" fill="#E5C57B" stroke="#8C6715" stroke-width="1.2"/>
										<path d="M5 12v5c0 1.66 3.13 3 7 3s7-1.34 7-3v-5" fill="#C99D3E" stroke="#8C6715" stroke-width="1.2"/>
									</svg>
									Estimated Total
								</span>
								<strong id="calcEstimatedTotal">₹0</strong>
							</div>
						</div>
					</div>

					<p class="calc-disclaimer">
						<span class="disclaimer-icon" aria-hidden="true">i</span>
						<span><strong>Disclaimer:</strong> This is an estimated calculation based on today's rate. The final purchase amount will be confirmed after physical gold inspection and purity verification at your selected branch.</span>
					</p>
				</div>

				<!-- Right: Customer Inquiry Form -->
				<div class="luxury-card inquiry-card">
					<div class="inquiry-card-header">
						<div class="calc-banner-thumb" aria-hidden="true">
							<img src="<?php echo esc_url( $theme_uri . '/assets/images/jewel-3.webp' . $img_ver ); ?>" alt="" width="60" height="60" loading="lazy" decoding="async">
						</div>
						<div class="inquiry-header-text">
							<h3>Sell Gold Inquiry Form</h3>
							<span>Instant valuation &amp; branch confirmation</span>
						</div>
					</div>

					<form id="oldGoldInquiryForm" novalidate>
						<div class="form-row-split">
							<div class="form-row">
								<label for="inquiryName" class="icon-label">
									<span class="field-icon-badge" aria-hidden="true">
										<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
									</span>
									Customer Name <span class="req">*</span>
								</label>
								<input type="text" id="inquiryName" name="customer_name" required placeholder="Enter your full name" autocomplete="name" />
								<p class="field-error" id="errName"></p>
							</div>
							<div class="form-row">
								<label for="inquiryMobile" class="icon-label">
									<span class="field-icon-badge" aria-hidden="true">
										<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
									</span>
									Mobile Number <span class="req">*</span>
								</label>
								<input type="tel" id="inquiryMobile" name="mobile_number" required inputmode="numeric" maxlength="14" pattern="[0-9]{10}" placeholder="10-digit mobile number (e.g. 9876543210)" autocomplete="tel" />
								<p class="field-error" id="errMobile"></p>
							</div>
						</div>

						<div class="form-row-split">
							<div class="form-row">
								<label for="inquiryWeight" class="icon-label">
									<span class="field-icon-badge" aria-hidden="true">
										<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 3v18"/><path d="M5 7h14"/><path d="M3 14l2-7 2 7a2 2 0 0 1-4 0z"/><path d="M17 14l2-7 2 7a2 2 0 0 1-4 0z"/></svg>
									</span>
									Gold Weight (grams) <span class="req">*</span>
								</label>
								<input type="number" id="inquiryWeight" name="gold_weight" step="0.01" min="0.01" required placeholder="0.00" />
								<p class="field-error" id="errWeight"></p>
							</div>
							<div class="form-row">
								<label for="inquiryRateReadonly" class="icon-label">
									<span class="field-icon-badge" aria-hidden="true">
										<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 3h12l4 6-10 12L2 9z"/></svg>
									</span>
									Today's Gold Rate
								</label>
								<input type="text" id="inquiryRateReadonly" readonly
									value="<?php echo $rate_available ? '₹' . esc_attr( $rate_formatted ) . ' / g' : 'Unavailable'; ?>" />
							</div>
						</div>

						<div class="form-row-split">
							<div class="form-row">
								<label for="inquiryTotalReadonly" class="icon-label">
									<span class="field-icon-badge" aria-hidden="true">
										<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M9 8h6M9 12h6M11 12l4 5"/></svg>
									</span>
									Estimated Total Amount
								</label>
								<input type="text" id="inquiryTotalReadonly" readonly value="₹0" />
							</div>
							<div class="form-row">
								<label for="inquiryBranch" class="icon-label">
									<span class="field-icon-badge" aria-hidden="true">
										<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
									</span>
									Select Preferred Branch <span class="req">*</span>
								</label>
								<select id="inquiryBranch" name="branch_id" required>
									<option value="">-- Choose Branch --</option>
									<?php foreach ( $branches as $branch ) : ?>
										<option value="<?php echo esc_attr( $branch->id ); ?>">
											<?php echo esc_html( $branch->branch_name ); ?>
										</option>
									<?php endforeach; ?>
								</select>
								<p class="field-error" id="errBranch"></p>
							</div>
						</div>

						<div class="form-feedback" id="inquiryFormError" role="alert" hidden></div>

						<button type="submit" class="btn btn-rose btn-full" id="inquirySubmitBtn" <?php echo $rate_available ? '' : 'disabled'; ?>>
							Submit Inquiry &rsaquo;
						</button>
					</form>

					<!-- Success State -->
					<div class="inquiry-success" id="inquirySuccessBox" hidden>
						<div class="success-badge">INQUIRY SUBMITTED</div>
						<h4>Thank You! Your Inquiry is Registered</h4>
						<p id="inquirySuccessMsg"></p>
						<div class="success-summary">
							<div><span>Reference:</span> <strong id="successRef"></strong></div>
							<div><span>Branch:</span> <strong id="successBranch"></strong></div>
							<div><span>Estimated Total:</span> <strong id="successTotal"></strong></div>
						</div>
						<a href="#" id="whatsappInquiryBtn" class="btn btn-rose btn-full" target="_blank" rel="noopener noreferrer">
							Send Inquiry on WhatsApp
						</a>
						<button type="button" class="btn btn-outline-rose btn-full" id="newInquiryBtn" style="margin-top: 10px;">
							Calculate Another Weight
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
					<span class="section-eyebrow" style="margin-bottom:0;">SIMPLE &amp; TRANSPARENT</span>
					<span></span>
				</div>
				<h2>How It Works</h2>
				<p class="section-subtitle-italic">Four simple steps from checking today's gold rate to receiving your payment.</p>
			</div>

			<div class="process-grid">
				<div class="process-card">
					<div class="step-photo">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/jewel-1.webp' . $img_ver ); ?>"
							alt="Check Today's Gold Rate" width="600" height="338" loading="lazy" decoding="async">
					</div>
					<div class="step-head">
						<span class="step-num">01</span>
						<span class="step-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
						</span>
					</div>
					<h3>Check Today's Gold Rate</h3>
					<p>View our live daily gold buying rate updated directly by our administration.</p>
				</div>
				<div class="process-card">
					<div class="step-photo">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/jewel-3.webp' . $img_ver ); ?>"
							alt="Calculate Gold Value" width="600" height="338" loading="lazy" decoding="async">
					</div>
					<div class="step-head">
						<span class="step-num">02</span>
						<span class="step-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="8" y1="16" x2="12" y2="16"/></svg>
						</span>
					</div>
					<h3>Calculate Gold Value</h3>
					<p>Enter your gold weight in grams to instantly see your estimated total in Indian Rupees.</p>
				</div>
				<div class="process-card">
					<div class="step-photo">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/jewel-5.webp' . $img_ver ); ?>"
							alt="Visit Branch or Contact Us" width="600" height="338" loading="lazy" decoding="async">
					</div>
					<div class="step-head">
						<span class="step-num">03</span>
						<span class="step-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
						</span>
					</div>
					<h3>Visit Branch or Contact Us</h3>
					<p>Select your preferred branch, submit your inquiry, and bring your old gold for inspection.</p>
				</div>
				<div class="process-card">
					<div class="step-photo">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/old-gold-cash-banner.webp' . $img_ver ); ?>"
							alt="Receive Payment" width="600" height="338" loading="lazy" decoding="async">
					</div>
					<div class="step-head">
						<span class="step-num">04</span>
						<span class="step-icon" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 5h12"/><path d="M6 10h12"/><path d="M9 5c3.5 0 5 1.8 5 4.5S12.5 14 9 14l6 6"/></svg>
						</span>
					</div>
					<h3>Receive Payment</h3>
					<p>After transparent physical verification at our branch, receive your confirmed payment promptly.</p>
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
					<span class="section-eyebrow" style="margin-bottom:0;">VISIT US</span>
					<span></span>
				</div>
				<h2>Our Branches</h2>
				<p class="section-subtitle-italic">Choose your nearest Al Qiyamah Gold branch for physical gold inspection and verification.</p>
			</div>

			<div class="branches-grid">
				<?php foreach ( $branches as $branch ) : ?>
					<?php
					$phone_digits = preg_replace( '/\D+/', '', $branch->contact_number );
					?>
					<article class="branch-card">
						<div class="branch-top">
							<div class="branch-header">
								<span class="branch-pin" aria-hidden="true">
									<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
										<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
										<circle cx="12" cy="10" r="3"/>
									</svg>
								</span>
								<h3><?php echo esc_html( $branch->branch_name ); ?></h3>
							</div>

							<div class="branch-body">
								<?php if ( ! empty( $branch->address_line ) ) : ?>
									<p class="branch-location"><strong>Location:</strong> <?php echo esc_html( $branch->address_line ); ?></p>
								<?php endif; ?>

								<?php if ( ! empty( $branch->contact_number ) ) : ?>
									<p class="branch-phone"><strong>Contact:</strong> <?php echo esc_html( $branch->contact_number ); ?></p>
								<?php endif; ?>
							</div>
						</div>

						<div class="branch-actions">
							<?php if ( ! empty( $branch->map_url ) ) : ?>
								<a href="<?php echo esc_url( $branch->map_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-pink btn-sm">
									Get Directions
								</a>
							<?php endif; ?>

							<?php if ( strlen( $phone_digits ) >= 10 ) : ?>
								<a href="tel:<?php echo esc_attr( $phone_digits ); ?>" class="btn btn-outline-rose btn-sm">
									Contact
								</a>
							<?php else : ?>
								<a href="#contact" class="btn btn-outline-rose btn-sm">
									Contact
								</a>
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
				<span class="section-eyebrow">GET IN TOUCH</span>
				<h2>Contact Al Qiyamah Gold</h2>
				<p>Reach out to our team for today's gold rate, pledged jewellery release guidance, or branch directions.</p>
			</div>

			<div class="contact-grid">
				<div class="contact-info-card">
					<h3>Direct Business Contacts</h3>
					<p class="contact-lead">Speak directly with our branch specialists for transparent old gold valuation.</p>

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
							<strong>Email:</strong>
							<a href="mailto:<?php echo esc_attr( $settings['admin_email'] ); ?>"><?php echo esc_html( $settings['admin_email'] ); ?></a>
						</div>
					<?php endif; ?>
				</div>

				<div class="contact-cta-card">
					<span class="info-tag">SELL OLD GOLD</span>
					<h3>Ready to Value Your Gold?</h3>
					<p>
						Use our instant calculator to estimate your gold value at today's rate and submit your inquiry directly to your preferred branch.
					</p>
					<div class="contact-cta-actions">
						<a href="#calculator" class="btn btn-pink">Open Gold Calculator &amp; Form</a>
						<?php if ( $wa_digits ) : ?>
							<a href="<?php echo esc_url( 'https://wa.me/' . rawurlencode( $wa_digits ) ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-rose">
								Chat on WhatsApp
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
