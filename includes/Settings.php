<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Settings {

	public const OPTION_KEY = 'sf_anim_settings';

	public static function register(): void {
		add_action('admin_init', [self::class, 'register_settings']);
	}

	public static function register_settings(): void {
		register_setting(
			'sf_anim',
			self::OPTION_KEY,
			[
				'type'              => 'array',
				'sanitize_callback' => [self::class, 'sanitize'],
				'default'           => SF_Anim_Schema::defaults(),
			]
		);
	}

	public static function get(): array {
		$defaults = SF_Anim_Schema::defaults();
		$stored   = get_option(self::OPTION_KEY, []);
		if (! is_array($stored)) {
			$stored = [];
		}

		$merged = array_replace_recursive($defaults, $stored);
		return SF_Anim_Schema::sanitize_settings($merged);
	}

	public static function sanitize($input): array {
		if (! is_array($input)) {
			$input = [];
		}

		$merged = array_replace_recursive(SF_Anim_Schema::defaults(), $input);
		return SF_Anim_Schema::sanitize_settings($merged);
	}
}