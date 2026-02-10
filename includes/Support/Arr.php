<?php
/**
 * Array helpers for WP InView.
 *
 * Keep this file dependency free, no WordPress functions here.
 */

if (! defined('ABSPATH')) {
	exit;
}

if (! class_exists('WP_InView_Support_Arr')) {

	final class WP_InView_Support_Arr {

		/**
		 * Safe is_array check for settings blocks.
		 */
		public static function is_assoc($value) {
			if (! is_array($value)) {
				return false;
			}
			$keys = array_keys($value);
			return array_keys($keys) !== $keys;
		}

		/**
		 * Get nested value by path.
		 * Path can be array of keys or dot string "a.b.c".
		 */
		public static function get($array, $path, $default = null) {
			if (! is_array($array)) {
				return $default;
			}

			$keys = self::normalize_path($path);
			if (! $keys) {
				return $default;
			}

			$cur = $array;
			foreach ($keys as $k) {
				if (! is_array($cur) || ! array_key_exists($k, $cur)) {
					return $default;
				}
				$cur = $cur[$k];
			}
			return $cur;
		}

		/**
		 * Set nested value by path, creates missing arrays.
		 */
		public static function set(&$array, $path, $value) {
			if (! is_array($array)) {
				$array = [];
			}

			$keys = self::normalize_path($path);
			if (! $keys) {
				return;
			}

			$cur  = &$array;
			$last = array_pop($keys);

			foreach ($keys as $k) {
				if (! isset($cur[$k]) || ! is_array($cur[$k])) {
					$cur[$k] = [];
				}
				$cur = &$cur[$k];
			}

			$cur[$last] = $value;
		}

		/**
		 * Unset nested value by path.
		 */
		public static function unset_path(&$array, $path) {
			if (! is_array($array)) {
				return;
			}

			$keys = self::normalize_path($path);
			if (! $keys) {
				return;
			}

			$cur  = &$array;
			$last = array_pop($keys);

			foreach ($keys as $k) {
				if (! isset($cur[$k]) || ! is_array($cur[$k])) {
					return;
				}
				$cur = &$cur[$k];
			}

			if (is_array($cur) && array_key_exists($last, $cur)) {
				unset($cur[$last]);
			}
		}

		/**
		 * Check if nested path exists, even if value is null.
		 */
		public static function has($array, $path) {
			if (! is_array($array)) {
				return false;
			}

			$keys = self::normalize_path($path);
			if (! $keys) {
				return false;
			}

			$cur = $array;
			foreach ($keys as $k) {
				if (! is_array($cur) || ! array_key_exists($k, $cur)) {
					return false;
				}
				$cur = $cur[$k];
			}
			return true;
		}

		/**
		 * Merge two arrays recursively, values from $b override $a.
		 * Keeps scalar override behavior, does not merge numeric arrays by index.
		 */
		public static function merge($a, $b) {
			if (! is_array($a)) {
				$a = [];
			}
			if (! is_array($b)) {
				return $a;
			}

			foreach ($b as $k => $v) {
				if (isset($a[$k]) && is_array($a[$k]) && is_array($v)) {
					$is_list_a = self::is_list($a[$k]);
					$is_list_b = self::is_list($v);

					if ($is_list_a || $is_list_b) {
						$a[$k] = $v;
					} else {
						$a[$k] = self::merge($a[$k], $v);
					}
				} else {
					$a[$k] = $v;
				}
			}

			return $a;
		}

		/**
		 * Return subset of array by keys.
		 */
		public static function pick($array, $keys) {
			$out = [];
			if (! is_array($array) || ! is_array($keys)) {
				return $out;
			}

			foreach ($keys as $k) {
				if (array_key_exists($k, $array)) {
					$out[$k] = $array[$k];
				}
			}

			return $out;
		}

		/**
		 * Normalize dot path or array path to array of keys.
		 */
		public static function normalize_path($path) {
			if (is_array($path)) {
				$keys = [];
				foreach ($path as $p) {
					if ($p === '' || $p === null) {
						continue;
					}
					$keys[] = (string) $p;
				}
				return $keys;
			}

			if (! is_string($path)) {
				return [];
			}

			$path = trim($path);
			if ($path === '') {
				return [];
			}

			$parts = explode('.', $path);
			$keys  = [];
			foreach ($parts as $p) {
				$p = trim($p);
				if ($p === '') {
					continue;
				}
				$keys[] = $p;
			}
			return $keys;
		}

		private static function is_list($arr) {
			if (! is_array($arr)) {
				return false;
			}
			if ($arr === []) {
				return true;
			}
			return array_keys($arr) === range(0, count($arr) - 1);
		}
	}
}