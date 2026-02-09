<?php
// includes/Settings.php

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Settings {

	public const OPTION_KEY = 'wp_inview_settings';

	/**
	 * Runtime cache.
	 * Cache exists only for the current PHP request.
	 */
	private static $cache = null;

	public static function register(): void {
		add_action('admin_init', [self::class, 'register_settings']);
	}

	public static function register_settings(): void {
		register_setting(
			'wp_inview',
			self::OPTION_KEY,
			[
				'type'              => 'array',
				'sanitize_callback' => [WP_InView_Schema::class, 'sanitize_settings'],
				'default'           => WP_InView_Schema::defaults(),
			]
		);
	}

	/**
	 * Returns normalized settings array.
	 * Always returns a full structure, never partial.
	 */
	public static function get(bool $force_refresh = false): array {
		if (! $force_refresh && is_array(self::$cache)) {
			return self::$cache;
		}

		$stored = get_option(self::OPTION_KEY, []);
		if (! is_array($stored)) {
			$stored = [];
		}

		// Single source of truth for normalization.
		$normalized = WP_InView_Schema::sanitize_settings($stored);
		if (! is_array($normalized)) {
			$normalized = WP_InView_Schema::defaults();
		}

		self::$cache = $normalized;
		return $normalized;
	}

	/**
	 * Saves settings after normalization.
	 * Use this if you ever need to save outside of options.php flow.
	 */
	public static function set(array $src): bool {
		$normalized = WP_InView_Schema::sanitize_settings($src);
		if (! is_array($normalized)) {
			$normalized = WP_InView_Schema::defaults();
		}

		self::$cache = $normalized;
		return (bool) update_option(self::OPTION_KEY, $normalized, false);
	}

	/**
	 * Resets settings to defaults.
	 */
	public static function reset(): bool {
		$defaults    = WP_InView_Schema::defaults();
		self::$cache = $defaults;

		return (bool) update_option(self::OPTION_KEY, $defaults, false);
	}

	/**
	 * Clears in-request cache.
	 * Call this after direct option updates or during tests.
	 */
	public static function clear_cache(): void {
		self::$cache = null;
	}
}