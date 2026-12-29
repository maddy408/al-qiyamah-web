<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configures authenticated SMTP for wp_mail() when credentials are provided
 * via wp-config.php constants or environment variables.
 * Never hardcodes email addresses or passwords.
 */
class AlQiyama_SMTP {

	public static function init() {
		add_action( 'phpmailer_init', [ __CLASS__, 'configure_phpmailer' ] );
		add_action( 'wp_mail_failed', [ __CLASS__, 'log_mail_error' ] );
	}

	private static function get_config_value( $const_name, $default = '' ) {
		if ( defined( $const_name ) && '' !== constant( $const_name ) ) {
			return constant( $const_name );
		}
		$env = getenv( $const_name );
		return ( false !== $env && '' !== $env ) ? $env : $default;
	}

	public static function configure_phpmailer( $phpmailer ) {
		$host = self::get_config_value( 'ALQIYAMA_SMTP_HOST' );
		$user = self::get_config_value( 'ALQIYAMA_SMTP_USER' );
		$pass = self::get_config_value( 'ALQIYAMA_SMTP_PASS' );

		if ( empty( $host ) || empty( $user ) || empty( $pass ) ) {
			return;
		}

		$port   = (int) self::get_config_value( 'ALQIYAMA_SMTP_PORT', 587 );
		$secure = strtolower( (string) self::get_config_value( 'ALQIYAMA_SMTP_SECURE', 'tls' ) );
		$from   = self::get_config_value( 'ALQIYAMA_SMTP_FROM', $user );
		$name   = self::get_config_value( 'ALQIYAMA_SMTP_FROM_NAME', 'Al Qiyama Jewel' );

		$phpmailer->isSMTP();
		$phpmailer->Host       = $host;
		$phpmailer->SMTPAuth   = true;
		$phpmailer->Port       = $port;
		$phpmailer->Username   = $user;
		$phpmailer->Password   = $pass;
		$phpmailer->SMTPSecure = in_array( $secure, [ 'tls', 'ssl' ], true ) ? $secure : 'tls';

		if ( is_email( $from ) ) {
			$phpmailer->setFrom( $from, $name );
		}
	}

	public static function log_mail_error( $wp_error ) {
		if ( is_wp_error( $wp_error ) ) {
			error_log( '[AlQiyama_SMTP] wp_mail_failed: ' . $wp_error->get_error_message() );
		}
	}
}
