<?php
// includes/Settings.php
// VERSION: CACHE COMPLETELY DISABLED FOR TESTING

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Settings {

	public const OPTION_KEY = 'wp_inview_settings';

	// CACHE DISABLED - commented out
	// private const CACHE_VERSION  = 'v1';
	// private const CACHE_KEY      = 'wp_inview_settings_cache';
	// private const CACHE_DURATION = HOUR_IN_SECONDS;

	private const DEBUG_OPT_POSTED   = '_wp_inview_debug_last_posted';
	private const DEBUG_OPT_SANITIZE = '_wp_inview_debug_last_sanitized';

	/**
	 * @var array<string,mixed>|null
	 */
	private static $cache = null;

	public static function register(): void {
		register_setting('wp_inview', self::OPTION_KEY, [
			'type'              => 'array',
			'sanitize_callback' => [self::class, 'sanitize_callback'],
			'default'           => (array) WP_InView_Schema::defaults(),
		]);

		// CACHE DISABLED - no flush needed
		// add_action('update_option_' . self::OPTION_KEY, [self::class, 'flush_cache'], 10, 0);
		// add_action('add_option_' . self::OPTION_KEY, [self::class, 'flush_cache'], 10, 0);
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

				$current = get_option(self::OPTION_KEY, null);
				return is_array($current) ? $current : (array) WP_InView_Schema::defaults();
			}

			// Step 2: Verify nonce in admin context
			if (is_admin() && ! wp_doing_ajax() && ! wp_doing_cron()) {
				if (isset($_POST['option_page']) && $_POST['option_page'] === 'wp_inview') {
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

			// Step 3: Continue with sanitization
			$posted = is_array($raw) ? $raw : [];

			if (WP_InView_Debug::enabled()) {
				update_option(self::DEBUG_OPT_POSTED, $posted, false);
			}

			$defaults = (array) WP_InView_Schema::defaults();

// 1) current saved option
			$current = get_option(self::OPTION_KEY, []);
			$current = is_array($current) ? $current : [];

// 2) normalize current by defaults (fills missing keys, but keeps saved values)
			$base = self::deep_merge($defaults, $current);

// 3) overlay posted values onto base (only changes what was submitted)
			$merged = self::deep_merge($base, $posted);

			if (WP_InView_Debug::enabled()) {
				update_option(self::DEBUG_OPT_SANITIZE, $merged, false);
			}

			$out = (array) WP_InView_Schema::sanitize_settings($merged);

			return $out;

		} catch (\Throwable $e) {
			WP_InView_Debug::error('Settings sanitize failed', [
				'message' => $e->getMessage(),
				'code'    => $e->getCode(),
				'trace'   => $e->getTraceAsString(),
			]);

			$fallback = (array) WP_InView_Schema::defaults();
			return $fallback;
		}
	}

	/**
	 * @return array<string,mixed>
	 */
	public static function get(bool $force_refresh = false): array {
		// CACHE DISABLED - always compute fresh
		// if (!$force_refresh && is_array(self::$cache)) {
		// 	return self::$cache;
		// }

		$raw = get_option(self::OPTION_KEY, null);
		$raw = is_array($raw) ? $raw : [];

		$defaults = (array) WP_InView_Schema::defaults();
		$merged   = self::deep_merge($defaults, $raw);

		//self::compat_map_legacy_move($merged);

		$sanitized = (array) WP_InView_Schema::sanitize_settings($merged);

		// CACHE DISABLED - don't store
		// self::$cache = $sanitized;

		return $sanitized;
	}

	public static function flush_cache(): void {
		// CACHE DISABLED - nothing to flush
		self::$cache = null;
	}

	/**
	 * @param array<string|int,mixed> $settings
	 */
	//private static function compat_map_legacy_move(array &$settings): void {
	//	if (! isset($settings['animation']) || ! is_array($settings['animation'])) {
	//		return;
	//	}

	//	if (! isset($settings['animation']['presets']) || ! is_array($settings['animation']['presets'])) {
	//		return;
	//	}

	//	if (! isset($settings['animation']['presets']['move']) || ! is_array($settings['animation']['presets']['move'])) {
	//		return;
	//	}

	//	$move = &$settings['animation']['presets']['move'];

	//	if (! array_key_exists('direction', $move) || ! array_key_exists('distance', $move)) {
	//		return;
	//	}

	//	$dir  = (string) ($move['direction'] ?? 'up');
	//	$dist = (int) ($move['distance'] ?? 50);

	//	$xFrom = 0;
	//	$yFrom = 0;

	//	if ($dir === 'up') {
	//		$yFrom = $dist;
	//	} elseif ($dir === 'down') {
	//		$yFrom = -$dist;
	//	} elseif ($dir === 'left') {
	//		$xFrom = $dist;
	//	} elseif ($dir === 'right') {
	//		$xFrom = -$dist;
	//	}

	//	$move['xFrom'] = $xFrom;
	//	$move['yFrom'] = $yFrom;

	//	unset($move['direction'], $move['distance']);
	//}

	/**
	 * @param array<string|int,mixed> $base
	 * @param array<string|int,mixed> $overlay
	 * @return array<string|int,mixed>
	 */
	private static function deep_merge(array $base, array $overlay): array {
		foreach ($overlay as $k => $v) {
			if (is_array($v) && isset($base[$k]) && is_array($base[$k])) {
				$base[$k] = self::deep_merge($base[$k], $v);
			} else {
				$base[$k] = $v;
			}
		}

		return $base;
	}
}