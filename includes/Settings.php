<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Settings {

	public const OPTION_KEY = SF_Anim_Defaults::OPTION_KEY;

	public static function register(): void {
		add_action('init', [self::class, 'register_settings']);
	}

	public static function register_settings(): void {
		register_setting(
			'sf_anim',
			self::OPTION_KEY,
			[
				'type'              => 'array',
				'sanitize_callback' => [self::class, 'sanitize'],
				'default'           => SF_Anim_Defaults::get(),
			]
		);
	}

	public static function get(): array {
		$saved = get_option(self::OPTION_KEY);
		if (! is_array($saved)) {
			return SF_Anim_Defaults::get();
		}

		return array_replace_recursive(SF_Anim_Defaults::get(), $saved);
	}

	public static function sanitize($input): array {
		if (! is_array($input)) {
			return SF_Anim_Defaults::get();
		}

		// beta: keep sanitize light; tighten later per subtree
		return array_replace_recursive(SF_Anim_Defaults::get(), $input);
	}
}