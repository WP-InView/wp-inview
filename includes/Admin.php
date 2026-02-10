<?php
// includes/Admin.php

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Admin {

	public static function register(): void {
		add_action('admin_menu', [self::class, 'register_page']);
		add_action('admin_enqueue_scripts', [self::class, 'enqueue_assets']);
		add_action('admin_post_wp_inview_reset', [self::class, 'handle_reset']);
	}
	public static function handle_reset(): void {
		if (! current_user_can('manage_options')) {
			wp_die('Forbidden');
		}

		check_admin_referer('wp_inview_reset', '_wpnonce_wp_inview_reset');

		update_option(WP_InView_Settings::OPTION_KEY, WP_InView_Schema::defaults());

		wp_safe_redirect(wp_get_referer() ?: admin_url('options-general.php?page=wp-inview&tab=general'));
		exit;
	}

	public static function register_page(): void {
		add_options_page(
			'WP InView',
			'WP InView',
			'manage_options',
			'wp-inview',
			[self::class, 'render_page']
		);
	}

	public static function enqueue_assets(string $hook): void {
		$is_plugin_page = isset($_GET['page']) && $_GET['page'] === 'wp-inview';

		if ($hook !== 'settings_page_wp-inview' && ! $is_plugin_page) {
			return;
		}

		wp_enqueue_style(
			'wp-inview-admin',
			trailingslashit(WP_INVIEW_URL) . 'assets/css/admin/admin.css',
			[],
			WP_INVIEW_VERSION
		);

		$base = trailingslashit(WP_INVIEW_URL) . 'assets/js/admin/';

		wp_enqueue_script('wp-inview-admin-core', $base . 'core.js', [], WP_INVIEW_VERSION, true);
		wp_enqueue_script('wp-inview-admin-dirty', $base . 'dirty.js', [], WP_INVIEW_VERSION, true);
		wp_enqueue_script('wp-inview-admin-chips', $base . 'chips.js', ['wp-inview-admin-core'], WP_INVIEW_VERSION, true);
		wp_enqueue_script('wp-inview-admin-duration', $base . 'duration.js', ['wp-inview-admin-core'], WP_INVIEW_VERSION, true);
		wp_enqueue_script('wp-inview-admin-switches', $base . 'switches.js', ['wp-inview-admin-core'], WP_INVIEW_VERSION, true);

		wp_enqueue_script('wp-inview-admin-index', $base . 'index.js', [
			'wp-inview-admin-core',
			'wp-inview-admin-dirty',
			'wp-inview-admin-chips',
			'wp-inview-admin-duration',
			'wp-inview-admin-switches',
		], WP_INVIEW_VERSION, true);

		wp_localize_script('wp-inview-admin-index', 'WP_INVIEW_GLOBALS', WP_InView_Schema::package());
	}

	public static function render_page(): void {
		if (! current_user_can('manage_options')) {
			return;
		}

		WP_InView_Admin_Page::render('wp-inview');
	}
}