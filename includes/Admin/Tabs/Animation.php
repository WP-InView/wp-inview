<?php
// includes/Admin/Tabs/Animation.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Admin_Tab_Animation {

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

	public static function render(): void {

		$settings = self::safe_settings();

		$animation = isset($settings['animation']) && is_array($settings['animation']) ? $settings['animation'] : [];
		$presets   = isset($animation['presets']) && is_array($animation['presets']) ? $animation['presets'] : [];

		$registry = WP_InView_Schema::presets_registry();
		$registry = is_array($registry) ? $registry : [];
		$keys     = array_keys($registry);

		$ui = self::safe_schema_ui();

		$anim_ui       = is_array($ui['animation'] ?? null) ? $ui['animation'] : [];
		$anim_fields   = is_array($anim_ui['fields'] ?? null) ? $anim_ui['fields'] : [];
		$easing_rows   = is_array($anim_ui['easing'] ?? null) ? $anim_ui['easing'] : [];
		$trigger_rows  = is_array($anim_ui['triggers'] ?? null) ? $anim_ui['triggers'] : [];
		$opacity_chips = is_array($anim_fields['opacityFrom']['chips'] ?? null)
			? $anim_fields['opacityFrom']['chips']
			: [];

		$ctx = [
			'settings'      => $settings,
			'keys'          => $keys,
			'presets'       => $presets,
			'ui'            => $ui,
			'view_base'     => WP_InView_Helpers::path('includes/Admin/Views/tabs/animation/'),
			'easing_rows'   => $easing_rows,
			'trigger_rows'  => $trigger_rows,
			'opacity_chips' => $opacity_chips,
		];

		$view_path = WP_InView_Helpers::path('includes/Admin/Views/tabs/animation/layout.php');
		if (! file_exists($view_path)) {
			if (class_exists('WP_InView_Debug')) {
				WP_InView_Debug::error('Missing animation tab view file', ['path' => $view_path]);
			}
			self::notice_missing_view();
			return;
		}

		require $view_path;
	}
}