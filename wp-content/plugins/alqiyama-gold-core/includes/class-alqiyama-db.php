<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Database schema, seeding, and query helpers for Al Qiyama Gold Core.
 */
class AlQiyama_DB {

	public static function rates_table() {
		global $wpdb;
		return $wpdb->prefix . 'alqiyama_gold_rates';
	}

	public static function branches_table() {
		global $wpdb;
		return $wpdb->prefix . 'alqiyama_branches';
	}

	public static function inquiries_table() {
		global $wpdb;
		return $wpdb->prefix . 'alqiyama_inquiries';
	}

	/**
	 * Supported gold purities, highest to lowest.
	 */
	public static function get_purities() {
		return [ '22K', '21K', '20K', '18K' ];
	}

	/**
	 * Run on plugin activation: create tables and seed initial branch/contact records.
	 */
	public static function activate() {
		self::create_tables();
		self::seed_branches();
		self::seed_settings();
		update_option( 'alqiyama_db_version', ALQIYAMA_CORE_VERSION );
	}

	/**
	 * Ensure tables exist even if plugin was copied without running activation hook.
	 */
	public static function ensure_tables() {
		if ( get_option( 'alqiyama_db_version' ) !== ALQIYAMA_CORE_VERSION ) {
			self::activate();
		}
	}

	private static function create_tables() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$charset_collate = $wpdb->get_charset_collate();
		$rates_table     = self::rates_table();
		$branches_table  = self::branches_table();
		$inquiries_table = self::inquiries_table();

		$sql_rates = "CREATE TABLE {$rates_table} (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			purity VARCHAR(10) NOT NULL DEFAULT '22K',
			rate_per_gram DECIMAL(12,2) NOT NULL,
			purchase_price DECIMAL(12,2) NOT NULL DEFAULT 0,
			rate_date DATE NOT NULL,
			is_active TINYINT(1) NOT NULL DEFAULT 1,
			updated_by BIGINT UNSIGNED NOT NULL DEFAULT 0,
			created_at DATETIME NOT NULL,
			updated_at DATETIME NOT NULL,
			PRIMARY KEY (id),
			KEY idx_rate_date_active (rate_date, is_active)
		) {$charset_collate};";

		$sql_branches = "CREATE TABLE {$branches_table} (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			branch_name VARCHAR(150) NOT NULL,
			contact_number VARCHAR(50) NOT NULL DEFAULT '',
			address_line VARCHAR(255) NOT NULL DEFAULT '',
			latitude VARCHAR(40) NOT NULL DEFAULT '',
			longitude VARCHAR(40) NOT NULL DEFAULT '',
			map_url VARCHAR(500) NOT NULL DEFAULT '',
			is_active TINYINT(1) NOT NULL DEFAULT 1,
			sort_order INT NOT NULL DEFAULT 0,
			updated_at DATETIME NOT NULL,
			PRIMARY KEY (id),
			KEY idx_branch_active (is_active, sort_order)
		) {$charset_collate};";

		$sql_inquiries = "CREATE TABLE {$inquiries_table} (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			inquiry_ref VARCHAR(40) NOT NULL,
			customer_name VARCHAR(150) NOT NULL,
			mobile_number VARCHAR(20) NOT NULL,
			gold_weight DECIMAL(10,3) NOT NULL,
			purity VARCHAR(10) NOT NULL DEFAULT '',
			gold_rate DECIMAL(12,2) NOT NULL,
			purchase_price DECIMAL(12,2) NOT NULL DEFAULT 0,
			estimated_total DECIMAL(14,2) NOT NULL,
			branch_id BIGINT UNSIGNED NOT NULL,
			branch_name VARCHAR(150) NOT NULL,
			inquiry_date DATETIME NOT NULL,
			email_status VARCHAR(20) NOT NULL DEFAULT 'pending',
			ip_address VARCHAR(45) NOT NULL DEFAULT '',
			PRIMARY KEY (id),
			UNIQUE KEY idx_inquiry_ref (inquiry_ref),
			KEY idx_inquiry_date (inquiry_date)
		) {$charset_collate};";

		dbDelta( $sql_rates );
		dbDelta( $sql_branches );
		dbDelta( $sql_inquiries );
	}

	/**
	 * Seed the four supplied branch locations if the branches table is empty.
	 */
	private static function seed_branches() {
		global $wpdb;
		$table = self::branches_table();
		$count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
		if ( $count > 0 ) {
			return;
		}

		$now      = current_time( 'mysql' );
		$branches = [
			[
				'branch_name'    => 'SURANDAI',
				'contact_number' => '+91 4633 299 155',
				'address_line'   => 'Surandai',
				'latitude'       => '',
				'longitude'      => '',
				'map_url'        => 'https://maps.app.goo.gl/o6k54skZHcGVZuUGA?g_st=awb',
				'is_active'      => 1,
				'sort_order'     => 1,
				'updated_at'     => $now,
			],
			[
				'branch_name'    => 'SANKARANKOVIL',
				'contact_number' => '',
				'address_line'   => 'Sankarankovil',
				'latitude'       => '9.169568',
				'longitude'      => '77.535449',
				'map_url'        => 'https://www.google.com/maps?q=9.169568,77.535449',
				'is_active'      => 1,
				'sort_order'     => 2,
				'updated_at'     => $now,
			],
			[
				'branch_name'    => 'KADAYANALLUR MAIN BRANCH',
				'contact_number' => '',
				'address_line'   => 'Kadayanallur',
				'latitude'       => '9.0838331',
				'longitude'      => '77.3464334',
				'map_url'        => 'https://www.google.com/maps/place/al+qiyamaha+jewllers./@9.0838014,77.346066,18.13z/data=!4m6!3m5!1s0x3b068536da9ec6c7:0xd09d8faaccd9ac33!8m2!3d9.0838331!4d77.3464334!16s%2Fg%2F11z1zbv5xc?entry=ttu&g_ep=EgoyMDI2MTIxNi4wIKXMDSoASAFQAw%3D%3D',
				'is_active'      => 1,
				'sort_order'     => 3,
				'updated_at'     => $now,
			],
			[
				'branch_name'    => 'ALANGULAM BRANCH',
				'contact_number' => '4633 292 945',
				'address_line'   => 'Alangulam',
				'latitude'       => '8.8665655',
				'longitude'      => '77.4936297',
				'map_url'        => 'https://www.google.com/maps?q=8.8665655,77.4936297',
				'is_active'      => 1,
				'sort_order'     => 4,
				'updated_at'     => $now,
			],
		];

		foreach ( $branches as $branch ) {
			$wpdb->insert(
				$table,
				$branch,
				[ '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%s' ]
			);
		}
	}

	/**
	 * Seed default business contact settings if not already configured.
	 */
	private static function seed_settings() {
		if ( false === get_option( 'alqiyama_business_settings' ) ) {
			update_option(
				'alqiyama_business_settings',
				[
					'admin_whatsapp'  => '918220259345',
					'admin_email'     => get_option( 'admin_email', '' ),
					'contact_numbers' => "8220259345\n9342183447",
				]
			);
		}
	}

	/**
	 * Get today's active gold rate record for a purity, or null if not configured for today.
	 */
	public static function get_today_rate( $purity = '22K' ) {
		global $wpdb;
		$table = self::rates_table();
		$today = current_time( 'Y-m-d' );

		$row = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM {$table} WHERE is_active = 1 AND rate_date = %s AND purity = %s AND rate_per_gram > 0 ORDER BY id DESC LIMIT 1",
				$today,
				$purity
			)
		);

		return $row ?: null;
	}

	/**
	 * Get today's active rate rows for every supported purity, keyed by purity.
	 */
	public static function get_today_rates_all() {
		$rates = [];
		foreach ( self::get_purities() as $purity ) {
			$rates[ $purity ] = self::get_today_rate( $purity );
		}
		return $rates;
	}

	/**
	 * Get the latest active gold rate record for a purity (used in admin overview).
	 */
	public static function get_latest_active_rate( $purity = '22K' ) {
		global $wpdb;
		$table = self::rates_table();
		return $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM {$table} WHERE is_active = 1 AND purity = %s ORDER BY rate_date DESC, id DESC LIMIT 1",
				$purity
			)
		);
	}

	/**
	 * Save or update a gold rate + purchase price for a purity and set it as that purity's active rate.
	 */
	public static function save_gold_rate( $purity, $rate_per_gram, $purchase_price, $rate_date, $user_id = 0 ) {
		global $wpdb;
		$table = self::rates_table();
		$now   = current_time( 'mysql' );

		$wpdb->query( $wpdb->prepare( "UPDATE {$table} SET is_active = 0 WHERE is_active = 1 AND purity = %s", $purity ) );

		$inserted = $wpdb->insert(
			$table,
			[
				'purity'         => $purity,
				'rate_per_gram'  => round( (float) $rate_per_gram, 2 ),
				'purchase_price' => round( (float) $purchase_price, 2 ),
				'rate_date'      => $rate_date,
				'is_active'      => 1,
				'updated_by'     => (int) $user_id,
				'created_at'     => $now,
				'updated_at'     => $now,
			],
			[ '%s', '%f', '%f', '%s', '%d', '%d', '%s', '%s' ]
		);

		return false !== $inserted ? (int) $wpdb->insert_id : false;
	}

	/**
	 * Get recent gold rate history for admin, across all purities.
	 */
	public static function get_rate_history( $limit = 20 ) {
		global $wpdb;
		$table = self::rates_table();
		return $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table} ORDER BY rate_date DESC, id DESC LIMIT %d",
				(int) $limit
			)
		);
	}

	/**
	 * Get branches (active only for frontend, or all for admin).
	 */
	public static function get_branches( $active_only = true ) {
		global $wpdb;
		$table = self::branches_table();
		if ( $active_only ) {
			return $wpdb->get_results( "SELECT * FROM {$table} WHERE is_active = 1 ORDER BY sort_order ASC, id ASC" );
		}
		return $wpdb->get_results( "SELECT * FROM {$table} ORDER BY sort_order ASC, id ASC" );
	}

	/**
	 * Get single branch by ID.
	 */
	public static function get_branch( $branch_id ) {
		global $wpdb;
		$table = self::branches_table();
		return $wpdb->get_row(
			$wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", (int) $branch_id )
		);
	}

	/**
	 * Update branch details.
	 */
	public static function update_branch( $branch_id, $data ) {
		global $wpdb;
		$table = self::branches_table();
		return $wpdb->update(
			$table,
			[
				'branch_name'    => $data['branch_name'],
				'contact_number' => $data['contact_number'],
				'address_line'   => $data['address_line'],
				'latitude'       => $data['latitude'],
				'longitude'      => $data['longitude'],
				'map_url'        => $data['map_url'],
				'is_active'      => (int) $data['is_active'],
				'sort_order'     => (int) $data['sort_order'],
				'updated_at'     => current_time( 'mysql' ),
			],
			[ 'id' => (int) $branch_id ],
			[ '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%s' ],
			[ '%d' ]
		);
	}

	/**
	 * Insert customer inquiry.
	 */
	public static function insert_inquiry( $data ) {
		global $wpdb;
		$table = self::inquiries_table();
		$ok    = $wpdb->insert(
			$table,
			[
				'inquiry_ref'     => $data['inquiry_ref'],
				'customer_name'   => $data['customer_name'],
				'mobile_number'   => $data['mobile_number'],
				'gold_weight'     => $data['gold_weight'],
				'purity'          => $data['purity'],
				'gold_rate'       => $data['gold_rate'],
				'purchase_price'  => $data['purchase_price'],
				'estimated_total' => $data['estimated_total'],
				'branch_id'       => $data['branch_id'],
				'branch_name'     => $data['branch_name'],
				'inquiry_date'    => $data['inquiry_date'],
				'email_status'    => $data['email_status'],
				'ip_address'      => $data['ip_address'],
			],
			[ '%s', '%s', '%s', '%f', '%s', '%f', '%f', '%f', '%d', '%s', '%s', '%s', '%s' ]
		);

		return false !== $ok ? (int) $wpdb->insert_id : false;
	}

	public static function update_inquiry_email_status( $inquiry_id, $status ) {
		global $wpdb;
		$table = self::inquiries_table();
		$wpdb->update(
			$table,
			[ 'email_status' => $status ],
			[ 'id' => (int) $inquiry_id ],
			[ '%s' ],
			[ '%d' ]
		);
	}

	/**
	 * Get customer inquiries for admin listing.
	 */
	public static function get_inquiries( $limit = 100 ) {
		global $wpdb;
		$table = self::inquiries_table();
		return $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table} ORDER BY inquiry_date DESC, id DESC LIMIT %d",
				(int) $limit
			)
		);
	}

	/**
	 * Get business contact settings.
	 */
	public static function get_settings() {
		$defaults = [
			'admin_whatsapp'  => '918220259345',
			'admin_email'     => get_option( 'admin_email', '' ),
			'contact_numbers' => "8220259345\n9342183447",
		];
		$saved = get_option( 'alqiyama_business_settings', [] );
		return wp_parse_args( is_array( $saved ) ? $saved : [], $defaults );
	}

	/**
	 * Format a number using Indian numbering system (e.g. 1,40,000).
	 */
	public static function format_inr( $amount, $decimals = 0 ) {
		$amount = (float) $amount;
		$neg    = $amount < 0 ? '-' : '';
		$amount = abs( $amount );

		$formatted_dec = '';
		if ( $decimals > 0 ) {
			$parts         = explode( '.', number_format( $amount, $decimals, '.', '' ) );
			$int_part      = $parts[0];
			$formatted_dec = '.' . $parts[1];
		} else {
			$int_part = (string) round( $amount );
		}

		if ( strlen( $int_part ) <= 3 ) {
			return $neg . $int_part . $formatted_dec;
		}

		$last3 = substr( $int_part, -3 );
		$rest  = substr( $int_part, 0, -3 );
		$rest  = preg_replace( '/\B(?=(\d{2})+(?!\d))/', ',', $rest );

		return $neg . $rest . ',' . $last3 . $formatted_dec;
	}
}
