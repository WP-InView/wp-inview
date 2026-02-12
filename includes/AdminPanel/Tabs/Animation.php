<?php
// includes/AdminPanel/Tabs/Animation.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Admin_Tab_Animation {

	/**
	 * @return array<string,mixed>
	 */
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

	/**
	 * @return array<string,mixed>
	 */
	private static function safe_settings(): array {
		try {
			$s = WP_InView_Settings::get();
			return is_array($s) ? $s : [];
		} catch (\Throwable $e) {
			if (class_exists('WP_InView_Debug')) {
				WP_InView_Debug::error('Failed to load settings in Animation tab', [
					'message' => $e->getMessage(),
				]);
			}
			return [];
		}
	}

	private static function notice_missing_chunks(): void {
		echo '<div class="notice notice-error"><p>';
		echo esc_html('Animation tab view files are missing. Check plugin deployment.');
		echo '</p></div>';
	}

	public static function render(): void {
		$settings = self::safe_settings();

		$animation = isset($settings['animation']) && is_array($settings['animation']) ? $settings['animation'] : [];
		$presets   = isset($animation['presets']) && is_array($animation['presets']) ? $animation['presets'] : [];

		$registry = WP_InView_Schema::presets_registry();
		$registry = is_array($registry) ? $registry : [];
		$keys     = array_keys($registry);

		$ui = WP_InView_Schema::ui_schema();
		$ui = is_array($ui) ? $ui : [];

		$anim_ui     = is_array($ui['animation'] ?? null) ? $ui['animation'] : [];
		$anim_fields = is_array($anim_ui['fields'] ?? null) ? $anim_ui['fields'] : [];

		$easing_rows  = is_array($anim_ui['easing'] ?? null) ? $anim_ui['easing'] : [];
		$trigger_rows = is_array($anim_ui['triggers'] ?? null) ? $anim_ui['triggers'] : [];

		$opacity_chips = $anim_fields['opacityFrom']['chips'] ?? [];
		$opacity_chips = is_array($opacity_chips) ? $opacity_chips : [];

		$ui_duration    = self::get_ui_num($anim_fields, 'duration');
		$ui_delay       = self::get_ui_num($anim_fields, 'delay');
		$ui_distance    = self::get_ui_num($anim_fields, 'distance');
		$ui_scaleFrom   = self::get_ui_num($anim_fields, 'scaleFrom');
		$ui_rubberMode  = is_array($anim_fields['rubberMode'] ?? null) ? $anim_fields['rubberMode'] : [];
		$ui_rubberAmp   = self::get_ui_num($anim_fields, 'rubberAmp');
		$ui_opacityFrom = self::get_ui_num($anim_fields, 'opacityFrom');
		$ui_threshold   = self::get_ui_num($anim_fields, 'threshold');
		$ui_rootMargin  = is_array($anim_fields['rootMargin'] ?? null) ? $anim_fields['rootMargin'] : [];

		// IMPORTANT: keep $__base variable name for chunk compatibility.
		$__base = WP_INVIEW_DIR . 'includes/AdminPanel/Tabs/Chunks/';

		$required = ['00-start.php', '10-render.php', '99-end.php'];
		foreach ($required as $f) {
			$p = $__base . $f;
			if (! file_exists($p)) {
				if (class_exists('WP_InView_Debug')) {
					WP_InView_Debug::error('Missing admin tab chunk', ['path' => $p]);
				}
				self::notice_missing_chunks();
				return;
			}
		}

		// Require chunks in THIS scope so they can use local vars.
		require $__base . '00-start.php';
		require $__base . '10-render.php';
		require $__base . '99-end.php';
	}
}