<?php
// includes/Admin.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Admin {

	private const MENU_SLUG = 'wp-inview';

	/**
	 * Get current admin tab.
	 *
	 * @return string Current tab key or 'animation' as default
	 */
	private static function get_current_tab(): string {
		if (! isset($_GET['tab'])) {
			return 'animation';
		}

		$tab = sanitize_key(wp_unslash($_GET['tab']));

		$valid_tabs = ['animation', 'cascade', 'transition'];

		return in_array($tab, $valid_tabs, true) ? $tab : 'animation';
	}

	public static function register(): void {
		add_action('admin_menu', [self::class, 'register_page']);
		add_action('admin_enqueue_scripts', [self::class, 'enqueue_assets']);
		add_action('admin_post_wp_inview_reset', [self::class, 'handle_reset']);
	}

	public static function register_page(): void {
		add_options_page(
			'WP InView',
			'WP InView',
			'manage_options',
			self::MENU_SLUG,
			[self::class, 'render_page']
		);
	}

	public static function enqueue_assets(string $hook): void {
		// WordPress hook should be enough, but keep GET fallback for safety.
		$page = isset($_GET['page']) ? sanitize_key((string) wp_unslash($_GET['page'])) : '';

		$is_plugin_page = ($hook === 'settings_page_' . self::MENU_SLUG)
			|| ($page === self::MENU_SLUG);

		if (! $is_plugin_page) {
			return;
		}

		// Get current tab to load only needed assets
		$current_tab = self::get_current_tab();

		// Always load core CSS
		$admin_css_path = WP_INVIEW_DIR . 'assets/css/admin/admin.css';
		WP_InView_Debug::verify_file($admin_css_path, 'admin stylesheet');

		wp_enqueue_style(
			'wp-inview-admin',
			trailingslashit(WP_INVIEW_URL) . 'assets/css/admin/admin.css',
			[],
			WP_INVIEW_VERSION
		);

		$base_dir = WP_INVIEW_DIR . 'assets/js/admin/';
		$base_url = trailingslashit(WP_INVIEW_URL) . 'assets/js/admin/';

		// Core is always needed
		$core_path = $base_dir . 'core.js';
		WP_InView_Debug::verify_file($core_path, 'admin script');

		wp_enqueue_script('wp-inview-admin-core', $base_url . 'core.js', [], WP_INVIEW_VERSION, true);

		// Define which modules each tab needs
		$tab_modules = [
			'animation'  => [
				'dirty'    => ['file' => 'dirty.js', 'deps' => ['wp-inview-admin-core']],
				'chips'    => ['file' => 'chips.js', 'deps' => ['wp-inview-admin-core']],
				'duration' => ['file' => 'duration.js', 'deps' => ['wp-inview-admin-core']],
				'switches' => ['file' => 'switches.js', 'deps' => ['wp-inview-admin-core']],
				'utils'    => ['file' => 'utils.js', 'deps' => ['wp-inview-admin-core']],
				'preview'  => ['file' => 'preview.js', 'deps' => ['wp-inview-admin-core']],
			],
			'cascade'    => [
				'dirty'    => ['file' => 'dirty.js', 'deps' => ['wp-inview-admin-core']],
				'chips'    => ['file' => 'chips.js', 'deps' => ['wp-inview-admin-core']],
				'duration' => ['file' => 'duration.js', 'deps' => ['wp-inview-admin-core']],
			],
			'transition' => [
				'dirty'        => ['file' => 'dirty.js', 'deps' => ['wp-inview-admin-core']],
				'chips'        => ['file' => 'chips.js', 'deps' => ['wp-inview-admin-core']],
				'switches'     => ['file' => 'switches.js', 'deps' => ['wp-inview-admin-core']],
				'color-picker' => ['file' => 'color-picker.js', 'deps' => ['wp-inview-admin-core', 'wp-inview-admin-chips']],
			],
		];

		// Get modules needed for current tab
		$modules = isset($tab_modules[$current_tab]) ? $tab_modules[$current_tab] : $tab_modules['animation'];

		// Enqueue only needed modules
		foreach ($modules as $handle => $m) {
			$path = $base_dir . $m['file'];

			WP_InView_Debug::verify_file($path, 'admin script');

			wp_enqueue_script(
				'wp-inview-admin-' . $handle,
				$base_url . $m['file'],
				$m['deps'],
				WP_INVIEW_VERSION,
				true
			);
		}

		// Index depends on loaded modules
		$index_deps = ['wp-inview-admin-core'];
		foreach (array_keys($modules) as $handle) {
			$index_deps[] = 'wp-inview-admin-' . $handle;
		}

		$index_path = $base_dir . 'index.js';
		WP_InView_Debug::verify_file($index_path, 'admin script');

		wp_enqueue_script(
			'wp-inview-admin-index',
			$base_url . 'index.js',
			$index_deps,
			WP_INVIEW_VERSION,
			true
		);

		/**
		 * Admin globals:
		 * - do NOT cache JSON here (Settings cache can be disabled in dev)
		 * - globals should represent schema (defaults + ui), not live saved settings
		 */
		$pkg = null;

		if (method_exists('WP_InView_Schema', 'package')) {
			$pkg = WP_InView_Schema::package();
		} else {
			WP_InView_Debug::warn('Schema::package not available, falling back to defaults+ui');
		}

		if (! is_array($pkg)) {
			$pkg = [
				'defaults' => method_exists('WP_InView_Schema', 'defaults') ? WP_InView_Schema::defaults() : [],
				'ui'       => method_exists('WP_InView_Schema', 'ui_schema') ? WP_InView_Schema::ui_schema() : [],
			];
		}

		$globals_json = wp_json_encode($pkg);

		wp_add_inline_script(
			'wp-inview-admin-index',
			'window.WP_INVIEW_GLOBALS = ' . $globals_json . ';',
			'before'
		);
	}

	public static function render_page(): void {
		if (! current_user_can('manage_options')) {
			return;
		}

		WP_InView_Admin_PageController::render(self::MENU_SLUG);
	}

	public static function handle_reset(): void {
		// Step 1: Check capability
		if (! current_user_can('manage_options')) {
			wp_die(
				esc_html__('You do not have permission to reset settings.', 'wp-inview'),
				esc_html__('Forbidden', 'wp-inview'),
				['response' => 403]
			);
		}

		// Step 2: Verify nonce
		check_admin_referer('wp_inview_reset', '_wpnonce_wp_inview_reset');

		// Step 3: Rate limiting (prevent spam)
		$rate_limit_key = 'wp_inview_last_reset';
		$last_reset     = get_transient($rate_limit_key);

		if ($last_reset !== false) {
			$time_diff = time() - (int) $last_reset;
			$cooldown  = 60; // 1 minute cooldown

			if ($time_diff < $cooldown) {
				$remaining = $cooldown - $time_diff;

				wp_die(
					sprintf(
						esc_html__('Please wait %d seconds before resetting again.', 'wp-inview'),
						$remaining
					),
					esc_html__('Too Many Requests', 'wp-inview'),
					[
						'response'  => 429,
						'back_link' => true,
					]
				);
			}
		}

		// Step 4: Log the reset action
		if (WP_InView_Debug::enabled()) {
			WP_InView_Debug::log('Settings reset by user', [
				'user_id'    => get_current_user_id(),
				'user_login' => wp_get_current_user()->user_login,
				'ip'         => isset($_SERVER['REMOTE_ADDR'])
					? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR']))
					: 'unknown',
				'timestamp'  => current_time('mysql'),
			]);
		}

		// Step 5: Perform reset
		$defaults = method_exists('WP_InView_Schema', 'defaults')
			? WP_InView_Schema::defaults()
			: [];

		update_option(WP_InView_Settings::OPTION_KEY, $defaults);

		// Step 6: Set rate limit
		set_transient($rate_limit_key, time(), 5 * MINUTE_IN_SECONDS);

		// Step 7: Clear caches
		if (method_exists('WP_InView_Settings', 'flush_cache')) {
			WP_InView_Settings::flush_cache();
		}

		// Step 8: Add success notice
		add_settings_error(
			'wp_inview_messages',
			'wp_inview_reset_success',
			esc_html__('Settings have been reset to defaults.', 'wp-inview'),
			'success'
		);

		set_transient('settings_errors', get_settings_errors(), 30);

		// Step 9: Redirect
		$redirect_url = add_query_arg(
			[
				'page'             => 'wp-inview',
				'settings-updated' => 'true',
			],
			admin_url('options-general.php')
		);

		wp_safe_redirect($redirect_url);
		exit;
	}
}