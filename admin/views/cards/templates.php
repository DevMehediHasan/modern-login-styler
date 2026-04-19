<?php
/**
 * View: Quick Templates card fields.
 *
 * @package CustomLoginPageStyler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current = clps_get_option( 'template', 'none' );
$key     = CLPS_OPTION_KEY;

$templates = array(
	'none'     => array(
		'label' => __( 'Custom', 'modern-login-styler' ),
		'sub'   => __( 'Your own settings', 'modern-login-styler' ),
		'grad'  => 'linear-gradient(150deg,#f4f4f5 0%,#e4e4e7 100%)',
		'card'  => '#fff',
		'btn'   => '#2271b1',
	),
	'minimal'  => array(
		'label' => __( 'Minimal', 'modern-login-styler' ),
		'sub'   => __( 'Clean & light', 'modern-login-styler' ),
		'grad'  => 'linear-gradient(150deg,#fafafa 0%,#e9e9e9 100%)',
		'card'  => '#fff',
		'btn'   => '#222',
	),
	'dark'     => array(
		'label' => __( 'Dark', 'modern-login-styler' ),
		'sub'   => __( 'Sleek & modern', 'modern-login-styler' ),
		'grad'  => 'linear-gradient(150deg,#1a1a2e 0%,#16213e 100%)',
		'card'  => 'rgba(255,255,255,0.07)',
		'btn'   => '#e94560',
	),
	'gradient' => array(
		'label' => __( 'Gradient', 'modern-login-styler' ),
		'sub'   => __( 'Vibrant & bold', 'modern-login-styler' ),
		'grad'  => 'linear-gradient(150deg,#7c3aed 0%,#db2777 100%)',
		'card'  => 'rgba(255,255,255,0.14)',
		'btn'   => '#fff',
	),
);
?>
<div class="clps-template-note" role="status">
	<?php esc_html_e( 'Templates act as a starting point. You can customize all settings below.', 'modern-login-styler' ); ?>
	<span class="clps-template-customized-indicator" id="clps-template-customized-indicator" hidden>
		<?php esc_html_e( 'Customized', 'modern-login-styler' ); ?>
	</span>
</div>
<div class="clps-template-grid">
	<?php foreach ( $templates as $tpl_key => $tpl ) : ?>
		<label class="clps-tpl <?php echo ( $current === $tpl_key ) ? 'is-active' : ''; ?>">
			<input type="radio" name="<?php echo esc_attr( $key ); ?>[template]"
				value="<?php echo esc_attr( $tpl_key ); ?>"
				<?php checked( $current, $tpl_key ); ?>>
			<div class="clps-tpl-thumb" style="background:<?php echo esc_attr( $tpl['grad'] ); ?>;">
				<div class="clps-tpl-mini-logo" style="background:<?php echo esc_attr( $tpl['btn'] ); ?>;opacity:.55;border-radius:50%;"></div>
				<div class="clps-tpl-mini-form" style="background:<?php echo esc_attr( $tpl['card'] ); ?>;">
					<div class="clps-tpl-mini-row"></div>
					<div class="clps-tpl-mini-row clps-tpl-mini-row--sm"></div>
					<div class="clps-tpl-mini-cta" style="background:<?php echo esc_attr( $tpl['btn'] ); ?>;"></div>
				</div>
				<div class="clps-tpl-checkmark">
					<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
				</div>
			</div>
			<div class="clps-tpl-label">
				<span class="clps-tpl-name"><?php echo esc_html( $tpl['label'] ); ?></span>
				<span class="clps-tpl-sub"><?php echo esc_html( $tpl['sub'] ); ?></span>
			</div>
		</label>
	<?php endforeach; ?>
</div>
