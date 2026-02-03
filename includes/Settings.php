<?php
// includes/Settings.php

if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Settings {

	public const OPTION_KEY = 'sf_anim_settings';
	public const GROUP_KEY  = 'sf_anim_group';

	public static function register(): void {
		register_setting(
			self::GROUP_KEY,
			self::OPTION_KEY,
			[
				'type'              => 'array',
				'sanitize_callback' => [self::class, 'sanitize'],
				'default'           => [],
			]
		);
	}

	public static function get(): array {
		$stored = get_option(self::OPTION_KEY);
		if (! is_array($stored)) {
			$stored = [];
		}
		return self::deep_merge(SF_Anim_Defaults::schema(), $stored);
	}

	public static function animation(): array {
		$all = self::get();
		return is_array($all['animation'] ?? null) ? $all['animation'] : SF_Anim_Defaults::schema()['animation'];
	}

	public static function page_transition(): array {
		$all = self::get();
		return is_array($all['pageTransition'] ?? null) ? $all['pageTransition'] : SF_Anim_Defaults::schema()['pageTransition'];
	}

	public static function sanitize($input): array {
		$defaults = SF_Anim_Defaults::schema();
		$out      = [];

		$input = is_array($input) ? $input : [];

		// animation
		$anim             = is_array($input['animation'] ?? null) ? $input['animation'] : [];
		$out['animation'] = [
			'presets' => [
				'move' => self::sanitize_preset_move($anim['presets']['move'] ?? [], $defaults['animation']['presets']['move']),
				'fade' => self::sanitize_preset_fade($anim['presets']['fade'] ?? [], $defaults['animation']['presets']['fade']),
			],
		];

		// pageTransition
		$pt                    = is_array($input['pageTransition'] ?? null) ? $input['pageTransition'] : [];
		$out['pageTransition'] = [
			'enabled'  => ! empty($pt['enabled']),
			'variant'  => sanitize_text_field((string) ($pt['variant'] ?? $defaults['pageTransition']['variant'])),
			'duration' => self::int_range($pt['duration'] ?? $defaults['pageTransition']['duration'], 100, 5000),
			'easing'   => sanitize_text_field((string) ($pt['easing'] ?? $defaults['pageTransition']['easing'])),
		];

		return $out;
	}

	private static function sanitize_preset_move(array $raw, array $defaults): array {
		return [
			'enabled'     => ! empty($raw['enabled']),
			'direction'   => in_array(($raw['direction'] ?? $defaults['direction']), ['up', 'down', 'left', 'right'], true) ? (string) $raw['direction'] : (string) $defaults['direction'],
			'distance'    => self::int_range($raw['distance'] ?? $defaults['distance'], 0, 200),
			'opacityFrom' => self::float_range($raw['opacityFrom'] ?? $defaults['opacityFrom'], 0, 1),
			'duration'    => self::int_range($raw['duration'] ?? $defaults['duration'], 50, 5000),
			'delay'       => self::int_range($raw['delay'] ?? $defaults['delay'], 0, 5000),
			'easing'      => sanitize_text_field((string) ($raw['easing'] ?? $defaults['easing'])),
			'once'        => array_key_exists('once', $raw) ? ! empty($raw['once']) : ! empty($defaults['once']),
			'threshold'   => self::float_range($raw['threshold'] ?? $defaults['threshold'], 0, 1),
			'rootMargin'  => sanitize_text_field((string) ($raw['rootMargin'] ?? $defaults['rootMargin'])),
		];
	}

	private static function sanitize_preset_fade(array $raw, array $defaults): array {
		return [
			'enabled'     => ! empty($raw['enabled']),
			'opacityFrom' => self::float_range($raw['opacityFrom'] ?? $defaults['opacityFrom'], 0, 1),
			'duration'    => self::int_range($raw['duration'] ?? $defaults['duration'], 50, 5000),
			'delay'       => self::int_range($raw['delay'] ?? $defaults['delay'], 0, 5000),
			'easing'      => sanitize_text_field((string) ($raw['easing'] ?? $defaults['easing'])),
			'once'        => array_key_exists('once', $raw) ? ! empty($raw['once']) : ! empty($defaults['once']),
			'threshold'   => self::float_range($raw['threshold'] ?? $defaults['threshold'], 0, 1),
			'rootMargin'  => sanitize_text_field((string) ($raw['rootMargin'] ?? $defaults['rootMargin'])),
		];
	}

	private static function int_range($v, int $min, int $max): int {
		$n = (int) $v;
		if ($n < $min) {
			return $min;
		}

		if ($n > $max) {
			return $max;
		}

		return $n;
	}

	private static function float_range($v, float $min, float $max): float {
		$n = (float) $v;
		if ($n < $min) {
			return $min;
		}

		if ($n > $max) {
			return $max;
		}

		return $n;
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