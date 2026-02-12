<?php
// includes/Loader.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Loader {

	/**
	 * Load dependencies required in both admin and frontend.
	 */
	public static function load_core(): void {
		require_once WP_INVIEW_DIR . 'includes/Debug.php';
		require_once WP_INVIEW_DIR . 'includes/Helpers.php';
		require_once WP_INVIEW_DIR . 'includes/Schema.php';
		require_once WP_INVIEW_DIR . 'includes/Settings.php';
		require_once WP_INVIEW_DIR . 'includes/Assets.php';
		require_once WP_INVIEW_DIR . 'includes/Render.php';
	}

	/**
	 * Load dependencies used only in wp-admin.
	 */
	public static function load_admin(): void {
		require_once WP_INVIEW_DIR . 'includes/Admin.php';

		require_once WP_INVIEW_DIR . 'includes/AdminPanel/Render.php';
		require_once WP_INVIEW_DIR . 'includes/AdminPanel/Page/Page.php';
		require_once WP_INVIEW_DIR . 'includes/AdminPanel/Tabs/Animation.php';
		require_once WP_INVIEW_DIR . 'includes/AdminPanel/Tabs/General.php';
		require_once WP_INVIEW_DIR . 'includes/AdminPanel/Tabs/Transition.php';
	}

	/**
	 * Back-compat wrapper.
	 */
	public static function load(): void {
		self::load_core();

		if (function_exists('is_admin') && is_admin()) {
			self::load_admin();
		}
	}
}