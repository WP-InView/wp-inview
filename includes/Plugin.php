<?php
// includes/Plugin.php

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Plugin {

	public static function init(): void {
		add_action('plugins_loaded', [self::class, 'on_plugins_loaded']);
		add_action('init', [self::class, 'on_init'], 20);
	}

	public static function on_plugins_loaded(): void {
		WP_InView_Settings::register();
		WP_InView_Assets::register();
		WP_InView_Admin::register();
	}

	public static function on_init(): void {
		WP_InView_Render::register();
	}
}