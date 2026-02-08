<?php
if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Settings {

	public const OPTION_KEY = 'wp_inview_settings';

	public static function register(): void {
		add_action('admin_init', [self::class, 'register_settings']);
	}

	public static function register_settings(): void {
		register_setting(
			'wp_inview',
			self::OPTION_KEY,
			[
				'type'              => 'array',
				'sanitize_callback' => [WP_InView_Schema::class, 'sanitize_settings'],
				'default'           => WP_InView_Schema::defaults(),
			]
		);
	}

	public static function get(): array {
		$stored = get_option(self::OPTION_KEY, []);
		if (! is_array($stored)) {
			$stored = [];
		}

		return WP_InView_Schema::sanitize_settings($stored);
	}
}