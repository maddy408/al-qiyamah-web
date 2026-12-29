<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Sell your old gold with confidence at Al Qiyamah Gold. Transparent live gold rate, instant valuation calculator, and trusted branch inspection.">
	<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.webp' ); ?>" type="image/webp">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="top-promo-bar">
	<div class="container top-promo-inner">
		<span>AL QIYAMAH GOLD &bull; TRUST IS OUR TREASURE</span>
		<span>Surandai &bull; Sankarankovil &bull; Kadayanallur &bull; Alangulam</span>
	</div>
</div>

<header class="site-header" id="top">
	<div class="container header-inner">
		<a href="#top" class="brand-logo" aria-label="Al Qiyamah Gold Home">
			<span class="brand-logo-wrap">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.webp' ); ?>"
					alt="Al Qiyamah Gold Logo"
					width="48" height="48" decoding="async" class="brand-logo-img">
			</span>
			<span class="brand-text">
				<span class="brand-name">AL QIYAMAH GOLD</span>
				<span class="brand-tag">TRUST IS OUR TREASURE</span>
			</span>
		</a>

		<nav class="desktop-nav" aria-label="Primary Navigation">
			<a href="#about-us" class="nav-pill-active">About Us</a>
			<a href="#gold-rate">Today's Rate</a>
			<a href="#calculator">Calculator</a>
			<a href="#process">How It Works</a>
			<a href="#branches">Branches</a>
			<a href="#contact">Contact</a>
			<a href="#calculator" class="nav-cta">Sell Gold Now <span class="cta-arrow" aria-hidden="true">&rsaquo;</span></a>
		</nav>

		<button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Open menu" aria-expanded="false" aria-controls="mobileDrawer">
			<span></span><span></span><span></span>
		</button>
	</div>

	<div class="mobile-drawer" id="mobileDrawer" hidden>
		<nav aria-label="Mobile Navigation">
			<a href="#about-us">About Us</a>
			<a href="#gold-rate">Today's Rate</a>
			<a href="#calculator">Gold Calculator</a>
			<a href="#process">How to Sell</a>
			<a href="#branches">Our Branches</a>
			<a href="#contact">Contact Us</a>
			<a href="#calculator" class="btn btn-gold mobile-drawer-cta">Calculate Gold Value</a>
		</nav>
	</div>
</header>

<div class="page-luxury-backdrop" aria-hidden="true">
	<svg class="backdrop-top-ribbon" viewBox="0 0 1440 120" preserveAspectRatio="none">
		<path d="M0,18 C360,92 720,0 1080,68 C1260,102 1380,45 1440,22 L1440,0 L0,0 Z" fill="#FCE8ED" opacity="0.72"/>
		<path d="M0,18 C360,92 720,0 1080,68 C1260,102 1380,45 1440,22" fill="none" stroke="#D6AD55" stroke-width="1.5" opacity="0.55"/>
	</svg>
	<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/footer-necklace.webp' ); ?>"
		alt="" class="backdrop-left-jewel" loading="eager" decoding="async">
	<svg class="backdrop-right-scale" viewBox="0 0 260 220" fill="none">
		<defs>
			<linearGradient id="bgScaleGold" x1="0" y1="0" x2="260" y2="220" gradientUnits="userSpaceOnUse">
				<stop stop-color="#F7E7B4"/>
				<stop offset="0.5" stop-color="#D6AD55"/>
				<stop offset="1" stop-color="#9A7215"/>
			</linearGradient>
		</defs>
		<path d="M85 196H175L167 184H93L85 196Z" fill="url(#bgScaleGold)"/>
		<rect x="126" y="42" width="8" height="142" rx="3" fill="url(#bgScaleGold)"/>
		<circle cx="130" cy="34" r="9" stroke="url(#bgScaleGold)" stroke-width="3" fill="#FFF9ED"/>
		<path d="M36 56C68 46 192 46 224 56" stroke="url(#bgScaleGold)" stroke-width="4.5" stroke-linecap="round"/>
		<line x1="42" y1="55" x2="24" y2="122" stroke="#D6AD55" stroke-width="1.6"/>
		<line x1="42" y1="55" x2="60" y2="122" stroke="#D6AD55" stroke-width="1.6"/>
		<path d="M18 122C18 136 66 136 66 122H18Z" fill="url(#bgScaleGold)"/>
		<line x1="218" y1="55" x2="200" y2="122" stroke="#D6AD55" stroke-width="1.6"/>
		<line x1="218" y1="55" x2="236" y2="122" stroke="#D6AD55" stroke-width="1.6"/>
		<path d="M194 122C194 136 242 136 242 122H194Z" fill="url(#bgScaleGold)"/>
	</svg>
	<svg class="backdrop-bottom-ribbon" viewBox="0 0 1440 120" preserveAspectRatio="none">
		<path d="M0,96 C320,28 720,114 1100,46 C1280,14 1380,68 1440,86 L1440,120 L0,120 Z" fill="#F4C6CE" opacity="0.52"/>
		<path d="M0,96 C320,28 720,114 1100,46 C1280,14 1380,68 1440,86" fill="none" stroke="#D6AD55" stroke-width="2" opacity="0.7"/>
	</svg>
</div>
