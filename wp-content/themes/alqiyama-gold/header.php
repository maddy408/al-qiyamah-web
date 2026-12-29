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

<?php
$aq_lang = class_exists( 'AlQiyama_I18n' ) ? AlQiyama_I18n::get_lang() : 'default';
$aq_t    = function ( $key ) use ( $aq_lang ) {
	return class_exists( 'AlQiyama_I18n' ) ? AlQiyama_I18n::t( $key, $aq_lang ) : $key;
};
?>
<div class="top-promo-bar">
	<div class="container top-promo-inner">
		<span data-i18n="promo_brand"><?php echo esc_html( $aq_t( 'promo_brand' ) ); ?></span>
		<span data-i18n="promo_branches"><?php echo esc_html( $aq_t( 'promo_branches' ) ); ?></span>
	</div>
</div>

<header class="site-header" id="top">
	<div class="container header-inner">
		<a href="#top" class="brand-logo" aria-label="AL QIYAMAH GOLD">
			<span class="brand-logo-wrap">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.webp' ); ?>"
					alt="AL QIYAMAH GOLD"
					width="48" height="48" decoding="async" class="brand-logo-img">
			</span>
			<span class="brand-text">
				<span class="brand-name">AL QIYAMAH GOLD</span>
				<span class="brand-tag" data-i18n="brand_tagline"><?php echo esc_html( $aq_t( 'brand_tagline' ) ); ?></span>
			</span>
		</a>

		<nav class="desktop-nav" aria-label="Primary Navigation">
			<a href="#about-us" class="nav-pill-active" data-i18n="nav_about"><?php echo esc_html( $aq_t( 'nav_about' ) ); ?></a>
			<a href="#gold-rate" data-i18n="nav_rate"><?php echo esc_html( $aq_t( 'nav_rate' ) ); ?></a>
			<a href="#calculator" data-i18n="nav_calculator"><?php echo esc_html( $aq_t( 'nav_calculator' ) ); ?></a>
			<a href="#process" data-i18n="nav_process"><?php echo esc_html( $aq_t( 'nav_process' ) ); ?></a>
			<a href="#branches" data-i18n="nav_branches"><?php echo esc_html( $aq_t( 'nav_branches' ) ); ?></a>
			<a href="#contact" data-i18n="nav_contact"><?php echo esc_html( $aq_t( 'nav_contact' ) ); ?></a>

			<div class="lang-switcher" role="group" data-i18n-aria="lang_switcher_aria" aria-label="<?php echo esc_attr( $aq_t( 'lang_switcher_aria' ) ); ?>">
				<button type="button" class="lang-btn <?php echo 'en' === $aq_lang ? 'is-active' : ''; ?>" data-lang="en" aria-pressed="<?php echo 'en' === $aq_lang ? 'true' : 'false'; ?>">English</button>
				<button type="button" class="lang-btn <?php echo 'ta' === $aq_lang ? 'is-active' : ''; ?>" data-lang="ta" aria-pressed="<?php echo 'ta' === $aq_lang ? 'true' : 'false'; ?>">தமிழ்</button>
			</div>

			<a href="#calculator" class="nav-cta"><span data-i18n="nav_cta"><?php echo esc_html( $aq_t( 'nav_cta' ) ); ?></span> <span class="cta-arrow" aria-hidden="true">&rsaquo;</span></a>
		</nav>

		<div class="header-mobile-controls">
			<div class="lang-switcher lang-switcher--mobile" role="group" data-i18n-aria="lang_switcher_aria" aria-label="<?php echo esc_attr( $aq_t( 'lang_switcher_aria' ) ); ?>">
				<button type="button" class="lang-btn <?php echo 'en' === $aq_lang ? 'is-active' : ''; ?>" data-lang="en" aria-pressed="<?php echo 'en' === $aq_lang ? 'true' : 'false'; ?>">EN</button>
				<button type="button" class="lang-btn <?php echo 'ta' === $aq_lang ? 'is-active' : ''; ?>" data-lang="ta" aria-pressed="<?php echo 'ta' === $aq_lang ? 'true' : 'false'; ?>">தமிழ்</button>
			</div>
			<button class="mobile-menu-btn" id="mobileMenuBtn" data-i18n-aria="menu_open_aria" aria-label="<?php echo esc_attr( $aq_t( 'menu_open_aria' ) ); ?>" aria-expanded="false" aria-controls="mobileDrawer">
				<span></span><span></span><span></span>
			</button>
		</div>
	</div>

	<div class="mobile-drawer" id="mobileDrawer" hidden>
		<nav aria-label="Mobile Navigation">
			<a href="#about-us" data-i18n="nav_about"><?php echo esc_html( $aq_t( 'nav_about' ) ); ?></a>
			<a href="#gold-rate" data-i18n="nav_rate"><?php echo esc_html( $aq_t( 'nav_rate' ) ); ?></a>
			<a href="#calculator" data-i18n="mobile_nav_calc"><?php echo esc_html( $aq_t( 'mobile_nav_calc' ) ); ?></a>
			<a href="#process" data-i18n="mobile_nav_process"><?php echo esc_html( $aq_t( 'mobile_nav_process' ) ); ?></a>
			<a href="#branches" data-i18n="mobile_nav_branches"><?php echo esc_html( $aq_t( 'mobile_nav_branches' ) ); ?></a>
			<a href="#contact" data-i18n="mobile_nav_contact"><?php echo esc_html( $aq_t( 'mobile_nav_contact' ) ); ?></a>
			<a href="#calculator" class="btn btn-gold mobile-drawer-cta" data-i18n="mobile_nav_cta"><?php echo esc_html( $aq_t( 'mobile_nav_cta' ) ); ?></a>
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
