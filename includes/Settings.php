<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Settings {

	public const OPTION_KEY = SF_Anim_Defaults::OPTION_KEY;
	public const GROUP_KEY  = 'sf_anim';

	public static function register(): void {
		add_action('admin_init', [self::class, 'register_settings']);
	}

	public static function register_settings(): void {
		register_setting(
			self::GROUP_KEY,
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
		$defaults = SF_Anim_Defaults::schema();
		if (! is_array($input)) {
			return $defaults;
		}

		$out = array_replace_recursive($defaults, $input);

		// sanitize animation preset move (core fields)
		$move = $out['animation']['presets']['move'] ?? [];
		if (! is_array($move)) {
			$move = $defaults['animation']['presets']['move'];
		}

		$move['enabled'] = ! empty($move['enabled']);
		$move['once']    = ! empty($move['once']);

		$dir               = isset($move['direction']) ? (string) $move['direction'] : 'up';
		$move['direction'] = in_array($dir, ['up', 'down', 'left', 'right'], true) ? $dir : 'up';

		$move['distance']    = max(0, min(200, (int) ($move['distance'] ?? 24)));
		$move['duration']    = max(100, min(5000, (int) ($move['duration'] ?? 650)));
		$move['delay']       = max(0, min(5000, (int) ($move['delay'] ?? 0)));
		$move['stagger']     = ! empty($move['stagger']);
		$move['staggerStep'] = max(0, min(5000, (int) ($move['staggerStep'] ?? 80)));

		$move['opacityFrom'] = (float) ($move['opacityFrom'] ?? 0);
		if ($move['opacityFrom'] < 0) {
			$move['opacityFrom'] = 0;
		}

		if ($move['opacityFrom'] > 1) {
			$move['opacityFrom'] = 1;
		}

		$move['threshold'] = (float) ($move['threshold'] ?? 0.15);
		if ($move['threshold'] < 0) {
			$move['threshold'] = 0;
		}

		if ($move['threshold'] > 1) {
			$move['threshold'] = 1;
		}

		$move['rootMargin'] = trim((string) ($move['rootMargin'] ?? '0px 0px -10% 0px'));
		if ($move['rootMargin'] === '') {
			$move['rootMargin'] = '0px 0px -10% 0px';
		}

		$move['easing'] = trim((string) ($move['easing'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)'));
		if ($move['easing'] === '') {
			$move['easing'] = 'cubic-bezier(0.22, 1, 0.36, 1)';
		}

		$out['animation']['presets']['move'] = $move;

		// pageTransition (reserved)
		$out['pageTransition']['enabled'] = ! empty($out['pageTransition']['enabled']);

		return $out;
	}
}