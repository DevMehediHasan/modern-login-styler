<?php
/**
 * View: Logo card fields.
 *
 * @package CustomLoginPageStyler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$logo_url   = clps_get_option( 'logo_url', '' );
$logo_width = clps_get_option( 'logo_width', '150' );
$logo_link  = clps_get_option( 'logo_link_url', '' );
$key        = CLPS_OPTION_KEY;
?>
<div class="clps-field-group">
	<!-- Upload control -->
	<div class="clps-field">
		<div class="clps-field-meta">
			<label class="clps-label"><?php esc_html_e( 'Logo Image', 'modern-login-styler' ); ?></label>
			<span class="clps-hint"><?php esc_html_e( 'Recommended: transparent PNG or SVG.', 'modern-login-styler' ); ?></span>
		</div>
		<div class="clps-field-control">
			<div class="clps-uploader-widget">
				<div class="clps-uploader-thumb" id="clps-logo-preview">
					<?php if ( $logo_url ) : ?>
						<img src="<?php echo esc_url( $logo_url ); ?>" alt="">
						<button type="button" class="clps-thumb-remove clps-media-remove"
							data-target="clps_logo_url" data-preview="clps-logo-preview"
							aria-label="<?php esc_attr_e( 'Remove logo', 'modern-login-styler' ); ?>">
							<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
						</button>
					<?php else : ?>
						<div class="clps-thumb-empty">
							<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity=".35"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
						</div>
					<?php endif; ?>
				</div>
				<div class="clps-uploader-actions">
					<input type="hidden" id="clps_logo_url" name="<?php echo esc_attr( $key ); ?>[logo_url]" value="<?php echo esc_attr( $logo_url ); ?>">
					<button type="button" class="clps-btn clps-btn-outline clps-upload-btn"
						data-target="clps_logo_url" data-preview="clps-logo-preview">
						<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
						<?php esc_html_e( 'Upload Logo', 'modern-login-styler' ); ?>
					</button>
					<?php if ( $logo_url ) : ?>
						<button type="button" class="clps-btn clps-btn-ghost-sm clps-media-remove"
							data-target="clps_logo_url" data-preview="clps-logo-preview">
							<?php esc_html_e( 'Remove', 'modern-login-styler' ); ?>
						</button>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>

	<div class="clps-fields-inline">
		<!-- Width -->
		<div class="clps-field clps-field--sm">
			<div class="clps-field-meta">
				<label class="clps-label" for="clps_logo_width"><?php esc_html_e( 'Width', 'modern-login-styler' ); ?></label>
				<span class="clps-hint"><?php esc_html_e( 'Max width: 200px.', 'modern-login-styler' ); ?></span>
			</div>
			<div class="clps-field-control">
				<div class="clps-input-unit">
					<input type="number" id="clps_logo_width"
						name="<?php echo esc_attr( $key ); ?>[logo_width]"
						value="<?php echo esc_attr( $logo_width ); ?>"
						min="50" max="500" step="1" class="clps-input">
					<span class="clps-unit">px</span>
				</div>
			</div>
		</div>
		<!-- Logo link -->
		<div class="clps-field clps-field--grow">
			<div class="clps-field-meta">
				<label class="clps-label" for="clps_logo_link_url"><?php esc_html_e( 'Logo Link URL', 'modern-login-styler' ); ?></label>
				<span class="clps-hint"><?php esc_html_e( 'Leave blank to link to the homepage.', 'modern-login-styler' ); ?></span>
			</div>
			<div class="clps-field-control">
				<div class="clps-input-icon">
					<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="clps-input-icon-svg"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
					<input type="url" id="clps_logo_link_url"
						name="<?php echo esc_attr( $key ); ?>[logo_link_url]"
						value="<?php echo esc_attr( $logo_link ); ?>"
						class="clps-input clps-input-has-icon"
						placeholder="https://yoursite.com">
				</div>
			</div>
		</div>
	</div>
</div>
