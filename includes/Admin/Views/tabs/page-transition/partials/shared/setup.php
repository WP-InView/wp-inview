<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a class method: its variables are local to that method, not globals.
	// includes/Admin/Views/tabs/page-transition/partials/shared/setup.php
	// Shared setup for every variant partial (fade, blur, curtain).
	//
	// Expects (set by the variant partial before require):
	// - $variant_ctx        array  (from page-transition/layout.php)
	// - $variant_key        string
	// - $duration_fallback  int    (used only when neither saved value nor registry default exist)
	//
	// Provides: $v, $fields_ui, $variant_defaults, $duration, $easing, $overlayColor,
	// $duration_ui, $easing_ui, $color_ui, $pt_copy, the $lbl_* copy strings,
	// $easing_chips, $color_chips, $color_is_custom, $color_picker_value.

	if (! defined('ABSPATH')) {
	exit;
	}

	$v           = $variant_ctx['variant_data'] ?? [];
	$fields_ui   = $variant_ctx['fields_ui'] ?? [];
	$easing_rows = $variant_ctx['easing_rows'] ?? [];
	$colors_rows = $variant_ctx['colors_rows'] ?? [];

	// Current values
	$variant_defaults = is_array($variant_ctx['variant_defaults'] ?? null) ? $variant_ctx['variant_defaults'] : [];
	$duration         = $v['duration'] ?? $variant_defaults['duration'] ?? $duration_fallback;
	$easing           = $v['easing'] ?? $variant_defaults['easing'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)';
	$overlayColor     = $v['overlayColor'] ?? $variant_defaults['overlayColor'] ?? '#ffffff';

	// UI definitions
	$duration_ui = $fields_ui['duration'] ?? [];
	$easing_ui   = $fields_ui['easing'] ?? [];
	$color_ui    = $fields_ui['overlayColor'] ?? [];

	// Copy strings from Schema
	$pt_copy      = is_array($variant_ctx['pt_copy'] ?? null) ? $variant_ctx['pt_copy'] : [];
	$lbl_custom   = (string) ($pt_copy['customLabel'] ?? __('Custom', 'wp-inview'));
	$lbl_c_easing = (string) ($pt_copy['customEasing'] ?? __('Custom easing', 'wp-inview'));
	$lbl_c_e_help = (string) ($pt_copy['customEasingHelp'] ?? __('CSS cubic-bezier, e.g. cubic-bezier(0.22, 1, 0.36, 1)', 'wp-inview'));
	$lbl_c_color  = (string) ($pt_copy['customColor'] ?? __('Custom color', 'wp-inview'));

	// Easing chips (presets only — Custom… appended manually)
	$easing_chips = [];
	foreach ($easing_rows as $row) {
	if (! is_array($row) || ($row['type'] ?? '') !== 'preset') {
		continue;
	}
	if (empty($row['label']) || empty($row['value'])) {
		continue;
	}
	$easing_chips[] = ['label' => $row['label'], 'value' => $row['value']];
	}
	$easing_chips[] = ['label' => $lbl_custom . '…', 'value' => 'custom'];

	// Color chips — skip 'custom', rendered manually with the color picker
	$color_chips = [];
	foreach ($colors_rows as $row) {
	if (! is_array($row) || empty($row['label']) || empty($row['value'])) {
		continue;
	}
	if ($row['value'] === 'custom') {
		continue;
	}
	$color_chips[] = ['label' => $row['label'], 'value' => $row['value']];
	}

	// Color picker needs a valid 6-digit hex. Fallback to white.
	$preset_color_values = array_column($color_chips, 'value');
	$color_is_custom     = ! in_array($overlayColor, $preset_color_values, true);
	$color_picker_value  = preg_match('/^#[0-9a-fA-F]{6}$/', $overlayColor) ? $overlayColor : '#ffffff';
