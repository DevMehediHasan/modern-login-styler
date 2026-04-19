<?php
/**
 * Admin Settings — Custom Login Page Styler
 *
 * Registers the settings page, sections, fields, and handles sanitization.
 * UI: tabbed layout, card-based sections, toggle switches, live preview.
 *
 * @package CustomLoginPageStyler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class CLPS_Admin_Settings
 */
final class CLPS_Admin_Settings {

	/** @var CLPS_Admin_Settings|null */
	private static $instance = null;

	/** Default settings values. */
	private array $defaults = array(
		'logo_url'              => '',
		'logo_width'            => '150',
		'logo_link_url'         => '',
		'redirect_after_login'  => '',
		'redirect_after_logout' => '',
		// Background.
		'bg_color'              => '#f0f0f1',
		'bg_image_url'          => '',
		'bg_size'               => 'cover',
		'bg_repeat'             => 'no-repeat',
		'gradient_enabled'      => '0',
		'gradient_color_1'      => '#7c3aed',
		'gradient_color_2'      => '#db2777',
		'gradient_direction'    => '135deg',
		// Overlay.
		'overlay_enabled'       => '0',
		'overlay_color'         => '#000000',
		'overlay_opacity'       => '0.4',
		// Buttons.
		'btn_bg_color'          => '#2271b1',
		'btn_text_color'        => '#ffffff',
		'btn_hover_color'       => '#135e96',
		// Form card.
		'form_bg_color'         => '#ffffff',
		'form_border_radius'    => '4',
		'form_box_shadow'       => '1',
		// Input fields.
		'field_bg_color'        => '#fbfbfb',
		'field_border_color'    => '#dcdcde',
		'field_label_color'     => '#3c434a',
		// Links.
		'link_color'            => '#2271b1',
		// Template & CSS.
		'template'              => 'none',
		'custom_css'            => '',
	);

	public static function get_instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_menu',                  array( $this, 'add_menu_page' ) );
		add_action( 'admin_init',                  array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts',       array( $this, 'enqueue_admin_assets' ) );
		add_action( 'wp_ajax_clps_reset_settings', array( $this, 'ajax_reset_settings' ) );
	}

	// =========================================================================
	// Menu
	// =========================================================================

	public function add_menu_page(): void {
		add_options_page(
			esc_html__( 'Login Styler Settings', 'modern-login-styler' ),
			esc_html__( 'Login Styler', 'modern-login-styler' ),
			'manage_options',
			'clps-settings',
			array( $this, 'render_settings_page' )
		);
	}

	// =========================================================================
	// Settings API
	// =========================================================================

	public function register_settings(): void {
		register_setting(
			'clps_settings_group',
			CLPS_OPTION_KEY,
			array( 'sanitize_callback' => array( $this, 'sanitize_settings' ) )
		);
	}

	public function sanitize_settings( $raw ): array {
		if ( ! is_array( $raw ) ) {
			return $this->defaults;
		}

		$clean = array();

		// URLs.
		$url_keys = array( 'logo_url', 'bg_image_url', 'logo_link_url', 'redirect_after_login', 'redirect_after_logout' );
		foreach ( $url_keys as $k ) {
			$clean[ $k ] = isset( $raw[ $k ] ) ? esc_url_raw( $raw[ $k ] ) : '';
		}

		// Colors — hex only.
		$color_keys = array(
			'bg_color', 'overlay_color',
			'gradient_color_1', 'gradient_color_2',
			'btn_bg_color', 'btn_text_color', 'btn_hover_color',
			'form_bg_color',
			'field_bg_color', 'field_border_color', 'field_label_color',
			'link_color',
		);
		foreach ( $color_keys as $k ) {
			$clean[ $k ] = isset( $raw[ $k ] ) ? sanitize_hex_color( $raw[ $k ] ) : $this->defaults[ $k ];
		}

		// Integers.
		$clean['logo_width']         = absint( $raw['logo_width'] ?? $this->defaults['logo_width'] );
		$clean['form_border_radius'] = absint( $raw['form_border_radius'] ?? $this->defaults['form_border_radius'] );

		// Float opacity 0–1.
		$opacity                  = (float) ( $raw['overlay_opacity'] ?? 0.4 );
		$clean['overlay_opacity'] = min( 1, max( 0, $opacity ) );

		// Checkboxes / booleans.
		$clean['overlay_enabled']  = ! empty( $raw['overlay_enabled'] )  ? '1' : '0';
		$clean['gradient_enabled'] = ! empty( $raw['gradient_enabled'] ) ? '1' : '0';
		$clean['form_box_shadow']  = ! empty( $raw['form_box_shadow'] )  ? '1' : '0';

		// Gradient direction — allow CSS angle values and keywords only.
		$allowed_directions = array( '45deg', '90deg', '135deg', '180deg', '225deg', '270deg', '315deg', 'to right', 'to bottom', 'to bottom right', 'to bottom left' );
		$raw_dir            = $raw['gradient_direction'] ?? '135deg';
		$clean['gradient_direction'] = in_array( $raw_dir, $allowed_directions, true ) ? $raw_dir : '135deg';

		// Select options.
		$allowed_bg_size   = array( 'cover', 'contain', 'auto' );
		$allowed_bg_repeat = array( 'no-repeat', 'repeat', 'repeat-x', 'repeat-y' );
		$allowed_templates = array( 'none', 'minimal', 'dark', 'gradient' );

		$clean['bg_size']   = in_array( $raw['bg_size']   ?? '', $allowed_bg_size, true )   ? $raw['bg_size']   : 'cover';
		$clean['bg_repeat'] = in_array( $raw['bg_repeat'] ?? '', $allowed_bg_repeat, true ) ? $raw['bg_repeat'] : 'no-repeat';
		$clean['template']  = in_array( $raw['template']  ?? '', $allowed_templates, true ) ? $raw['template']  : 'none';

		// Custom CSS — strip PHP/HTML tags.
		$clean['custom_css'] = wp_strip_all_tags( $raw['custom_css'] ?? '' );

		return $clean;
	}

	// =========================================================================
	// AJAX: Reset
	// =========================================================================

	public function ajax_reset_settings(): void {
		check_ajax_referer( 'clps_reset_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Permission denied.', 'modern-login-styler' ) ) );
		}
		update_option( CLPS_OPTION_KEY, $this->defaults );
		wp_send_json_success( array( 'message' => esc_html__( 'Settings reset to defaults.', 'modern-login-styler' ) ) );
	}

	// =========================================================================
	// Enqueue assets
	// =========================================================================

	public function enqueue_admin_assets( string $hook ): void {
		if ( 'settings_page_clps-settings' !== $hook ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );

		wp_enqueue_style(
			'clps-admin-style',
			CLPS_PLUGIN_URL . 'assets/admin.css',
			array(),
			CLPS_VERSION
		);
		wp_enqueue_script(
			'clps-admin-script',
			CLPS_PLUGIN_URL . 'assets/admin.js',
			array( 'jquery', 'wp-color-picker' ),
			CLPS_VERSION,
			true
		);
		wp_localize_script(
			'clps-admin-script',
			'clpsAdmin',
			array(
				'ajax_url'      => admin_url( 'admin-ajax.php' ),
				'reset_nonce'   => wp_create_nonce( 'clps_reset_nonce' ),
				'login_url'     => wp_login_url(),
				'upload_title'  => esc_html__( 'Select or Upload Image', 'modern-login-styler' ),
				'upload_btn'    => esc_html__( 'Use this image', 'modern-login-styler' ),
				'confirm_reset' => esc_html__( 'Reset all settings to defaults? This cannot be undone.', 'modern-login-styler' ),
				'reset_success' => esc_html__( 'Settings reset successfully.', 'modern-login-styler' ),
				'reset_error'   => esc_html__( 'Reset failed. Please try again.', 'modern-login-styler' ),
				'saved_msg'     => esc_html__( 'Settings saved.', 'modern-login-styler' ),
				// Current values for live preview init.
				'gradient_color_1'   => clps_get_option( 'gradient_color_1', '#7c3aed' ),
				'gradient_color_2'   => clps_get_option( 'gradient_color_2', '#db2777' ),
				'gradient_direction' => clps_get_option( 'gradient_direction', '135deg' ),
			)
		);
	}

	// =========================================================================
	// Render Page
	// =========================================================================

	public function render_settings_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'modern-login-styler' ) );
		}
		?>
		<div class="clps-app">

			<!-- ── Top Header Bar ─────────────────────────────── -->
			<div class="clps-header">
				<div class="clps-header-brand">
					<div class="clps-header-icon" aria-hidden="true">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" opacity=".4"/><circle cx="12" cy="12" r="4" fill="currentColor"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" opacity=".6"/></svg>
					</div>
					<div>
						<h1 class="clps-header-title"><?php esc_html_e( 'WP Modern Login Styler', 'modern-login-styler' ); ?></h1>
						<span class="clps-header-version">v<?php echo esc_html( CLPS_VERSION ); ?></span>
					</div>
				</div>
				<div class="clps-header-actions">
					<a href="<?php echo esc_url( wp_login_url() ); ?>" target="_blank" class="clps-btn clps-btn-ghost" rel="noopener noreferrer">
						<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
						<?php esc_html_e( 'View Login Page', 'modern-login-styler' ); ?>
					</a>
				</div>
			</div>

			<!-- ── Settings saved notice (via WP) ────────────── -->
			<?php $this->render_notices(); ?>

			<!-- ── Tab Navigation ────────────────────────────── -->
			<div class="clps-tabs-nav" role="tablist" aria-label="<?php esc_attr_e( 'Settings sections', 'modern-login-styler' ); ?>">
				<button type="button" class="clps-tab-btn is-active" data-tab="general" role="tab" aria-selected="true">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
					<?php esc_html_e( 'General', 'modern-login-styler' ); ?>
				</button>
				<button type="button" class="clps-tab-btn" data-tab="design" role="tab" aria-selected="false">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="13.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="10.5" r="2.5"/><circle cx="8.5" cy="7.5" r="2.5"/><circle cx="6.5" cy="12.5" r="2.5"/><path d="M12 20c-4.4 0-8-3.6-8-8 0-.7.1-1.4.2-2"/></svg>
					<?php esc_html_e( 'Design', 'modern-login-styler' ); ?>
				</button>
				<button type="button" class="clps-tab-btn" data-tab="advanced" role="tab" aria-selected="false">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
					<?php esc_html_e( 'Advanced', 'modern-login-styler' ); ?>
				</button>
			</div>

			<!-- ── Main Two-Column Layout ────────────────────── -->
			<div class="clps-body">
				<form method="post" action="options.php" id="clps-form" novalidate>
					<?php settings_fields( 'clps_settings_group' ); ?>

					<div class="clps-content-col">

						<!-- ════════════════════════════════════════ TAB: GENERAL ════ -->
						<div class="clps-tab-panel is-active" id="clps-tab-general" role="tabpanel">
							<?php
							$this->render_card(
								'logo',
								__( 'Logo', 'modern-login-styler' ),
								__( 'Replace the WordPress logo with your own brand mark.', 'modern-login-styler' ),
								'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>',
								array( $this, 'render_logo_fields' )
							);
							$this->render_card(
								'redirects',
								__( 'Redirects', 'modern-login-styler' ),
								__( 'Control where users land after logging in or out.', 'modern-login-styler' ),
								'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 10 20 15 15 20"/><path d="M4 4v7a4 4 0 0 0 4 4h12"/></svg>',
								array( $this, 'render_redirect_fields' )
							);
							?>
						</div>

						<!-- ════════════════════════════════════════ TAB: DESIGN ═════ -->
						<div class="clps-tab-panel" id="clps-tab-design" role="tabpanel">
							<?php
							$this->render_card(
								'templates',
								__( 'Quick Templates', 'modern-login-styler' ),
								__( 'Templates apply starter values only. You can edit every field below at any time.', 'modern-login-styler' ),
								'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>',
								array( $this, 'render_template_fields' )
							);
							$this->render_card(
								'background',
								__( 'Background', 'modern-login-styler' ),
								__( 'Set the page background color, image, and optional overlay tint.', 'modern-login-styler' ),
								'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>',
								array( $this, 'render_background_fields' )
							);
							$this->render_card(
								'form',
								__( 'Form Card', 'modern-login-styler' ),
								__( 'Style the login form container — background, corners, shadow.', 'modern-login-styler' ),
								'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="9" y1="7" x2="15" y2="7"/><line x1="9" y1="11" x2="15" y2="11"/><line x1="9" y1="15" x2="12" y2="15"/></svg>',
								array( $this, 'render_form_fields' )
							);
							$this->render_card(
								'button',
								__( 'Button & Links', 'modern-login-styler' ),
								__( 'Customize login button colors and text link color.', 'modern-login-styler' ),
								'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="8" width="20" height="8" rx="4"/></svg>',
								array( $this, 'render_button_fields' )
							);
							?>
						</div>

						<!-- ════════════════════════════════════════ TAB: ADVANCED ═══ -->
						<div class="clps-tab-panel" id="clps-tab-advanced" role="tabpanel">
							<?php
							$this->render_card(
								'custom-css',
								__( 'Custom CSS', 'modern-login-styler' ),
								__( 'Advanced overrides — injected last, after all plugin styles.', 'modern-login-styler' ),
								'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
								array( $this, 'render_custom_css_field' )
							);
							?>
						</div>

					</div><!-- .clps-content-col -->

					<!-- ── Right: Live Preview ──────────────────── -->
					<div class="clps-preview-col">
						<?php $this->render_live_preview(); ?>
					</div>

				</form>
			</div><!-- .clps-body -->

			<!-- ── Sticky Save Bar ───────────────────────────── -->
			<div class="clps-save-bar" id="clps-save-bar">
				<div class="clps-save-bar-inner">
					<div class="clps-save-bar-left">
						<span class="clps-save-status" id="clps-save-status" aria-live="polite"></span>
					</div>
					<div class="clps-save-bar-actions">
						<button type="button" id="clps-reset-btn" class="clps-btn clps-btn-ghost">
							<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-4.95"/></svg>
							<?php esc_html_e( 'Reset', 'modern-login-styler' ); ?>
						</button>
						<button type="submit" form="clps-form" class="clps-btn clps-btn-primary" id="clps-save-btn">
							<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13"/><polyline points="7 3 7 8 15 8"/></svg>
							<?php esc_html_e( 'Save Settings', 'modern-login-styler' ); ?>
						</button>
					</div>
				</div>
			</div>

			<!-- ── Reset Confirmation Modal ───────────────────── -->
			<div class="clps-modal-overlay" id="clps-reset-modal" hidden>
				<div class="clps-modal" role="dialog" aria-modal="true" aria-labelledby="clps-reset-modal-title" aria-describedby="clps-reset-modal-message">
					<div class="clps-modal-header">
						<h3 class="clps-modal-title" id="clps-reset-modal-title"><?php esc_html_e( 'Reset Settings', 'modern-login-styler' ); ?></h3>
					</div>
					<div class="clps-modal-body">
						<p id="clps-reset-modal-message"><?php esc_html_e( 'Are you sure you want to reset all settings to defaults? This action cannot be undone.', 'modern-login-styler' ); ?></p>
					</div>
					<div class="clps-modal-actions">
						<button type="button" class="clps-btn clps-btn-outline" id="clps-reset-cancel">
							<?php esc_html_e( 'Cancel', 'modern-login-styler' ); ?>
						</button>
						<button type="button" class="clps-btn clps-btn-danger" id="clps-reset-confirm">
							<?php esc_html_e( 'Reset', 'modern-login-styler' ); ?>
						</button>
					</div>
				</div>
			</div>

			<!-- ── Footer Branding ───────────────────────────── -->
			<div class="clps-app-footer">
				<span class="clps-app-footer-text">
					<strong><?php esc_html_e( 'WP Modern Login Styler', 'modern-login-styler' ); ?></strong>
					<span class="clps-app-footer-sep" aria-hidden="true">·</span>
					<?php esc_html_e( 'Made by', 'modern-login-styler' ); ?>
					<a href="https://mmehedi.com" target="_blank" rel="noopener noreferrer" class="clps-app-footer-author">Mehedi Hasan</a>
				</span>
			</div>

		</div><!-- .clps-app -->
		<?php
	}

	// =========================================================================
	// Helpers
	// =========================================================================

	/** Render a card with icon, title, description, and content callback. */
	private function render_card( string $id, string $title, string $desc, string $icon, callable $cb ): void {
		?>
		<div class="clps-card" id="clps-card-<?php echo esc_attr( $id ); ?>">
			<div class="clps-card-header">
				<span class="clps-card-icon" aria-hidden="true"><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<div class="clps-card-title-wrap">
					<h2 class="clps-card-title"><?php echo esc_html( $title ); ?></h2>
					<?php if ( $desc ) : ?>
						<p class="clps-card-desc"><?php echo esc_html( $desc ); ?></p>
					<?php endif; ?>
				</div>
			</div>
			<div class="clps-card-body">
				<?php call_user_func( $cb ); ?>
			</div>
		</div>
		<?php
	}

	/** Output WP settings notices styled to match the UI. */
	private function render_notices(): void {
		$errors = get_settings_errors( 'clps_settings_group' );
		if ( empty( $errors ) ) {
			return;
		}
		foreach ( $errors as $error ) {
			$is_success = ( 'updated' === $error['type'] );
			?>
			<div class="clps-notice <?php echo $is_success ? 'clps-notice--success' : 'clps-notice--error'; ?>">
				<?php if ( $is_success ) : ?>
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
				<?php else : ?>
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
				<?php endif; ?>
				<span><?php echo esc_html( $error['message'] ); ?></span>
			</div>
			<?php
		}
	}

	// =========================================================================
	// Field Renderers
	// =========================================================================

	private function render_logo_fields(): void {
		$logo_url   = clps_get_option( 'logo_url', '' );
		$logo_width = clps_get_option( 'logo_width', '150' );
		$logo_link  = clps_get_option( 'logo_link_url', '' );
		$key        = CLPS_OPTION_KEY;
		?>
		<div class="clps-field-group">
			<!-- Upload control -->
			<div class="clps-field">
				<div class="clps-field-meta">
					<label class="clps-label"><?php esc_html_e( 'Logo Image', 'modern-login-styler' ); ?></label>
					<span class="clps-hint"><?php esc_html_e( 'Recommended: transparent PNG or SVG.', 'modern-login-styler' ); ?></span>
				</div>
				<div class="clps-field-control">
					<div class="clps-uploader-widget">
						<div class="clps-uploader-thumb" id="clps-logo-preview">
							<?php if ( $logo_url ) : ?>
								<img src="<?php echo esc_url( $logo_url ); ?>" alt="">
								<button type="button" class="clps-thumb-remove clps-media-remove"
									data-target="clps_logo_url" data-preview="clps-logo-preview"
									aria-label="<?php esc_attr_e( 'Remove logo', 'modern-login-styler' ); ?>">
									<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
								</button>
							<?php else : ?>
								<div class="clps-thumb-empty">
									<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity=".35"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
								</div>
							<?php endif; ?>
						</div>
						<div class="clps-uploader-actions">
							<input type="hidden" id="clps_logo_url" name="<?php echo esc_attr( $key ); ?>[logo_url]" value="<?php echo esc_attr( $logo_url ); ?>">
							<button type="button" class="clps-btn clps-btn-outline clps-upload-btn"
								data-target="clps_logo_url" data-preview="clps-logo-preview">
								<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
								<?php esc_html_e( 'Upload Logo', 'modern-login-styler' ); ?>
							</button>
							<?php if ( $logo_url ) : ?>
								<button type="button" class="clps-btn clps-btn-ghost-sm clps-media-remove"
									data-target="clps_logo_url" data-preview="clps-logo-preview">
									<?php esc_html_e( 'Remove', 'modern-login-styler' ); ?>
								</button>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>

			<div class="clps-fields-inline">
				<!-- Width -->
				<div class="clps-field clps-field--sm">
					<div class="clps-field-meta">
						<label class="clps-label" for="clps_logo_width"><?php esc_html_e( 'Width', 'modern-login-styler' ); ?></label>
						<span class="clps-hint"><?php esc_html_e( 'Max width: 200px.', 'modern-login-styler' ); ?></span>
					</div>
					<div class="clps-field-control">
						<div class="clps-input-unit">
							<input type="number" id="clps_logo_width"
								name="<?php echo esc_attr( $key ); ?>[logo_width]"
								value="<?php echo esc_attr( $logo_width ); ?>"
								min="50" max="500" step="1" class="clps-input">
							<span class="clps-unit">px</span>
						</div>
					</div>
				</div>
				<!-- Logo link -->
				<div class="clps-field clps-field--grow">
					<div class="clps-field-meta">
						<label class="clps-label" for="clps_logo_link_url"><?php esc_html_e( 'Logo Link URL', 'modern-login-styler' ); ?></label>
						<span class="clps-hint"><?php esc_html_e( 'Leave blank to link to the homepage.', 'modern-login-styler' ); ?></span>
					</div>
					<div class="clps-field-control">
						<div class="clps-input-icon">
							<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="clps-input-icon-svg"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
							<input type="url" id="clps_logo_link_url"
								name="<?php echo esc_attr( $key ); ?>[logo_link_url]"
								value="<?php echo esc_attr( $logo_link ); ?>"
								class="clps-input clps-input-has-icon"
								placeholder="https://yoursite.com">
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	private function render_redirect_fields(): void {
		$after_login  = clps_get_option( 'redirect_after_login', '' );
		$after_logout = clps_get_option( 'redirect_after_logout', '' );
		$key          = CLPS_OPTION_KEY;
		?>
		<div class="clps-field-group">
			<div class="clps-field">
				<div class="clps-field-meta">
					<label class="clps-label" for="clps_redirect_login"><?php esc_html_e( 'After Login', 'modern-login-styler' ); ?></label>
					<span class="clps-hint"><?php esc_html_e( 'Leave blank for WordPress default behavior.', 'modern-login-styler' ); ?></span>
				</div>
				<div class="clps-field-control">
					<div class="clps-input-icon">
						<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="clps-input-icon-svg"><polyline points="15 10 20 15 15 20"/><path d="M4 4v7a4 4 0 0 0 4 4h12"/></svg>
						<input type="url" id="clps_redirect_login"
							name="<?php echo esc_attr( $key ); ?>[redirect_after_login]"
							value="<?php echo esc_attr( $after_login ); ?>"
							class="clps-input clps-input-has-icon"
							placeholder="https://yoursite.com/dashboard">
					</div>
				</div>
			</div>
			<div class="clps-field">
				<div class="clps-field-meta">
					<label class="clps-label" for="clps_redirect_logout"><?php esc_html_e( 'After Logout', 'modern-login-styler' ); ?></label>
					<span class="clps-hint"><?php esc_html_e( 'Leave blank to redirect back to the login page.', 'modern-login-styler' ); ?></span>
				</div>
				<div class="clps-field-control">
					<div class="clps-input-icon">
						<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="clps-input-icon-svg"><polyline points="9 10 4 15 9 20"/><path d="M20 4v7a4 4 0 0 1-4 4H4"/></svg>
						<input type="url" id="clps_redirect_logout"
							name="<?php echo esc_attr( $key ); ?>[redirect_after_logout]"
							value="<?php echo esc_attr( $after_logout ); ?>"
							class="clps-input clps-input-has-icon"
							placeholder="https://yoursite.com">
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	private function render_template_fields(): void {
		$current = clps_get_option( 'template', 'none' );
		$key     = CLPS_OPTION_KEY;
		$templates = array(
			'none'     => array(
				'label'  => __( 'Custom', 'modern-login-styler' ),
				'sub'    => __( 'Your own settings', 'modern-login-styler' ),
				'bg'     => '#f0f0f1',
				'grad'   => 'linear-gradient(150deg,#f4f4f5 0%,#e4e4e7 100%)',
				'card'   => '#fff',
				'btn'    => '#2271b1',
			),
			'minimal'  => array(
				'label'  => __( 'Minimal', 'modern-login-styler' ),
				'sub'    => __( 'Clean & light', 'modern-login-styler' ),
				'grad'   => 'linear-gradient(150deg,#fafafa 0%,#e9e9e9 100%)',
				'card'   => '#fff',
				'btn'    => '#222',
			),
			'dark'     => array(
				'label'  => __( 'Dark', 'modern-login-styler' ),
				'sub'    => __( 'Sleek & modern', 'modern-login-styler' ),
				'grad'   => 'linear-gradient(150deg,#1a1a2e 0%,#16213e 100%)',
				'card'   => 'rgba(255,255,255,0.07)',
				'btn'    => '#e94560',
			),
			'gradient' => array(
				'label'  => __( 'Gradient', 'modern-login-styler' ),
				'sub'    => __( 'Vibrant & bold', 'modern-login-styler' ),
				'grad'   => 'linear-gradient(150deg,#7c3aed 0%,#db2777 100%)',
				'card'   => 'rgba(255,255,255,0.14)',
				'btn'    => '#fff',
			),
		);
		?>
		<div class="clps-template-note" role="status">
			<?php esc_html_e( 'Templates act as a starting point. You can customize all settings below.', 'modern-login-styler' ); ?>
			<span class="clps-template-customized-indicator" id="clps-template-customized-indicator" hidden>
				<?php esc_html_e( 'Customized', 'modern-login-styler' ); ?>
			</span>
		</div>
		<div class="clps-template-grid">
			<?php foreach ( $templates as $tpl_key => $tpl ) : ?>
				<label class="clps-tpl <?php echo ( $current === $tpl_key ) ? 'is-active' : ''; ?>">
					<input type="radio" name="<?php echo esc_attr( $key ); ?>[template]"
						value="<?php echo esc_attr( $tpl_key ); ?>"
						<?php checked( $current, $tpl_key ); ?>>
					<div class="clps-tpl-thumb" style="background:<?php echo esc_attr( $tpl['grad'] ); ?>;">
						<div class="clps-tpl-mini-logo" style="background:<?php echo esc_attr( $tpl['btn'] ); ?>;opacity:.55;border-radius:50%;"></div>
						<div class="clps-tpl-mini-form" style="background:<?php echo esc_attr( $tpl['card'] ); ?>;">
							<div class="clps-tpl-mini-row"></div>
							<div class="clps-tpl-mini-row clps-tpl-mini-row--sm"></div>
							<div class="clps-tpl-mini-cta" style="background:<?php echo esc_attr( $tpl['btn'] ); ?>;"></div>
						</div>
						<div class="clps-tpl-checkmark">
							<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
						</div>
					</div>
					<div class="clps-tpl-label">
						<span class="clps-tpl-name"><?php echo esc_html( $tpl['label'] ); ?></span>
						<span class="clps-tpl-sub"><?php echo esc_html( $tpl['sub'] ); ?></span>
					</div>
				</label>
			<?php endforeach; ?>
		</div>
		<?php
	}

	private function render_background_fields(): void {
		$bg_color          = clps_get_option( 'bg_color', '#f0f0f1' );
		$bg_image          = clps_get_option( 'bg_image_url', '' );
		$bg_size           = clps_get_option( 'bg_size', 'cover' );
		$bg_repeat         = clps_get_option( 'bg_repeat', 'no-repeat' );
		$gradient_enabled  = clps_get_option( 'gradient_enabled', '0' );
		$gradient_color_1  = clps_get_option( 'gradient_color_1', '#7c3aed' );
		$gradient_color_2  = clps_get_option( 'gradient_color_2', '#db2777' );
		$gradient_dir      = clps_get_option( 'gradient_direction', '135deg' );
		$overlay_enabled   = clps_get_option( 'overlay_enabled', '0' );
		$overlay_color     = clps_get_option( 'overlay_color', '#000000' );
		$overlay_opacity   = clps_get_option( 'overlay_opacity', '0.4' );
		$key               = CLPS_OPTION_KEY;

		$gradient_directions = array(
			'45deg'           => __( '45° — Diagonal ↘', 'modern-login-styler' ),
			'90deg'           => __( '90° — Horizontal →', 'modern-login-styler' ),
			'135deg'          => __( '135° — Diagonal ↗', 'modern-login-styler' ),
			'180deg'          => __( '180° — Vertical ↓', 'modern-login-styler' ),
			'225deg'          => __( '225° — Diagonal ↙', 'modern-login-styler' ),
			'270deg'          => __( '270° — Horizontal ←', 'modern-login-styler' ),
			'to right'        => __( 'Left → Right', 'modern-login-styler' ),
			'to bottom'       => __( 'Top → Bottom', 'modern-login-styler' ),
			'to bottom right' => __( 'Top-left → Bottom-right', 'modern-login-styler' ),
			'to bottom left'  => __( 'Top-right → Bottom-left', 'modern-login-styler' ),
		);
		?>
		<div class="clps-field-group">

			<!-- ── Solid background color ─────────────────────── -->
			<div class="clps-field">
				<div class="clps-field-meta">
					<label class="clps-label"><?php esc_html_e( 'Background Color', 'modern-login-styler' ); ?></label>
					<span class="clps-hint"><?php esc_html_e( 'Fallback when no image or gradient is set.', 'modern-login-styler' ); ?></span>
				</div>
				<div class="clps-field-control">
					<input type="text" name="<?php echo esc_attr( $key ); ?>[bg_color]"
						value="<?php echo esc_attr( $bg_color ); ?>"
						class="clps-color-picker" data-default-color="#f0f0f1">
				</div>
			</div>

			<div class="clps-divider"></div>

			<!-- ── Gradient background toggle ────────────────── -->
			<div class="clps-field clps-toggle-row">
				<div class="clps-field-meta">
					<span class="clps-label"><?php esc_html_e( 'Gradient Background', 'modern-login-styler' ); ?></span>
					<span class="clps-hint"><?php esc_html_e( 'Overrides solid color. Image still takes highest priority.', 'modern-login-styler' ); ?></span>
				</div>
				<div class="clps-field-control">
					<label class="clps-toggle-switch" for="clps_gradient_enabled">
						<input type="checkbox" id="clps_gradient_enabled"
							name="<?php echo esc_attr( $key ); ?>[gradient_enabled]"
							value="1" <?php checked( $gradient_enabled, '1' ); ?>
							data-controls="clps-gradient-opts">
						<span class="clps-toggle-track"><span class="clps-toggle-knob"></span></span>
						<span class="clps-toggle-label"><?php esc_html_e( 'Enable gradient', 'modern-login-styler' ); ?></span>
					</label>
				</div>
			</div>

			<!-- Gradient options — conditional -->
			<div class="clps-conditional" id="clps-gradient-opts" <?php echo ( '1' === $gradient_enabled ) ? '' : 'hidden'; ?>>
				<div class="clps-gradient-preview-bar" id="clps-gradient-preview-bar"
					style="background: linear-gradient(<?php echo esc_attr( $gradient_dir ); ?>, <?php echo esc_attr( $gradient_color_1 ); ?>, <?php echo esc_attr( $gradient_color_2 ); ?>);">
				</div>
				<div class="clps-fields-inline clps-fields-inline--thirds">
					<div class="clps-field">
						<div class="clps-field-meta">
							<label class="clps-label"><?php esc_html_e( 'Color 1', 'modern-login-styler' ); ?></label>
							<span class="clps-hint"><?php esc_html_e( 'Start color', 'modern-login-styler' ); ?></span>
						</div>
						<div class="clps-field-control">
							<input type="text" id="clps_gradient_color_1"
								name="<?php echo esc_attr( $key ); ?>[gradient_color_1]"
								value="<?php echo esc_attr( $gradient_color_1 ); ?>"
								class="clps-color-picker" data-default-color="#7c3aed">
						</div>
					</div>
					<div class="clps-field">
						<div class="clps-field-meta">
							<label class="clps-label"><?php esc_html_e( 'Color 2', 'modern-login-styler' ); ?></label>
							<span class="clps-hint"><?php esc_html_e( 'End color', 'modern-login-styler' ); ?></span>
						</div>
						<div class="clps-field-control">
							<input type="text" id="clps_gradient_color_2"
								name="<?php echo esc_attr( $key ); ?>[gradient_color_2]"
								value="<?php echo esc_attr( $gradient_color_2 ); ?>"
								class="clps-color-picker" data-default-color="#db2777">
						</div>
					</div>
					<div class="clps-field">
						<div class="clps-field-meta">
							<label class="clps-label" for="clps_gradient_direction"><?php esc_html_e( 'Direction', 'modern-login-styler' ); ?></label>
						</div>
						<div class="clps-field-control">
							<select id="clps_gradient_direction"
								name="<?php echo esc_attr( $key ); ?>[gradient_direction]"
								class="clps-select">
								<?php foreach ( $gradient_directions as $val => $label ) : ?>
									<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $gradient_dir, $val ); ?>>
										<?php echo esc_html( $label ); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
				</div>
			</div><!-- #clps-gradient-opts -->

			<div class="clps-divider"></div>

			<!-- ── Background image uploader ─────────────────── -->
			<div class="clps-field">
				<div class="clps-field-meta">
					<label class="clps-label"><?php esc_html_e( 'Background Image', 'modern-login-styler' ); ?></label>
					<span class="clps-hint"><?php esc_html_e( 'Highest priority — overrides color and gradient. Best at 1920×1080px.', 'modern-login-styler' ); ?></span>
				</div>
				<div class="clps-field-control">
					<div class="clps-bg-uploader" id="clps-bg-uploader">
						<div class="clps-bg-uploader-thumb" id="clps-bg-preview" style="<?php echo $bg_image ? 'background-image:url(' . esc_url( $bg_image ) . ');background-size:cover;background-position:center;' : ''; ?>">
							<?php if ( ! $bg_image ) : ?>
								<div class="clps-bg-thumb-empty">
									<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity=".35"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
									<span><?php esc_html_e( 'No image selected', 'modern-login-styler' ); ?></span>
								</div>
							<?php else : ?>
								<button type="button" class="clps-bg-remove clps-media-remove"
									data-target="clps_bg_image_url" data-preview="clps-bg-preview"
									aria-label="<?php esc_attr_e( 'Remove image', 'modern-login-styler' ); ?>">
									<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
									<?php esc_html_e( 'Remove', 'modern-login-styler' ); ?>
								</button>
							<?php endif; ?>
						</div>
						<input type="hidden" id="clps_bg_image_url" name="<?php echo esc_attr( $key ); ?>[bg_image_url]" value="<?php echo esc_attr( $bg_image ); ?>">
						<button type="button" class="clps-btn clps-btn-outline clps-upload-btn"
							data-target="clps_bg_image_url" data-preview="clps-bg-preview" data-type="bg">
							<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
							<?php esc_html_e( 'Upload Image', 'modern-login-styler' ); ?>
						</button>
					</div>
				</div>
			</div>

			<!-- Image options — conditional -->
			<div class="clps-conditional" id="clps-bg-image-opts" <?php echo $bg_image ? '' : 'hidden'; ?>>
				<div class="clps-fields-inline clps-fields-inline--gap">
					<div class="clps-field clps-field--sm">
						<div class="clps-field-meta">
							<label class="clps-label" for="clps_bg_size"><?php esc_html_e( 'Image Size', 'modern-login-styler' ); ?></label>
						</div>
						<div class="clps-field-control">
							<select id="clps_bg_size" name="<?php echo esc_attr( $key ); ?>[bg_size]" class="clps-select">
								<option value="cover"   <?php selected( $bg_size, 'cover' ); ?>><?php esc_html_e( 'Cover', 'modern-login-styler' ); ?></option>
								<option value="contain" <?php selected( $bg_size, 'contain' ); ?>><?php esc_html_e( 'Contain', 'modern-login-styler' ); ?></option>
								<option value="auto"    <?php selected( $bg_size, 'auto' ); ?>><?php esc_html_e( 'Auto', 'modern-login-styler' ); ?></option>
							</select>
						</div>
					</div>
					<div class="clps-field clps-field--sm">
						<div class="clps-field-meta">
							<label class="clps-label" for="clps_bg_repeat"><?php esc_html_e( 'Repeat', 'modern-login-styler' ); ?></label>
						</div>
						<div class="clps-field-control">
							<select id="clps_bg_repeat" name="<?php echo esc_attr( $key ); ?>[bg_repeat]" class="clps-select">
								<option value="no-repeat" <?php selected( $bg_repeat, 'no-repeat' ); ?>><?php esc_html_e( 'No Repeat', 'modern-login-styler' ); ?></option>
								<option value="repeat"    <?php selected( $bg_repeat, 'repeat' ); ?>><?php esc_html_e( 'Tile All', 'modern-login-styler' ); ?></option>
								<option value="repeat-x"  <?php selected( $bg_repeat, 'repeat-x' ); ?>><?php esc_html_e( 'Tile X', 'modern-login-styler' ); ?></option>
								<option value="repeat-y"  <?php selected( $bg_repeat, 'repeat-y' ); ?>><?php esc_html_e( 'Tile Y', 'modern-login-styler' ); ?></option>
							</select>
						</div>
					</div>
				</div>
			</div>

			<div class="clps-divider"></div>

			<!-- ── Overlay toggle ────────────────────────────── -->
			<div class="clps-field clps-toggle-row">
				<div class="clps-field-meta">
					<span class="clps-label"><?php esc_html_e( 'Background Overlay', 'modern-login-styler' ); ?></span>
					<span class="clps-hint"><?php esc_html_e( 'Tints the background to improve form readability.', 'modern-login-styler' ); ?></span>
				</div>
				<div class="clps-field-control">
					<label class="clps-toggle-switch" for="clps_overlay_enabled">
						<input type="checkbox" id="clps_overlay_enabled"
							name="<?php echo esc_attr( $key ); ?>[overlay_enabled]"
							value="1" <?php checked( $overlay_enabled, '1' ); ?>
							data-controls="clps-overlay-opts">
						<span class="clps-toggle-track"><span class="clps-toggle-knob"></span></span>
						<span class="clps-toggle-label"><?php esc_html_e( 'Enable overlay', 'modern-login-styler' ); ?></span>
					</label>
				</div>
			</div>

			<!-- Overlay options — conditional -->
			<div class="clps-conditional" id="clps-overlay-opts" <?php echo ( '1' === $overlay_enabled ) ? '' : 'hidden'; ?>>
				<div class="clps-fields-inline">
					<div class="clps-field">
						<div class="clps-field-meta">
							<label class="clps-label"><?php esc_html_e( 'Overlay Color', 'modern-login-styler' ); ?></label>
						</div>
						<div class="clps-field-control">
							<input type="text" name="<?php echo esc_attr( $key ); ?>[overlay_color]"
								value="<?php echo esc_attr( $overlay_color ); ?>"
								class="clps-color-picker" data-default-color="#000000">
						</div>
					</div>
					<div class="clps-field clps-field--grow">
						<div class="clps-field-meta">
							<label class="clps-label"><?php esc_html_e( 'Opacity', 'modern-login-styler' ); ?></label>
							<span class="clps-hint"><?php esc_html_e( '0 = clear → 1 = solid', 'modern-login-styler' ); ?></span>
						</div>
						<div class="clps-field-control">
							<div class="clps-slider-row">
								<input type="range" id="clps_overlay_range" min="0" max="1" step="0.05"
									value="<?php echo esc_attr( $overlay_opacity ); ?>"
									class="clps-slider" data-output="clps_overlay_opacity_display">
								<span class="clps-slider-value" id="clps_overlay_opacity_display">
									<?php echo esc_html( $overlay_opacity ); ?>
								</span>
								<input type="hidden" name="<?php echo esc_attr( $key ); ?>[overlay_opacity]"
									id="clps_overlay_opacity_val" value="<?php echo esc_attr( $overlay_opacity ); ?>">
							</div>
						</div>
					</div>
				</div>
			</div>

		</div><!-- .clps-field-group -->
		<?php
	}

	private function render_form_fields(): void {
		$form_bg          = clps_get_option( 'form_bg_color', '#ffffff' );
		$radius           = clps_get_option( 'form_border_radius', '4' );
		$box_shadow       = clps_get_option( 'form_box_shadow', '1' );
		$link_color       = clps_get_option( 'link_color', '#2271b1' );
		$field_bg_color   = clps_get_option( 'field_bg_color', '#fbfbfb' );
		$field_border_color = clps_get_option( 'field_border_color', '#dcdcde' );
		$field_label_color  = clps_get_option( 'field_label_color', '#3c434a' );
		$key              = CLPS_OPTION_KEY;
		?>
		<div class="clps-field-group">

			<!-- Form card colors -->
			<div class="clps-fields-inline">
				<div class="clps-field">
					<div class="clps-field-meta">
						<label class="clps-label"><?php esc_html_e( 'Form Background', 'modern-login-styler' ); ?></label>
						<span class="clps-hint"><?php esc_html_e( 'The login card itself.', 'modern-login-styler' ); ?></span>
					</div>
					<div class="clps-field-control">
						<input type="text" name="<?php echo esc_attr( $key ); ?>[form_bg_color]"
							value="<?php echo esc_attr( $form_bg ); ?>"
							class="clps-color-picker" data-default-color="#ffffff">
					</div>
				</div>
				<div class="clps-field">
					<div class="clps-field-meta">
						<label class="clps-label"><?php esc_html_e( 'Link Color', 'modern-login-styler' ); ?></label>
						<span class="clps-hint"><?php esc_html_e( '"Lost your password?" link.', 'modern-login-styler' ); ?></span>
					</div>
					<div class="clps-field-control">
						<input type="text" name="<?php echo esc_attr( $key ); ?>[link_color]"
							value="<?php echo esc_attr( $link_color ); ?>"
							class="clps-color-picker" data-default-color="#2271b1">
					</div>
				</div>
			</div>

			<div class="clps-divider"></div>

			<!-- Input field styling sub-group -->
			<div class="clps-subgroup-header">
				<span class="clps-subgroup-title">
					<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="8" width="18" height="8" rx="2"/><path d="M7 8V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"/></svg>
					<?php esc_html_e( 'Input Fields', 'modern-login-styler' ); ?>
				</span>
				<span class="clps-subgroup-hint"><?php esc_html_e( 'Applies to username, password, and email fields.', 'modern-login-styler' ); ?></span>
			</div>

			<div class="clps-fields-inline clps-fields-inline--thirds">
				<div class="clps-field">
					<div class="clps-field-meta">
						<label class="clps-label"><?php esc_html_e( 'Field Background', 'modern-login-styler' ); ?></label>
					</div>
					<div class="clps-field-control">
						<input type="text" id="clps_field_bg_color"
							name="<?php echo esc_attr( $key ); ?>[field_bg_color]"
							value="<?php echo esc_attr( $field_bg_color ); ?>"
							class="clps-color-picker" data-default-color="#fbfbfb">
					</div>
				</div>
				<div class="clps-field">
					<div class="clps-field-meta">
						<label class="clps-label"><?php esc_html_e( 'Field Border', 'modern-login-styler' ); ?></label>
					</div>
					<div class="clps-field-control">
						<input type="text" id="clps_field_border_color"
							name="<?php echo esc_attr( $key ); ?>[field_border_color]"
							value="<?php echo esc_attr( $field_border_color ); ?>"
							class="clps-color-picker" data-default-color="#dcdcde">
					</div>
				</div>
				<div class="clps-field">
					<div class="clps-field-meta">
						<label class="clps-label"><?php esc_html_e( 'Label Color', 'modern-login-styler' ); ?></label>
					</div>
					<div class="clps-field-control">
						<input type="text" id="clps_field_label_color"
							name="<?php echo esc_attr( $key ); ?>[field_label_color]"
							value="<?php echo esc_attr( $field_label_color ); ?>"
							class="clps-color-picker" data-default-color="#3c434a">
					</div>
				</div>
			</div>

			<!-- Field preview swatch -->
			<div class="clps-field-swatch-wrap" id="clps-field-swatch">
				<div class="clps-field-swatch-inner">
					<div class="clps-field-swatch-label" id="clps-swatch-label">Username or Email</div>
					<div class="clps-field-swatch-input" id="clps-swatch-input"></div>
				</div>
			</div>

			<div class="clps-divider"></div>

			<!-- Corner radius slider — form card only -->
			<div class="clps-field">
				<div class="clps-field-meta">
					<label class="clps-label" for="clps_radius_slider"><?php esc_html_e( 'Card Corner Radius', 'modern-login-styler' ); ?></label>
					<span class="clps-hint"><?php esc_html_e( 'Applies only to the form card container — not buttons or fields.', 'modern-login-styler' ); ?></span>
				</div>
				<div class="clps-field-control">
					<div class="clps-slider-row">
						<input type="range" id="clps_radius_slider" min="0" max="40" step="1"
							value="<?php echo esc_attr( $radius ); ?>"
							class="clps-slider" data-output="clps_radius_display">
						<span class="clps-slider-value" id="clps_radius_display"><?php echo esc_html( $radius ); ?>px</span>
						<input type="hidden" name="<?php echo esc_attr( $key ); ?>[form_border_radius]"
							id="clps_form_border_radius_val" value="<?php echo esc_attr( $radius ); ?>">
					</div>
				</div>
			</div>

			<!-- Drop shadow toggle -->
			<div class="clps-field clps-toggle-row">
				<div class="clps-field-meta">
					<span class="clps-label"><?php esc_html_e( 'Drop Shadow', 'modern-login-styler' ); ?></span>
					<span class="clps-hint"><?php esc_html_e( 'Soft shadow behind the form card.', 'modern-login-styler' ); ?></span>
				</div>
				<div class="clps-field-control">
					<label class="clps-toggle-switch" for="clps_form_box_shadow">
						<input type="checkbox" id="clps_form_box_shadow"
							name="<?php echo esc_attr( $key ); ?>[form_box_shadow]"
							value="1" <?php checked( $box_shadow, '1' ); ?>>
						<span class="clps-toggle-track"><span class="clps-toggle-knob"></span></span>
						<span class="clps-toggle-label"><?php esc_html_e( 'Enable shadow', 'modern-login-styler' ); ?></span>
					</label>
				</div>
			</div>

		</div><!-- .clps-field-group -->
		<?php
	}

	private function render_button_fields(): void {
		$btn_bg    = clps_get_option( 'btn_bg_color', '#2271b1' );
		$btn_text  = clps_get_option( 'btn_text_color', '#ffffff' );
		$btn_hover = clps_get_option( 'btn_hover_color', '#135e96' );
		$key       = CLPS_OPTION_KEY;
		?>
		<div class="clps-field-group">
			<div class="clps-fields-inline clps-fields-inline--thirds">
				<div class="clps-field">
					<div class="clps-field-meta">
						<label class="clps-label"><?php esc_html_e( 'Background', 'modern-login-styler' ); ?></label>
					</div>
					<div class="clps-field-control">
						<input type="text" name="<?php echo esc_attr( $key ); ?>[btn_bg_color]"
							value="<?php echo esc_attr( $btn_bg ); ?>"
							class="clps-color-picker" data-default-color="#2271b1">
					</div>
				</div>
				<div class="clps-field">
					<div class="clps-field-meta">
						<label class="clps-label"><?php esc_html_e( 'Text', 'modern-login-styler' ); ?></label>
					</div>
					<div class="clps-field-control">
						<input type="text" name="<?php echo esc_attr( $key ); ?>[btn_text_color]"
							value="<?php echo esc_attr( $btn_text ); ?>"
							class="clps-color-picker" data-default-color="#ffffff">
					</div>
				</div>
				<div class="clps-field">
					<div class="clps-field-meta">
						<label class="clps-label"><?php esc_html_e( 'Hover Color', 'modern-login-styler' ); ?></label>
					</div>
					<div class="clps-field-control">
						<input type="text" name="<?php echo esc_attr( $key ); ?>[btn_hover_color]"
							value="<?php echo esc_attr( $btn_hover ); ?>"
							class="clps-color-picker" data-default-color="#135e96">
					</div>
				</div>
			</div>

			<!-- Live button swatch -->
			<div class="clps-btn-swatch-wrap">
				<span class="clps-btn-swatch-label"><?php esc_html_e( 'Button preview', 'modern-login-styler' ); ?></span>
				<div class="clps-btn-live" id="clps-btn-live"><?php esc_html_e( 'Log In', 'modern-login-styler' ); ?></div>
			</div>
		</div>
		<?php
	}

	private function render_custom_css_field(): void {
		$val = clps_get_option( 'custom_css', '' );
		?>
		<div class="clps-field-group">
			<div class="clps-field">
				<div class="clps-field-meta">
					<label class="clps-label" for="clps_custom_css"><?php esc_html_e( 'CSS Rules', 'modern-login-styler' ); ?></label>
					<span class="clps-hint">
						<?php esc_html_e( 'Applied after all plugin styles.', 'modern-login-styler' ); ?>
						<a href="<?php echo esc_url( wp_login_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Inspect the login page', 'modern-login-styler' ); ?></a>
						<?php esc_html_e( 'to discover selectors.', 'modern-login-styler' ); ?>
					</span>
				</div>
				<div class="clps-field-control">
					<div class="clps-code-editor">
						<div class="clps-code-bar">
							<span class="clps-code-lang">CSS</span>
						</div>
						<textarea id="clps_custom_css"
							name="<?php echo esc_attr( CLPS_OPTION_KEY ); ?>[custom_css]"
							rows="16" class="clps-code-textarea"
							spellcheck="false"
							placeholder="/* Your custom CSS */&#10;.login h1 a { }&#10;#loginform { border: 2px solid red; }"><?php echo esc_textarea( $val ); ?></textarea>
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	// =========================================================================
	// Live Preview
	// =========================================================================

	private function render_live_preview(): void {
		?>
		<div class="clps-preview-panel">
			<div class="clps-preview-topbar">
				<div class="clps-preview-topbar-left">
					<span class="clps-preview-title">
						<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
						<?php esc_html_e( 'Preview', 'modern-login-styler' ); ?>
					</span>
				</div>
				<div class="clps-live-badge">
					<span class="clps-live-dot" aria-hidden="true"></span>
					<?php esc_html_e( 'Live', 'modern-login-styler' ); ?>
				</div>
			</div>

			<!-- Browser chrome -->
			<div class="clps-browser">
				<div class="clps-browser-dots" aria-hidden="true"><i></i><i></i><i></i></div>
				<div class="clps-browser-url">
					<svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
					<span>yoursite.com/wp-login.php</span>
				</div>
			</div>

			<!-- Preview viewport -->
			<div class="clps-preview-viewport" id="clps-preview-screen">
				<div class="clps-preview-overlay-layer" id="clps-preview-overlay"></div>
				<div class="clps-preview-stage">
					<div class="clps-prev-logo" id="clps-prev-logo">
						<img src="" alt="" id="clps-prev-logo-img" style="display:none; max-height:48px; max-width:120px; object-fit:contain;">
						<div id="clps-prev-logo-placeholder" class="clps-prev-logo-ph">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12.158 2.003C6.537 2.003 2 6.54 2 12.161c0 4.493 2.88 8.319 6.909 9.713l.06-.218c.314-1.154.862-3.163 1.036-3.854.119-.476.417-1.649.417-1.649s-.107-.21-.107-.524c0-.492.285-.86.64-.86.302 0 .447.227.447.499 0 .304-.193.76-.294 1.18-.084.352.176.638.523.638.627 0 1.11-.661 1.11-1.615 0-.845-.608-1.434-1.476-1.434-1.006 0-1.595.754-1.595 1.535 0 .304.116.629.262.807.028.034.032.065.024.1-.028.112-.09.357-.101.407-.016.066-.054.08-.124.048-.468-.218-.761-.904-.761-1.456 0-1.183.86-2.271 2.48-2.271 1.302 0 2.314.927 2.314 2.165 0 1.293-.814 2.33-1.943 2.33-.38 0-.738-.197-.86-.43 0 0-.188.716-.233.892-.085.327-.313.736-.466.985.35.108.722.166 1.106.166 5.621 0 10.158-4.537 10.158-10.158S17.779 2.003 12.158 2.003z"/></svg>
						</div>
					</div>
					<div class="clps-prev-form" id="clps-prev-form">
						<div class="clps-prev-field-row">
							<div class="clps-prev-lbl" id="clps-prev-lbl-u"><?php esc_html_e( 'Username', 'modern-login-styler' ); ?></div>
							<div class="clps-prev-inp"></div>
						</div>
						<div class="clps-prev-field-row">
							<div class="clps-prev-lbl" id="clps-prev-lbl-p"><?php esc_html_e( 'Password', 'modern-login-styler' ); ?></div>
							<div class="clps-prev-inp"></div>
						</div>
						<div class="clps-prev-cta" id="clps-prev-btn"><?php esc_html_e( 'Log In', 'modern-login-styler' ); ?></div>
						<div class="clps-prev-navlink" id="clps-prev-link"><?php esc_html_e( 'Lost your password?', 'modern-login-styler' ); ?></div>
					</div>
				</div>
			</div>

			<div class="clps-preview-foot">
				<a href="<?php echo esc_url( wp_login_url() ); ?>" target="_blank" rel="noopener noreferrer" class="clps-preview-open">
					<?php esc_html_e( 'Open full size', 'modern-login-styler' ); ?>
					<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
				</a>
			</div>
		</div>
		<?php
	}
}
