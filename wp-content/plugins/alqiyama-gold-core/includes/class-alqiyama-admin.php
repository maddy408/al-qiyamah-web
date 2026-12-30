<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Focused WordPress Admin Dashboard for Al Qiyama Gold.
 * Includes only: Gold Rate Management, Customer Inquiries, Branch Management, Business Contact Settings.
 */
class AlQiyama_Admin {

	public static function init() {
		add_action( 'admin_menu', [ __CLASS__, 'register_menus' ] );
		add_action( 'admin_post_alqiyama_save_rate', [ __CLASS__, 'handle_save_rate' ] );
		add_action( 'admin_post_alqiyama_save_branch', [ __CLASS__, 'handle_save_branch' ] );
		add_action( 'admin_post_alqiyama_save_settings', [ __CLASS__, 'handle_save_settings' ] );
	}

	public static function register_menus() {
		add_menu_page(
			'Al Qiyama Gold',
			'Al Qiyama Gold',
			'manage_options',
			'alqiyama-gold-rate',
			[ __CLASS__, 'render_gold_rate_page' ],
			'dashicons-awards',
			26
		);

		add_submenu_page(
			'alqiyama-gold-rate',
			'Gold Rate Management',
			'Gold Rate',
			'manage_options',
			'alqiyama-gold-rate',
			[ __CLASS__, 'render_gold_rate_page' ]
		);

		add_submenu_page(
			'alqiyama-gold-rate',
			'Customer Inquiries',
			'Customer Inquiries',
			'manage_options',
			'alqiyama-inquiries',
			[ __CLASS__, 'render_inquiries_page' ]
		);

		add_submenu_page(
			'alqiyama-gold-rate',
			'Branch Management',
			'Branches',
			'manage_options',
			'alqiyama-branches',
			[ __CLASS__, 'render_branches_page' ]
		);

		add_submenu_page(
			'alqiyama-gold-rate',
			'Business Contact Settings',
			'Contact Settings',
			'manage_options',
			'alqiyama-settings',
			[ __CLASS__, 'render_settings_page' ]
		);
	}

	/**
	 * Handle saving/updating Today's Gold Rate + Purchase Price for each purity.
	 */
	public static function handle_save_rate() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Unauthorized' );
		}
		check_admin_referer( 'alqiyama_save_rate_action', 'alqiyama_rate_nonce' );

		$date  = isset( $_POST['rate_date'] ) ? sanitize_text_field( wp_unslash( $_POST['rate_date'] ) ) : current_time( 'Y-m-d' );
		$rates = isset( $_POST['rates'] ) && is_array( $_POST['rates'] ) ? wp_unslash( $_POST['rates'] ) : [];

		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=alqiyama-gold-rate&status=invalid' ) );
			exit;
		}

		$saved_any = false;
		foreach ( AlQiyama_DB::get_purities() as $purity ) {
			if ( empty( $rates[ $purity ] ) ) {
				continue;
			}
			$rate_per_gram  = isset( $rates[ $purity ]['rate_per_gram'] ) ? (float) $rates[ $purity ]['rate_per_gram'] : 0;
			$purchase_price = isset( $rates[ $purity ]['purchase_price'] ) ? (float) $rates[ $purity ]['purchase_price'] : 0;

			if ( $rate_per_gram <= 0 || $purchase_price <= 0 ) {
				continue;
			}

			AlQiyama_DB::save_gold_rate( $purity, $rate_per_gram, $purchase_price, $date, get_current_user_id() );
			$saved_any = true;
		}

		if ( ! $saved_any ) {
			wp_safe_redirect( admin_url( 'admin.php?page=alqiyama-gold-rate&status=invalid' ) );
			exit;
		}

		wp_safe_redirect( admin_url( 'admin.php?page=alqiyama-gold-rate&status=saved' ) );
		exit;
	}

	/**
	 * Handle updating a branch record.
	 */
	public static function handle_save_branch() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Unauthorized' );
		}
		check_admin_referer( 'alqiyama_save_branch_action', 'alqiyama_branch_nonce' );

		$branch_id = isset( $_POST['branch_id'] ) ? (int) $_POST['branch_id'] : 0;
		if ( $branch_id <= 0 ) {
			wp_safe_redirect( admin_url( 'admin.php?page=alqiyama-branches&status=invalid' ) );
			exit;
		}

		$data = [
			'branch_name'    => sanitize_text_field( wp_unslash( $_POST['branch_name'] ?? '' ) ),
			'contact_number' => sanitize_text_field( wp_unslash( $_POST['contact_number'] ?? '' ) ),
			'address_line'   => sanitize_text_field( wp_unslash( $_POST['address_line'] ?? '' ) ),
			'latitude'       => sanitize_text_field( wp_unslash( $_POST['latitude'] ?? '' ) ),
			'longitude'      => sanitize_text_field( wp_unslash( $_POST['longitude'] ?? '' ) ),
			'map_url'        => esc_url_raw( wp_unslash( $_POST['map_url'] ?? '' ) ),
			'is_active'      => isset( $_POST['is_active'] ) ? 1 : 0,
			'sort_order'     => (int) ( $_POST['sort_order'] ?? 0 ),
		];

		if ( empty( $data['branch_name'] ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=alqiyama-branches&status=invalid' ) );
			exit;
		}

		AlQiyama_DB::update_branch( $branch_id, $data );
		wp_safe_redirect( admin_url( 'admin.php?page=alqiyama-branches&status=saved' ) );
		exit;
	}

	/**
	 * Handle saving business contact settings.
	 */
	public static function handle_save_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Unauthorized' );
		}
		check_admin_referer( 'alqiyama_save_settings_action', 'alqiyama_settings_nonce' );

		$whatsapp = preg_replace( '/\D+/', '', sanitize_text_field( wp_unslash( $_POST['admin_whatsapp'] ?? '' ) ) );
		$email    = sanitize_email( wp_unslash( $_POST['admin_email'] ?? '' ) );
		$numbers  = sanitize_textarea_field( wp_unslash( $_POST['contact_numbers'] ?? '' ) );

		update_option(
			'alqiyama_business_settings',
			[
				'admin_whatsapp'  => $whatsapp,
				'admin_email'     => $email,
				'contact_numbers' => $numbers,
			]
		);

		wp_safe_redirect( admin_url( 'admin.php?page=alqiyama-settings&status=saved' ) );
		exit;
	}

	/**
	 * Render A: Gold Rate Management.
	 */
	public static function render_gold_rate_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$today        = current_time( 'Y-m-d' );
		$purities     = AlQiyama_DB::get_purities();
		$today_rates  = AlQiyama_DB::get_today_rates_all();
		$history      = AlQiyama_DB::get_rate_history( 20 );
		$status       = sanitize_text_field( wp_unslash( $_GET['status'] ?? '' ) );
		?>
		<div class="wrap">
			<h1>Gold Rate Management</h1>

			<?php if ( 'saved' === $status ) : ?>
				<div class="notice notice-success is-dismissible"><p>Gold rates updated and activated successfully.</p></div>
			<?php elseif ( 'invalid' === $status ) : ?>
				<div class="notice notice-error is-dismissible"><p>Please enter a valid Today's Gold Price and Purchase Price (both &gt; 0) for at least one purity, and a valid date.</p></div>
			<?php endif; ?>

			<div class="card" style="max-width: 900px; padding: 20px; margin-top: 16px;">
				<h2 style="margin-top:0;">Current Active Status (Today: <?php echo esc_html( $today ); ?>)</h2>
				<table class="widefat striped">
					<thead>
						<tr>
							<th>Purity</th>
							<th>Today's Gold Price (₹/g)</th>
							<th>Purchase Price (₹/g)</th>
							<th>Updated At</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $purities as $purity ) : ?>
							<?php $r = $today_rates[ $purity ]; ?>
							<tr>
								<td><strong><?php echo esc_html( $purity ); ?></strong></td>
								<?php if ( $r ) : ?>
									<td style="color:#1b5e20;font-weight:600;">₹<?php echo esc_html( AlQiyama_DB::format_inr( $r->rate_per_gram, 2 ) ); ?></td>
									<td style="color:#1b5e20;font-weight:600;">₹<?php echo esc_html( AlQiyama_DB::format_inr( $r->purchase_price, 2 ) ); ?></td>
									<td><?php echo esc_html( $r->updated_at ); ?></td>
								<?php else : ?>
									<td colspan="3" style="color:#b71c1c;">Not configured for today.</td>
								<?php endif; ?>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>

			<div class="card" style="max-width: 900px; padding: 20px; margin-top: 16px;">
				<h2 style="margin-top:0;">Update Today's Gold Price &amp; Purchase Price (by Purity)</h2>
				<p class="description">Enter the actual today's market gold price and the purchase price you want to offer customers, for each purity. Leave a purity's fields at 0 to skip updating it.</p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="alqiyama_save_rate" />
					<?php wp_nonce_field( 'alqiyama_save_rate_action', 'alqiyama_rate_nonce' ); ?>

					<table class="form-table">
						<tr>
							<th scope="row"><label for="rate_date">Applicable Rate Date</label></th>
							<td>
								<input type="date" id="rate_date" name="rate_date" required value="<?php echo esc_attr( $today ); ?>" />
							</td>
						</tr>
					</table>

					<table class="widefat striped" style="margin-bottom: 16px;">
						<thead>
							<tr>
								<th style="width:120px;">Purity</th>
								<th>Today's Gold Price (₹ / Gram)</th>
								<th>Purchase Price (₹ / Gram)</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $purities as $purity ) : ?>
								<?php $r = $today_rates[ $purity ]; ?>
								<tr>
									<td><strong><?php echo esc_html( $purity ); ?></strong></td>
									<td>
										<input type="number" step="0.01" min="0" class="regular-text"
											name="rates[<?php echo esc_attr( $purity ); ?>][rate_per_gram]"
											value="<?php echo esc_attr( $r ? $r->rate_per_gram : '' ); ?>"
											placeholder="e.g. 14000" />
									</td>
									<td>
										<input type="number" step="0.01" min="0" class="regular-text"
											name="rates[<?php echo esc_attr( $purity ); ?>][purchase_price]"
											value="<?php echo esc_attr( $r ? $r->purchase_price : '' ); ?>"
											placeholder="e.g. 13500" />
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>

					<?php submit_button( 'Save & Activate Gold Rates' ); ?>
				</form>
			</div>

			<h2 style="margin-top: 28px;">Recent Gold Rate History</h2>
			<table class="widefat striped" style="max-width: 900px;">
				<thead>
					<tr>
						<th>Date</th>
						<th>Purity</th>
						<th>Today's Price (₹/g)</th>
						<th>Purchase Price (₹/g)</th>
						<th>Status</th>
						<th>Updated At</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $history ) ) : ?>
						<tr><td colspan="6">No gold rates saved yet.</td></tr>
					<?php else : ?>
						<?php foreach ( $history as $item ) : ?>
							<tr>
								<td><?php echo esc_html( $item->rate_date ); ?></td>
								<td><strong><?php echo esc_html( $item->purity ); ?></strong></td>
								<td>₹<?php echo esc_html( AlQiyama_DB::format_inr( $item->rate_per_gram, 2 ) ); ?></td>
								<td>₹<?php echo esc_html( AlQiyama_DB::format_inr( $item->purchase_price, 2 ) ); ?></td>
								<td><?php echo (int) $item->is_active === 1 ? '<span style="color:#1b5e20;font-weight:600;">Active</span>' : 'Archived'; ?></td>
								<td><?php echo esc_html( $item->updated_at ); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
		<?php
	}

	/**
	 * Render B: Customer Inquiries.
	 */
	public static function render_inquiries_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$inquiries = AlQiyama_DB::get_inquiries( 200 );
		?>
		<div class="wrap">
			<h1>Customer Inquiries</h1>
			<p>All old gold selling inquiries submitted through the website calculator.</p>

			<table class="widefat striped">
				<thead>
					<tr>
						<th>Reference</th>
						<th>Date &amp; Time</th>
						<th>Customer Name</th>
						<th>Mobile Number</th>
						<th>Weight (g)</th>
						<th>Purity</th>
						<th>Today's Price</th>
						<th>Purchase Price</th>
						<th>Estimated Total</th>
						<th>Selected Branch</th>
						<th>Email Status</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $inquiries ) ) : ?>
						<tr><td colspan="11">No customer inquiries recorded yet.</td></tr>
					<?php else : ?>
						<?php foreach ( $inquiries as $inq ) : ?>
							<tr>
								<td><code><?php echo esc_html( $inq->inquiry_ref ); ?></code></td>
								<td><?php echo esc_html( $inq->inquiry_date ); ?></td>
								<td><strong><?php echo esc_html( $inq->customer_name ); ?></strong></td>
								<td><?php echo esc_html( $inq->mobile_number ); ?></td>
								<td><?php echo esc_html( rtrim( rtrim( number_format( (float) $inq->gold_weight, 3, '.', '' ), '0' ), '.' ) ); ?> g</td>
								<td><strong><?php echo esc_html( $inq->purity ); ?></strong></td>
								<td>₹<?php echo esc_html( AlQiyama_DB::format_inr( $inq->gold_rate, 2 ) ); ?></td>
								<td>₹<?php echo esc_html( AlQiyama_DB::format_inr( $inq->purchase_price, 2 ) ); ?></td>
								<td><strong>₹<?php echo esc_html( AlQiyama_DB::format_inr( $inq->estimated_total, 2 ) ); ?></strong></td>
								<td><?php echo esc_html( $inq->branch_name ); ?></td>
								<td><?php echo esc_html( ucfirst( $inq->email_status ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
		<?php
	}

	/**
	 * Render C: Branch Management.
	 */
	public static function render_branches_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$branches = AlQiyama_DB::get_branches( false );
		$status   = sanitize_text_field( wp_unslash( $_GET['status'] ?? '' ) );
		?>
		<div class="wrap">
			<h1>Branch Management</h1>
			<p>Edit branch contact numbers, addresses, Google Maps links, and display status.</p>

			<?php if ( 'saved' === $status ) : ?>
				<div class="notice notice-success is-dismissible"><p>Branch updated successfully.</p></div>
			<?php elseif ( 'invalid' === $status ) : ?>
				<div class="notice notice-error is-dismissible"><p>Branch name is required.</p></div>
			<?php endif; ?>

			<?php foreach ( $branches as $branch ) : ?>
				<div class="card" style="max-width: 760px; padding: 18px; margin-top: 16px;">
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="alqiyama_save_branch" />
						<input type="hidden" name="branch_id" value="<?php echo esc_attr( $branch->id ); ?>" />
						<?php wp_nonce_field( 'alqiyama_save_branch_action', 'alqiyama_branch_nonce' ); ?>

						<h2 style="margin-top:0;"><?php echo esc_html( $branch->branch_name ); ?></h2>
						<table class="form-table">
							<tr>
								<th><label>Branch Name</label></th>
								<td><input type="text" name="branch_name" class="regular-text" required value="<?php echo esc_attr( $branch->branch_name ); ?>" /></td>
							</tr>
							<tr>
								<th><label>Contact Number</label></th>
								<td><input type="text" name="contact_number" class="regular-text" value="<?php echo esc_attr( $branch->contact_number ); ?>" placeholder="Leave blank if unconfirmed" /></td>
							</tr>
							<tr>
								<th><label>Address / Location Details</label></th>
								<td><input type="text" name="address_line" class="large-text" value="<?php echo esc_attr( $branch->address_line ); ?>" /></td>
							</tr>
							<tr>
								<th><label>Google Maps URL</label></th>
								<td><input type="url" name="map_url" class="large-text" value="<?php echo esc_attr( $branch->map_url ); ?>" /></td>
							</tr>
							<tr>
								<th><label>Latitude / Longitude</label></th>
								<td>
									<input type="text" name="latitude" class="small-text" value="<?php echo esc_attr( $branch->latitude ); ?>" placeholder="Lat" />
									<input type="text" name="longitude" class="small-text" value="<?php echo esc_attr( $branch->longitude ); ?>" placeholder="Lng" />
								</td>
							</tr>
							<tr>
								<th><label>Display &amp; Order</label></th>
								<td>
									<label><input type="checkbox" name="is_active" value="1" <?php checked( (int) $branch->is_active, 1 ); ?> /> Enable branch on website</label>
									&nbsp;&nbsp;
									Sort Order: <input type="number" name="sort_order" class="small-text" value="<?php echo esc_attr( $branch->sort_order ); ?>" />
								</td>
							</tr>
						</table>
						<?php submit_button( 'Update Branch', 'secondary', 'submit', false ); ?>
					</form>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Render D: Business Contact Settings.
	 */
	public static function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$settings = AlQiyama_DB::get_settings();
		$status   = sanitize_text_field( wp_unslash( $_GET['status'] ?? '' ) );
		?>
		<div class="wrap">
			<h1>Business Contact Settings</h1>

			<?php if ( 'saved' === $status ) : ?>
				<div class="notice notice-success is-dismissible"><p>Business contact settings saved.</p></div>
			<?php endif; ?>

			<div class="card" style="max-width: 680px; padding: 20px; margin-top: 16px;">
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="alqiyama_save_settings" />
					<?php wp_nonce_field( 'alqiyama_save_settings_action', 'alqiyama_settings_nonce' ); ?>

					<table class="form-table">
						<tr>
							<th scope="row"><label for="admin_whatsapp">Admin WhatsApp Number</label></th>
							<td>
								<input type="text" id="admin_whatsapp" name="admin_whatsapp" class="regular-text" required
									value="<?php echo esc_attr( $settings['admin_whatsapp'] ); ?>"
									placeholder="918220259345" />
								<p class="description">Include country code without + (e.g., <code>918220259345</code>).</p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="admin_email">Admin Email Address</label></th>
							<td>
								<input type="email" id="admin_email" name="admin_email" class="regular-text" required
									value="<?php echo esc_attr( $settings['admin_email'] ); ?>" />
								<p class="description">Customer inquiry notifications will be sent to this email.</p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="contact_numbers">Business Contact Numbers</label></th>
							<td>
								<textarea id="contact_numbers" name="contact_numbers" rows="4" class="large-text"><?php echo esc_textarea( $settings['contact_numbers'] ); ?></textarea>
								<p class="description">One contact entry per line, displayed in the Contact &amp; Footer section.</p>
							</td>
						</tr>
					</table>

					<?php submit_button( 'Save Contact Settings' ); ?>
				</form>
			</div>
		</div>
		<?php
	}
}
