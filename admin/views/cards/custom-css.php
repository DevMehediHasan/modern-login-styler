<?php
/**
 * View: Custom CSS card field.
 *
 * @package CustomLoginPageStyler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$val = clps_get_option( 'custom_css', '' );
?>
<div class="clps-field-group">
	<div class="clps-field">
		<div class="clps-field-meta">
			<label class="clps-label" for="clps_custom_css"><?php esc_html_e( 'CSS Rules', 'modern-login-styler' ); ?></label>
			<span class="clps-hint">
				<?php esc_html_e( 'Applied after all plugin styles.', 'modern-login-styler' ); ?>
				<a href="<?php echo esc_url( wp_login_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Inspect the login page', 'modern-login-styler' ); ?></a>
				<?php esc_html_e( 'to discover selectors.', 'modern-login-styler' ); ?>
			</span>
		</div>
		<div class="clps-field-control">
			<div class="clps-code-editor">
				<div class="clps-code-bar">
					<span class="clps-code-lang">CSS</span>
				</div>
				<textarea id="clps_custom_css"
					name="<?php echo esc_attr( CLPS_OPTION_KEY ); ?>[custom_css]"
					rows="16" class="clps-code-textarea"
					spellcheck="false"
					placeholder="/* Your custom CSS */&#10;.login h1 a { }&#10;#loginform { border: 2px solid red; }"><?php echo esc_textarea( $val ); ?></textarea>
			</div>
		</div>
	</div>
</div>
