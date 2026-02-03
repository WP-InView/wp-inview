<?php
// includes/Defaults.php

if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Defaults {

	public static function schema(): array {
		return [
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
					],
					'fade' => [
						'enabled'     => true,
						'opacityFrom' => 0,
						'duration'    => 650,
						'delay'       => 0,
						'easing'      => 'cubic-bezier(0.22, 1, 0.36, 1)',
						'once'        => true,
						'threshold'   => 0.15,
						'rootMargin'  => '0px 0px -10% 0px',
					],
				],
			],
			'pageTransition' => [
				'enabled'  => false,
				'variant'  => 'fade',
				'duration' => 450,
				'easing'   => 'cubic-bezier(0.22, 1, 0.36, 1)',
			],
		];
	}

	/**
	 * UI schema used by editor sidebar (and later admin) to avoid hardcoding
	 * options/ranges across the app.
	 */
	public static function ui_schema(): array {
		return [
			'animation' => [
				'fields'   => [
					'duration'    => [
						'min'         => 100,
						'max'         => 1200,
						'extendedMax' => 5000,
						'step'        => 50,
					],
					'delay'       => [
						'min'  => 0,
						'max'  => 5000,
						'step' => 50,
					],
					'distance'    => [
						'min'  => 0,
						'max'  => 200,
						'step' => 1,
					],
					'opacityFrom' => [
						'min'  => 0,
						'max'  => 1,
						'step' => 0.05,
					],
					'threshold'   => [
						'min'  => 0,
						'max'  => 1,
						'step' => 0.05,
					],
					'rootMargin'  => [
						'help'    => 'IntersectionObserver rootMargin. Example: "0px 0px -10% 0px".',
						'example' => '0px 0px -10% 0px',
						'maxLen'  => 60,
					],
				],

				// Presets for UI only. Runtime continues to consume final values.
				'easing'   => [
					[
						'key'   => 'smooth',
						'label' => 'Smooth (recommended)',
						'value' => 'cubic-bezier(0.22, 1, 0.36, 1)',
						'type'  => 'preset',
					],
					[
						'key'   => 'standard',
						'label' => 'Standard',
						'value' => 'cubic-bezier(0.4, 0, 0.2, 1)',
						'type'  => 'preset',
					],
					[
						'key'   => 'easeOut',
						'label' => 'Ease out',
						'value' => 'ease-out',
						'type'  => 'preset',
					],
					[
						'key'   => 'easeInOut',
						'label' => 'Ease in-out',
						'value' => 'ease-in-out',
						'type'  => 'preset',
					],
					[
						'key'   => 'linear',
						'label' => 'Linear',
						'value' => 'linear',
						'type'  => 'preset',
					],
					[
						'key'   => 'custom',
						'label' => 'Custom…',
						'value' => 'custom',
						'type'  => 'custom',
					],
				],

				'triggers' => [
					[
						'key'        => 'early',
						'label'      => 'Early (start sooner)',
						'threshold'  => 0.10,
						'rootMargin' => '0px 0px -25% 0px',
						'type'       => 'preset',
					],
					[
						'key'        => 'balanced',
						'label'      => 'Balanced (recommended)',
						'threshold'  => 0.15,
						'rootMargin' => '0px 0px -10% 0px',
						'type'       => 'preset',
					],
					[
						'key'        => 'late',
						'label'      => 'Late (start later)',
						'threshold'  => 0.30,
						'rootMargin' => '0px 0px 0px 0px',
						'type'       => 'preset',
					],
					[
						'key'        => 'custom',
						'label'      => 'Custom…',
						'threshold'  => 0.15,
						'rootMargin' => '0px 0px -10% 0px',
						'type'       => 'custom',
					],
				],
			],
		];
	}
}