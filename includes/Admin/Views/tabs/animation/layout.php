<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a class method: its variables are local to that method, not globals.

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Animation tab layout.
 *
 * Receives a fully-prepared $ctx from WP_InView_Admin_Tab_Animation::render().
 * This file must NOT call WP_InView_Schema::* — all UI data arrives via $ctx.
 *
 * @var array<string,mixed> $ctx
 */

$ctx = isset($ctx) && is_array($ctx) ? $ctx : [];

// ── Unpack ctx ───────────────────────────────────────────────────────────────

/** @var string[] $keys */
$keys         = is_array($ctx['keys'] ?? null) ? $ctx['keys'] : [];
$presets      = is_array($ctx['presets'] ?? null) ? $ctx['presets'] : [];
$defaults_all = is_array($ctx['defaults_all'] ?? null) ? $ctx['defaults_all'] : [];
$registry     = is_array($ctx['registry'] ?? null) ? $ctx['registry'] : [];
$settings     = is_array($ctx['settings'] ?? null) ? $ctx['settings'] : [];

$ui_fields            = is_array($ctx['ui_fields'] ?? null) ? $ctx['ui_fields'] : [];
$ui_copy              = is_array($ctx['ui_copy'] ?? null) ? $ctx['ui_copy'] : [];
$ui_info              = is_array($ctx['ui_info'] ?? null) ? $ctx['ui_info'] : [];
$easing_rows          = is_array($ctx['easing_rows'] ?? null) ? $ctx['easing_rows'] : [];
$trigger_rows         = is_array($ctx['trigger_rows'] ?? null) ? $ctx['trigger_rows'] : [];
$opacity_chips        = is_array($ctx['opacity_chips'] ?? null) ? $ctx['opacity_chips'] : [];
$preset_card_desc_tpl = (string) ($ctx['preset_card_desc_tpl'] ?? 'Applies to blocks using preset {preset}.');

$partials_dir = (string) ($ctx['view_base'] ?? '') . 'partials/';

// ── Tab header ───────────────────────────────────────────────────────────────

$__p = $partials_dir . 'tab-header.php';
if (file_exists($__p)) {require $__p;}

// ── Preset cards ─────────────────────────────────────────────────────────────

// Default of every field, taken from the preset that defines it: used for the
// fields a preset does not have (their inputs still get a value).
$field_defaults = [];
foreach ($registry as $_def) {
	foreach ((is_array($_def['fields'] ?? null) ? $_def['fields'] : []) as $_fk => $_fd) {
		if (! array_key_exists($_fk, $field_defaults) && is_array($_fd) && array_key_exists('default', $_fd)) {
			$field_defaults[$_fk] = $_fd['default'];
		}
	}
}
unset($_def, $_fk, $_fd);

foreach ($keys as $preset_key_raw) {
	$preset_key = is_string($preset_key_raw) ? $preset_key_raw : (string) $preset_key_raw;
	if ($preset_key === '') {continue;}

	$p               = is_array($presets[$preset_key] ?? null) ? $presets[$preset_key] : [];
	$presetDef       = is_array($registry[$preset_key] ?? null) ? $registry[$preset_key] : [];
	$defaults_preset = is_array($defaults_all[$preset_key] ?? null) ? $defaults_all[$preset_key] : [];

	// ── Preset meta ─────────────────────────────────────────────────────────
	$title = (isset($presetDef['label']) && $presetDef['label'] !== '')
		? (string) $presetDef['label']
		: strtoupper($preset_key);

	$desc = (string) ($presetDef['description'] ?? '');

	// ── Resolve all field values (saved → preset default → field default) ────
	$val = static function (string $key) use ($p, $defaults_preset, $field_defaults) {
		if (array_key_exists($key, $p)) {
			return $p[$key];
		}
		return $defaults_preset[$key] ?? ($field_defaults[$key] ?? null);
	};

	$once          = (bool) $val('once');
	$triggerPreset = (string) $val('triggerPreset');
	if ($triggerPreset === '') {$triggerPreset = 'natural';}
	$opacityFrom = (string) $val('opacityFrom');
	$duration    = (int) $val('duration');
	$delay       = (int) $val('delay');
	$easing      = (string) $val('easing');
	$threshold   = (float) $val('threshold');
	$rootMargin  = (string) $val('rootMargin');

	// move
	$direction = (string) $val('direction');
	$distance  = (int) $val('distance');

	// zoom
	$zoomMode   = (string) $val('zoomMode');
	$scaleFrom  = (float) $val('scaleFrom');
	$rubberMode = (string) $val('rubberMode');
	$rubberAmp  = (float) $val('rubberAmp');
	$rubberBool = ($preset_key === 'zoom') ? ($rubberMode !== 'off') : (bool) $val('rubber');

	// blur
	$blurFrom = (float) $val('blurFrom');

	// mask
	$maskVariant   = (string) $val('maskVariant');
	$maskDirection = (string) $val('maskDirection');
	$maskFeather   = (int) $val('maskFeather');
	$maskInset     = (int) $val('maskInset');

	// ── Render ───────────────────────────────────────────────────────────────

	$__p = $partials_dir . 'preset-card-open.php';
	if (file_exists($__p)) {require $__p;}

	$__p = $partials_dir . 'preset-once.php';
	if (file_exists($__p)) {require $__p;}

	if ($preset_key === 'move') {
		$__p = $partials_dir . 'preset-move.php';
		if (file_exists($__p)) {require $__p;}
	} elseif ($preset_key === 'zoom') {
		$__p = $partials_dir . 'preset-zoom.php';
		if (file_exists($__p)) {require $__p;}
	} elseif ($preset_key === 'blur') {
		$__p = $partials_dir . 'preset-blur.php';
		if (file_exists($__p)) {require $__p;}
	} elseif ($preset_key === 'mask') {
		$__p = $partials_dir . 'preset-mask.php';
		if (file_exists($__p)) {require $__p;}
	}

	$__p = $partials_dir . 'preset-common.php';
	if (file_exists($__p)) {require $__p;}

	$__p = $partials_dir . 'preset-card-close.php';
	if (file_exists($__p)) {require $__p;}
}