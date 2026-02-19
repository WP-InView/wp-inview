<?php
// includes/Admin/Tabs/PageTransition.php
// COMPLETE FILE - replace entirely

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Admin_Tab_PageTransition {

	private static function safe_settings(): array {
		try {
			$s = WP_InView_Settings::get();
			return is_array($s) ? $s : [];
		} catch (\Throwable $e) {
			if (class_exists('WP_InView_Debug')) {
				WP_InView_Debug::error('Failed to load settings in PageTransition tab', [
					'message' => $e->getMessage(),
				]);
			}
			return [];
		}
	}

	private static function safe_schema_ui(): array {
		try {
			$ui = WP_InView_Schema::ui_schema();
			return is_array($ui) ? $ui : [];
		} catch (\Throwable $e) {
			if (class_exists('WP_InView_Debug')) {
				WP_InView_Debug::error('Failed to load schema UI in PageTransition tab', [
					'message' => $e->getMessage(),
				]);
			}
			return [];
		}
	}

	public static function render(): void {
		$settings = self::safe_settings();
		$pt       = isset($settings['pageTransition']) && is_array($settings['pageTransition'])
			? $settings['pageTransition']
			: [];

		$enabled       = $pt['enabled'] ?? false;
		$activeVariant = $pt['activeVariant'] ?? 'fade';
		$variants      = isset($pt['variants']) && is_array($pt['variants']) ? $pt['variants'] : [];

		$registry = WP_InView_Schema::page_transition_registry();
		$registry = is_array($registry) ? $registry : [];

		$ui    = self::safe_schema_ui();
		$pt_ui = is_array($ui['pageTransition'] ?? null) ? $ui['pageTransition'] : [];

		$ctx = [
			'enabled'       => $enabled,
			'activeVariant' => $activeVariant,
			'variants'      => $variants,
			'registry'      => $registry,
			'ui'            => $pt_ui,
		];

		$view_path = WP_InView_Helpers::path('includes/Admin/Views/tabs/page-transition/layout.php');
		if (! file_exists($view_path)) {
			echo '<div class="notice notice-error"><p>Page Transition view missing.</p></div>';
			return;
		}

		require $view_path;
	}
}