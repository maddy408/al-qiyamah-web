<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$settings      = class_exists( 'AlQiyama_DB' ) ? AlQiyama_DB::get_settings() : [];
$contact_lines = array_filter( array_map( 'trim', explode( "\n", $settings['contact_numbers'] ?? '' ) ) );
$theme_uri     = get_template_directory_uri();
$theme_dir     = get_template_directory();
$bangles_ok    = file_exists( $theme_dir . '/assets/images/footer-bangles.webp' );
$necklace_ok   = file_exists( $theme_dir . '/assets/images/footer-necklace.webp' );
$aq_lang       = class_exists( 'AlQiyama_I18n' ) ? AlQiyama_I18n::get_lang() : 'en';
$aq_t          = function ( $key ) use ( $aq_lang ) {
	return class_exists( 'AlQiyama_I18n' ) ? AlQiyama_I18n::t( $key, $aq_lang ) : $key;
};
?>
<footer class="site-footer site-footer--luxury">
	<div class="footer-wave-top" aria-hidden="true">
		<svg viewBox="0 0 1440 70" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M0,24 C320,68 620,2 960,36 C1180,58 1340,26 1440,14 L1440,0 L0,0 Z" fill="#FCE8ED" opacity="0.65"/>
			<path d="M0,24 C320,68 620,2 960,36 C1180,58 1340,26 1440,14" fill="none" stroke="#D6B56D" stroke-width="2.2"/>
		</svg>
	</div>

	<div class="footer-bg-decor" aria-hidden="true">
		<?php if ( $bangles_ok ) : ?>
			<img src="<?php echo esc_url( $theme_uri . '/assets/images/footer-bangles.webp?v=' . filemtime( $theme_dir . '/assets/images/footer-bangles.webp' ) ); ?>"
				alt="" class="footer-decor-bangles" width="420" height="236" loading="lazy" decoding="async">
		<?php endif; ?>
		<?php if ( $necklace_ok ) : ?>
			<img src="<?php echo esc_url( $theme_uri . '/assets/images/footer-necklace.webp?v=' . filemtime( $theme_dir . '/assets/images/footer-necklace.webp' ) ); ?>"
				alt="" class="footer-decor-necklace" width="320" height="420" loading="lazy" decoding="async">
		<?php endif; ?>
	</div>

	<div class="container footer-grid">
		<div class="footer-brand">
			<div class="footer-brand-head">
				<span class="brand-logo-wrap footer-logo-wrap">
					<img src="<?php echo esc_url( $theme_uri . '/assets/images/logo.webp' ); ?>"
						alt="Al Qiyamah Gold Logo"
						width="56" height="56" loading="lazy" decoding="async" class="brand-logo-img">
				</span>
				<div>
					<div class="brand-name footer-brand-name">AL QIYAMAH GOLD</div>
					<div class="brand-tag footer-brand-tag" data-i18n="brand_tagline"><?php echo esc_html( $aq_t( 'brand_tagline' ) ); ?></div>
				</div>
			</div>

			<div class="footer-brand-divider" aria-hidden="true">
				<span></span><i>&#9670;</i><span></span>
			</div>

			<p class="footer-desc" data-i18n="footer_desc">
				<?php echo esc_html( $aq_t( 'footer_desc' ) ); ?>
			</p>
			<p class="footer-disclaimer" data-i18n="footer_disclaimer">
				<?php echo esc_html( $aq_t( 'footer_disclaimer' ) ); ?>
			</p>
		</div>

		<div class="footer-links">
			<div class="footer-pill-heading">
				<span class="footer-pill-icon" aria-hidden="true">&#9670;</span>
				<h3 data-i18n="footer_links_title"><?php echo esc_html( $aq_t( 'footer_links_title' ) ); ?></h3>
			</div>
			<ul>
				<li>
					<a href="#gold-rate">
						<span class="footer-item-icon" aria-hidden="true">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
						</span>
						<span data-i18n="footer_link_1"><?php echo esc_html( $aq_t( 'footer_link_1' ) ); ?></span>
					</a>
				</li>
				<li>
					<a href="#calculator">
						<span class="footer-item-icon" aria-hidden="true">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="8" y1="16" x2="12" y2="16"/></svg>
						</span>
						<span data-i18n="footer_link_2"><?php echo esc_html( $aq_t( 'footer_link_2' ) ); ?></span>
					</a>
				</li>
				<li>
					<a href="#process">
						<span class="footer-item-icon" aria-hidden="true">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
						</span>
						<span data-i18n="footer_link_3"><?php echo esc_html( $aq_t( 'footer_link_3' ) ); ?></span>
					</a>
				</li>
				<li>
					<a href="#branches">
						<span class="footer-item-icon" aria-hidden="true">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
						</span>
						<span data-i18n="footer_link_4"><?php echo esc_html( $aq_t( 'footer_link_4' ) ); ?></span>
					</a>
				</li>
			</ul>
		</div>

		<div class="footer-contact">
			<div class="footer-pill-heading">
				<span class="footer-pill-icon" aria-hidden="true">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
				</span>
				<h3 data-i18n="footer_contact_title"><?php echo esc_html( $aq_t( 'footer_contact_title' ) ); ?></h3>
			</div>
			<?php if ( ! empty( $contact_lines ) ) : ?>
				<ul class="contact-list">
					<?php foreach ( $contact_lines as $line ) : ?>
						<?php
						$digits    = preg_replace( '/\D+/', '', $line );
						$is_branch = stripos( $line, 'branch' ) !== false;
						?>
						<li>
							<span class="footer-item-icon" aria-hidden="true">
								<?php if ( $is_branch ) : ?>
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
								<?php else : ?>
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
								<?php endif; ?>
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
				<p class="footer-email">
					<span class="footer-item-icon" aria-hidden="true">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
					</span>
					<span><span data-i18n="contact_email_lbl"><?php echo esc_html( $aq_t( 'contact_email_lbl' ) ); ?></span> <a href="mailto:<?php echo esc_attr( $settings['admin_email'] ); ?>"><?php echo esc_html( $settings['admin_email'] ); ?></a></span>
				</p>
			<?php endif; ?>
		</div>
	</div>

	<div class="footer-bottom">
		<div class="container footer-bottom-inner">
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <span data-i18n="footer_rights"><?php echo esc_html( $aq_t( 'footer_rights' ) ); ?></span></p>
			<div class="footer-bottom-diamond" aria-hidden="true">
				<span></span><i>&#9670;</i><span></span>
			</div>
			<p data-i18n="footer_bottom_tag"><?php echo esc_html( $aq_t( 'footer_bottom_tag' ) ); ?></p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
