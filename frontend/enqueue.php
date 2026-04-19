<?php
/**
 * Frontend Enqueue — Custom Login Page Styler
 *
 * Applies styles to wp-login.php and handles redirect hooks.
 * CSS generation is delegated to CLPS_Login_CSS_Builder.
 *
 * @package CustomLoginPageStyler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once CLPS_PLUGIN_DIR . 'frontend/class-clps-css-builder.php';

/**
 * Class CLPS_Frontend_Enqueue
 */
final class CLPS_Frontend_Enqueue {

	/** @var CLPS_Frontend_Enqueue|null */
	private static $instance = null;

	public static function get_instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'login_enqueue_scripts', array( $this, 'enqueue_login_styles' ) );
		add_filter( 'login_headerurl',       array( $this, 'custom_logo_url' ) );
		add_filter( 'login_headertext',      array( $this, 'custom_logo_title' ) );
		add_filter( 'login_redirect',        array( $this, 'custom_login_redirect' ), 10, 3 );
		add_action( 'wp_logout',             array( $this, 'custom_logout_redirect' ) );
	}

	// -------------------------------------------------------------------------
	// Enqueue login styles
	// -------------------------------------------------------------------------

	public function enqueue_login_styles(): void {
		$opts = get_option( CLPS_OPTION_KEY, array() );

		wp_enqueue_style(
			'clps-login-base',
			CLPS_PLUGIN_URL . 'assets/login.css',
			array( 'login' ),
			CLPS_VERSION
		);

		wp_add_inline_style( 'clps-login-base', ( new CLPS_Login_CSS_Builder( $opts ) )->build() );

		$custom_css = isset( $opts['custom_css'] ) ? trim( $opts['custom_css'] ) : '';
		if ( $custom_css ) {
			wp_add_inline_style( 'clps-login-base', $custom_css );
		}
	}

	// -------------------------------------------------------------------------
	// Logo URL / Title filters
	// -------------------------------------------------------------------------

	public function custom_logo_url(): string {
		$url = clps_get_option( 'logo_link_url', '' );
		return $url ? $url : home_url( '/' );
	}

	public function custom_logo_title(): string {
		return get_bloginfo( 'name' );
	}

	// -------------------------------------------------------------------------
	// Redirect filters
	// -------------------------------------------------------------------------

	public function custom_login_redirect( string $redirect_to, string $requested_redirect_to, $user ): string {
		$custom = clps_get_option( 'redirect_after_login', '' );
		if ( $custom && ! is_wp_error( $user ) ) {
			return $custom;
		}
		return $redirect_to;
	}

	public function custom_logout_redirect(): void {
		$custom = clps_get_option( 'redirect_after_logout', '' );
		if ( $custom ) {
			wp_safe_redirect( $custom );
			exit;
		}
	}
}
