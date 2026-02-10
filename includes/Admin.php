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
		$is_plugin_page = ($hook === 'settings_page_' . self::MENU_SLUG)
			|| (isset($_GET['page']) && $_GET['page'] === self::MENU_SLUG);

		if (! $is_plugin_page) {
			return;
		}

		wp_enqueue_style(
			'wp-inview-admin',
			trailingslashit(WP_INVIEW_URL) . 'assets/css/admin/admin.css',
			[],
			WP_INVIEW_VERSION
		);

		$base = trailingslashit(WP_INVIEW_URL) . 'assets/js/admin/';

		// Core must be first, everything uses Admin API.
		wp_enqueue_script('wp-inview-admin-core', $base . 'core.js', [], WP_INVIEW_VERSION, true);

		// Modules depend on core.
		wp_enqueue_script('wp-inview-admin-dirty', $base . 'dirty.js', ['wp-inview-admin-core'], WP_INVIEW_VERSION, true);
		wp_enqueue_script('wp-inview-admin-chips', $base . 'chips.js', ['wp-inview-admin-core'], WP_INVIEW_VERSION, true);
		wp_enqueue_script('wp-inview-admin-duration', $base . 'duration.js', ['wp-inview-admin-core'], WP_INVIEW_VERSION, true);
		wp_enqueue_script('wp-inview-admin-switches', $base . 'switches.js', ['wp-inview-admin-core'], WP_INVIEW_VERSION, true);

		// Index depends on all modules.
		wp_enqueue_script(
			'wp-inview-admin-index',
			$base . 'index.js',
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
		$pkg = method_exists('WP_InView_Schema', 'package') ? WP_InView_Schema::package() : [
			'defaults' => method_exists('WP_InView_Schema', 'defaults') ? WP_InView_Schema::defaults() : [],
			'ui'       => method_exists('WP_InView_Schema', 'ui_schema') ? WP_InView_Schema::ui_schema() : [],
		];

		wp_localize_script('wp-inview-admin-index', 'WP_INVIEW_GLOBALS', $pkg);
	}

	public static function render_page(): void {
		if (! current_user_can('manage_options')) {
			return;
		}

		WP_InView_Admin_Page::render(self::MENU_SLUG);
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