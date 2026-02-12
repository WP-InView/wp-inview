<?php
	// includes/Admin/Views/tabs/animation.php

	declare (strict_types = 1);

	if (! defined('ABSPATH')) {
	exit;
	}

	/**
 * Animation tab view.
 *
 * Preferred input:
 * - $ctx array provided by Tab_Animation::render()
 *
 * Back-compat:
 * - If $ctx is missing, we will try to build it from legacy variables
 *   that used to be available in the old Chunks scope.
 *
 * @var array<string,mixed>|null $ctx
 */

	$ctx = isset($ctx) && is_array($ctx) ? $ctx : null;

	if ($ctx === null) {
	$ctx = [
		'keys'           => isset($keys) && is_array($keys) ? $keys : [],
		'presets'        => isset($presets) && is_array($presets) ? $presets : [],
		'ui'             => isset($ui) && is_array($ui) ? $ui : [],
		'base_path'      => isset($__base) ? (string) $__base : '',
		// prepared vars used by preset partials
		'ui_duration'    => $ui_duration ?? [],
		'ui_delay'       => $ui_delay ?? [],
		'ui_distance'    => $ui_distance ?? [],
		'ui_scaleFrom'   => $ui_scaleFrom ?? [],
		'ui_rubberMode'  => $ui_rubberMode ?? [],
		'ui_rubberAmp'   => $ui_rubberAmp ?? [],
		'ui_opacityFrom' => $ui_opacityFrom ?? [],
		'ui_threshold'   => $ui_threshold ?? [],
		'ui_rootMargin'  => $ui_rootMargin ?? [],
		'easing_rows'    => $easing_rows ?? [],
		'trigger_rows'   => $trigger_rows ?? [],
		'opacity_chips'  => $opacity_chips ?? [],
	];
	}

	$keys    = isset($ctx['keys']) && is_array($ctx['keys']) ? $ctx['keys'] : [];
	$presets = isset($ctx['presets']) && is_array($ctx['presets']) ? $ctx['presets'] : [];
	$ui      = isset($ctx['ui']) && is_array($ctx['ui']) ? $ctx['ui'] : [];

	// Keep legacy var name for existing preset partials
	$__base = isset($ctx['base_path']) ? (string) $ctx['base_path'] : '';
	if ($__base === '') {
	// Fallback for new location, while Presets partials still live under legacy Chunks
	$__base = WP_INVIEW_DIR . 'includes/AdminPanel/Tabs/Chunks/';
	}

	$ui_duration    = isset($ctx['ui_duration']) && is_array($ctx['ui_duration']) ? $ctx['ui_duration'] : [];
	$ui_delay       = isset($ctx['ui_delay']) && is_array($ctx['ui_delay']) ? $ctx['ui_delay'] : [];
	$ui_distance    = isset($ctx['ui_distance']) && is_array($ctx['ui_distance']) ? $ctx['ui_distance'] : [];
	$ui_scaleFrom   = isset($ctx['ui_scaleFrom']) && is_array($ctx['ui_scaleFrom']) ? $ctx['ui_scaleFrom'] : [];
	$ui_rubberMode  = isset($ctx['ui_rubberMode']) && is_array($ctx['ui_rubberMode']) ? $ctx['ui_rubberMode'] : [];
	$ui_rubberAmp   = isset($ctx['ui_rubberAmp']) && is_array($ctx['ui_rubberAmp']) ? $ctx['ui_rubberAmp'] : [];
	$ui_opacityFrom = isset($ctx['ui_opacityFrom']) && is_array($ctx['ui_opacityFrom']) ? $ctx['ui_opacityFrom'] : [];
	$ui_threshold   = isset($ctx['ui_threshold']) && is_array($ctx['ui_threshold']) ? $ctx['ui_threshold'] : [];
	$ui_rootMargin  = isset($ctx['ui_rootMargin']) && is_array($ctx['ui_rootMargin']) ? $ctx['ui_rootMargin'] : [];

	$easing_rows  = isset($ctx['easing_rows']) && is_array($ctx['easing_rows']) ? $ctx['easing_rows'] : [];
	$trigger_rows = isset($ctx['trigger_rows']) && is_array($ctx['trigger_rows']) ? $ctx['trigger_rows'] : [];

	$opacity_chips = isset($ctx['opacity_chips']) && is_array($ctx['opacity_chips']) ? $ctx['opacity_chips'] : [];

	$__pbase = rtrim($__base, "/\\") . '/Presets/';

	$anim_ui = is_array($ui['animation'] ?? null) ? $ui['animation'] : [];
	$ui_ph   = is_array($anim_ui['placeholders'] ?? null) ? $anim_ui['placeholders'] : [];

	// Schema sources of truth
	$registry_all = WP_InView_Schema::presets_registry();
	$registry_all = is_array($registry_all) ? $registry_all : [];

	$defaults_all = WP_InView_Schema::defaults();
	$defaults_all = is_array($defaults_all) ? $defaults_all : [];

	$defaults_pres = $defaults_all['animation']['presets'] ?? [];
	$defaults_pres = is_array($defaults_pres) ? $defaults_pres : [];

	// Alias for preset partials
	$ui_fields = is_array($anim_ui['fields'] ?? null) ? $anim_ui['fields'] : [];

	foreach ($keys as $preset_key) {
	$preset_key = is_string($preset_key) ? $preset_key : (string) $preset_key;

	$p = $presets[$preset_key] ?? [];
	$p = is_array($p) ? $p : [];

	$presetDef = is_array($registry_all[$preset_key] ?? null) ? $registry_all[$preset_key] : [];

	$defaults_preset = $defaults_pres[$preset_key] ?? [];
	$defaults_preset = is_array($defaults_preset) ? $defaults_preset : [];

	$title = isset($presetDef['label']) && is_string($presetDef['label']) && $presetDef['label'] !== ''
		? (string) $presetDef['label']
		: strtoupper((string) $preset_key);

	$desc = isset($presetDef['description']) && is_string($presetDef['description'])
		? (string) $presetDef['description']
		: '';

	// Base
	$once = array_key_exists('once', $p) ? (bool) $p['once'] : (bool) ($defaults_preset['once'] ?? true);

	$triggerPreset = array_key_exists('triggerPreset', $p)
		? (string) $p['triggerPreset']
		: (string) ($defaults_preset['triggerPreset'] ?? 'natural');

	// Move
	$direction = array_key_exists('direction', $p)
		? (string) $p['direction']
		: (string) ($defaults_preset['direction'] ?? 'up');

	$distance = array_key_exists('distance', $p)
		? (int) $p['distance']
		: (int) ($defaults_preset['distance'] ?? 24);

	// Zoom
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

	// Keep current behavior, rubber bool derived from rubberMode for zoom
	if ($preset_key === 'zoom') {
		$rubberBool = ($rubberMode !== 'off');
	}

	// Common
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

	require $__pbase . '00-card-open.php';
	require $__pbase . '10-once.php';

	if ($preset_key === 'move') {
		require $__pbase . '20-move.php';
	}

	if ($preset_key === 'zoom') {
		require $__pbase . '30-zoom.php';
	}

	require $__pbase . '40-common.php';
	//require $__pbase . '50-trigger.php';
	require $__pbase . '99-card-close.php';
	}

	$blur      = is_array($ui_ph['blur'] ?? null) ? $ui_ph['blur'] : [];
	$blurLabel = (string) ($blur['label'] ?? 'Blur');
	$blurHelp  = (string) ($blur['help'] ?? 'Placeholder. Feature will be added after refactor.');
	$blurText  = (string) ($blur['text'] ?? 'Coming soon');
?>

<div class="wp-inview-card-wrap">
  <div class="wp-inview-card">
    <div class="wp-inview-field">
      <div>
        <div class="wp-inview-field__label"><?php echo esc_html($blurLabel); ?></div>
        <p class="wp-inview-field__help"><?php echo esc_html($blurHelp); ?></p>
      </div>
      <div>
        <em><?php echo esc_html($blurText); ?></em>
      </div>
    </div>
  </div>
</div>