/**
 * WP Modern Login Styler — Admin JS v1.1.0
 *
 * Responsibilities:
 *  1.  Tab switching
 *  2.  WordPress Media Uploader (logo + background)
 *  3.  Color pickers (wp-color-picker)
 *  4.  Range sliders ↔ live value display
 *  5.  Toggle switches → conditional field reveal
 *  6.  Template card selection
 *  7.  Gradient controls — preview bar + conditional reveal
 *  8.  Live preview (real-time mirror of all settings)
 *  9.  Button color swatch preview
 *  10. Input field swatch preview
 *  11. Reset to defaults (AJAX)
 *  12. Sticky save bar feedback
 *
 * Background priority (mirrors PHP build_css):
 *   Image > Gradient > Solid Color
 *
 * Border-radius in preview:
 *   Applied ONLY to the form card, NOT buttons or input fields.
 *
 * @requires jQuery, wp-color-picker
 * @global   clpsAdmin
 */
/* global clpsAdmin, wp */
(function ($) {
	'use strict';

	// =========================================================================
	// Utilities
	// =========================================================================

	var debounce = function (fn, ms) {
		var t;
		return function () { clearTimeout(t); t = setTimeout(fn, ms); };
	};

	/** Read a field value; color-picker returns the last committed hex. */
	function val(selector) {
		return $(selector).val() || '';
	}

	// =========================================================================
	// 1. Tab switching
	// =========================================================================

	var $tabBtns   = $('.clps-tab-btn');
	var $tabPanels = $('.clps-tab-panel');

	$tabBtns.on('click', function () {
		var tab = $(this).data('tab');
		$tabBtns.removeClass('is-active').attr('aria-selected', 'false');
		$(this).addClass('is-active').attr('aria-selected', 'true');
		$tabPanels.removeClass('is-active');
		$('#clps-tab-' + tab).addClass('is-active');
	});

	// =========================================================================
	// 2. WordPress Media Uploader
	// =========================================================================

	var mediaFrame       = null;
	var currentUploadMeta = {};

	$(document).on('click', '.clps-upload-btn', function (e) {
		e.preventDefault();
		var $btn      = $(this);
		var targetId  = $btn.data('target');
		var previewId = $btn.data('preview');
		var type      = $btn.data('type') || 'logo';

		currentUploadMeta = { targetId: targetId, previewId: previewId, type: type };

		if (mediaFrame) { mediaFrame.off('select'); }

		mediaFrame = wp.media({
			title:    clpsAdmin.upload_title,
			button:   { text: clpsAdmin.upload_btn },
			multiple: false,
			library:  { type: 'image' },
		});

		mediaFrame.on('select', function () {
			var att = mediaFrame.state().get('selection').first().toJSON();
			var url = att.url || '';
			$('#' + currentUploadMeta.targetId).val(url);

			if (currentUploadMeta.type === 'bg') {
				updateBgThumb(url, currentUploadMeta.previewId);
				if (url) { $('#clps-bg-image-opts').removeAttr('hidden'); }
			} else {
				updateLogoThumb(url, currentUploadMeta.previewId);
			}
			debouncedPreview();
		});

		mediaFrame.open();
	});

	$(document).on('click', '.clps-media-remove', function (e) {
		e.preventDefault();
		var targetId  = $(this).data('target');
		var previewId = $(this).data('preview');
		$('#' + targetId).val('');

		if ($(this).closest('.clps-bg-uploader-thumb, .clps-bg-uploader').length) {
			updateBgThumb('', previewId);
			$('#clps-bg-image-opts').attr('hidden', true);
		} else {
			updateLogoThumb('', previewId);
		}
		debouncedPreview();
	});

	function updateLogoThumb(url, previewId) {
		var $thumb  = $('#' + previewId);
		var inputId = $thumb.closest('.clps-uploader-widget').find('input[type=hidden]').attr('id') || '';
		$thumb.empty();
		if (url) {
			$thumb
				.append($('<img>').attr('src', url).attr('alt', ''))
				.append(
					$('<button>', {
						type: 'button',
						class: 'clps-thumb-remove clps-media-remove',
						'data-target': inputId,
						'data-preview': previewId,
						'aria-label': 'Remove logo',
					}).html('<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>')
				);
		} else {
			$thumb.html(
				'<div class="clps-thumb-empty">' +
				'<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity=".35"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>' +
				'</div>'
			);
		}
	}

	function updateBgThumb(url, previewId) {
		var $thumb = $('#' + previewId);
		$thumb.css({
			'background-image':    url ? 'url(' + url + ')' : 'none',
			'background-size':     'cover',
			'background-position': 'center',
		});
		$thumb.find('.clps-bg-thumb-empty, .clps-bg-remove').remove();
		if (url) {
			$thumb.append(
				$('<button>', {
					type: 'button',
					class: 'clps-bg-remove clps-media-remove',
					'data-target': 'clps_bg_image_url',
					'data-preview': previewId,
					'aria-label': 'Remove image',
				}).html('<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg> Remove')
			);
		} else {
			$thumb.html(
				'<div class="clps-bg-thumb-empty">' +
				'<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity=".35"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>' +
				'<span>No image selected</span></div>'
			);
		}
	}

	// =========================================================================
	// 3. Color pickers
	// =========================================================================

	$('.clps-color-picker').wpColorPicker({
		change: function () { setTimeout(debouncedPreview, 60); },
		clear:  function () { setTimeout(debouncedPreview, 60); },
	});

	// =========================================================================
	// 4. Range sliders
	// =========================================================================

	$('#clps_overlay_range').on('input', function () {
		var v = $(this).val();
		$('#clps_overlay_opacity_display').text(v);
		$('#clps_overlay_opacity_val').val(v);
		debouncedPreview();
	});

	$('#clps_radius_slider').on('input', function () {
		var v = $(this).val();
		$('#clps_radius_display').text(v + 'px');
		$('#clps_form_border_radius_val').val(v);
		debouncedPreview();
	});

	// =========================================================================
	// 5. Toggle switches → conditional blocks
	// =========================================================================

	function wireToggle($input) {
		$input.on('change', function () {
			var targetId = $(this).data('controls');
			if (!targetId) { return; }
			var $target = $('#' + targetId);
			if ($(this).is(':checked')) {
				$target.removeAttr('hidden');
			} else {
				$target.attr('hidden', true);
			}
			debouncedPreview();
		});
	}

	wireToggle($('#clps_overlay_enabled'));
	wireToggle($('#clps_gradient_enabled'));

	// =========================================================================
	// 6. Template card selection
	// =========================================================================

	var isApplyingTemplate = false;
	var templateBaseline   = null;

	var templateData = {
		none:     null,
		minimal: {
			bg_color:           '#f9f9f9',
			bg_image_url:       '',
			bg_size:            'cover',
			bg_repeat:          'no-repeat',
			gradient_enabled:   false,
			gradient_color_1:   '#7c3aed',
			gradient_color_2:   '#db2777',
			gradient_direction: '135deg',
			overlay_enabled:    false,
			overlay_color:      '#000000',
			overlay_opacity:    '0',
			form_bg_color:      '#ffffff',
			form_border_radius: '6',
			form_box_shadow:    true,
			btn_bg_color:       '#333333',
			btn_text_color:     '#ffffff',
			btn_hover_color:    '#000000',
			link_color:         '#555555',
			field_bg_color:     '#ffffff',
			field_border_color: '#dcdcde',
			field_label_color:  '#3c434a',
		},
		dark: {
			bg_color:           '#1a1a2e',
			bg_image_url:       '',
			bg_size:            'cover',
			bg_repeat:          'no-repeat',
			gradient_enabled:   true,
			gradient_color_1:   '#1a1a2e',
			gradient_color_2:   '#16213e',
			gradient_direction: '150deg',
			overlay_enabled:    true,
			overlay_color:      '#000000',
			overlay_opacity:    '0.4',
			form_bg_color:      '#1f2937',
			form_border_radius: '12',
			form_box_shadow:    true,
			btn_bg_color:       '#e94560',
			btn_text_color:     '#ffffff',
			btn_hover_color:    '#c73652',
			link_color:         '#a8b2d8',
			field_bg_color:     '#374151',
			field_border_color: '#4b5563',
			field_label_color:  '#a8b2d8',
		},
		gradient: {
			bg_color:           '#7c3aed',
			bg_image_url:       '',
			bg_size:            'cover',
			bg_repeat:          'no-repeat',
			gradient_enabled:   true,
			gradient_color_1:   '#7c3aed',
			gradient_color_2:   '#db2777',
			gradient_direction: '135deg',
			overlay_enabled:    false,
			overlay_color:      '#000000',
			overlay_opacity:    '0',
			form_bg_color:      '#f5f3ff',
			form_border_radius: '16',
			form_box_shadow:    true,
			btn_bg_color:       '#ffffff',
			btn_text_color:     '#7c3aed',
			btn_hover_color:    '#ede9fe',
			link_color:         '#5b21b6',
			field_bg_color:     '#ffffff',
			field_border_color: '#d8b4fe',
			field_label_color:  '#6d28d9',
		},
	};

	function getTrackedFieldSnapshot() {
		return {
			bg_color:           val('input[name="clps_settings[bg_color]"]'),
			bg_image_url:       val('#clps_bg_image_url'),
			bg_size:            val('#clps_bg_size'),
			bg_repeat:          val('#clps_bg_repeat'),
			gradient_enabled:   $('#clps_gradient_enabled').is(':checked') ? '1' : '0',
			gradient_color_1:   val('#clps_gradient_color_1'),
			gradient_color_2:   val('#clps_gradient_color_2'),
			gradient_direction: val('#clps_gradient_direction'),
			overlay_enabled:    $('#clps_overlay_enabled').is(':checked') ? '1' : '0',
			overlay_color:      val('input[name="clps_settings[overlay_color]"]'),
			overlay_opacity:    val('#clps_overlay_opacity_val'),
			form_bg_color:      val('input[name="clps_settings[form_bg_color]"]'),
			form_border_radius: val('#clps_form_border_radius_val'),
			form_box_shadow:    $('#clps_form_box_shadow').is(':checked') ? '1' : '0',
			btn_bg_color:       val('input[name="clps_settings[btn_bg_color]"]'),
			btn_text_color:     val('input[name="clps_settings[btn_text_color]"]'),
			btn_hover_color:    val('input[name="clps_settings[btn_hover_color]"]'),
			link_color:         val('input[name="clps_settings[link_color]"]'),
			field_bg_color:     val('#clps_field_bg_color'),
			field_border_color: val('#clps_field_border_color'),
			field_label_color:  val('#clps_field_label_color'),
		};
	}

	function snapshotsMatch(a, b) {
		var keys = Object.keys(a || {});
		if (keys.length !== Object.keys(b || {}).length) {
			return false;
		}
		return keys.every(function (k) {
			return String(a[k]) === String(b[k]);
		});
	}

	function updateCustomizedIndicator() {
		var $indicator = $('#clps-template-customized-indicator');
		var tplKey = $('input[name="clps_settings[template]"]:checked').val() || 'none';
		if (!$indicator.length || tplKey === 'none' || !templateBaseline) {
			$indicator.attr('hidden', true);
			return;
		}
		var current = getTrackedFieldSnapshot();
		var isCustomized = !snapshotsMatch(current, templateBaseline);
		$indicator.attr('hidden', !isCustomized);
	}

	function setColorField(selector, color) {
		var $input = $(selector);
		if (!$input.length) { return; }
		if ($input.hasClass('wp-color-picker')) {
			$input.wpColorPicker('color', color);
		} else {
			$input.val(color);
		}
	}

	function applyTemplatePreset(templateKey) {
		var tpl = templateData[templateKey];
		if (!tpl || templateKey === 'none') {
			templateBaseline = null;
			updateCustomizedIndicator();
			return;
		}

		isApplyingTemplate = true;

		setColorField('input[name="clps_settings[bg_color]"]', tpl.bg_color);
		$('#clps_bg_image_url').val(tpl.bg_image_url);
		updateBgThumb(tpl.bg_image_url, 'clps-bg-preview');
		$('#clps-bg-image-opts').attr('hidden', true);
		$('#clps_bg_size').val(tpl.bg_size);
		$('#clps_bg_repeat').val(tpl.bg_repeat);

		$('#clps_gradient_enabled').prop('checked', tpl.gradient_enabled).trigger('change');
		setColorField('#clps_gradient_color_1', tpl.gradient_color_1);
		setColorField('#clps_gradient_color_2', tpl.gradient_color_2);
		$('#clps_gradient_direction').val(tpl.gradient_direction);

		$('#clps_overlay_enabled').prop('checked', tpl.overlay_enabled).trigger('change');
		setColorField('input[name="clps_settings[overlay_color]"]', tpl.overlay_color);
		$('#clps_overlay_range').val(tpl.overlay_opacity);
		$('#clps_overlay_opacity_display').text(tpl.overlay_opacity);
		$('#clps_overlay_opacity_val').val(tpl.overlay_opacity);

		setColorField('input[name="clps_settings[form_bg_color]"]', tpl.form_bg_color);
		$('#clps_radius_slider').val(tpl.form_border_radius);
		$('#clps_radius_display').text(tpl.form_border_radius + 'px');
		$('#clps_form_border_radius_val').val(tpl.form_border_radius);
		$('#clps_form_box_shadow').prop('checked', tpl.form_box_shadow);

		setColorField('input[name="clps_settings[btn_bg_color]"]', tpl.btn_bg_color);
		setColorField('input[name="clps_settings[btn_text_color]"]', tpl.btn_text_color);
		setColorField('input[name="clps_settings[btn_hover_color]"]', tpl.btn_hover_color);
		setColorField('input[name="clps_settings[link_color]"]', tpl.link_color);
		setColorField('#clps_field_bg_color', tpl.field_bg_color);
		setColorField('#clps_field_border_color', tpl.field_border_color);
		setColorField('#clps_field_label_color', tpl.field_label_color);

		isApplyingTemplate = false;
		templateBaseline = getTrackedFieldSnapshot();
		updateCustomizedIndicator();
		debouncedPreview();
	}

	$(document).on('change', 'input[name="clps_settings[template]"]', function () {
		$('.clps-tpl').removeClass('is-active');
		$(this).closest('.clps-tpl').addClass('is-active');
		applyTemplatePreset($(this).val() || 'none');
		debouncedPreview();
	});

	// =========================================================================
	// 7. Gradient preview bar (inside the settings panel)
	// =========================================================================

	function updateGradientBar() {
		var c1  = val('input[name="clps_settings[gradient_color_1]"]') || clpsAdmin.gradient_color_1;
		var c2  = val('input[name="clps_settings[gradient_color_2]"]') || clpsAdmin.gradient_color_2;
		var dir = val('#clps_gradient_direction')                       || clpsAdmin.gradient_direction;
		var grad = 'linear-gradient(' + dir + ', ' + c1 + ', ' + c2 + ')';
		$('#clps-gradient-preview-bar').css('background', grad);
	}

	$(document).on('change input', '#clps_gradient_direction', function () {
		updateGradientBar();
		debouncedPreview();
	});

	// Color picker change fires debouncedPreview which also calls updateGradientBar.

	// =========================================================================
	// 8. Live Preview
	// =========================================================================

	function buildGradient() {
		var c1  = val('input[name="clps_settings[gradient_color_1]"]') || clpsAdmin.gradient_color_1;
		var c2  = val('input[name="clps_settings[gradient_color_2]"]') || clpsAdmin.gradient_color_2;
		var dir = val('#clps_gradient_direction')                       || clpsAdmin.gradient_direction;
		return 'linear-gradient(' + dir + ',' + c1 + ',' + c2 + ')';
	}

	function updatePreview() {
		var $screen  = $('#clps-preview-screen');
		var $overlay = $('#clps-preview-overlay');
		var $form    = $('#clps-prev-form');
		var $btn     = $('#clps-prev-btn');
		var $link    = $('#clps-prev-link');
		var $labels  = $('.clps-prev-lbl');
		var $inputs  = $('.clps-prev-inp');

		// ── Background ──────────────────────────────────────────────────────
		// Priority: image > gradient > solid
		var bgImage    = val('#clps_bg_image_url');
		var gradEnabled = $('#clps_gradient_enabled').is(':checked');

		if (bgImage) {
			// 1. Image wins.
			$screen.css({ 'background': 'url(' + bgImage + ') center/cover no-repeat' });
		} else if (gradEnabled) {
			// 2. Gradient.
			$screen.css({ 'background': buildGradient() });
		} else {
			// 3. Solid color fallback.
			var bgColor = val('input[name="clps_settings[bg_color]"]') || '#f0f0f1';
			$screen.css({ 'background': bgColor });
		}

		// ── Overlay ─────────────────────────────────────────────────────────
		var overlayOn      = $('#clps_overlay_enabled').is(':checked');
		var overlayOpacity = overlayOn ? parseFloat(val('#clps_overlay_opacity_val')) || 0 : 0;
		var overlayColor   = val('input[name="clps_settings[overlay_color]"]') || '#000000';

		$overlay.css({ background: overlayColor, opacity: overlayOpacity });

		// ── Form card — radius ONLY on form card ────────────────────────────
		var formBg    = val('input[name="clps_settings[form_bg_color]"]') || '#ffffff';
		var radius    = parseInt(val('#clps_form_border_radius_val'), 10) || 4;
		var hasShadow = $('#clps_form_box_shadow').is(':checked');

		$form.css({
			'background':    formBg,
			'border-radius': radius + 'px',
			'box-shadow':    hasShadow ? '0 8px 28px rgba(0,0,0,.14)' : 'none',
		});

		// ── Input fields — fixed 4px radius, NOT inheriting form radius ──────
		var fieldBg     = val('#clps_field_bg_color')     || '#fbfbfb';
		var fieldBorder = val('#clps_field_border_color') || '#dcdcde';
		var labelColor  = val('#clps_field_label_color')  || '#3c434a';

		$inputs.css({
			'background':    fieldBg,
			'border':        '1px solid ' + fieldBorder,
			'border-radius': '4px',           // always 4px — does NOT follow form radius
		});
		$labels.css({ 'color': labelColor });

		// ── Button — fixed 4px radius ────────────────────────────────────────
		var btnBg   = val('input[name="clps_settings[btn_bg_color]"]')   || '#2271b1';
		var btnText = val('input[name="clps_settings[btn_text_color]"]') || '#ffffff';

		$btn.css({
			'background':    btnBg,
			'color':         btnText,
			'border-radius': '4px',           // fixed — does NOT follow form radius
		});

		// ── Link ─────────────────────────────────────────────────────────────
		var linkColor = val('input[name="clps_settings[link_color]"]') || '#2271b1';
		$link.css('color', linkColor);

		// ── Logo ─────────────────────────────────────────────────────────────
		var logoUrl = val('#clps_logo_url');
		var $li     = $('#clps-prev-logo-img');
		var $lph    = $('#clps-prev-logo-placeholder');
		if (logoUrl) {
			$li.attr('src', logoUrl).show();
			$lph.hide();
		} else {
			$li.hide();
			$lph.show().css({
				'background': btnBg,
				'color':      btnText,
			});
		}

		// ── Also update the gradient bar inside the settings form ─────────────
		updateGradientBar();

		// ── Update button & field swatches ────────────────────────────────────
		$('#clps-btn-live').css({ 'background': btnBg, 'color': btnText, 'border-radius': '4px' });
		updateFieldSwatch(fieldBg, fieldBorder, labelColor);
	}

	var debouncedPreview = debounce(updatePreview, 100);

	// Wire all form inputs.
	$('#clps-form').on('input change', 'input, select, textarea', debouncedPreview);
	$('#clps-form').on('input change', 'input, select, textarea', function () {
		if (!isApplyingTemplate) {
			updateCustomizedIndicator();
		}
	});

	// =========================================================================
	// 9. Button swatch hover simulation
	// =========================================================================

	$(document).on('mouseenter', '#clps-btn-live', function () {
		var hoverColor = val('input[name="clps_settings[btn_hover_color]"]');
		if (hoverColor) { $(this).css('background', hoverColor); }
	}).on('mouseleave', '#clps-btn-live', debouncedPreview);

	// =========================================================================
	// 10. Input field swatch
	// =========================================================================

	function updateFieldSwatch(bg, border, labelCol) {
		$('#clps-swatch-input').css({
			'background':    bg    || '#fbfbfb',
			'border':        '1px solid ' + (border || '#dcdcde'),
			'border-radius': '4px',
		});
		$('#clps-swatch-label').css('color', labelCol || '#3c434a');
	}

	// =========================================================================
	// 11. Reset to defaults (AJAX)
	// =========================================================================

	var $resetBtn      = $('#clps-reset-btn');
	var $resetModal    = $('#clps-reset-modal');
	var $resetCancel   = $('#clps-reset-cancel');
	var $resetConfirm  = $('#clps-reset-confirm');
	var modalFadeMs    = 200;

	function openResetModal() {
		if (!$resetModal.length) { return; }
		$resetModal.prop('hidden', false);
		window.requestAnimationFrame(function () {
			$resetModal.addClass('is-open');
			$resetCancel.trigger('focus');
		});
	}

	function closeResetModal() {
		if (!$resetModal.length) { return; }
		$resetModal.removeClass('is-open');
		window.setTimeout(function () {
			$resetModal.prop('hidden', true);
			$resetBtn.trigger('focus');
		}, modalFadeMs);
	}

	function runResetAction() {
		$resetBtn.prop('disabled', true);
		$resetConfirm.prop('disabled', true).css('opacity', '.75');

		$.ajax({
			url:    clpsAdmin.ajax_url,
			method: 'POST',
			data:   { action: 'clps_reset_settings', nonce: clpsAdmin.reset_nonce },
			success: function (res) {
				if (res.success) {
					showStatus(clpsAdmin.reset_success, 'success');
					setTimeout(function () { window.location.reload(); }, 900);
				} else {
					showStatus(clpsAdmin.reset_error, 'error');
					$resetBtn.prop('disabled', false);
					$resetConfirm.prop('disabled', false).css('opacity', '');
				}
			},
			error: function () {
				showStatus(clpsAdmin.reset_error, 'error');
				$resetBtn.prop('disabled', false);
				$resetConfirm.prop('disabled', false).css('opacity', '');
			},
		});
	}

	$resetBtn.on('click', function () {
		openResetModal();
	});

	$resetCancel.on('click', function () {
		closeResetModal();
	});

	$resetConfirm.on('click', function () {
		closeResetModal();
		runResetAction();
	});

	$resetModal.on('click', function (e) {
		if (e.target === this) {
			closeResetModal();
		}
	});

	$(document).on('keydown', function (e) {
		if ((e.key === 'Escape' || e.keyCode === 27) && $resetModal.hasClass('is-open')) {
			closeResetModal();
		}
	});

	// =========================================================================
	// 12. Save bar status
	// =========================================================================

	function showStatus(msg, type) {
		var $s = $('#clps-save-status');
		$s.text(msg).removeClass('is-success is-error').addClass(type === 'success' ? 'is-success' : 'is-error');
		clearTimeout(window._clpsStatusTimer);
		window._clpsStatusTimer = setTimeout(function () {
			$s.text('').removeClass('is-success is-error');
		}, 4000);
	}

	if ($('.clps-notice--success').length) {
		showStatus(clpsAdmin.saved_msg, 'success');
	}

	$('#clps-form').on('submit', function () {
		$('#clps-save-btn').prop('disabled', true).css('opacity', '.7');
	});

	// =========================================================================
	// Init
	// =========================================================================

	updatePreview();
	updateGradientBar();
	updateCustomizedIndicator();

}(window.jQuery));
