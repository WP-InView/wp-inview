<?php
/**
 * String helpers for WP InView.
 *
 * Keep this file dependency free, no WordPress functions here.
 */

if (! defined('ABSPATH')) {
	exit;
}

if (! class_exists('WP_InView_Support_Str')) {

	final class WP_InView_Support_Str {

		/**
		 * Convert to string safely.
		 */
		public static function to_string($value, $default = '') {
			if (is_string($value)) {
				return $value;
			}
			if (is_int($value) || is_float($value)) {
				return (string) $value;
			}
			if (is_bool($value)) {
				return $value ? '1' : '0';
			}
			return $default;
		}

		/**
		 * Normalize key-like string, useful for slugs/ids.
		 * Keeps a-z 0-9 _ - only.
		 */
		public static function key($value, $fallback = '') {
			$s = self::to_string($value, '');
			$s = strtolower(trim($s));

			if ($s === '') {
				return $fallback;
			}

			$s = preg_replace('/[^a-z0-9\-_]+/', '', $s);
			return $s !== '' ? $s : $fallback;
		}

		/**
		 * Normalize css-ish class token.
		 */
		public static function class_token($value, $fallback = '') {
			$s = self::to_string($value, '');
			$s = trim($s);
			if ($s === '') {
				return $fallback;
			}

			$s = preg_replace('/[^A-Za-z0-9\-_]+/', '', $s);
			return $s !== '' ? $s : $fallback;
		}

		/**
		 * Ensure string is one-line.
		 */
		public static function one_line($value, $fallback = '') {
			$s = self::to_string($value, $fallback);
			$s = str_replace(["\r\n", "\r", "\n"], ' ', $s);
			$s = preg_replace('/\s+/', ' ', $s);
			return trim($s);
		}

		/**
		 * Truncate to a safe length, adds ellipsis if needed.
		 */
		public static function truncate($value, $max = 80, $ellipsis = '…') {
			$s = self::to_string($value, '');
			$s = trim($s);

			$max = (int) $max;
			if ($max <= 0) {
				return '';
			}

			if (strlen($s) <= $max) {
				return $s;
			}

			$cut = max(0, $max - strlen($ellipsis));
			return rtrim(substr($s, 0, $cut)) . $ellipsis;
		}

		/**
		 * Starts with.
		 */
		public static function starts_with($haystack, $needle) {
			$h = self::to_string($haystack, '');
			$n = self::to_string($needle, '');
			if ($n === '') {
				return true;
			}
			return substr($h, 0, strlen($n)) === $n;
		}

		/**
		 * Ends with.
		 */
		public static function ends_with($haystack, $needle) {
			$h = self::to_string($haystack, '');
			$n = self::to_string($needle, '');
			if ($n === '') {
				return true;
			}
			$len = strlen($n);
			return substr($h, -$len) === $n;
		}
	}
}