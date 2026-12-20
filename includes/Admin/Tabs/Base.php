<?php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Shared helpers of the settings page tabs (Animation, Cascade, Page transition, Settings).
 *
 * Every view receives its data only through $ctx, so the view can be required
 * from render_view() here instead of from each tab's render().
 */
abstract class WP_InView_Admin_Tab_Base {

	/**
	 * Plugin settings, or [] when loading fails (error logged in debug mode).
	 *
	 * @param string $tab_label Tab name used in the debug message, e.g. "Animation".
	 * @return array<string,mixed>
	 */
	protected static function safe_settings(string $tab_label): array {
		try {
			$s = WP_InView_Settings::get();
			return is_array($s) ? $s : [];
		} catch (\Throwable $e) {
			if (class_exists('WP_InView_Debug')) {
				WP_InView_Debug::error("Failed to load settings in {$tab_label} tab", [
					'message' => $e->getMessage(),
				]);
			}
			return [];
		}
	}

	/**
	 * UI schema, or [] when loading fails (error logged in debug mode).
	 *
	 * @param string $tab_label Tab name used in the debug message.
	 * @return array<string,mixed>
	 */
	protected static function safe_schema_ui(string $tab_label): array {
		try {
			$ui = WP_InView_Schema::ui_schema();
			return is_array($ui) ? $ui : [];
		} catch (\Throwable $e) {
			if (class_exists('WP_InView_Debug')) {
				WP_InView_Debug::error("Failed to load schema UI in {$tab_label} tab", [
					'message' => $e->getMessage(),
				]);
			}
			return [];
		}
	}

	/**
	 * @param mixed $v
	 * @return array<mixed>
	 */
	protected static function arr($v): array {
		return is_array($v) ? $v : [];
	}

	/**
	 * Requires a tab view with $ctx in scope, or prints an error notice when
	 * the view file is missing.
	 *
	 * @param string              $relative_view   Path relative to the plugin root.
	 * @param array<string,mixed> $ctx             Data for the view.
	 * @param string              $missing_notice  Translated notice text for a missing view.
	 * @param string              $debug_message   Debug log message for a missing view ('' = no log).
	 */
	protected static function render_view(string $relative_view, array $ctx, string $missing_notice, string $debug_message = ''): void {
		$view_path = WP_InView_Helpers::path($relative_view);

		if (! file_exists($view_path)) {
			if ($debug_message !== '' && class_exists('WP_InView_Debug')) {
				WP_InView_Debug::error($debug_message, ['path' => $view_path]);
			}
			echo '<div class="notice notice-error"><p>' . esc_html($missing_notice) . '</p></div>';
			return;
		}

		require $view_path;
	}
}
