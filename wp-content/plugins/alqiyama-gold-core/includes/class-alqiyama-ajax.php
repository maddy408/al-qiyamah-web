<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Secure frontend AJAX inquiry handler for Al Qiyama Gold.
 */
class AlQiyama_Ajax {

	public static function init() {
		add_action( 'wp_ajax_alqiyama_submit_inquiry', [ __CLASS__, 'submit_inquiry' ] );
		add_action( 'wp_ajax_nopriv_alqiyama_submit_inquiry', [ __CLASS__, 'submit_inquiry' ] );
	}

	/**
	 * Normalize and validate an Indian mobile number (10 digits starting with 6-9, not all identical).
	 */
	public static function normalize_indian_mobile( $raw ) {
		$digits = preg_replace( '/\D+/', '', (string) $raw );
		if ( strlen( $digits ) === 12 && strpos( $digits, '91' ) === 0 ) {
			$digits = substr( $digits, 2 );
		} elseif ( strlen( $digits ) === 11 && strpos( $digits, '0' ) === 0 ) {
			$digits = substr( $digits, 1 );
		}
		if ( ! preg_match( '/^[6-9]\d{9}$/', $digits ) ) {
			return false;
		}
		if ( preg_match( '/^(\d)\1{9}$/', $digits ) ) {
			return false;
		}
		return '+91 ' . $digits;
	}

	public static function submit_inquiry() {
		check_ajax_referer( 'alqiyama_inquiry_nonce', 'nonce' );

		$lang          = class_exists( 'AlQiyama_I18n' ) ? AlQiyama_I18n::get_lang() : 'en';
		$t             = function ( $key ) use ( $lang ) {
			return class_exists( 'AlQiyama_I18n' ) ? AlQiyama_I18n::t( $key, $lang ) : $key;
		};

		$customer_name = sanitize_text_field( wp_unslash( $_POST['customer_name'] ?? '' ) );
		$raw_mobile    = sanitize_text_field( wp_unslash( $_POST['mobile_number'] ?? '' ) );
		$gold_weight   = isset( $_POST['gold_weight'] ) ? (float) wp_unslash( $_POST['gold_weight'] ) : 0;
		$branch_id     = isset( $_POST['branch_id'] ) ? (int) wp_unslash( $_POST['branch_id'] ) : 0;
		$purity        = sanitize_text_field( wp_unslash( $_POST['purity'] ?? '' ) );

		if ( mb_strlen( $customer_name ) < 2 ) {
			wp_send_json_error( [ 'message' => $t( 'err_name' ) ], 400 );
		}

		$mobile_number = self::normalize_indian_mobile( $raw_mobile );
		if ( false === $mobile_number ) {
			wp_send_json_error( [ 'message' => $t( 'err_mobile' ) ], 400 );
		}

		if ( $gold_weight <= 0 || $gold_weight > 100000 ) {
			wp_send_json_error( [ 'message' => $t( 'err_weight' ) ], 400 );
		}

		if ( ! in_array( $purity, AlQiyama_DB::get_purities(), true ) ) {
			wp_send_json_error( [ 'message' => $t( 'err_purity' ) ], 400 );
		}

		$today_rate = AlQiyama_DB::get_today_rate( $purity );
		if ( ! $today_rate || (float) $today_rate->rate_per_gram <= 0 || (float) $today_rate->purchase_price <= 0 ) {
			wp_send_json_error( [ 'message' => $t( 'err_rate_unavail' ) ], 400 );
		}

		$branch = AlQiyama_DB::get_branch( $branch_id );
		if ( ! $branch || (int) $branch->is_active !== 1 ) {
			wp_send_json_error( [ 'message' => $t( 'err_branch' ) ], 400 );
		}

		$rate_per_gram   = (float) $today_rate->rate_per_gram;
		$purchase_price  = (float) $today_rate->purchase_price;
		$estimated_total = round( $gold_weight * $purchase_price, 2 );
		$inquiry_date    = current_time( 'mysql' );
		$display_date    = wp_date( 'd M Y, h:i A' );
		$inquiry_ref     = 'AQJ-' . current_time( 'Ymd' ) . '-' . strtoupper( wp_generate_password( 4, false, false ) );

		$ip_address = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) );

		$inquiry_id = AlQiyama_DB::insert_inquiry(
			[
				'inquiry_ref'     => $inquiry_ref,
				'customer_name'   => $customer_name,
				'mobile_number'   => $mobile_number,
				'gold_weight'     => $gold_weight,
				'purity'          => $purity,
				'gold_rate'       => $rate_per_gram,
				'purchase_price'  => $purchase_price,
				'estimated_total' => $estimated_total,
				'branch_id'       => (int) $branch->id,
				'branch_name'     => $branch->branch_name,
				'inquiry_date'    => $inquiry_date,
				'email_status'    => 'pending',
				'ip_address'      => $ip_address,
			]
		);

		if ( ! $inquiry_id ) {
			wp_send_json_error( [ 'message' => 'Unable to save your inquiry right now. Please try again.' ], 500 );
		}

		$formatted_weight   = rtrim( rtrim( number_format( $gold_weight, 3, '.', '' ), '0' ), '.' ) . ' g';
		$formatted_rate     = AlQiyama_DB::format_inr( $rate_per_gram, 0 );
		$formatted_purchase = AlQiyama_DB::format_inr( $purchase_price, 0 );
		$formatted_total    = AlQiyama_DB::format_inr( $estimated_total, 0 );

		$message_body = implode(
			"\n",
			[
				'OLD GOLD BUYING INQUIRY',
				'',
				'Customer Name: ' . $customer_name,
				'Mobile Number: ' . $mobile_number,
				'Gold Weight: ' . $formatted_weight,
				'Gold Purity: ' . $purity,
				'Today\'s Gold Price: ₹' . $formatted_rate,
				'Purchase Price: ₹' . $formatted_purchase,
				'Estimated Total: ₹' . $formatted_total,
				'Selected Branch: ' . $branch->branch_name,
				'Inquiry Date: ' . $display_date,
				'Inquiry Reference: ' . $inquiry_ref,
			]
		);

		$settings   = AlQiyama_DB::get_settings();
		$email_sent = false;
		if ( ! empty( $settings['admin_email'] ) && is_email( $settings['admin_email'] ) ) {
			$subject    = sprintf( '[%s] Old Gold Buying Inquiry - %s', $inquiry_ref, $customer_name );
			$email_sent = (bool) wp_mail( $settings['admin_email'], $subject, $message_body );
		}
		AlQiyama_DB::update_inquiry_email_status( $inquiry_id, $email_sent ? 'sent' : 'failed' );

		$wa_branch_name = class_exists( 'AlQiyama_I18n' ) ? AlQiyama_I18n::branch_name( $branch->branch_name, $lang ) : $branch->branch_name;
		$wa_weight      = rtrim( rtrim( number_format( $gold_weight, 3, '.', '' ), '0' ), '.' ) . ' ' . $t( 'unit_g_short' );

		if ( 'ta' === $lang ) {
			$wa_message = implode(
				"\n",
				[
					'பழைய தங்கம் விற்பனை விசாரணை',
					'',
					'வாடிக்கையாளர் பெயர்: ' . $customer_name,
					'கைபேசி எண்: ' . $mobile_number,
					'தங்கத்தின் எடை: ' . $wa_weight,
					'தங்கத் தூய்மை: ' . $purity,
					'இன்றைய தங்க விலை: ₹' . $formatted_rate,
					'கொள்முதல் விலை: ₹' . $formatted_purchase,
					'மதிப்பிடப்பட்ட தொகை: ₹' . $formatted_total,
					'தேர்ந்தெடுக்கப்பட்ட கிளை: ' . $wa_branch_name,
					'விசாரணை தேதி: ' . $display_date,
					'விசாரணை எண்: ' . $inquiry_ref,
				]
			);
		} else {
			$wa_message = $message_body;
		}

		$wa_number    = preg_replace( '/\D+/', '', $settings['admin_whatsapp'] );
		$whatsapp_url = $wa_number
			? 'https://wa.me/' . rawurlencode( $wa_number ) . '?text=' . rawurlencode( $wa_message )
			: '';

		wp_send_json_success(
			[
				'inquiry_ref'        => $inquiry_ref,
				'customer_name'      => $customer_name,
				'formatted_weight'   => $wa_weight,
				'purity'             => $purity,
				'formatted_rate'     => '₹' . $formatted_rate . ' ' . $t( 'rate_unit_g' ),
				'formatted_purchase' => '₹' . $formatted_purchase . ' ' . $t( 'rate_unit_g' ),
				'formatted_total'    => '₹' . $formatted_total,
				'branch_name'        => $wa_branch_name,
				'email_sent'         => $email_sent,
				'whatsapp_url'       => $whatsapp_url,
				'message'            => $email_sent ? $t( 'ajax_success_sent' ) : $t( 'ajax_success_fb' ),
			]
		);
	}
}
