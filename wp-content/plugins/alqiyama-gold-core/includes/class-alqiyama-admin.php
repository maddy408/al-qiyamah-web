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
	 * Handle saving/updating Today's Gold Rate.
	 */
	public static function handle_save_rate() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Unauthorized' );
		}
		check_admin_referer( 'alqiyama_save_rate_action', 'alqiyama_rate_nonce' );

		$rate = isset( $_POST['rate_per_gram'] ) ? (float) wp_unslash( $_POST['rate_per_gram'] ) : 0;
		$date = isset( $_POST['rate_date'] ) ? sanitize_text_field( wp_unslash( $_POST['rate_date'] ) ) : current_time( 'Y-m-d' );

		if ( $rate <= 0 || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=alqiyama-gold-rate&status=invalid' ) );
			exit;
		}

		AlQiyama_DB::save_gold_rate( $rate, $date, get_current_user_id() );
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

		$today       = current_time( 'Y-m-d' );
		$today_rate  = AlQiyama_DB::get_today_rate();
		$latest_rate = AlQiyama_DB::get_latest_active_rate();
		$history     = AlQiyama_DB::get_rate_history( 10 );
		$status      = sanitize_text_field( wp_unslash( $_GET['status'] ?? '' ) );
		?>
		<div class="wrap">
			<h1>Gold Rate Management</h1>

			<?php if ( 'saved' === $status ) : ?>
				<div class="notice notice-success is-dismissible"><p>Gold rate updated and activated successfully.</p></div>
			<?php elseif ( 'invalid' === $status ) : ?>
				<div class="notice notice-error is-dismissible"><p>Please enter a valid gold rate (&gt; 0) and date.</p></div>
			<?php endif; ?>

			<div class="card" style="max-width: 680px; padding: 20px; margin-top: 16px;">
				<h2 style="margin-top:0;">Current Active Status (Today: <?php echo esc_html( $today ); ?>)</h2>
				<?php if ( $today_rate ) : ?>
					<p style="font-size: 18px; color: #1b5e20; font-weight: 600;">
						Active Today's Rate: ₹<?php echo esc_html( AlQiyama_DB::format_inr( $today_rate->rate_per_gram, 2 ) ); ?> / Gram
						<span style="font-size: 13px; color: #555; font-weight: 400;">(Updated: <?php echo esc_html( $today_rate->updated_at ); ?>)</span>
					</p>
				<?php else : ?>
					<p style="font-size: 16px; color: #b71c1c; font-weight: 600;">
						Today's rate is NOT configured yet. Customers currently see: "Gold Rate Currently Unavailable".
					</p>
					<?php if ( $latest_rate ) : ?>
						<p style="color: #555;">Last saved rate was ₹<?php echo esc_html( AlQiyama_DB::format_inr( $latest_rate->rate_per_gram, 2 ) ); ?> on <?php echo esc_html( $latest_rate->rate_date ); ?> (not shown as today's rate).</p>
					<?php endif; ?>
				<?php endif; ?>
			</div>

			<div class="card" style="max-width: 680px; padding: 20px; margin-top: 16px;">
				<h2 style="margin-top:0;">Update Today's Gold Rate</h2>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="alqiyama_save_rate" />
					<?php wp_nonce_field( 'alqiyama_save_rate_action', 'alqiyama_rate_nonce' ); ?>

					<table class="form-table">
						<tr>
							<th scope="row"><label for="rate_per_gram">Gold Rate (₹ / Gram)</label></th>
							<td>
								<input type="number" step="0.01" min="1" id="rate_per_gram" name="rate_per_gram" class="regular-text" required
									value="<?php echo esc_attr( $today_rate ? $today_rate->rate_per_gram : '' ); ?>"
									placeholder="e.g. 14000" />
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="rate_date">Applicable Rate Date</label></th>
							<td>
								<input type="date" id="rate_date" name="rate_date" required value="<?php echo esc_attr( $today ); ?>" />
							</td>
						</tr>
					</table>

					<?php submit_button( 'Save & Activate Gold Rate' ); ?>
				</form>
			</div>

			<h2 style="margin-top: 28px;">Recent Gold Rate History</h2>
			<table class="widefat striped" style="max-width: 820px;">
				<thead>
					<tr>
						<th>Date</th>
						<th>Rate (₹ / Gram)</th>
						<th>Status</th>
						<th>Updated At</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $history ) ) : ?>
						<tr><td colspan="4">No gold rates saved yet.</td></tr>
					<?php else : ?>
						<?php foreach ( $history as $item ) : ?>
							<tr>
								<td><?php echo esc_html( $item->rate_date ); ?></td>
								<td><strong>₹<?php echo esc_html( AlQiyama_DB::format_inr( $item->rate_per_gram, 2 ) ); ?></strong></td>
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
						<th>Rate at Inquiry</th>
						<th>Estimated Total</th>
						<th>Selected Branch</th>
						<th>Email Status</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $inquiries ) ) : ?>
						<tr><td colspan="9">No customer inquiries recorded yet.</td></tr>
					<?php else : ?>
						<?php foreach ( $inquiries as $inq ) : ?>
							<tr>
								<td><code><?php echo esc_html( $inq->inquiry_ref ); ?></code></td>
								<td><?php echo esc_html( $inq->inquiry_date ); ?></td>
								<td><strong><?php echo esc_html( $inq->customer_name ); ?></strong></td>
								<td><?php echo esc_html( $inq->mobile_number ); ?></td>
								<td><?php echo esc_html( rtrim( rtrim( number_format( (float) $inq->gold_weight, 3, '.', '' ), '0' ), '.' ) ); ?> g</td>
								<td>₹<?php echo esc_html( AlQiyama_DB::format_inr( $inq->gold_rate, 2 ) ); ?></td>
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
