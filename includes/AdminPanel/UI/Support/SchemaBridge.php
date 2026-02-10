<?php
// includes/AdminPanel/UI/Support/SchemaBridge.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

if (! class_exists('WP_InView_Admin_UI_SchemaBridge')) {

	final class WP_InView_Admin_UI_SchemaBridge {

		/**
		 * Cached schema blocks for the request.
		 */
		private static $ui       = null;
		private static $registry = null;
		private static $defaults = null;

		public static function ui(): array {
			if (is_array(self::$ui)) {
				return self::$ui;
			}
			self::$ui = class_exists('WP_InView_Schema') && method_exists('WP_InView_Schema', 'ui_schema')
				? (array) WP_InView_Schema::ui_schema()
				: [];
			return self::$ui;
		}

		public static function registry(): array {
			if (is_array(self::$registry)) {
				return self::$registry;
			}
			self::$registry = class_exists('WP_InView_Schema') && method_exists('WP_InView_Schema', 'presets_registry')
				? (array) WP_InView_Schema::presets_registry()
				: [];
			return self::$registry;
		}

		public static function defaults(): array {
			if (is_array(self::$defaults)) {
				return self::$defaults;
			}
			self::$defaults = class_exists('WP_InView_Settings_Defaults') && method_exists('WP_InView_Settings_Defaults', 'get')
				? (array) WP_InView_Settings_Defaults::get()
				: [];
			return self::$defaults;
		}

		/**
		 * Get UI definition for an animation field.
		 */
		public static function ui_anim_field(string $field_key): array {
			$ui     = self::ui();
			$fields = $ui['animation']['fields'] ?? [];
			return is_array($fields[$field_key] ?? null) ? (array) $fields[$field_key] : [];
		}

		/**
		 * Get full triggers list from UI schema.
		 */
		public static function ui_triggers(): array {
			$ui   = self::ui();
			$rows = $ui['animation']['triggers'] ?? [];
			return is_array($rows) ? $rows : [];
		}

		/**
		 * Get full easing list from UI schema.
		 */
		public static function ui_easing(): array {
			$ui   = self::ui();
			$rows = $ui['animation']['easing'] ?? [];
			return is_array($rows) ? $rows : [];
		}

		/**
		 * Get full speeds list from UI schema.
		 */
		public static function ui_speeds(): array {
			$ui   = self::ui();
			$rows = $ui['animation']['speeds'] ?? [];
			return is_array($rows) ? $rows : [];
		}

		/**
		 * Get preset definition from registry.
		 */
		public static function preset_def(string $preset_key): array {
			$reg = self::registry();
			$def = $reg[$preset_key] ?? null;
			return is_array($def) ? (array) $def : [];
		}

		/**
		 * Get preset fields definition from registry.
		 */
		public static function preset_fields(string $preset_key): array {
			$def    = self::preset_def($preset_key);
			$fields = $def['fields'] ?? [];
			return is_array($fields) ? $fields : [];
		}

		/**
		 * Get preset label.
		 */
		public static function preset_label(string $preset_key): string {
			$def = self::preset_def($preset_key);
			return isset($def['label']) ? (string) $def['label'] : $preset_key;
		}

		/**
		 * Get preset description.
		 */
		public static function preset_description(string $preset_key): string {
			$def = self::preset_def($preset_key);
			return isset($def['description']) ? (string) $def['description'] : '';
		}

		/**
		 * Get preset order.
		 */
		public static function preset_order(string $preset_key): int {
			$def = self::preset_def($preset_key);
			return isset($def['order']) ? (int) $def['order'] : 1000;
		}

		/**
		 * Get default value for a preset field.
		 * Primary source: Defaults tree built from Registry.
		 * Fallback: registry field default.
		 */
		public static function preset_field_default(string $preset_key, string $field_key) {
			$defs = self::defaults();
			$d    = $defs['animation']['presets'][$preset_key][$field_key] ?? null;

			if ($d !== null) {
				return $d;
			}

			$fields = self::preset_fields($preset_key);
			$fd     = $fields[$field_key]['default'] ?? null;

			return $fd;
		}

		/**
		 * Get current value for a preset field from repository settings.
		 * Falls back to defaults.
		 */
		public static function preset_field_value(array $settings, string $preset_key, string $field_key) {
			$cur = WP_InView_Support_Arr::get(
				$settings,
				['animation', 'presets', $preset_key, $field_key],
				null
			);

			if ($cur !== null) {
				return $cur;
			}

			return self::preset_field_default($preset_key, $field_key);
		}

		/**
		 * Get sorted preset keys based on registry order.
		 */
		public static function preset_keys_sorted(): array {
			$reg  = self::registry();
			$keys = array_keys($reg);

			usort($keys, function ($a, $b) {
				$oa = self::preset_order((string) $a);
				$ob = self::preset_order((string) $b);
				if ($oa === $ob) {
					return strcmp((string) $a, (string) $b);
				}
				return $oa < $ob ? -1 : 1;
			});

			return array_map('strval', $keys);
		}
	}
}