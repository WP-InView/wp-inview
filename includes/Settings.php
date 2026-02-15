<?php
// includes/Settings.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Settings {

	public const OPTION_KEY = 'wp_inview_settings';

	private const CACHE_VERSION  = 'v1'; // Increment when schema changes
	private const CACHE_KEY      = 'wp_inview_settings_cache';
	private const CACHE_DURATION = HOUR_IN_SECONDS;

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
	 * @param mixed $raw
	 * @return array<string,mixed>
	 */

	public static function sanitize_callback($raw): array {
		try {

			// Step 1: Verify user capability
			if (! current_user_can('manage_options')) {
				WP_InView_Debug::error('Unauthorized settings save attempt', [
					'user_id' => get_current_user_id(),
				]);

				// Return current settings unchanged
				$current = get_option(self::OPTION_KEY, null);
				return is_array($current) ? $current : (array) WP_InView_Schema::defaults();
			}

			// Step 2: Verify nonce in admin context
			// WordPress Settings API adds nonce automatically, but we verify it explicitly
			if (is_admin() && ! wp_doing_ajax() && ! wp_doing_cron()) {
				// Check if we're in a form submission context
				if (isset($_POST['option_page']) && $_POST['option_page'] === 'wp_inview') {
					// Verify the nonce that settings_fields() generated
					$nonce_action = 'wp_inview-options';
					$nonce_name   = '_wpnonce';

					if (! isset($_POST[$nonce_name])) {
						WP_InView_Debug::error('Missing nonce in settings save');
						wp_die(
							esc_html__('Security check failed: missing nonce.', 'wp-inview'),
							esc_html__('Security Error', 'wp-inview'),
							['response' => 403]
						);
					}

					if (! wp_verify_nonce(wp_unslash($_POST[$nonce_name]), $nonce_action)) {
						WP_InView_Debug::error('Invalid nonce in settings save', [
							'nonce' => sanitize_text_field(wp_unslash($_POST[$nonce_name])),
						]);
						wp_die(
							esc_html__('Security check failed: invalid nonce.', 'wp-inview'),
							esc_html__('Security Error', 'wp-inview'),
							['response' => 403]
						);
					}
				}
			}

			// Step 3: Continue with sanitization (existing code)
			$posted = is_array($raw) ? $raw : [];

			if (WP_InView_Debug::enabled()) {
				update_option(self::DEBUG_OPT_POSTED, $posted, false);
			}

			$current = get_option(self::OPTION_KEY, null);
			$current = is_array($current) ? $current : [];

			$base   = self::merge_recursive((array) WP_InView_Schema::defaults(), $current);
			$merged = self::merge_recursive($base, $posted);

			// Compat layer before schema sanitize.
			self::compat_map_legacy_move($merged);

			$san = (array) WP_InView_Schema::sanitize_settings($merged);

			if (WP_InView_Debug::enabled()) {
				update_option(self::DEBUG_OPT_SANITIZE, $san, false);
			}

			return $san;

		} catch (\Throwable $e) {
			WP_InView_Debug::error('Settings sanitize failed', [
				'message' => $e->getMessage(),
				'code'    => $e->getCode(),
				'trace'   => $e->getTraceAsString(),
			]);

			$fallback = (array) WP_InView_Schema::defaults();

			if (WP_InView_Debug::enabled()) {
				update_option(self::DEBUG_OPT_SANITIZE, $fallback, false);
			}

			return $fallback;
		}
	}

	/**
	 * @return array<string,mixed>
	 */
/**
 * Get plugin settings with multi-layer caching.
 *
 * PERFORMANCE FIX #12:
 * - Layer 1: Static cache (per-request)
 * - Layer 2: Transient cache (persistent, 1 hour)
 * - Layer 3: Database + computation
 *
 * @param bool $force_refresh Skip all caches
 * @return array<string,mixed> Sanitized settings
 */
	public static function get(bool $force_refresh = false): array {
		// Layer 1: Static cache (fastest)
		if (! $force_refresh && is_array(self::$cache)) {
			return self::$cache;
		}

		// Layer 2: Transient cache (fast)
		if (! $force_refresh) {
			$cached = get_transient(self::CACHE_KEY . '_' . self::CACHE_VERSION);
			if (is_array($cached) && ! empty($cached)) {
				self::$cache = $cached;
				return $cached;
			}
		}

		// Layer 3: Compute from database (slow)
		$raw = get_option(self::OPTION_KEY, null);
		$raw = is_array($raw) ? $raw : [];

		$merged = self::merge_recursive((array) WP_InView_Schema::defaults(), $raw);

		// Compat layer before schema sanitize.
		self::compat_map_legacy_move($merged);

		$sanitized = (array) WP_InView_Schema::sanitize_settings($merged);

		// Store in both caches
		self::$cache = $sanitized;
		set_transient(
			self::CACHE_KEY . '_' . self::CACHE_VERSION,
			$sanitized,
			self::CACHE_DURATION
		);

		return $sanitized;
	}

	public static function flush_cache(): void {
		self::$cache = null;
	}

	/**
	 * Compat for older admin UI that stores move as direction+distance.
	 * Converts it to xFrom/yFrom expected by schema/runtime.
	 *
	 * @param array<string|int,mixed> $settings
	 */
	private static function compat_map_legacy_move(array &$settings): void {
		if (! isset($settings['animation']) || ! is_array($settings['animation'])) {
			return;
		}
		if (! isset($settings['animation']['presets']) || ! is_array($settings['animation']['presets'])) {
			return;
		}
		if (! isset($settings['animation']['presets']['move']) || ! is_array($settings['animation']['presets']['move'])) {
			return;
		}

		$move = &$settings['animation']['presets']['move'];

		$has_x = array_key_exists('xFrom', $move);
		$has_y = array_key_exists('yFrom', $move);

		// Only map if new fields are not already present.
		if ($has_x || $has_y) {
			return;
		}

		$direction = isset($move['direction']) ? strtolower(trim((string) $move['direction'])) : '';
		$distance  = isset($move['distance']) && is_numeric($move['distance']) ? (float) $move['distance'] : null;

		if ($direction === '' || $distance === null) {
			return;
		}

		switch ($direction) {
		case 'up':
			$move['yFrom'] = $distance;
			break;
		case 'down':
			$move['yFrom'] = -$distance;
			break;
		case 'left':
			$move['xFrom'] = -$distance;
			break;
		case 'right':
			$move['xFrom'] = $distance;
			break;
		}
	}

	/**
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