<?php
/**
 * View: Form Card fields.
 *
 * @package CustomLoginPageStyler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$form_bg            = clps_get_option( 'form_bg_color', '#ffffff' );
$radius             = clps_get_option( 'form_border_radius', '4' );
$box_shadow         = clps_get_option( 'form_box_shadow', '1' );
$link_color         = clps_get_option( 'link_color', '#2271b1' );
$field_bg_color     = clps_get_option( 'field_bg_color', '#fbfbfb' );
$field_border_color = clps_get_option( 'field_border_color', '#dcdcde' );
$field_label_color  = clps_get_option( 'field_label_color', '#3c434a' );
$key                = CLPS_OPTION_KEY;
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

	<!-- Corner radius slider -->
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
