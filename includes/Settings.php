<?php
// includes/Settings.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Settings {

	public const OPTION_KEY = 'wp_inview_settings';

	private const DEBUG_OPT_POSTED   = '_wp_inview_debug_last_posted';
	private const DEBUG_OPT_SANITIZE = '_wp_inview_debug_last_sanitized';

	/** @var array<string,mixed>|null */
	private static $cache = null;

	public static function register(): void {
		if (is_admin()) {
			add_action('admin_init', [self::class, 'register_settings'], 5);
		}

		add_action('update_option_' . self::OPTION_KEY, [self::class, 'flush_cache'], 10, 0);
		add_action('add_option_' . self::OPTION_KEY, [self::class, 'flush_cache'], 10, 0);
	}

	public static function register_settings(): void {
		register_setting(
			'wp_inview',
			self::OPTION_KEY,
			[
				'type'              => 'array',
				'sanitize_callback' => [self::class, 'sanitize_callback'],
				'default'           => WP_InView_Schema::defaults(),
			]
		);
	}

	/**
	 * Save pipeline (PATCH semantics):
	 * - accept partial POST from tabs
	 * - merge into current settings (over defaults)
	 * - pass full tree through Schema sanitize (single source of truth)
	 *
	 * @param mixed $raw
	 * @return array<string,mixed>
	 */
	public static function sanitize_callback($raw): array {
		try {
			$posted = is_array($raw) ? $raw : [];

			// Debug only when explicitly enabled.
			if (defined('WP_INVIEW_DEBUG') && WP_INVIEW_DEBUG) {
				update_option(self::DEBUG_OPT_POSTED, $posted, false);
			}

			$current = get_option(self::OPTION_KEY, null);
			$current = is_array($current) ? $current : [];

			$base   = self::merge_recursive(WP_InView_Schema::defaults(), $current);
			$merged = self::merge_recursive($base, $posted);

			$san = (array) WP_InView_Schema::sanitize_settings($merged);

			if (defined('WP_INVIEW_DEBUG') && WP_INVIEW_DEBUG) {
				update_option(self::DEBUG_OPT_SANITIZE, $san, false);
			}

			return $san;

		} catch (\Throwable $e) {
			error_log('[WP InView] Settings sanitize FAILED: ' . $e->getMessage());

			$fallback = (array) WP_InView_Schema::defaults();

			if (defined('WP_INVIEW_DEBUG') && WP_INVIEW_DEBUG) {
				update_option(self::DEBUG_OPT_SANITIZE, $fallback, false);
			}

			return $fallback;
		}
	}

	/**
	 * Get settings as a full, sanitized tree.
	 *
	 * @return array<string,mixed>
	 */
	public static function get(bool $force_refresh = false): array {
		if (! $force_refresh && is_array(self::$cache)) {
			return self::$cache;
		}

		$raw = get_option(self::OPTION_KEY, null);
		$raw = is_array($raw) ? $raw : [];

		// Fast path: if schemaVersion matches, still sanitize (for safety),
		// but we keep the cost minimal by merging defaults first (idempotent).
		$merged      = self::merge_recursive((array) WP_InView_Schema::defaults(), $raw);
		self::$cache = (array) WP_InView_Schema::sanitize_settings($merged);

		return self::$cache;
	}

	public static function flush_cache(): void {
		self::$cache = null;
	}

	/**
	 * Deep merge arrays (PATCH semantics).
	 * - associative arrays: merge recursively
	 * - numeric arrays: replaced by patch
	 *
	 * @param array<string|int,mixed> $base
	 * @param array<string|int,mixed> $patch
	 * @return array<string|int,mixed>
	 */
	private static function merge_recursive(array $base, array $patch): array {
		foreach ($patch as $k => $v) {
			if (is_int($k)) {
				$base[$k] = $v;
				continue;
			}

			if (is_array($v) && isset($base[$k]) && is_array($base[$k])) {
				$is_list_v    = array_keys($v) === range(0, count($v) - 1);
				$is_list_base = array_keys($base[$k]) === range(0, count($base[$k]) - 1);

				if ($is_list_v || $is_list_base) {
					$base[$k] = $v;
				} else {
					$base[$k] = self::merge_recursive($base[$k], $v);
				}
			} else {
				$base[$k] = $v;
			}
		}

		return $base;
	}
}