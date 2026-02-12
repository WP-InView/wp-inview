<?php
	// includes/Admin/Views/tabs/animation/layout.php

	declare (strict_types = 1);

	if (! defined('ABSPATH')) {
	exit;
	}

	/**
 * Animation tab view.
 *
 * Expects:
 * - $ctx array from WP_InView_Admin_Tab_Animation::render()
 *
 * @var array<string,mixed> $ctx
 */

	$ctx = isset($ctx) && is_array($ctx) ? $ctx : [];

	/** @var array<int,string> $keys */
	$keys = isset($ctx['keys']) && is_array($ctx['keys']) ? $ctx['keys'] : [];

	/** @var array<string,mixed> $presets */
	$presets = isset($ctx['presets']) && is_array($ctx['presets']) ? $ctx['presets'] : [];

	/** @var array<string,mixed> $ui */
	$ui = isset($ctx['ui']) && is_array($ctx['ui']) ? $ctx['ui'] : [];

	// Prepared vars kept for partial compatibility
	$ui_duration    = isset($ctx['ui_duration']) && is_array($ctx['ui_duration']) ? $ctx['ui_duration'] : [];
	$ui_delay       = isset($ctx['ui_delay']) && is_array($ctx['ui_delay']) ? $ctx['ui_delay'] : [];
	$ui_distance    = isset($ctx['ui_distance']) && is_array($ctx['ui_distance']) ? $ctx['ui_distance'] : [];
	$ui_scaleFrom   = isset($ctx['ui_scaleFrom']) && is_array($ctx['ui_scaleFrom']) ? $ctx['ui_scaleFrom'] : [];
	$ui_rubberMode  = isset($ctx['ui_rubberMode']) && is_array($ctx['ui_rubberMode']) ? $ctx['ui_rubberMode'] : [];
	$ui_rubberAmp   = isset($ctx['ui_rubberAmp']) && is_array($ctx['ui_rubberAmp']) ? $ctx['ui_rubberAmp'] : [];
	$ui_opacityFrom = isset($ctx['ui_opacityFrom']) && is_array($ctx['ui_opacityFrom']) ? $ctx['ui_opacityFrom'] : [];
	$ui_threshold   = isset($ctx['ui_threshold']) && is_array($ctx['ui_threshold']) ? $ctx['ui_threshold'] : [];
	$ui_rootMargin  = isset($ctx['ui_rootMargin']) && is_array($ctx['ui_rootMargin']) ? $ctx['ui_rootMargin'] : [];

	$easing_rows   = isset($ctx['easing_rows']) && is_array($ctx['easing_rows']) ? $ctx['easing_rows'] : [];
	$trigger_rows  = isset($ctx['trigger_rows']) && is_array($ctx['trigger_rows']) ? $ctx['trigger_rows'] : [];
	$opacity_chips = isset($ctx['opacity_chips']) && is_array($ctx['opacity_chips']) ? $ctx['opacity_chips'] : [];

	// View paths
	$partials_dir = WP_InView_Helpers::path('includes/Admin/Views/tabs/animation/partials/');

	// Schema sources of truth
	$anim_ui = is_array($ui['animation'] ?? null) ? $ui['animation'] : [];
	$ui_ph   = is_array($anim_ui['placeholders'] ?? null) ? $anim_ui['placeholders'] : [];

	$registry_all = WP_InView_Schema::presets_registry();
	$registry_all = is_array($registry_all) ? $registry_all : [];

	$defaults_all = WP_InView_Schema::defaults();
	$defaults_all = is_array($defaults_all) ? $defaults_all : [];

	$defaults_pres = $defaults_all['animation']['presets'] ?? [];
	$defaults_pres = is_array($defaults_pres) ? $defaults_pres : [];

	// Alias used by some partials
	$ui_fields = is_array($anim_ui['fields'] ?? null) ? $anim_ui['fields'] : [];

	// Render preset cards
	foreach ($keys as $preset_key_raw) {
	$preset_key = is_string($preset_key_raw) ? $preset_key_raw : (string) $preset_key_raw;
	if ($preset_key === '') {
		continue;
	}

	$p = $presets[$preset_key] ?? [];
	$p = is_array($p) ? $p : [];

	$presetDef = is_array($registry_all[$preset_key] ?? null) ? $registry_all[$preset_key] : [];

	$defaults_preset = $defaults_pres[$preset_key] ?? [];
	$defaults_preset = is_array($defaults_preset) ? $defaults_preset : [];

	// Meta
	$title = isset($presetDef['label']) && is_string($presetDef['label']) && $presetDef['label'] !== ''
		? (string) $presetDef['label']
		: strtoupper((string) $preset_key);

	$desc = isset($presetDef['description']) && is_string($presetDef['description'])
		? (string) $presetDef['description']
		: '';

	// Values (defaults from Schema::defaults())
	$once = array_key_exists('once', $p) ? (bool) $p['once'] : (bool) ($defaults_preset['once'] ?? true);

	$triggerPreset = array_key_exists('triggerPreset', $p)
		? (string) $p['triggerPreset']
		: (string) ($defaults_preset['triggerPreset'] ?? 'natural');

	$direction = array_key_exists('direction', $p)
		? (string) $p['direction']
		: (string) ($defaults_preset['direction'] ?? 'up');

	$distance = array_key_exists('distance', $p)
		? (int) $p['distance']
		: (int) ($defaults_preset['distance'] ?? 24);

	$zoomMode = array_key_exists('zoomMode', $p)
		? (string) $p['zoomMode']
		: (string) ($defaults_preset['zoomMode'] ?? 'in');

	$scaleFrom = array_key_exists('scaleFrom', $p)
		? (float) $p['scaleFrom']
		: (float) ($defaults_preset['scaleFrom'] ?? 0.95);

	$rubberMode = array_key_exists('rubberMode', $p)
		? (string) $p['rubberMode']
		: (string) ($defaults_preset['rubberMode'] ?? 'off');

	$rubberAmp = array_key_exists('rubberAmp', $p)
		? (float) $p['rubberAmp']
		: (float) ($defaults_preset['rubberAmp'] ?? 0.035);

	$rubberBool = array_key_exists('rubber', $p)
		? (bool) $p['rubber']
		: (bool) ($defaults_preset['rubber'] ?? false);

	// Keep current behavior: rubber bool derived from rubberMode for zoom
	if ($preset_key === 'zoom') {
		$rubberBool = ($rubberMode !== 'off');
	}

	$opacityFrom = array_key_exists('opacityFrom', $p)
		? (string) $p['opacityFrom']
		: (string) ($defaults_preset['opacityFrom'] ?? '0');

	$duration = array_key_exists('duration', $p)
		? (int) $p['duration']
		: (int) ($defaults_preset['duration'] ?? 650);

	$delay = array_key_exists('delay', $p)
		? (int) $p['delay']
		: (int) ($defaults_preset['delay'] ?? 0);

	$easing = array_key_exists('easing', $p)
		? (string) $p['easing']
		: (string) ($defaults_preset['easing'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)');

	$threshold = array_key_exists('threshold', $p)
		? (float) $p['threshold']
		: (float) ($defaults_preset['threshold'] ?? 0.15);

	$rootMargin = array_key_exists('rootMargin', $p)
		? (string) $p['rootMargin']
		: (string) ($defaults_preset['rootMargin'] ?? '0px 0px -6% 0px');

	//Partials
	$__p = $partials_dir . 'preset-card-open.php';
	if (file_exists($__p)) {require $__p;} else { /* notice */}

	$__p = $partials_dir . 'preset-once.php';
	if (file_exists($__p)) {require $__p;} else { /* notice */}

	if ($preset_key === 'move') {
		$__p = $partials_dir . 'preset-move.php';
		if (file_exists($__p)) {require $__p;} else { /* notice */}
	} elseif ($preset_key === 'zoom') {
		$__p = $partials_dir . 'preset-zoom.php';
		if (file_exists($__p)) {require $__p;} else { /* notice */}
	}

	$__p = $partials_dir . 'preset-common.php';
	if (file_exists($__p)) {require $__p;} else { /* notice */}

	$__p = $partials_dir . 'preset-card-close.php';
	if (file_exists($__p)) {require $__p;} else { /* notice */}

	}

	// Placeholder card (blur)
	$blur      = is_array($ui_ph['blur'] ?? null) ? $ui_ph['blur'] : [];
	$blurLabel = (string) ($blur['label'] ?? 'Blur');
	$blurHelp  = (string) ($blur['help'] ?? 'Placeholder. Feature will be added later.');
	$blurText  = (string) ($blur['text'] ?? 'Coming soon');
?>

<div class="wp-inview-card-wrap">
  <div class="wp-inview-card">
    <div class="wp-inview-field">
      <div>
        <div class="wp-inview-field__label"><?php echo esc_html($blurLabel); ?></div>
        <?php if ($blurHelp !== ''): ?>
        <p class="wp-inview-field__help"><?php echo esc_html($blurHelp); ?></p>
        <?php endif; ?>
      </div>
      <div>
        <em><?php echo esc_html($blurText); ?></em>
      </div>
    </div>
  </div>
</div>