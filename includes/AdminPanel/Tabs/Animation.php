<?php
// includes/AdminPanel/Tabs/Animation.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Admin_Tab_Animation {

	private static function get_ui_num(array $ui_fields, string $key): array {
		$field = $ui_fields[$key] ?? [];
		return is_array($field) ? $field : [];
	}

	private static function num_attrs(array $field, bool $extended = false): string {
		$min  = isset($field['min']) ? (float) $field['min'] : null;
		$max  = null;
		$step = isset($field['step']) ? (float) $field['step'] : null;

		if ($extended && isset($field['extendedMax'])) {
			$max = (float) $field['extendedMax'];
		} elseif (isset($field['max'])) {
			$max = (float) $field['max'];
		}

		$out = '';
		if ($min !== null) {
			$out .= ' min="' . esc_attr((string) $min) . '"';
		}
		if ($max !== null) {
			$out .= ' max="' . esc_attr((string) $max) . '"';
		}
		if ($step !== null) {
			$out .= ' step="' . esc_attr((string) $step) . '"';
		}
		return $out;
	}

	private static function text_attrs(array $field): string {
		$maxLen = isset($field['maxLen']) ? (int) $field['maxLen'] : 0;
		return $maxLen > 0 ? ' maxlength="' . esc_attr((string) $maxLen) . '"' : '';
	}

	public static function render(): void {
		$settings = WP_InView_Settings::get();

		$presets = $settings['animation']['presets'] ?? [];
		if (! is_array($presets)) {
			$presets = [];
		}

		$registry = WP_InView_Schema::presets_registry();
		$keys     = array_keys($registry);

		$ui = WP_InView_Schema::ui_schema();

		$anim_ui     = is_array($ui['animation'] ?? null) ? $ui['animation'] : [];
		$anim_fields = is_array($anim_ui['fields'] ?? null) ? $anim_ui['fields'] : [];

		$easing_rows  = is_array($anim_ui['easing'] ?? null) ? $anim_ui['easing'] : [];
		$trigger_rows = is_array($anim_ui['triggers'] ?? null) ? $anim_ui['triggers'] : [];

		$opacity_chips = $anim_fields['opacityFrom']['chips'] ?? [];
		if (! is_array($opacity_chips)) {
			$opacity_chips = [];
		}

		$ui_duration    = self::get_ui_num($anim_fields, 'duration');
		$ui_delay       = self::get_ui_num($anim_fields, 'delay');
		$ui_distance    = self::get_ui_num($anim_fields, 'distance');
		$ui_scaleFrom   = self::get_ui_num($anim_fields, 'scaleFrom');
		$ui_rubberMode  = is_array($anim_fields['rubberMode'] ?? null) ? $anim_fields['rubberMode'] : [];
		$ui_rubberAmp   = self::get_ui_num($anim_fields, 'rubberAmp');
		$ui_opacityFrom = self::get_ui_num($anim_fields, 'opacityFrom');
		$ui_threshold   = self::get_ui_num($anim_fields, 'threshold');
		$ui_rootMargin  = is_array($anim_fields['rootMargin'] ?? null) ? $anim_fields['rootMargin'] : [];

		$__base = WP_INVIEW_DIR . 'includes/AdminPanel/Tabs/Chunks/';

		require $__base . '00-start.php';
		require $__base . '10-render.php';
		require $__base . '99-end.php';
	}
}