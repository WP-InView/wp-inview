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
				'sanitize_callback' => [self::class, 'sanitize'],
				'default'           => WP_InView_Schema::defaults(),
			]
		);
	}

	public static function get(): array {
		$defaults = WP_InView_Schema::defaults();
		$stored   = get_option(self::OPTION_KEY, []);
		if (! is_array($stored)) {
			$stored = [];
		}

		$merged = array_replace_recursive($defaults, $stored);
		return WP_InView_Schema::sanitize_settings($merged);
	}

	public static function sanitize($input): array {
		if (! is_array($input)) {
			$input = [];
		}

		$merged = array_replace_recursive(WP_InView_Schema::defaults(), $input);
		return WP_InView_Schema::sanitize_settings($merged);
	}
}