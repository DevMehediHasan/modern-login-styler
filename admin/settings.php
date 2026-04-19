<?php
/**
 * Admin Settings — orchestrator.
 *
 * Wires up menu, Settings API, AJAX, and assets.
 * Rendering is delegated to admin/views/.
 * Sanitization is delegated to CLPS_Settings_Sanitizer.
 * Asset enqueueing is delegated to CLPS_Admin_Assets.
 *
 * @package CustomLoginPageStyler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once CLPS_PLUGIN_DIR . 'admin/class-clps-sanitizer.php';
require_once CLPS_PLUGIN_DIR . 'admin/class-clps-assets.php';

/**
 * Class CLPS_Admin_Settings
 */
final class CLPS_Admin_Settings {

	/** @var CLPS_Admin_Settings|null */
	private static $instance = null;

	private CLPS_Settings_Sanitizer $sanitizer;

	public static function get_instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		$this->sanitizer = new CLPS_Settings_Sanitizer();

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
			array( 'sanitize_callback' => array( $this->sanitizer, 'sanitize' ) )
		);
	}

	// =========================================================================
	// AJAX: Reset
	// =========================================================================

	public function ajax_reset_settings(): void {
		check_ajax_referer( 'clps_reset_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Permission denied.', 'modern-login-styler' ) ) );
		}
		update_option( CLPS_OPTION_KEY, $this->sanitizer->get_defaults() );
		wp_send_json_success( array( 'message' => esc_html__( 'Settings reset to defaults.', 'modern-login-styler' ) ) );
	}

	// =========================================================================
	// Assets
	// =========================================================================

	public function enqueue_admin_assets( string $hook ): void {
		CLPS_Admin_Assets::enqueue( $hook );
	}

	// =========================================================================
	// Page render — delegates to views/page.php
	// =========================================================================

	public function render_settings_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'modern-login-styler' ) );
		}
		$settings = $this;
		include CLPS_PLUGIN_DIR . 'admin/views/page.php';
	}

	// =========================================================================
	// Shared view helpers (called from views/page.php and card views)
	// =========================================================================

	/** Render WP settings notices styled to match the UI. */
	public function render_notices(): void {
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

	/** Render a card with icon, title, description, and content callback. */
	public function render_card( string $id, string $title, string $desc, string $icon, callable $cb ): void {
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

	// =========================================================================
	// Field renderers — each delegates to its own view file
	// =========================================================================

	public function render_logo_fields(): void {
		include CLPS_PLUGIN_DIR . 'admin/views/cards/logo.php';
	}

	public function render_redirect_fields(): void {
		include CLPS_PLUGIN_DIR . 'admin/views/cards/redirects.php';
	}

	public function render_template_fields(): void {
		include CLPS_PLUGIN_DIR . 'admin/views/cards/templates.php';
	}

	public function render_background_fields(): void {
		include CLPS_PLUGIN_DIR . 'admin/views/cards/background.php';
	}

	public function render_form_fields(): void {
		include CLPS_PLUGIN_DIR . 'admin/views/cards/form.php';
	}

	public function render_button_fields(): void {
		include CLPS_PLUGIN_DIR . 'admin/views/cards/button.php';
	}

	public function render_custom_css_field(): void {
		include CLPS_PLUGIN_DIR . 'admin/views/cards/custom-css.php';
	}
}
