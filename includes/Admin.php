<?php
// includes/Admin.php

if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Admin {

	public static function register(): void {
		add_action('admin_menu', [self::class, 'register_page']);
		add_action('admin_enqueue_scripts', [self::class, 'enqueue_assets']);
	}

	public static function register_page(): void {
		add_options_page(
			'SF Animation',
			'SF Animation',
			'manage_options',
			'sf-animation',
			[self::class, 'render_page']
		);
	}

	public static function enqueue_assets(string $hook): void {
		if ($hook !== 'settings_page_sf-animation') {
			return;
		}

		wp_enqueue_style(
			'sf-anim-admin',
			trailingslashit(SF_ANIM_URL) . 'assets/css/admin/admin.css',
			[],
			SF_ANIM_VERSION
		);

		$base = trailingslashit(SF_ANIM_URL) . 'assets/js/admin/';

		wp_enqueue_script('sf-anim-admin-core', $base . 'core.js', [], SF_ANIM_VERSION, true);

		wp_enqueue_script('sf-anim-admin-chips', $base . 'chips.js', ['sf-anim-admin-core'], SF_ANIM_VERSION, true);
		wp_enqueue_script('sf-anim-admin-duration', $base . 'duration.js', ['sf-anim-admin-core'], SF_ANIM_VERSION, true);
		wp_enqueue_script('sf-anim-admin-switches', $base . 'switches.js', ['sf-anim-admin-core'], SF_ANIM_VERSION, true);

		wp_enqueue_script('sf-anim-admin-index', $base . 'index.js', [
			'sf-anim-admin-core',
			'sf-anim-admin-chips',
			'sf-anim-admin-duration',
			'sf-anim-admin-switches',
		], SF_ANIM_VERSION, true);

		wp_localize_script('sf-anim-admin-index', 'SF_ANIM_GLOBALS', SF_Anim_Schema::package());
	}

	public static function render_page(): void {
		if (! current_user_can('manage_options')) {
			return;
		}

		SF_Anim_Admin_Page::render('sf-animation');
	}
}