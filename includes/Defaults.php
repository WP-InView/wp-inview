<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Defaults {

	public const OPTION_KEY = 'sf_anim_settings';

	public static function schema(): array {
		return [
			'version'        => 1,

			'animation'      => [
				'presets' => [
					'move' => [
						'enabled'     => true,
						'direction'   => 'up',
						'distance'    => 24,
						'opacityFrom' => 0,
						'duration'    => 650,
						'delay'       => 0,
						'easing'      => 'cubic-bezier(0.22, 1, 0.36, 1)',
						'once'        => true,
						'threshold'   => 0.15,
						'rootMargin'  => '0px 0px -10% 0px',
						'stagger'     => false,
						'staggerStep' => 80,
					],
				],
			],

			// reserved for future major feature
			'pageTransition' => [
				'enabled'  => false,
				'variant'  => 'fade',
				'duration' => 450,
				'easing'   => 'cubic-bezier(0.22, 1, 0.36, 1)',
				'mode'     => 'auto',
			],
		];
	}

	public static function get(): array {
		$stored = get_option(self::OPTION_KEY);
		if (! is_array($stored)) {
			$stored = [];
		}

		return self::deep_merge(self::schema(), $stored);
	}

	public static function animation(): array {
		$all = self::get();
		return is_array($all['animation'] ?? null) ? $all['animation'] : self::schema()['animation'];
	}

	public static function page_transition(): array {
		$all = self::get();
		return is_array($all['pageTransition'] ?? null) ? $all['pageTransition'] : self::schema()['pageTransition'];
	}

	private static function deep_merge(array $defaults, array $stored): array {
		foreach ($stored as $key => $value) {
			if (is_array($value) && isset($defaults[$key]) && is_array($defaults[$key])) {
				$defaults[$key] = self::deep_merge($defaults[$key], $value);
			} else {
				$defaults[$key] = $value;
			}
		}
		return $defaults;
	}
}