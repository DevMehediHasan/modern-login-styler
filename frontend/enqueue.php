<?php
/**
 * Frontend Enqueue — Custom Login Page Styler
 *
 * Applies styles to wp-login.php and handles redirect hooks.
 *
 * @package CustomLoginPageStyler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class CLPS_Frontend_Enqueue
 */
final class CLPS_Frontend_Enqueue {

	/** @var CLPS_Frontend_Enqueue|null */
	private static $instance = null;

	/** Get singleton instance. */
	public static function get_instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/** Constructor. */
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

	/** Build and enqueue all CSS on wp-login.php. */
	public function enqueue_login_styles(): void {
		$opts = get_option( CLPS_OPTION_KEY, array() );

		$css = $this->build_css( $opts );

		// Base stylesheet (resets & structural).
		wp_enqueue_style(
			'clps-login-base',
			CLPS_PLUGIN_URL . 'assets/login.css',
			array( 'login' ),
			CLPS_VERSION
		);

		// Inline dynamic CSS.
		wp_add_inline_style( 'clps-login-base', $css );

		// Custom CSS from textarea.
		$custom_css = isset( $opts['custom_css'] ) ? trim( $opts['custom_css'] ) : '';
		if ( $custom_css ) {
			wp_add_inline_style( 'clps-login-base', $custom_css );
		}
	}

	/**
	 * Build dynamic CSS string from options array.
	 * Background priority: Image > Gradient > Solid Color
	 *
	 * @param array $opts Plugin options.
	 * @return string CSS.
	 */
	private function build_css( array $opts ): string {
		$css = '';

		// ── Body / Page background ─────────────────────────────────────────
		// Priority order: 1) Image  2) Gradient  3) Solid color
		$bg_image          = $opts['bg_image_url']      ?? '';
		$gradient_enabled  = ( $opts['gradient_enabled'] ?? '0' ) === '1';
		$gradient_color_1  = $opts['gradient_color_1']  ?? '#7c3aed';
		$gradient_color_2  = $opts['gradient_color_2']  ?? '#db2777';
		$gradient_dir      = $opts['gradient_direction'] ?? '135deg';
		$bg_color          = $opts['bg_color']           ?? '#f0f0f1';

		$body_styles = '';

		if ( ! empty( $bg_image ) ) {
			// 1. Image wins everything.
			$bg_size   = $opts['bg_size']   ?? 'cover';
			$bg_repeat = $opts['bg_repeat'] ?? 'no-repeat';
			$body_styles .= 'background-color:' . $this->esc_css_value( $bg_color ) . ' !important;';
			$body_styles .= 'background-image:url(' . esc_url( $bg_image ) . ') !important;';
			$body_styles .= 'background-size:' . $this->esc_css_value( $bg_size ) . ' !important;';
			$body_styles .= 'background-repeat:' . $this->esc_css_value( $bg_repeat ) . ' !important;';
			$body_styles .= 'background-position:center center !important;';
		} elseif ( $gradient_enabled ) {
			// 2. Gradient (no image present).
			$c1 = sanitize_hex_color( $gradient_color_1 ) ?: '#7c3aed';
			$c2 = sanitize_hex_color( $gradient_color_2 ) ?: '#db2777';
			$dr = $this->esc_css_value( $gradient_dir );
			$body_styles .= 'background:linear-gradient(' . $dr . ',' . $c1 . ',' . $c2 . ') !important;';
		} else {
			// 3. Solid color fallback.
			$body_styles .= 'background-color:' . $this->esc_css_value( $bg_color ) . ' !important;';
		}

		if ( $body_styles ) {
			$css .= 'body.login {' . $body_styles . '}';
		}

		// ── Overlay ────────────────────────────────────────────────────────
		$overlay_enabled = ( $opts['overlay_enabled'] ?? '0' ) === '1';
		$overlay_opacity = (float) ( $opts['overlay_opacity'] ?? 0 );
		if ( $overlay_enabled && $overlay_opacity > 0 ) {
			$overlay_color = $opts['overlay_color'] ?? '#000000';
			$css          .= '
body.login::before {
	content:"";
	position:fixed;
	inset:0;
	background-color:' . $this->esc_css_value( $overlay_color ) . ';
	opacity:' . $this->esc_css_float( $overlay_opacity ) . ';
	z-index:0;
	pointer-events:none;
}
#login { position:relative; z-index:1; }';
		}

		// ── Logo ───────────────────────────────────────────────────────────
		$logo_url   = $opts['logo_url']   ?? '';
		$logo_width = absint( $opts['logo_width'] ?? 150 );
		if ( $logo_url ) {
			$css .= '
.login h1 a {
	background-image:url(' . esc_url( $logo_url ) . ') !important;
	background-size:contain !important;
	background-repeat:no-repeat !important;
	background-position:center !important;
	width:' . $logo_width . 'px !important;
	height:auto !important;
	min-height:80px !important;
}';
		}

		// ── Form card — border-radius applied ONLY here, not on buttons/inputs ──
		$form_bg    = $opts['form_bg_color']      ?? '#ffffff';
		$radius     = absint( $opts['form_border_radius'] ?? 4 );
		$box_shadow = ( $opts['form_box_shadow'] ?? '1' ) === '1';

		$form_styles  = 'background:' . $this->esc_css_value( $form_bg ) . ' !important;';
		$form_styles .= 'border-radius:' . $radius . 'px !important;';
		$form_styles .= 'box-shadow:' . ( $box_shadow ? '0 8px 32px rgba(0,0,0,0.12)' : 'none' ) . ' !important;';

		$css .= '#loginform, #lostpasswordform, #registerform {' . $form_styles . '}';

		// ── Input fields (bg, border, text color) — NOT border-radius ─────
		$field_bg     = $opts['field_bg_color']     ?? '#fbfbfb';
		$field_border = $opts['field_border_color']  ?? '#dcdcde';
		$label_color  = $opts['field_label_color']   ?? '#3c434a';

		$css .= '
.login input[type=text],
.login input[type=password],
.login input[type=email] {
	background:' . $this->esc_css_value( $field_bg ) . ' !important;
	border-color:' . $this->esc_css_value( $field_border ) . ' !important;
	border-radius:4px !important;
}
.login label,
.login .login-remember label {
	color:' . $this->esc_css_value( $label_color ) . ' !important;
}';

		// ── Button — border-radius: 4px fixed; NOT inheriting form radius ──
		$btn_bg    = $opts['btn_bg_color']    ?? '#2271b1';
		$btn_text  = $opts['btn_text_color']  ?? '#ffffff';
		$btn_hover = $opts['btn_hover_color'] ?? '#135e96';

		$css .= '
.login .button-primary,
.wp-core-ui .button-primary {
	background:' . $this->esc_css_value( $btn_bg ) . ' !important;
	border-color:' . $this->esc_css_value( $btn_bg ) . ' !important;
	color:' . $this->esc_css_value( $btn_text ) . ' !important;
	border-radius:4px !important;
	text-shadow:none !important;
	box-shadow:none !important;
}
.login .button-primary:hover,
.wp-core-ui .button-primary:hover,
.login .button-primary:focus,
.wp-core-ui .button-primary:focus {
	background:' . $this->esc_css_value( $btn_hover ) . ' !important;
	border-color:' . $this->esc_css_value( $btn_hover ) . ' !important;
	color:' . $this->esc_css_value( $btn_text ) . ' !important;
	border-radius:4px !important;
}';

		// ── Links ─────────────────────────────────────────────────────────
		$link_color = $opts['link_color'] ?? '#2271b1';
		$css       .= '
.login #nav a,
.login #backtoblog a {
	color:' . $this->esc_css_value( $link_color ) . ' !important;
}
.login #nav a:hover,
.login #backtoblog a:hover {
	color:' . $this->esc_css_value( $link_color ) . ' !important;
	text-decoration:underline;
}';

		return $css;
	}

	// -------------------------------------------------------------------------
	// Logo URL / Title filters
	// -------------------------------------------------------------------------

	/**
	 * Change login logo URL.
	 *
	 * @return string
	 */
	public function custom_logo_url(): string {
		$url = clps_get_option( 'logo_link_url', '' );
		return $url ? $url : home_url( '/' );
	}

	/**
	 * Change login logo title attribute.
	 *
	 * @return string
	 */
	public function custom_logo_title(): string {
		return get_bloginfo( 'name' );
	}

	// -------------------------------------------------------------------------
	// Redirect filters
	// -------------------------------------------------------------------------

	/**
	 * Custom redirect after login.
	 *
	 * @param string           $redirect_to     Requested redirect.
	 * @param string           $requested_redirect_to Fallback.
	 * @param WP_User|WP_Error $user            User object.
	 * @return string
	 */
	public function custom_login_redirect( string $redirect_to, string $requested_redirect_to, $user ): string {
		$custom = clps_get_option( 'redirect_after_login', '' );
		if ( $custom && ! is_wp_error( $user ) ) {
			return $custom;
		}
		return $redirect_to;
	}

	/**
	 * Custom redirect after logout.
	 */
	public function custom_logout_redirect(): void {
		$custom = clps_get_option( 'redirect_after_logout', '' );
		if ( $custom ) {
			wp_safe_redirect( $custom );
			exit;
		}
	}

	// -------------------------------------------------------------------------
	// Helpers
	// -------------------------------------------------------------------------

	/**
	 * Escape a CSS property value (allow hex colors, keywords, px values).
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	private function esc_css_value( string $value ): string {
		// Allow: hex colors, rgb/rgba, named colors, CSS keywords, px/em/% values.
		return preg_replace( '/[^a-zA-Z0-9#(),.\/%\- ]/', '', $value );
	}

	/**
	 * Escape a float for CSS opacity.
	 *
	 * @param float $val Value.
	 * @return string
	 */
	private function esc_css_float( float $val ): string {
		return number_format( min( 1, max( 0, $val ) ), 2, '.', '' );
	}
}
