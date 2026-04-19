<?php
/**
 * Settings sanitization and defaults.
 *
 * @package CustomLoginPageStyler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CLPS_Settings_Sanitizer {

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

	public function get_defaults(): array {
		return $this->defaults;
	}

	public function sanitize( $raw ): array {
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

		// Gradient direction — allowlist only.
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
}
