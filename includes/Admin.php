<?php
// includes/Admin.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Admin {

	private const MENU_SLUG = 'wp-inview';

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

		$admin_css_path = WP_INVIEW_DIR . 'assets/css/admin/admin.css';
		if (! file_exists($admin_css_path)) {
			WP_InView_Debug::warn('Missing admin stylesheet', ['path' => $admin_css_path]);
		}

		wp_enqueue_style(
			'wp-inview-admin',
			trailingslashit(WP_INVIEW_URL) . 'assets/css/admin/admin.css',
			[],
			WP_INVIEW_VERSION
		);

		$base_dir = WP_INVIEW_DIR . 'assets/js/admin/';
		$base_url = trailingslashit(WP_INVIEW_URL) . 'assets/js/admin/';

		$core_path = $base_dir . 'core.js';
		if (! file_exists($core_path)) {
			WP_InView_Debug::warn('Missing admin script', ['path' => $core_path]);
		}

		// Core must be first, everything uses Admin API.
		wp_enqueue_script('wp-inview-admin-core', $base_url . 'core.js', [], WP_INVIEW_VERSION, true);

		$modules = [
			'dirty'    => ['file' => 'dirty.js', 'deps' => ['wp-inview-admin-core']],
			'chips'    => ['file' => 'chips.js', 'deps' => ['wp-inview-admin-core']],
			'duration' => ['file' => 'duration.js', 'deps' => ['wp-inview-admin-core']],
			'switches' => ['file' => 'switches.js', 'deps' => ['wp-inview-admin-core']],
			'utils'    => ['file' => 'utils.js', 'deps' => ['wp-inview-admin-core']],
		];

		foreach ($modules as $handle => $m) {
			$path = $base_dir . $m['file'];
			if (! file_exists($path)) {
				WP_InView_Debug::warn('Missing admin script', ['path' => $path]);
			}

			wp_enqueue_script(
				'wp-inview-admin-' . $handle,
				$base_url . $m['file'],
				$m['deps'],
				WP_INVIEW_VERSION,
				true
			);
		}

		$index_path = $base_dir . 'index.js';
		if (! file_exists($index_path)) {
			WP_InView_Debug::warn('Missing admin script', ['path' => $index_path]);
		}

		// Index depends on all modules.
		wp_enqueue_script(
			'wp-inview-admin-index',
			$base_url . 'index.js',
			[
				'wp-inview-admin-core',
				'wp-inview-admin-dirty',
				'wp-inview-admin-chips',
				'wp-inview-admin-duration',
				'wp-inview-admin-switches',
			],
			WP_INVIEW_VERSION,
			true
		);

		// Admin-only globals: stable UI contract (do not mix with frontend runtime globals).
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

		wp_localize_script('wp-inview-admin-index', 'WP_INVIEW_GLOBALS', $pkg);
	}

	public static function render_page(): void {
		if (! current_user_can('manage_options')) {
			return;
		}

		WP_InView_Admin_PageController::render(self::MENU_SLUG);
	}

	public static function handle_reset(): void {
		if (! current_user_can('manage_options')) {
			wp_die('Forbidden');
		}

		check_admin_referer('wp_inview_reset', '_wpnonce_wp_inview_reset');

		// Go through the same pipeline as normal saving: schema defaults are already normalized.
		$defaults = method_exists('WP_InView_Schema', 'defaults') ? WP_InView_Schema::defaults() : [];

		update_option(WP_InView_Settings::OPTION_KEY, $defaults);

		wp_safe_redirect(wp_get_referer() ?: admin_url('options-general.php?page=' . self::MENU_SLUG . '&tab=general'));
		exit;
	}
}