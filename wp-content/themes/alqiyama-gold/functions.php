<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ALQIYAMA_THEME_VERSION', '1.0.0' );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', [ 'style', 'script', 'navigation-widgets' ] );
} );

add_action( 'wp_enqueue_scripts', function () {
	$theme_uri = get_template_directory_uri();

	wp_enqueue_style(
		'alqiyama-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Noto+Sans+Tamil:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
		[],
		null
	);

	$css_path = get_template_directory() . '/assets/css/main.min.css';
	$js_path  = get_template_directory() . '/assets/js/main.min.js';
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : ALQIYAMA_THEME_VERSION;
	$js_ver   = file_exists( $js_path ) ? (string) filemtime( $js_path ) : ALQIYAMA_THEME_VERSION;

	wp_enqueue_style(
		'alqiyama-main',
		$theme_uri . '/assets/css/main.min.css',
		[ 'alqiyama-google-fonts' ],
		$css_ver
	);

	wp_enqueue_script(
		'alqiyama-main',
		$theme_uri . '/assets/js/main.min.js',
		[],
		$js_ver,
		true
	);

	$today_rate_row = class_exists( 'AlQiyama_DB' ) ? AlQiyama_DB::get_today_rate() : null;
	$rate_value     = $today_rate_row ? (float) $today_rate_row->rate_per_gram : 0;

	wp_localize_script(
		'alqiyama-main',
		'alqiyamaData',
		[
			'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
			'nonce'         => wp_create_nonce( 'alqiyama_inquiry_nonce' ),
			'todayRate'     => $rate_value,
			'rateAvailable' => $rate_value > 0,
		]
	);
} );
