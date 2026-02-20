<?php
//includes/Admin/Views/tabs/animation/Animation.php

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

	/**
	 * @return array<string,mixed>
	 */
	private static function safe_settings(): array {

		error_log('[WP InView] SETTINGS RAW ' . wp_json_encode(WP_InView_Settings::get()));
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

	/**
	 * @return array<string,mixed>
	 */
	private static function safe_schema_ui(): array {
		try {
			$ui = WP_InView_Schema::ui_schema();
			return is_array($ui) ? $ui : [];
		} catch (\Throwable $e) {
			if (class_exists('WP_InView_Debug')) {
				WP_InView_Debug::error('Failed to load schema UI in Animation tab', [
					'message' => $e->getMessage(),
				]);
			}
			return [];
		}
	}

	private static function notice_missing_view(): void {
		echo '<div class="notice notice-error"><p>';
		echo esc_html('Animation tab view file is missing. Check plugin deployment.');
		echo '</p></div>';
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

		error_log('[WP InView] Animation TAB LOADED from: ' . __FILE__);
		$settings = self::safe_settings();

		$animation = isset($settings['animation']) && is_array($settings['animation']) ? $settings['animation'] : [];
		$presets   = isset($animation['presets']) && is_array($animation['presets']) ? $animation['presets'] : [];

		$registry = WP_InView_Schema::presets_registry();
		$registry = is_array($registry) ? $registry : [];
		$keys     = array_keys($registry);

		$ui = self::safe_schema_ui();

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

		$ui_blurFrom = $anim_fields['blurFrom'] ?? [];
		$ui_blurFrom = is_array($ui_blurFrom) ? $ui_blurFrom : [];

		//$ui_maskFeather   = self::get_ui_num($anim_fields, 'ui_maskFeather');
		//$ui_maskInset     = self::get_ui_num($anim_fields, 'ui_maskFeather');
		//$ui_maskVariant;  = self::get_ui_num($anim_fields, 'ui_maskFeather');
		//$ui_maskDirection = self::get_ui_num($anim_fields, 'ui_maskFeather');

		$ctx = [
			'settings'       => $settings,
			'keys'           => $keys,
			'presets'        => $presets,
			'ui'             => $ui,
			'view_base'      => WP_InView_Helpers::path('includes/Admin/Views/tabs/animation/'),

			'ui_duration'    => $ui_duration,
			'ui_delay'       => $ui_delay,
			'ui_distance'    => $ui_distance,
			'ui_scaleFrom'   => $ui_scaleFrom,
			'ui_rubberMode'  => $ui_rubberMode,
			'ui_rubberAmp'   => $ui_rubberAmp,
			'ui_opacityFrom' => $ui_opacityFrom,
			'ui_threshold'   => $ui_threshold,
			'ui_rootMargin'  => $ui_rootMargin,
			'ui_blurFrom'    => $ui_blurFrom,
			'easing_rows'    => $easing_rows,
			'trigger_rows'   => $trigger_rows,
			'opacity_chips'  => $opacity_chips,
			//'ui_maskFeather'   => $ui_maskFeather,
			//'ui_maskInset'     => $ui_maskInset,
			//'ui_maskVariant'   => $ui_maskVariant,
			//'ui_maskDirection' => $ui_maskDirection,
		];

		$view_path = WP_InView_Helpers::path('includes/Admin/Views/tabs/animation/layout.php');
		if (! file_exists($view_path)) {
			if (class_exists('WP_InView_Debug')) {
				WP_InView_Debug::error('Missing animationtabviewfile', ['path' => $view_path]);
			}
			self::notice_missing_view();
			return;
		}

		require $view_path;
	}
}