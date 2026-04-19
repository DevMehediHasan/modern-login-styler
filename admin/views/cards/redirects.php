<?php
/**
 * View: Redirects card fields.
 *
 * @package CustomLoginPageStyler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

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
