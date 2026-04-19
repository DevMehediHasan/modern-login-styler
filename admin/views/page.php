<?php
/**
 * View: Admin settings page layout.
 *
 * Available variable: $settings (CLPS_Admin_Settings instance).
 *
 * @package CustomLoginPageStyler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="clps-app">

	<!-- ── Top Header Bar ─────────────────────────────── -->
	<div class="clps-header">
		<div class="clps-header-brand">
			<div class="clps-header-icon" aria-hidden="true">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" opacity=".4"/><circle cx="12" cy="12" r="4" fill="currentColor"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" opacity=".6"/></svg>
			</div>
			<div>
				<h1 class="clps-header-title"><?php esc_html_e( 'WP Modern Login Styler', 'modern-login-styler' ); ?></h1>
				<span class="clps-header-version">v<?php echo esc_html( CLPS_VERSION ); ?></span>
			</div>
		</div>
		<div class="clps-header-actions">
			<a href="<?php echo esc_url( wp_login_url() ); ?>" target="_blank" class="clps-btn clps-btn-ghost" rel="noopener noreferrer">
				<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
				<?php esc_html_e( 'View Login Page', 'modern-login-styler' ); ?>
			</a>
		</div>
	</div>

	<!-- ── Settings saved notice (via WP) ────────────── -->
	<?php $settings->render_notices(); ?>

	<!-- ── Tab Navigation ────────────────────────────── -->
	<div class="clps-tabs-nav" role="tablist" aria-label="<?php esc_attr_e( 'Settings sections', 'modern-login-styler' ); ?>">
		<button type="button" class="clps-tab-btn is-active" data-tab="general" role="tab" aria-selected="true">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
			<?php esc_html_e( 'General', 'modern-login-styler' ); ?>
		</button>
		<button type="button" class="clps-tab-btn" data-tab="design" role="tab" aria-selected="false">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="13.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="10.5" r="2.5"/><circle cx="8.5" cy="7.5" r="2.5"/><circle cx="6.5" cy="12.5" r="2.5"/><path d="M12 20c-4.4 0-8-3.6-8-8 0-.7.1-1.4.2-2"/></svg>
			<?php esc_html_e( 'Design', 'modern-login-styler' ); ?>
		</button>
		<button type="button" class="clps-tab-btn" data-tab="advanced" role="tab" aria-selected="false">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
			<?php esc_html_e( 'Advanced', 'modern-login-styler' ); ?>
		</button>
	</div>

	<!-- ── Main Two-Column Layout ────────────────────── -->
	<div class="clps-body">
		<form method="post" action="options.php" id="clps-form" novalidate>
			<?php settings_fields( 'clps_settings_group' ); ?>

			<div class="clps-content-col">

				<!-- ════════════════════════════════════════ TAB: GENERAL ════ -->
				<div class="clps-tab-panel is-active" id="clps-tab-general" role="tabpanel">
					<?php
					$settings->render_card(
						'logo',
						__( 'Logo', 'modern-login-styler' ),
						__( 'Replace the WordPress logo with your own brand mark.', 'modern-login-styler' ),
						'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>',
						array( $settings, 'render_logo_fields' )
					);
					$settings->render_card(
						'redirects',
						__( 'Redirects', 'modern-login-styler' ),
						__( 'Control where users land after logging in or out.', 'modern-login-styler' ),
						'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 10 20 15 15 20"/><path d="M4 4v7a4 4 0 0 0 4 4h12"/></svg>',
						array( $settings, 'render_redirect_fields' )
					);
					?>
				</div>

				<!-- ════════════════════════════════════════ TAB: DESIGN ═════ -->
				<div class="clps-tab-panel" id="clps-tab-design" role="tabpanel">
					<?php
					$settings->render_card(
						'templates',
						__( 'Quick Templates', 'modern-login-styler' ),
						__( 'Templates apply starter values only. You can edit every field below at any time.', 'modern-login-styler' ),
						'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>',
						array( $settings, 'render_template_fields' )
					);
					$settings->render_card(
						'background',
						__( 'Background', 'modern-login-styler' ),
						__( 'Set the page background color, image, and optional overlay tint.', 'modern-login-styler' ),
						'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>',
						array( $settings, 'render_background_fields' )
					);
					$settings->render_card(
						'form',
						__( 'Form Card', 'modern-login-styler' ),
						__( 'Style the login form container — background, corners, shadow.', 'modern-login-styler' ),
						'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="9" y1="7" x2="15" y2="7"/><line x1="9" y1="11" x2="15" y2="11"/><line x1="9" y1="15" x2="12" y2="15"/></svg>',
						array( $settings, 'render_form_fields' )
					);
					$settings->render_card(
						'button',
						__( 'Button & Links', 'modern-login-styler' ),
						__( 'Customize login button colors and text link color.', 'modern-login-styler' ),
						'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="8" width="20" height="8" rx="4"/></svg>',
						array( $settings, 'render_button_fields' )
					);
					?>
				</div>

				<!-- ════════════════════════════════════════ TAB: ADVANCED ═══ -->
				<div class="clps-tab-panel" id="clps-tab-advanced" role="tabpanel">
					<?php
					$settings->render_card(
						'custom-css',
						__( 'Custom CSS', 'modern-login-styler' ),
						__( 'Advanced overrides — injected last, after all plugin styles.', 'modern-login-styler' ),
						'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
						array( $settings, 'render_custom_css_field' )
					);
					?>
				</div>

			</div><!-- .clps-content-col -->

			<!-- ── Right: Live Preview ──────────────────── -->
			<div class="clps-preview-col">
				<?php include CLPS_PLUGIN_DIR . 'admin/views/live-preview.php'; ?>
			</div>

		</form>
	</div><!-- .clps-body -->

	<!-- ── Sticky Save Bar ───────────────────────────── -->
	<div class="clps-save-bar" id="clps-save-bar">
		<div class="clps-save-bar-inner">
			<div class="clps-save-bar-left">
				<span class="clps-save-status" id="clps-save-status" aria-live="polite"></span>
			</div>
			<div class="clps-save-bar-actions">
				<button type="button" id="clps-reset-btn" class="clps-btn clps-btn-ghost">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-4.95"/></svg>
					<?php esc_html_e( 'Reset', 'modern-login-styler' ); ?>
				</button>
				<button type="submit" form="clps-form" class="clps-btn clps-btn-primary" id="clps-save-btn">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13"/><polyline points="7 3 7 8 15 8"/></svg>
					<?php esc_html_e( 'Save Settings', 'modern-login-styler' ); ?>
				</button>
			</div>
		</div>
	</div>

	<!-- ── Reset Confirmation Modal ───────────────────── -->
	<div class="clps-modal-overlay" id="clps-reset-modal" hidden>
		<div class="clps-modal" role="dialog" aria-modal="true" aria-labelledby="clps-reset-modal-title" aria-describedby="clps-reset-modal-message">
			<div class="clps-modal-header">
				<h3 class="clps-modal-title" id="clps-reset-modal-title"><?php esc_html_e( 'Reset Settings', 'modern-login-styler' ); ?></h3>
			</div>
			<div class="clps-modal-body">
				<p id="clps-reset-modal-message"><?php esc_html_e( 'Are you sure you want to reset all settings to defaults? This action cannot be undone.', 'modern-login-styler' ); ?></p>
			</div>
			<div class="clps-modal-actions">
				<button type="button" class="clps-btn clps-btn-outline" id="clps-reset-cancel">
					<?php esc_html_e( 'Cancel', 'modern-login-styler' ); ?>
				</button>
				<button type="button" class="clps-btn clps-btn-danger" id="clps-reset-confirm">
					<?php esc_html_e( 'Reset', 'modern-login-styler' ); ?>
				</button>
			</div>
		</div>
	</div>

	<!-- ── Footer Branding ───────────────────────────── -->
	<div class="clps-app-footer">
		<span class="clps-app-footer-text">
			<strong><?php esc_html_e( 'WP Modern Login Styler', 'modern-login-styler' ); ?></strong>
			<span class="clps-app-footer-sep" aria-hidden="true">·</span>
			<?php esc_html_e( 'Made by', 'modern-login-styler' ); ?>
			<a href="https://mmehedi.com" target="_blank" rel="noopener noreferrer" class="clps-app-footer-author">Mehedi Hasan</a>
		</span>
	</div>

</div><!-- .clps-app -->
