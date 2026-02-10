<?php
/**
 * Simple guards and invariants for WP InView.
 *
 * Keep this file dependency free, no WordPress functions here.
 */

if (! defined('ABSPATH')) {
	exit;
}

if (! class_exists('WP_InView_Support_Guard')) {

	final class WP_InView_Support_Guard {

		/**
		 * Ensure value is array, otherwise return [].
		 */
		public static function arr($value) {
			return is_array($value) ? $value : [];
		}

		/**
		 * Ensure value is scalar string key, otherwise fallback.
		 */
		public static function key($value, $fallback = '') {
			if (is_string($value) && $value !== '') {
				return $value;
			}
			if (is_int($value) || is_float($value)) {
				return (string) $value;
			}
			return $fallback;
		}

		/**
		 * Ensure boolean.
		 */
		public static function bool($value, $default = false) {
			if (is_bool($value)) {
				return $value;
			}
			if (is_string($value)) {
				$v = strtolower(trim($value));
				if ($v === '1' || $v === 'true' || $v === 'yes' || $v === 'on') {
					return true;
				}
				if ($v === '0' || $v === 'false' || $v === 'no' || $v === 'off' || $v === '') {
					return false;
				}
			}
			if (is_int($value) || is_float($value)) {
				return ((int) $value) === 1;
			}
			return (bool) $default;
		}

		/**
		 * Ensure int within bounds.
		 */
		public static function int($value, $default = 0, $min = null, $max = null) {
			if (is_bool($value) || is_array($value) || is_object($value) || $value === null) {
				$i = (int) $default;
			} else {
				$i = (int) $value;
			}

			if ($min !== null && $i < (int) $min) {
				$i = (int) $min;
			}
			if ($max !== null && $i > (int) $max) {
				$i = (int) $max;
			}
			return $i;
		}

		/**
		 * Ensure float within bounds.
		 */
		public static function float($value, $default = 0.0, $min = null, $max = null) {
			if (is_bool($value) || is_array($value) || is_object($value) || $value === null) {
				$f = (float) $default;
			} else {
				$f = (float) $value;
			}

			if ($min !== null && $f < (float) $min) {
				$f = (float) $min;
			}
			if ($max !== null && $f > (float) $max) {
				$f = (float) $max;
			}
			return $f;
		}

		/**
		 * Ensure string and optionally max length.
		 */
		public static function str($value, $default = '', $max_len = null) {
			$s = WP_InView_Support_Str::to_string($value, $default);
			if ($max_len !== null) {
				$max_len = (int) $max_len;
				if ($max_len > 0 && strlen($s) > $max_len) {
					$s = substr($s, 0, $max_len);
				}
			}
			return $s;
		}

		/**
		 * Ensure enum value, fallback to default.
		 */
		public static function enum($value, $allowed, $default) {
			$v = WP_InView_Support_Str::to_string($value, '');
			if (! is_array($allowed) || $allowed === []) {
				return $default;
			}
			return in_array($v, $allowed, true) ? $v : $default;
		}
	}
}