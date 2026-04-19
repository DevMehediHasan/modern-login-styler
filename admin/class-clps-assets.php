<?php
/**
 * Admin asset enqueueing.
 *
 * @package CustomLoginPageStyler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CLPS_Admin_Assets {

	public static function enqueue( string $hook ): void {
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
}
