<?php
/**
 * View: Button & Links card fields.
 *
 * @package CustomLoginPageStyler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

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
