<?php
/**
 * Plugin Name:       Modern Login Styler
 * Plugin URI:        https://wordpress.org/plugins/modern-login-styler/
 * Description:       Fully customize your WordPress login page — logos, gradients, backgrounds, colors, pre-built templates, live preview, and more. No coding required.
 * Version:           1.1.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Mehedi Hasan
 * Author URI:        https://mmehedi.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       modern-login-styler
 * Domain Path:       /languages
 *
 * @package CustomLoginPageStyler
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants.
define( 'CLPS_VERSION',     '1.1.0' );
define( 'CLPS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'CLPS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'CLPS_OPTION_KEY', 'clps_settings' );

/**
 * Main plugin class — singleton pattern.
 */
final class Custom_Login_Page_Styler {

	/** @var Custom_Login_Page_Styler|null */
	private static $instance = null;

	/**
	 * Get or create the singleton instance.
	 *
	 * @return Custom_Login_Page_Styler
	 */
	public static function get_instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor — load includes and hook up.
	 */
	private function __construct() {
		$this->load_includes();
		$this->init_hooks();
	}

	/**
	 * Load required files.
	 */
	private function load_includes(): void {
		require_once CLPS_PLUGIN_DIR . 'admin/settings.php';
		require_once CLPS_PLUGIN_DIR . 'frontend/enqueue.php';
	}

	/**
	 * Register hooks.
	 */
	private function init_hooks(): void {
		add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( $this, 'add_action_links' ) );

		// Boot admin and frontend modules.
		CLPS_Admin_Settings::get_instance();
		CLPS_Frontend_Enqueue::get_instance();
	}

	/**
	 * Add a "Settings" link on the Plugins list page.
	 *
	 * @param array $links Existing action links.
	 * @return array
	 */
	public function add_action_links( array $links ): array {
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'options-general.php?page=clps-settings' ) ),
			esc_html__( 'Settings', 'modern-login-styler' )
		);
		array_unshift( $links, $settings_link );
		return $links;
	}
}

/**
 * Helper: retrieve a single plugin setting with an optional default.
 *
 * @param string $key     Option key.
 * @param mixed  $default Default value.
 * @return mixed
 */
function clps_get_option( string $key, $default = '' ) {
	$options = get_option( CLPS_OPTION_KEY, array() );
	return isset( $options[ $key ] ) ? $options[ $key ] : $default;
}

// Boot the plugin.
Custom_Login_Page_Styler::get_instance();
