<?php
	// includes/AdminPanel/Tabs/Chunks/10-render.php

	declare (strict_types = 1);

	if (! defined('ABSPATH')) {
	exit;
	}

	/**
 * Expects (from Tab_Animation::render scope):
 * - $keys, $presets
 * - $__base (path to current Chunks dir)
 * - $ui (full ui schema)
 * - prepared UI vars: $ui_duration, $ui_delay, $ui_distance, $ui_scaleFrom, $ui_rubberMode, $ui_rubberAmp, $ui_opacityFrom, $ui_threshold, $ui_rootMargin
 * - prepared rows: $easing_rows, $trigger_rows
 * - prepared chips: $opacity_chips
 */

	$__pbase = rtrim((string) $__base, "/\\") . '/Presets/';

	$anim_ui = is_array($ui['animation'] ?? null) ? $ui['animation'] : [];
	$ui_ph   = is_array($anim_ui['placeholders'] ?? null) ? $anim_ui['placeholders'] : [];

	// Schema sources of truth
	$registry_all = WP_InView_Schema::presets_registry();
	$defaults_all = WP_InView_Schema::defaults();

	$defaults_pres = $defaults_all['animation']['presets'] ?? [];
	if (! is_array($defaults_pres)) {
	$defaults_pres = [];
	}

	// Alias for chunks, so we don’t recompute everywhere.
	$ui_fields = is_array($anim_ui['fields'] ?? null) ? $anim_ui['fields'] : [];
?>

<?php foreach ($keys as $preset_key): ?>
<?php
	$p = $presets[$preset_key] ?? [];
	if (! is_array($p)) {
	$p = [];
	}

	$presetDef = is_array($registry_all[$preset_key] ?? null) ? $registry_all[$preset_key] : [];

	$defaults_preset = $defaults_pres[$preset_key] ?? [];
	if (! is_array($defaults_preset)) {
	$defaults_preset = [];
	}

	// --- Preset meta (schema-driven) ---
	$title = isset($presetDef['label']) && is_string($presetDef['label']) && $presetDef['label'] !== ''
	? (string) $presetDef['label']
	: strtoupper((string) $preset_key);

	$desc = isset($presetDef['description']) && is_string($presetDef['description'])
	? (string) $presetDef['description']
	: '';

	/**
 * IMPORTANT: defaults come from Schema::defaults(), never from UI min/max.
 * UI min/max is for constraints only.
 */

	// Base
	$once = array_key_exists('once', $p) ? (bool) $p['once'] : (bool) ($defaults_preset['once'] ?? true);

	// Trigger preset helper (must exist for chips + normalize overrides)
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

	// Keep backward compatibility. Rubber bool is derived from rubberMode.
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
?>

<?php require $__pbase . '00-card-open.php'; ?>
<?php require $__pbase . '10-once.php'; ?>

<?php if ($preset_key === 'move'): ?>
<?php require $__pbase . '20-move.php'; ?>
<?php endif; ?>

<?php if ($preset_key === 'zoom'): ?>
<?php require $__pbase . '30-zoom.php'; ?>
<?php endif; ?>

<?php require $__pbase . '40-common-rest.php'; ?>
<?php require $__pbase . '50-trigger.php'; ?>
<?php require $__pbase . '99-card-close.php'; ?>

<?php endforeach; ?>

<?php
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