<?php
// includes/Plugin.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Plugin {

	public static function init(): void {
		add_action('plugins_loaded', [self::class, 'on_plugins_loaded'], 5);
		add_action('init', [self::class, 'on_init'], 20);
	}

	public static function on_plugins_loaded(): void {
		// Core services
		if (class_exists('WP_InView_Settings')) {
			WP_InView_Settings::register();
		}

		if (class_exists('WP_InView_Assets')) {
			WP_InView_Assets::register();
		}

		// Admin-only services
		if (is_admin() && class_exists('WP_InView_Admin')) {
			WP_InView_Admin::register();
		}
	}

	public static function on_init(): void {
		if (class_exists('WP_InView_ViewHelpers')) {
			WP_InView_ViewHelpers::register();
		}
	}
}