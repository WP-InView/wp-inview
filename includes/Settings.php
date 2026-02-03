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
				'default'           => SF_Anim_Defaults::get_defaults(),
			]
		);
	}

	public static function get(): array {
		$defaults = SF_Anim_Defaults::get_defaults();
		$raw      = get_option(self::OPTION_KEY, []);

		if (! is_array($raw)) {
			$raw = [];
		}

		$merged = array_replace_recursive($defaults, $raw);

		// Always enforce schema if available.
		if (class_exists('SF_Anim_Schema')) {
			$merged = SF_Anim_Schema::sanitize_settings($merged);
		}

		return $merged;
	}

	public static function sanitize($input): array {
		$defaults = SF_Anim_Defaults::get_defaults();

		if (! is_array($input)) {
			$input = [];
		}

		// Merge defaults first so missing keys are present.
		$merged = array_replace_recursive($defaults, $input);

		// Enforce schema types and ranges.
		if (class_exists('SF_Anim_Schema')) {
			return SF_Anim_Schema::sanitize_settings($merged);
		}

		return $merged;
	}
}