<?php
/**
 * Plugin Name: Al Qiyama Gold Core
 * Description: Dynamic gold rate management, old gold calculator backend, branch management, and customer inquiry processing for Al Qiyama Jewel.
 * Version: 1.0.0
 * Author: Al Qiyama Jewel
 * Text Domain: alqiyama-gold-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ALQIYAMA_CORE_VERSION', '1.1.0' );
define( 'ALQIYAMA_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'ALQIYAMA_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once ALQIYAMA_CORE_PATH . 'includes/class-alqiyama-db.php';
require_once ALQIYAMA_CORE_PATH . 'includes/class-alqiyama-i18n.php';
require_once ALQIYAMA_CORE_PATH . 'includes/class-alqiyama-admin.php';
require_once ALQIYAMA_CORE_PATH . 'includes/class-alqiyama-ajax.php';
require_once ALQIYAMA_CORE_PATH . 'includes/class-alqiyama-smtp.php';

register_activation_hook( __FILE__, [ 'AlQiyama_DB', 'activate' ] );

add_action( 'plugins_loaded', function () {
	AlQiyama_DB::ensure_tables();
	AlQiyama_Admin::init();
	AlQiyama_Ajax::init();
	AlQiyama_SMTP::init();
} );
