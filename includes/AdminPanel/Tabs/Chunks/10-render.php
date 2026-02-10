<?php
	// includes/AdminPanel/Tabs/Chunks/10-render.php

	if (! defined('ABSPATH')) {
	exit;
	}

	/**
 * Expects (from Tab_Animation::render scope):
 * - $keys, $presets
 * - $__base (path to current Chunks dir)
 * - UI vars prepared in Animation.php: $ui_duration, $ui_delay, $ui_distance, $ui_scaleFrom, $ui_rubberMode, $ui_rubberAmp, $ui_opacityFrom, $ui_threshold, $ui_rootMargin
 */

	$__pbase       = rtrim((string) $__base, '/\\') . '/Presets/';
	$anim_ui       = is_array($ui['animation'] ?? null) ? $ui['animation'] : [];
	$ui_ph         = is_array($anim_ui['placeholders'] ?? null) ? $anim_ui['placeholders'] : [];
	$registry_all  = WP_InView_Schema::presets_registry();
	$defaults_all  = WP_InView_Schema::defaults();
	$defaults_pres = $defaults_all['animation']['presets'] ?? [];
	if (! is_array($defaults_pres)) {
	$defaults_pres = [];
	}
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

	// --- Fields (single source of truth: Schema::defaults) ---
	$once = array_key_exists('once', $p) ? (bool) $p['once'] : (bool) ($defaults_preset['once'] ?? false);

	// Move
	$direction = isset($p['direction']) ? (string) $p['direction'] : (string) ($defaults_preset['direction'] ?? 'up');
	$distance  = isset($p['distance'])
	? (int) $p['distance']
	: (int) ($defaults_preset['distance'] ?? (int) ($ui_distance['min'] ?? 24));

	// Zoom
	$zoomMode  = isset($p['zoomMode']) ? (string) $p['zoomMode'] : (string) ($defaults_preset['zoomMode'] ?? 'in');
	$scaleFrom = isset($p['scaleFrom']) ? (float) $p['scaleFrom'] : (float) ($defaults_preset['scaleFrom'] ?? 0.9);

	$rubberMode = isset($p['rubberMode']) ? (string) $p['rubberMode'] : (string) ($defaults_preset['rubberMode'] ?? 'off');
	$rubberAmp  = isset($p['rubberAmp']) ? (float) $p['rubberAmp'] : (float) ($defaults_preset['rubberAmp'] ?? 0.035);
	$rubberBool = isset($p['rubber']) ? (bool) $p['rubber'] : (bool) ($defaults_preset['rubber'] ?? false);

	// Keep backward compatibility. Rubber bool is derived from rubberMode.
	if ($preset_key === 'zoom') {
	$rubberBool = ($rubberMode !== 'off');
	}

	// Common
	$opacityFrom = isset($p['opacityFrom']) ? (string) $p['opacityFrom'] : (string) ($defaults_preset['opacityFrom'] ?? '0');

	$duration = isset($p['duration'])
	? (int) $p['duration']
	: (int) ($defaults_preset['duration'] ?? (int) ($ui_duration['min'] ?? 650));

	$delay = isset($p['delay'])
	? (int) $p['delay']
	: (int) ($defaults_preset['delay'] ?? (int) ($ui_delay['min'] ?? 0));

	$easing = isset($p['easing'])
	? (string) $p['easing']
	: (string) ($defaults_preset['easing'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)');

	$threshold = isset($p['threshold'])
	? (float) $p['threshold']
	: (float) ($defaults_preset['threshold'] ?? (float) ($ui_threshold['min'] ?? 0.15));

	$rootMargin = isset($p['rootMargin'])
	? (string) $p['rootMargin']
	: (string) ($defaults_preset['rootMargin'] ?? (string) ($ui_rootMargin['example'] ?? '0px 0px -10% 0px'));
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

<div class="">
  <div>
    <div class="wp-inview-field__label"><?php echo esc_html($blurLabel); ?></div>
    <p class="wp-inview-field__help"><?php echo esc_html($blurHelp); ?></p>
  </div>
  <div>
    <em><?php echo esc_html($blurText); ?></em>
  </div>
</div>