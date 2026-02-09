<?php
// includes/Schema/UI.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

trait WP_InView_Schema_UI {

	public static function ui_schema(): array {
		if (is_array(self::$cache_ui)) {
			return self::$cache_ui;
		}

		self::$cache_ui = [
			'animation'      => [
				'fields'   => [
					'duration'    => ['min' => 100, 'max' => 6000, 'step' => 50],
					'delay'       => ['min' => 0, 'max' => 5000, 'step' => 50],
					'distance'    => ['min' => 0, 'max' => 200, 'step' => 1],

					'direction'   => [
						'allowed' => ['up', 'down', 'left', 'right'],
						'chips'   => [
							['label' => 'Up', 'value' => 'up'],
							['label' => 'Down', 'value' => 'down'],
							['label' => 'Left', 'value' => 'left'],
							['label' => 'Right', 'value' => 'right'],
						],
					],

					'zoomMode'    => [
						'allowed' => ['in', 'out'],
						'chips'   => [
							['label' => 'Zoom in', 'value' => 'in'],
							['label' => 'Zoom out', 'value' => 'out'],
						],
					],

					'scaleFrom'   => [
						'min'   => 0.05,
						'max'   => 3.0,
						'step'  => 0.01,
						'modes' => [
							'in'  => ['min' => 0.75, 'max' => 0.99],
							'out' => ['min' => 1.01, 'max' => 1.25],
						],
					],

					'rubberMode'  => [
						'allowed' => ['off', 'soft', 'medium', 'hard', 'custom'],
						'chips'   => [
							['label' => 'Off', 'value' => 'off'],
							['label' => 'Soft', 'value' => 'soft'],
							['label' => 'Medium', 'value' => 'medium'],
							['label' => 'Hard', 'value' => 'hard'],
							['label' => 'Custom…', 'value' => 'custom'],
						],
						'help'    => 'Adds an overshoot finish. Use sparingly.',
					],

					'rubberAmp'   => [
						'min'   => 0,
						'max'   => 0.1,
						'step'  => 0.005,
						'chips' => [
							['label' => 'Soft', 'value' => '0.02'],
							['label' => 'Medium', 'value' => '0.035'],
							['label' => 'Hard', 'value' => '0.055'],
						],
					],

					'opacityFrom' => [
						'min'   => 0,
						'max'   => 1,
						'step'  => 0.05,
						'chips' => [
							['label' => 'Invisible start', 'value' => '0'],
							['label' => 'Soft fade', 'value' => '0.2'],
							['label' => 'Half ghost', 'value' => '0.5'],
							['label' => 'Almost there', 'value' => '0.8'],
							['label' => 'Custom…', 'value' => 'custom'],
						],
					],

					'threshold'   => ['min' => 0, 'max' => 1, 'step' => 0.05],

					'rootMargin'  => [
						'help'    => 'Adjusts how early the animation can trigger. Negative bottom starts earlier.',
						'example' => '0px 0px -6% 0px',
						'maxLen'  => 80,
					],
				],

				'speeds'   => [
					['key' => 'fast', 'label' => 'Fast', 'apply' => ['duration' => 450, 'delay' => 0]],
					['key' => 'regular', 'label' => 'Regular', 'apply' => ['duration' => 650, 'delay' => 0]],
					['key' => 'slow', 'label' => 'Slow', 'apply' => ['duration' => 900, 'delay' => 50]],
					['key' => 'custom', 'label' => 'Custom', 'type' => 'custom'],
				],

				'easing'   => [
					['key' => 'smooth', 'label' => 'Smooth', 'value' => 'cubic-bezier(0.22, 1, 0.36, 1)', 'type' => 'preset'],
					['key' => 'standard', 'label' => 'Standard', 'value' => 'cubic-bezier(0.4, 0, 0.2, 1)', 'type' => 'preset'],
					['key' => 'easeOut', 'label' => 'Ease out', 'value' => 'ease-out', 'type' => 'preset'],
					['key' => 'easeIO', 'label' => 'Ease in-out', 'value' => 'ease-in-out', 'type' => 'preset'],
					['key' => 'linear', 'label' => 'Linear', 'value' => 'linear', 'type' => 'preset'],
					['key' => 'custom', 'label' => 'Custom…', 'value' => 'cubic-bezier(0.4, 0, 0.2, 1)', 'type' => 'custom'],
				],

				'triggers' => [
					['key' => 'natural', 'label' => 'Natural', 'desc' => 'Clear entry into viewport, best default.', 'threshold' => 0.15, 'rootMargin' => '0px 0px -6% 0px', 'type' => 'preset'],
					['key' => 'early_bird', 'label' => 'Early bird', 'desc' => 'Starts a bit earlier, feels snappier.', 'threshold' => 0, 'rootMargin' => '0px 0px -2% 0px', 'type' => 'preset'],
					['key' => 'on_focus', 'label' => 'On focus', 'desc' => 'Triggers when it is more in view.', 'threshold' => 0.4, 'rootMargin' => '0px 0px -4% 0px', 'type' => 'preset'],
					['key' => 'just_in_time', 'label' => 'Just in time', 'desc' => 'Triggers exactly on entry, very predictable.', 'threshold' => 0, 'rootMargin' => '0px', 'type' => 'preset'],
					['key' => 'late_entrance', 'label' => 'Late entrance', 'desc' => 'Waits longer, more subtle.', 'threshold' => 0, 'rootMargin' => '0px 0px -8% 0px', 'type' => 'preset'],
					['key' => 'custom', 'label' => 'Custom…', 'desc' => 'Set values manually.', 'threshold' => 0.15, 'rootMargin' => '0px 0px -6% 0px', 'type' => 'custom'],
				],
			],

			'pageTransition' => [
				'fields' => [
					'variant'  => ['allowed' => ['fade', 'slide'], 'default' => 'fade'],
					'duration' => ['min' => 100, 'max' => 4000, 'step' => 50],
					'easing'   => ['default' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
				],
			],
		];

		return self::$cache_ui;
	}
}