<?php
/**
 * Login page CSS builder.
 *
 * Generates the dynamic inline CSS string from plugin options.
 * Background priority: Image > Gradient > Solid Color.
 *
 * @package CustomLoginPageStyler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CLPS_Login_CSS_Builder {

	/** @var array Plugin options. */
	private array $opts;

	public function __construct( array $opts ) {
		$this->opts = $opts;
	}

	/** Build and return the full dynamic CSS string. */
	public function build(): string {
		$css  = '';
		$css .= $this->background_css();
		$css .= $this->overlay_css();
		$css .= $this->logo_css();
		$css .= $this->form_css();
		$css .= $this->fields_css();
		$css .= $this->button_css();
		$css .= $this->links_css();
		return $css;
	}

	// -------------------------------------------------------------------------

	private function background_css(): string {
		$bg_image         = $this->opts['bg_image_url']      ?? '';
		$gradient_enabled = ( $this->opts['gradient_enabled'] ?? '0' ) === '1';
		$gradient_color_1 = $this->opts['gradient_color_1']  ?? '#7c3aed';
		$gradient_color_2 = $this->opts['gradient_color_2']  ?? '#db2777';
		$gradient_dir     = $this->opts['gradient_direction'] ?? '135deg';
		$bg_color         = $this->opts['bg_color']           ?? '#f0f0f1';

		$styles = '';

		if ( ! empty( $bg_image ) ) {
			$bg_size   = $this->opts['bg_size']   ?? 'cover';
			$bg_repeat = $this->opts['bg_repeat'] ?? 'no-repeat';
			$styles   .= 'background-color:' . $this->esc_color( $bg_color ) . ' !important;';
			$styles   .= 'background-image:url(' . esc_url( $bg_image ) . ') !important;';
			$styles   .= 'background-size:' . $this->esc_keyword( $bg_size ) . ' !important;';
			$styles   .= 'background-repeat:' . $this->esc_keyword( $bg_repeat ) . ' !important;';
			$styles   .= 'background-position:center center !important;';
		} elseif ( $gradient_enabled ) {
			$c1      = sanitize_hex_color( $gradient_color_1 ) ?: '#7c3aed';
			$c2      = sanitize_hex_color( $gradient_color_2 ) ?: '#db2777';
			$dir     = $this->esc_keyword( $gradient_dir );
			$styles .= 'background:linear-gradient(' . $dir . ',' . $c1 . ',' . $c2 . ') !important;';
		} else {
			$styles .= 'background-color:' . $this->esc_color( $bg_color ) . ' !important;';
		}

		return $styles ? 'body.login {' . $styles . '}' : '';
	}

	private function overlay_css(): string {
		$enabled = ( $this->opts['overlay_enabled'] ?? '0' ) === '1';
		$opacity = (float) ( $this->opts['overlay_opacity'] ?? 0 );

		if ( ! $enabled || $opacity <= 0 ) {
			return '';
		}

		$color = $this->opts['overlay_color'] ?? '#000000';

		return '
body.login::before {
	content:"";
	position:fixed;
	inset:0;
	background-color:' . $this->esc_color( $color ) . ';
	opacity:' . $this->esc_float( $opacity ) . ';
	z-index:0;
	pointer-events:none;
}
#login { position:relative; z-index:1; }';
	}

	private function logo_css(): string {
		$logo_url   = $this->opts['logo_url']   ?? '';
		$logo_width = absint( $this->opts['logo_width'] ?? 150 );

		if ( ! $logo_url ) {
			return '';
		}

		return '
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

	private function form_css(): string {
		$form_bg    = $this->opts['form_bg_color']      ?? '#ffffff';
		$radius     = absint( $this->opts['form_border_radius'] ?? 4 );
		$box_shadow = ( $this->opts['form_box_shadow'] ?? '1' ) === '1';

		$styles  = 'background:' . $this->esc_color( $form_bg ) . ' !important;';
		$styles .= 'border-radius:' . $radius . 'px !important;';
		$styles .= 'box-shadow:' . ( $box_shadow ? '0 8px 32px rgba(0,0,0,0.12)' : 'none' ) . ' !important;';

		return '#loginform, #lostpasswordform, #registerform {' . $styles . '}';
	}

	private function fields_css(): string {
		$field_bg     = $this->opts['field_bg_color']    ?? '#fbfbfb';
		$field_border = $this->opts['field_border_color'] ?? '#dcdcde';
		$label_color  = $this->opts['field_label_color']  ?? '#3c434a';

		return '
.login input[type=text],
.login input[type=password],
.login input[type=email] {
	background:' . $this->esc_color( $field_bg ) . ' !important;
	border-color:' . $this->esc_color( $field_border ) . ' !important;
	border-radius:4px !important;
}
.login label,
.login .login-remember label {
	color:' . $this->esc_color( $label_color ) . ' !important;
}';
	}

	private function button_css(): string {
		$btn_bg    = $this->opts['btn_bg_color']    ?? '#2271b1';
		$btn_text  = $this->opts['btn_text_color']  ?? '#ffffff';
		$btn_hover = $this->opts['btn_hover_color'] ?? '#135e96';

		return '
.login .button-primary,
.wp-core-ui .button-primary {
	background:' . $this->esc_color( $btn_bg ) . ' !important;
	border-color:' . $this->esc_color( $btn_bg ) . ' !important;
	color:' . $this->esc_color( $btn_text ) . ' !important;
	border-radius:4px !important;
	text-shadow:none !important;
	box-shadow:none !important;
}
.login .button-primary:hover,
.wp-core-ui .button-primary:hover,
.login .button-primary:focus,
.wp-core-ui .button-primary:focus {
	background:' . $this->esc_color( $btn_hover ) . ' !important;
	border-color:' . $this->esc_color( $btn_hover ) . ' !important;
	color:' . $this->esc_color( $btn_text ) . ' !important;
	border-radius:4px !important;
}';
	}

	private function links_css(): string {
		$link_color = $this->opts['link_color'] ?? '#2271b1';

		return '
.login #nav a,
.login #backtoblog a {
	color:' . $this->esc_color( $link_color ) . ' !important;
}
.login #nav a:hover,
.login #backtoblog a:hover {
	color:' . $this->esc_color( $link_color ) . ' !important;
	text-decoration:underline;
}';
	}

	// -------------------------------------------------------------------------
	// Helpers
	// -------------------------------------------------------------------------

	/** Validate and return a safe hex color; falls back to #000000. */
	private function esc_color( string $value ): string {
		return sanitize_hex_color( $value ) ?: '#000000';
	}

	/** Allow only characters valid in CSS keyword values and degree/multi-word values. */
	private function esc_keyword( string $value ): string {
		return preg_replace( '/[^a-zA-Z0-9\- ]/', '', $value );
	}

	private function esc_float( float $val ): string {
		return number_format( min( 1, max( 0, $val ) ), 2, '.', '' );
	}
}
