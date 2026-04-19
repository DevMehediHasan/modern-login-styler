<?php
/**
 * View: Live preview panel.
 *
 * @package CustomLoginPageStyler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="clps-preview-panel">
	<div class="clps-preview-topbar">
		<div class="clps-preview-topbar-left">
			<span class="clps-preview-title">
				<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
				<?php esc_html_e( 'Preview', 'modern-login-styler' ); ?>
			</span>
		</div>
		<div class="clps-live-badge">
			<span class="clps-live-dot" aria-hidden="true"></span>
			<?php esc_html_e( 'Live', 'modern-login-styler' ); ?>
		</div>
	</div>

	<!-- Browser chrome -->
	<div class="clps-browser">
		<div class="clps-browser-dots" aria-hidden="true"><i></i><i></i><i></i></div>
		<div class="clps-browser-url">
			<svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
			<span>yoursite.com/wp-login.php</span>
		</div>
	</div>

	<!-- Preview viewport -->
	<div class="clps-preview-viewport" id="clps-preview-screen">
		<div class="clps-preview-overlay-layer" id="clps-preview-overlay"></div>
		<div class="clps-preview-stage">
			<div class="clps-prev-logo" id="clps-prev-logo">
				<img src="" alt="" id="clps-prev-logo-img" style="display:none; max-height:48px; max-width:120px; object-fit:contain;">
				<div id="clps-prev-logo-placeholder" class="clps-prev-logo-ph">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12.158 2.003C6.537 2.003 2 6.54 2 12.161c0 4.493 2.88 8.319 6.909 9.713l.06-.218c.314-1.154.862-3.163 1.036-3.854.119-.476.417-1.649.417-1.649s-.107-.21-.107-.524c0-.492.285-.86.64-.86.302 0 .447.227.447.499 0 .304-.193.76-.294 1.18-.084.352.176.638.523.638.627 0 1.11-.661 1.11-1.615 0-.845-.608-1.434-1.476-1.434-1.006 0-1.595.754-1.595 1.535 0 .304.116.629.262.807.028.034.032.065.024.1-.028.112-.09.357-.101.407-.016.066-.054.08-.124.048-.468-.218-.761-.904-.761-1.456 0-1.183.86-2.271 2.48-2.271 1.302 0 2.314.927 2.314 2.165 0 1.293-.814 2.33-1.943 2.33-.38 0-.738-.197-.86-.43 0 0-.188.716-.233.892-.085.327-.313.736-.466.985.35.108.722.166 1.106.166 5.621 0 10.158-4.537 10.158-10.158S17.779 2.003 12.158 2.003z"/></svg>
				</div>
			</div>
			<div class="clps-prev-form" id="clps-prev-form">
				<div class="clps-prev-field-row">
					<div class="clps-prev-lbl" id="clps-prev-lbl-u"><?php esc_html_e( 'Username', 'modern-login-styler' ); ?></div>
					<div class="clps-prev-inp"></div>
				</div>
				<div class="clps-prev-field-row">
					<div class="clps-prev-lbl" id="clps-prev-lbl-p"><?php esc_html_e( 'Password', 'modern-login-styler' ); ?></div>
					<div class="clps-prev-inp"></div>
				</div>
				<div class="clps-prev-cta" id="clps-prev-btn"><?php esc_html_e( 'Log In', 'modern-login-styler' ); ?></div>
				<div class="clps-prev-navlink" id="clps-prev-link"><?php esc_html_e( 'Lost your password?', 'modern-login-styler' ); ?></div>
			</div>
		</div>
	</div>

	<div class="clps-preview-foot">
		<a href="<?php echo esc_url( wp_login_url() ); ?>" target="_blank" rel="noopener noreferrer" class="clps-preview-open">
			<?php esc_html_e( 'Open full size', 'modern-login-styler' ); ?>
			<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
		</a>
	</div>
</div>
