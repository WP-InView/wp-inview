<?php
// includes/AdminPanel/UI/Support/FieldPath.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

if (! class_exists('WP_InView_Admin_UI_FieldPath')) {

	final class WP_InView_Admin_UI_FieldPath {

		/**
		 * Base option name.
		 */
		public const OPTION = 'wp_inview_settings';

		/**
		 * Build WP option form name from path parts.
		 * Example
		 * name(['animation','presets','move','duration']) returns
		 * wp_inview_settings[animation][presets][move][duration]
		 */
		public static function name(array $path): string {
			$path = self::clean($path);

			$name = self::OPTION;
			foreach ($path as $p) {
				$name .= '[' . $p . ']';
			}

			return $name;
		}

		/**
		 * Convert dot path to array.
		 */
		public static function from_dot(string $dot): array {
			$dot = trim($dot);
			if ($dot === '') {
				return [];
			}

			$parts = explode('.', $dot);
			$out   = [];

			foreach ($parts as $p) {
				$p = trim($p);
				if ($p === '') {
					continue;
				}
				$out[] = $p;
			}

			return self::clean($out);
		}

		/**
		 * Build name from dot path.
		 */
		public static function name_dot(string $dot): string {
			return self::name(self::from_dot($dot));
		}

		/**
		 * Build a stable HTML id from path.
		 * Example
		 * id(['animation','presets','move','duration']) returns
		 * wp-inview-animation-presets-move-duration
		 */
		public static function id(array $path): string {
			$path = self::clean($path);

			$tokens = array_merge(['wp', 'inview'], $path);
			$tokens = array_map([__CLASS__, 'id_token'], $tokens);

			return implode('-', array_filter($tokens));
		}

		/**
		 * Read nested value from settings tree using path.
		 */
		public static function get(array $settings, array $path, $default = null) {
			return WP_InView_Support_Arr::get($settings, $path, $default);
		}

		private static function clean(array $path): array {
			$out = [];

			foreach ($path as $p) {
				if ($p === null) {
					continue;
				}
				$p = trim((string) $p);
				if ($p === '') {
					continue;
				}
				$out[] = $p;
			}

			return $out;
		}

		private static function id_token(string $s): string {
			$s = strtolower(trim($s));
			$s = preg_replace('/[^a-z0-9\-_]+/', '-', $s);
			$s = preg_replace('/-+/', '-', $s);
			return trim($s, '-');
		}
	}
}