<?php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

trait WP_InView_Schema_Registry {

	public static function presets_registry(): array {
		if (is_array(self::$cache_registry)) {
			return self::$cache_registry;
		}

		self::$cache_registry = [
			'move' => [
				'label'       => __('Move', 'wp-inview'),
				'description' => __('Move + fade-in (directional translate).', 'wp-inview'),
				'order'       => 10,
				'fields'      => self::common_preset_fields([
					'direction'     => ['type' => 'string', 'default' => 'up', 'group' => 'motion'],
					'distance'      => ['type' => 'int', 'default' => 24, 'group' => 'motion'],
				]),
			],

			'fade' => [
				'label'       => __('Fade', 'wp-inview'),
				'description' => __('Fade-in only (no translate).', 'wp-inview'),
				'order'       => 20,
				'fields'      => self::common_preset_fields(),
			],

			'zoom' => [
				'label'       => __('Zoom', 'wp-inview'),
				'description' => __('Zoom + fade-in with optional rubber finish.', 'wp-inview'),
				'order'       => 30,
				'fields'      => self::common_preset_fields([
					'zoomMode'      => ['type' => 'string', 'default' => 'in', 'group' => 'zoom'],
					'scaleFrom'     => ['type' => 'float', 'default' => 0.95, 'group' => 'zoom'],
					'rubberMode'    => ['type' => 'string', 'default' => 'off', 'group' => 'rubber'],
					'rubberAmp'     => ['type' => 'float', 'default' => 0.035, 'group' => 'rubber'],
					'rubber'        => ['type' => 'bool', 'default' => false, 'group' => 'rubber'],
				]),
			],

			'blur' => [
				'label'       => __('Blur', 'wp-inview'),
				'description' => __('Blur + fade-in (backdrop-filter blur).', 'wp-inview'),
				'order'       => 40,
				'fields'      => self::common_preset_fields([], [
					'blurFrom'      => ['type' => 'float', 'default' => 10],
				]),
			],

			'mask' => [
				'label'       => __('Mask reveal', 'wp-inview'),
				'description' => __('Reveals content using a CSS mask. Looks modern and clean.', 'wp-inview'),
				'order'       => 50,
				// Mask-specific fields after the common ones (key order is not significant).
				'fields'      => self::common_preset_fields() + [
					'maskVariant'   => ['type' => 'string', 'default' => 'wipe', 'group' => 'mask'],
					'maskDirection' => ['type' => 'string', 'default' => 'up', 'group' => 'mask'],
					'maskFeather'   => ['type' => 'int', 'default' => 24, 'group' => 'mask'],
					'maskInset'     => ['type' => 'int', 'default' => 20, 'group' => 'mask'],
				],
			],
		];

		return self::$cache_registry;
	}

	/**
	 * Registry for Page Transition variants.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	public static function page_transition_registry(): array {
		return [
			'fade'    => [
				'label'       => __('Fade', 'wp-inview'),
				'description' => __('Smooth fade through custom color.', 'wp-inview'),
				'available'   => true,
				'version'     => '1.0',
				'order'       => 10,
				'fields'      => self::common_pt_variant_fields(450),
			],

			'blur'    => [
				'label'       => __('Blur', 'wp-inview'),
				'description' => __('Fades through overlay color while blurring the page content.', 'wp-inview'),
				'available'   => true,
				'version'     => '1.2',
				'order'       => 20,
				'fields'      => self::common_pt_variant_fields(500, [
					'blurAmount'     => ['type' => 'int', 'default' => 10],
				]),
			],

			'curtain' => [
				'label'       => __('Curtain', 'wp-inview'),
				'description' => __('Overlay slides in from chosen direction, then exits the opposite way.', 'wp-inview'),
				'available'   => true,
				'version'     => '1.1',
				'order'       => 30,
				'fields'      => self::common_pt_variant_fields(600, [
					'direction'      => ['type' => 'string', 'default' => 'left'],
				]),
			],
		];
	}

	/**
	 * Fields shared by every animation preset, in the order used by the
	 * defaults: once, triggerPreset, preset-specific fields, timing, trigger.
	 *
	 * @param array<string,array<string,mixed>> $after_trigger Preset fields placed after triggerPreset.
	 * @param array<string,array<string,mixed>> $after_once    Preset fields placed after once.
	 * @return array<string,array<string,mixed>>
	 */
	private static function common_preset_fields(array $after_trigger = [], array $after_once = []): array {
		return ['once' => ['type' => 'bool', 'default' => true, 'group' => 'base']]
			+ $after_once
			+ ['triggerPreset' => ['type' => 'string', 'default' => 'natural', 'group' => 'trigger']]
			+ $after_trigger
			+ [
				'opacityFrom' => ['type' => 'float', 'default' => 0, 'group' => 'timing'],
				'duration'    => ['type' => 'int', 'default' => 650, 'group' => 'timing'],
				'delay'       => ['type' => 'int', 'default' => 0, 'group' => 'timing'],
				'easing'      => ['type' => 'string', 'default' => 'cubic-bezier(0.12, 1, 0.42, 1)', 'group' => 'timing'],
				'threshold'   => ['type' => 'float', 'default' => 0, 'group' => 'trigger'],
				'rootMargin'  => ['type' => 'string', 'default' => '0px 0px -2% 0px', 'group' => 'trigger'],
			];
	}

	/**
	 * Fields shared by every page transition variant: duration, easing,
	 * variant-specific fields, overlay color and opacity.
	 *
	 * @param int                               $duration Variant default duration (ms).
	 * @param array<string,array<string,mixed>> $specific Variant fields placed after easing.
	 * @return array<string,array<string,mixed>>
	 */
	private static function common_pt_variant_fields(int $duration, array $specific = []): array {
		return [
			'duration' => ['type' => 'int', 'default' => $duration],
			'easing'   => ['type' => 'string', 'default' => 'cubic-bezier(0.12, 1, 0.42, 1)'],
		]
			+ $specific
			+ [
				'overlayColor'   => ['type' => 'string', 'default' => '#ffffff'],
				'overlayOpacity' => ['type' => 'float', 'default' => 1.0],
			];
	}
}
