<?php
/**
 * View: Background card fields.
 *
 * @package CustomLoginPageStyler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$bg_color         = clps_get_option( 'bg_color', '#f0f0f1' );
$bg_image         = clps_get_option( 'bg_image_url', '' );
$bg_size          = clps_get_option( 'bg_size', 'cover' );
$bg_repeat        = clps_get_option( 'bg_repeat', 'no-repeat' );
$gradient_enabled = clps_get_option( 'gradient_enabled', '0' );
$gradient_color_1 = clps_get_option( 'gradient_color_1', '#7c3aed' );
$gradient_color_2 = clps_get_option( 'gradient_color_2', '#db2777' );
$gradient_dir     = clps_get_option( 'gradient_direction', '135deg' );
$overlay_enabled  = clps_get_option( 'overlay_enabled', '0' );
$overlay_color    = clps_get_option( 'overlay_color', '#000000' );
$overlay_opacity  = clps_get_option( 'overlay_opacity', '0.4' );
$key              = CLPS_OPTION_KEY;

$gradient_directions = array(
	'45deg'           => __( '45° — Diagonal ↘', 'modern-login-styler' ),
	'90deg'           => __( '90° — Horizontal →', 'modern-login-styler' ),
	'135deg'          => __( '135° — Diagonal ↗', 'modern-login-styler' ),
	'180deg'          => __( '180° — Vertical ↓', 'modern-login-styler' ),
	'225deg'          => __( '225° — Diagonal ↙', 'modern-login-styler' ),
	'270deg'          => __( '270° — Horizontal ←', 'modern-login-styler' ),
	'to right'        => __( 'Left → Right', 'modern-login-styler' ),
	'to bottom'       => __( 'Top → Bottom', 'modern-login-styler' ),
	'to bottom right' => __( 'Top-left → Bottom-right', 'modern-login-styler' ),
	'to bottom left'  => __( 'Top-right → Bottom-left', 'modern-login-styler' ),
);
?>
<div class="clps-field-group">

	<!-- ── Solid background color ─────────────────────── -->
	<div class="clps-field">
		<div class="clps-field-meta">
			<label class="clps-label"><?php esc_html_e( 'Background Color', 'modern-login-styler' ); ?></label>
			<span class="clps-hint"><?php esc_html_e( 'Fallback when no image or gradient is set.', 'modern-login-styler' ); ?></span>
		</div>
		<div class="clps-field-control">
			<input type="text" name="<?php echo esc_attr( $key ); ?>[bg_color]"
				value="<?php echo esc_attr( $bg_color ); ?>"
				class="clps-color-picker" data-default-color="#f0f0f1">
		</div>
	</div>

	<div class="clps-divider"></div>

	<!-- ── Gradient background toggle ────────────────── -->
	<div class="clps-field clps-toggle-row">
		<div class="clps-field-meta">
			<span class="clps-label"><?php esc_html_e( 'Gradient Background', 'modern-login-styler' ); ?></span>
			<span class="clps-hint"><?php esc_html_e( 'Overrides solid color. Image still takes highest priority.', 'modern-login-styler' ); ?></span>
		</div>
		<div class="clps-field-control">
			<label class="clps-toggle-switch" for="clps_gradient_enabled">
				<input type="checkbox" id="clps_gradient_enabled"
					name="<?php echo esc_attr( $key ); ?>[gradient_enabled]"
					value="1" <?php checked( $gradient_enabled, '1' ); ?>
					data-controls="clps-gradient-opts">
				<span class="clps-toggle-track"><span class="clps-toggle-knob"></span></span>
				<span class="clps-toggle-label"><?php esc_html_e( 'Enable gradient', 'modern-login-styler' ); ?></span>
			</label>
		</div>
	</div>

	<!-- Gradient options — conditional -->
	<div class="clps-conditional" id="clps-gradient-opts" <?php echo ( '1' === $gradient_enabled ) ? '' : 'hidden'; ?>>
		<div class="clps-gradient-preview-bar" id="clps-gradient-preview-bar"
			style="background: linear-gradient(<?php echo esc_attr( $gradient_dir ); ?>, <?php echo esc_attr( $gradient_color_1 ); ?>, <?php echo esc_attr( $gradient_color_2 ); ?>);">
		</div>
		<div class="clps-fields-inline clps-fields-inline--thirds">
			<div class="clps-field">
				<div class="clps-field-meta">
					<label class="clps-label"><?php esc_html_e( 'Color 1', 'modern-login-styler' ); ?></label>
					<span class="clps-hint"><?php esc_html_e( 'Start color', 'modern-login-styler' ); ?></span>
				</div>
				<div class="clps-field-control">
					<input type="text" id="clps_gradient_color_1"
						name="<?php echo esc_attr( $key ); ?>[gradient_color_1]"
						value="<?php echo esc_attr( $gradient_color_1 ); ?>"
						class="clps-color-picker" data-default-color="#7c3aed">
				</div>
			</div>
			<div class="clps-field">
				<div class="clps-field-meta">
					<label class="clps-label"><?php esc_html_e( 'Color 2', 'modern-login-styler' ); ?></label>
					<span class="clps-hint"><?php esc_html_e( 'End color', 'modern-login-styler' ); ?></span>
				</div>
				<div class="clps-field-control">
					<input type="text" id="clps_gradient_color_2"
						name="<?php echo esc_attr( $key ); ?>[gradient_color_2]"
						value="<?php echo esc_attr( $gradient_color_2 ); ?>"
						class="clps-color-picker" data-default-color="#db2777">
				</div>
			</div>
			<div class="clps-field">
				<div class="clps-field-meta">
					<label class="clps-label" for="clps_gradient_direction"><?php esc_html_e( 'Direction', 'modern-login-styler' ); ?></label>
				</div>
				<div class="clps-field-control">
					<select id="clps_gradient_direction"
						name="<?php echo esc_attr( $key ); ?>[gradient_direction]"
						class="clps-select">
						<?php foreach ( $gradient_directions as $val => $label ) : ?>
							<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $gradient_dir, $val ); ?>>
								<?php echo esc_html( $label ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>
		</div>
	</div><!-- #clps-gradient-opts -->

	<div class="clps-divider"></div>

	<!-- ── Background image uploader ─────────────────── -->
	<div class="clps-field">
		<div class="clps-field-meta">
			<label class="clps-label"><?php esc_html_e( 'Background Image', 'modern-login-styler' ); ?></label>
			<span class="clps-hint"><?php esc_html_e( 'Highest priority — overrides color and gradient. Best at 1920×1080px.', 'modern-login-styler' ); ?></span>
		</div>
		<div class="clps-field-control">
			<div class="clps-bg-uploader" id="clps-bg-uploader">
				<div class="clps-bg-uploader-thumb" id="clps-bg-preview" style="<?php echo $bg_image ? 'background-image:url(' . esc_url( $bg_image ) . ');background-size:cover;background-position:center;' : ''; ?>">
					<?php if ( ! $bg_image ) : ?>
						<div class="clps-bg-thumb-empty">
							<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity=".35"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
							<span><?php esc_html_e( 'No image selected', 'modern-login-styler' ); ?></span>
						</div>
					<?php else : ?>
						<button type="button" class="clps-bg-remove clps-media-remove"
							data-target="clps_bg_image_url" data-preview="clps-bg-preview"
							aria-label="<?php esc_attr_e( 'Remove image', 'modern-login-styler' ); ?>">
							<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
							<?php esc_html_e( 'Remove', 'modern-login-styler' ); ?>
						</button>
					<?php endif; ?>
				</div>
				<input type="hidden" id="clps_bg_image_url" name="<?php echo esc_attr( $key ); ?>[bg_image_url]" value="<?php echo esc_attr( $bg_image ); ?>">
				<button type="button" class="clps-btn clps-btn-outline clps-upload-btn"
					data-target="clps_bg_image_url" data-preview="clps-bg-preview" data-type="bg">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
					<?php esc_html_e( 'Upload Image', 'modern-login-styler' ); ?>
				</button>
			</div>
		</div>
	</div>

	<!-- Image options — conditional -->
	<div class="clps-conditional" id="clps-bg-image-opts" <?php echo $bg_image ? '' : 'hidden'; ?>>
		<div class="clps-fields-inline clps-fields-inline--gap">
			<div class="clps-field clps-field--sm">
				<div class="clps-field-meta">
					<label class="clps-label" for="clps_bg_size"><?php esc_html_e( 'Image Size', 'modern-login-styler' ); ?></label>
				</div>
				<div class="clps-field-control">
					<select id="clps_bg_size" name="<?php echo esc_attr( $key ); ?>[bg_size]" class="clps-select">
						<option value="cover"   <?php selected( $bg_size, 'cover' ); ?>><?php esc_html_e( 'Cover', 'modern-login-styler' ); ?></option>
						<option value="contain" <?php selected( $bg_size, 'contain' ); ?>><?php esc_html_e( 'Contain', 'modern-login-styler' ); ?></option>
						<option value="auto"    <?php selected( $bg_size, 'auto' ); ?>><?php esc_html_e( 'Auto', 'modern-login-styler' ); ?></option>
					</select>
				</div>
			</div>
			<div class="clps-field clps-field--sm">
				<div class="clps-field-meta">
					<label class="clps-label" for="clps_bg_repeat"><?php esc_html_e( 'Repeat', 'modern-login-styler' ); ?></label>
				</div>
				<div class="clps-field-control">
					<select id="clps_bg_repeat" name="<?php echo esc_attr( $key ); ?>[bg_repeat]" class="clps-select">
						<option value="no-repeat" <?php selected( $bg_repeat, 'no-repeat' ); ?>><?php esc_html_e( 'No Repeat', 'modern-login-styler' ); ?></option>
						<option value="repeat"    <?php selected( $bg_repeat, 'repeat' ); ?>><?php esc_html_e( 'Tile All', 'modern-login-styler' ); ?></option>
						<option value="repeat-x"  <?php selected( $bg_repeat, 'repeat-x' ); ?>><?php esc_html_e( 'Tile X', 'modern-login-styler' ); ?></option>
						<option value="repeat-y"  <?php selected( $bg_repeat, 'repeat-y' ); ?>><?php esc_html_e( 'Tile Y', 'modern-login-styler' ); ?></option>
					</select>
				</div>
			</div>
		</div>
	</div>

	<div class="clps-divider"></div>

	<!-- ── Overlay toggle ────────────────────────────── -->
	<div class="clps-field clps-toggle-row">
		<div class="clps-field-meta">
			<span class="clps-label"><?php esc_html_e( 'Background Overlay', 'modern-login-styler' ); ?></span>
			<span class="clps-hint"><?php esc_html_e( 'Tints the background to improve form readability.', 'modern-login-styler' ); ?></span>
		</div>
		<div class="clps-field-control">
			<label class="clps-toggle-switch" for="clps_overlay_enabled">
				<input type="checkbox" id="clps_overlay_enabled"
					name="<?php echo esc_attr( $key ); ?>[overlay_enabled]"
					value="1" <?php checked( $overlay_enabled, '1' ); ?>
					data-controls="clps-overlay-opts">
				<span class="clps-toggle-track"><span class="clps-toggle-knob"></span></span>
				<span class="clps-toggle-label"><?php esc_html_e( 'Enable overlay', 'modern-login-styler' ); ?></span>
			</label>
		</div>
	</div>

	<!-- Overlay options — conditional -->
	<div class="clps-conditional" id="clps-overlay-opts" <?php echo ( '1' === $overlay_enabled ) ? '' : 'hidden'; ?>>
		<div class="clps-fields-inline">
			<div class="clps-field">
				<div class="clps-field-meta">
					<label class="clps-label"><?php esc_html_e( 'Overlay Color', 'modern-login-styler' ); ?></label>
				</div>
				<div class="clps-field-control">
					<input type="text" name="<?php echo esc_attr( $key ); ?>[overlay_color]"
						value="<?php echo esc_attr( $overlay_color ); ?>"
						class="clps-color-picker" data-default-color="#000000">
				</div>
			</div>
			<div class="clps-field clps-field--grow">
				<div class="clps-field-meta">
					<label class="clps-label"><?php esc_html_e( 'Opacity', 'modern-login-styler' ); ?></label>
					<span class="clps-hint"><?php esc_html_e( '0 = clear → 1 = solid', 'modern-login-styler' ); ?></span>
				</div>
				<div class="clps-field-control">
					<div class="clps-slider-row">
						<input type="range" id="clps_overlay_range" min="0" max="1" step="0.05"
							value="<?php echo esc_attr( $overlay_opacity ); ?>"
							class="clps-slider" data-output="clps_overlay_opacity_display">
						<span class="clps-slider-value" id="clps_overlay_opacity_display">
							<?php echo esc_html( $overlay_opacity ); ?>
						</span>
						<input type="hidden" name="<?php echo esc_attr( $key ); ?>[overlay_opacity]"
							id="clps_overlay_opacity_val" value="<?php echo esc_attr( $overlay_opacity ); ?>">
					</div>
				</div>
			</div>
		</div>
	</div>

</div><!-- .clps-field-group -->
