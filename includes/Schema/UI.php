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
				'info'     => [
					'title'            => 'Animation dashboard',
					'desc'             => 'Global settings and presets for in-view animations.',
					'toggleSwitchHelp' => 'Page transitions are unaffected.',

				],
				'fields'   => [
					'once'          => [
						'label' => 'Animate once',
						'help'  => 'If enabled, the animation runs only the first time the element enters the viewport.',
					],

					'triggerPreset' => [
						'label'   => 'Trigger',
						'help'    => 'Pick a trigger profile. Custom lets you set threshold and root margin manually.',
						'allowed' => ['natural', 'early_bird', 'on_focus', 'just_in_time', 'late_entrance', 'custom'],
					],

					'direction'     => [
						'label'   => 'Direction',
						'help'    => 'Where the element comes from.',
						'allowed' => ['up', 'down', 'left', 'right'],
						'chips'   => [
							['label' => 'Up', 'value' => 'up'],
							['label' => 'Down', 'value' => 'down'],
							['label' => 'Left', 'value' => 'left'],
							['label' => 'Right', 'value' => 'right'],
						],
					],

					'distance'      => [
						'label' => 'Distance',
						'help'  => 'How far the element moves (px).',
						'min'   => 0,
						'max'   => 200,
						'step'  => 1,
						'unit'  => 'px',
					],

					'opacityFrom'   => [
						'label'       => 'Opacity from',
						'help'        => 'Pick a start transparency. Custom unlocks manual value.',
						'min'         => 0,
						'max'         => 1,
						'step'        => 0.05,
						'chips'       => [
							['label' => 'Invisible start', 'value' => '0'],
							['label' => 'Soft fade', 'value' => '0.2'],
							['label' => 'Half ghost', 'value' => '0.5'],
							['label' => 'Almost there', 'value' => '0.8'],
							['label' => 'Fully visible', 'value' => '1.0'],
							['label' => 'Custom…', 'value' => 'custom'],
						],
						'placeholder' => '0.35',
						'example'     => '0.35',
					],

					'duration'      => [
						'label' => 'Duration',
						'help'  => 'Animation time (ms).',
						'min'   => 100,
						'max'   => 6000,
						'step'  => 50,
						'unit'  => 'ms',
					],

					'delay'         => [
						'label' => 'Delay',
						'help'  => 'Wait before starting (ms).',
						'min'   => 0,
						'max'   => 5000,
						'step'  => 50,
						'unit'  => 'ms',
					],

					'easing'        => [
						'label'       => 'Easing',
						'help'        => 'Pick a feel. Custom unlocks the curve input.',
						'placeholder' => 'cubic-bezier(0.22, 1, 0.36, 1)',
						'maxLen'      => 120,
					],

					'threshold'     => [
						'label' => 'Trigger threshold',
						'help'  => 'How much needs to be visible (0–1).',
						'min'   => 0,
						'max'   => 1,
						'step'  => 0.05,
					],

					'rootMargin'    => [
						'label'       => 'Root margin',
						'help'        => 'Adjusts how early the animation can trigger. Negative bottom starts earlier.',
						'example'     => '0px 0px -6% 0px',
						'placeholder' => '0px 0px -6% 0px',
						'maxLen'      => 80,
					],

					'zoomMode'      => [
						'label'   => 'Zoom mode',
						'help'    => 'In starts below 1, Out starts above 1. Always ends at 1.',
						'allowed' => ['in', 'out'],
						'chips'   => [
							['label' => 'Zoom in', 'value' => 'in'],
							['label' => 'Zoom out', 'value' => 'out'],
						],
					],

					'scaleFrom'     => [
						'label' => 'Scale start',
						'help'  => 'Shown as percent. Stored as scale. Example: 92% equals 0.92.',
						'min'   => 0.05,
						'max'   => 3.0,
						'step'  => 0.01,
						'modes' => [
							'in'  => ['min' => 0.75, 'max' => 0.99],
							'out' => ['min' => 1.01, 'max' => 1.25],
						],
						'unit'  => '%',
					],

					'rubberMode'    => [
						'label'   => 'Rubber',
						'help'    => 'Adds a small overshoot at the end. Custom unlocks amplitude.',
						'allowed' => ['off', 'soft', 'medium', 'hard', 'custom'],
						'chips'   => [
							['label' => 'Off', 'value' => 'off'],
							['label' => 'Soft', 'value' => 'soft'],
							['label' => 'Medium', 'value' => 'medium'],
							['label' => 'Hard', 'value' => 'hard'],
							['label' => 'Custom…', 'value' => 'custom'],
						],
					],

					'rubberAmp'     => [
						'label'       => 'Rubber amplitude',
						'help'        => 'How strong the overshoot is. Example: 3.5% equals 0.035.',
						'min'         => 0,
						'max'         => 0.1,
						'step'        => 0.005,
						'chips'       => [
							['label' => 'Soft', 'value' => '0.02'],
							['label' => 'Medium', 'value' => '0.035'],
							['label' => 'Hard', 'value' => '0.055'],
						],
						'example'     => '0.035',
						'placeholder' => '0.035',
					],

					'blurFrom'      => [
						'label' => 'Blur from',
						'help'  => 'Start blur strength (px). Ends at 0.',
						'min'   => 0,
						'max'   => 250,
						'step'  => 1,
						'unit'  => 'px',
					],

					'maskVariant'   => [
						'label'   => 'Mask variant',
						'help'    => 'Wipe reveals content in one direction. Radial reveals from center.',
						'allowed' => ['wipe'],
						'maxLen'  => 32,
					],

					'maskDirection' => [
						'label'   => 'Direction',
						'help'    => 'Reveal direction.',
						'allowed' => ["up", "down", "left", "right", "horizontal", "vertical"],
						'maxLen'  => 32,
					],

					'maskFeather'   => [
						'label' => 'Feather',
						'help'  => 'Softness of the mask edge in pixels.',
						'min'   => 0,
						'max'   => 250,
						'step'  => 1,
					],

					'maskInset'     => [
						'label' => 'Inset',
						'help'  => 'How much is hidden at start, in percent.',
						'min'   => 5,
						'max'   => 100,
						'step'  => 1,
					],

				],

				'copy'     => [
					'scaleFromHint' => 'Shown as percent. Stored as scale. Example: 92% equals 0.92.',
					'easingTip'     => 'Tip: if you don\'t know what to pick, choose Smooth.',
					'rubberAmpHint' => 'Example: 3.5% equals 0.035.',
				],

				'speeds'   => [
					['key' => 'fast', 'label' => 'Fast', 'apply' => ['duration' => 450, 'delay' => 0]],
					['key' => 'regular', 'label' => 'Regular', 'apply' => ['duration' => 650, 'delay' => 0]],
					['key' => 'slow', 'label' => 'Slow', 'apply' => ['duration' => 900, 'delay' => 50]],
					['key' => 'custom', 'label' => 'Custom', 'type' => 'custom'],
				],

				'easing'   => [
					['key' => 'smooth', 'label' => 'Smooth', 'value' => 'cubic-bezier(0.12, 1, 0.42, 1)', 'type' => 'preset'],
					['key' => 'standard', 'label' => 'Standard', 'value' => 'cubic-bezier(0.4, 0, 0.2, 1)', 'type' => 'preset'],
					['key' => 'easeOut', 'label' => 'Ease out', 'value' => 'cubic-bezier(0.22, 1, 0.36, 1)', 'type' => 'preset'],
					['key' => 'easeIO', 'label' => 'Ease in-out', 'value' => 'cubic-bezier(0.45, 0, 0.55, 1)', 'type' => 'preset'],
					['key' => 'linear', 'label' => 'Linear', 'value' => 'cubic-bezier(0, 0, 1, 1)', 'type' => 'preset'],
					['key' => 'custom', 'label' => 'Custom…', 'value' => 'cubic-bezier(0.4, 0, 0.2, 1)', 'type' => 'custom'],
				],

				'triggers' => [
					[
						'key'        => 'natural',
						'label'      => 'Natural',
						'desc'       => 'Clear entry into viewport, best default.',
						'threshold'  => 0.15,
						'rootMargin' => '0px 0px -6% 0px',
						'type'       => 'preset',
					],
					[
						'key'        => 'early_bird',
						'label'      => 'Early bird',
						'desc'       => 'Starts a bit earlier, feels snappier.',
						'threshold'  => 0,
						'rootMargin' => '0px 0px -2% 0px',
						'type'       => 'preset',
					],
					[
						'key'        => 'on_focus',
						'label'      => 'On focus',
						'desc'       => 'Triggers when it is more in view.',
						'threshold'  => 0.4,
						'rootMargin' => '0px 0px -4% 0px',
						'type'       => 'preset',
					],
					[
						'key'        => 'just_in_time',
						'label'      => 'Just in time',
						'desc'       => 'Triggers exactly on entry, very predictable.',
						'threshold'  => 0,
						'rootMargin' => '0px',
						'type'       => 'preset',
					],
					[
						'key'        => 'late_entrance',
						'label'      => 'Late entrance',
						'desc'       => 'Waits longer, more subtle.',
						'threshold'  => 0,
						'rootMargin' => '0px 0px -8% 0px',
						'type'       => 'preset',
					],
					[
						'key'        => 'custom',
						'label'      => 'Custom…',
						'desc'       => 'Set values manually.',
						'threshold'  => 0.15,
						'rootMargin' => '0px 0px -6% 0px',
						'type'       => 'custom',
					],
				],

				'cascade'  => [
					'fields' => [
						'selector' => [
							'label'   => 'Child selector',
							'help'    => 'Selects which direct children are animated during cascade.',
							'example' => '> *',
							'maxLen'  => 120,
						],
						'limit'    => [
							'label' => 'Limit',
							'help'  => 'Maximum number of children to animate.',
							'min'   => 1,
							'max'   => 200,
							'step'  => 1,
						],
						'mode'     => [
							'label'   => 'Step mode',
							'help'    => 'Use the block delay as step, or set a fixed step value.',
							'allowed' => ['useDelay', 'fixed'],
						],
						'step'     => [
							'label' => 'Fixed step',
							'help'  => 'Used only when Step mode is Fixed.',
							'min'   => 0,
							'max'   => 2000,
							'step'  => 10,
						],
					],
				],
			],

			'pageTransition' => [

				'info'    => [
					'title'            => 'Page Transition',
					'desc'             => 'Your visitors will experience seamless navigation
                                 similar to modern single-page applications.',
					'enableLabel'      => 'Enable page transitions',
					'toggleSwitchHelp' => 'Smooth animated transitions between pages.',
					'activeLabel'      => 'Transition effect',
					'activeLabelHelp'  => 'Choose the animation style for page transitions.',
				],
				'fields'  => [

					'activeVariant'  => [
						'label'   => 'Active transition',
						'help'    => 'Choose which transition effect to use.',
						'allowed' => ['fade', 'blur', 'curtain'],
						'chips'   => [
							['label' => 'Fade', 'value' => 'fade'],
							['label' => 'Blur', 'value' => 'blur'],
							['label' => 'Curtain', 'value' => 'curtain'],
						],
					],
					'duration'       => [
						'label' => 'Duration',
						'help'  => 'Transition time in milliseconds.',
						'min'   => 100,
						'max'   => 2000,
						'step'  => 50,
						'unit'  => 'ms',
					],
					'easing'         => [
						'label'       => 'Easing',
						'help'        => 'Choose the timing function or enter custom cubic-bezier.',
						'placeholder' => 'cubic-bezier(0.22, 1, 0.36, 1)',
						'maxLen'      => 120,
					],
					'overlayColor'   => [
						'label'       => 'Overlay color',
						'help'        => 'Color of the transition overlay.',
						'placeholder' => '#ffffff',
						'maxLen'      => 9,
					],
					'overlayOpacity' => [
						'label' => 'Overlay opacity',
						'help'  => 'Opacity of the overlay (0-1).',
						'min'   => 0,
						'max'   => 1,
						'step'  => 0.05,
					],
					'blurAmount'     => [
						'label' => 'Blur amount',
						'help'  => 'Blur intensity in pixels (for blur variant).',
						'min'   => 0,
						'max'   => 500,
						'step'  => 1,
						'unit'  => 'px',
					],
					'direction'      => [
						'label'   => 'Curtain direction',
						'help'    => 'Direction the curtain slides from.',
						'allowed' => ['left', 'right', 'top', 'bottom', 'center'],
						'chips'   => [
							['label' => 'Left', 'value' => 'left'],
							['label' => 'Right', 'value' => 'right'],
							['label' => 'Top', 'value' => 'top'],
							['label' => 'Bottom', 'value' => 'bottom'],
							['label' => 'Center', 'value' => 'center'],
						],
					],
					'splitMode'      => [
						'label' => 'Split mode',
						'help'  => 'Divide curtain into two panels from center.',
					],
				],

				'easing'  => [
					['key' => 'smooth', 'label' => 'Smooth', 'value' => 'cubic-bezier(0.12, 1, 0.42, 1)', 'type' => 'preset'],
					['key' => 'standard', 'label' => 'Standard', 'value' => 'cubic-bezier(0.4, 0, 0.2, 1)', 'type' => 'preset'],
					['key' => 'easeOut', 'label' => 'Ease out', 'value' => 'cubic-bezier(0.22, 1, 0.36, 1)', 'type' => 'preset'],
					['key' => 'easeIO', 'label' => 'Ease in-out', 'value' => 'cubic-bezier(0.45, 0, 0.55, 1)', 'type' => 'preset'],
					['key' => 'linear', 'label' => 'Linear', 'value' => 'cubic-bezier(0, 0, 1, 1)', 'type' => 'preset'],
					['key' => 'custom', 'label' => 'Custom…', 'value' => 'cubic-bezier(0.4, 0, 0.2, 1)', 'type' => 'custom'],
				],

				'colors'  => [
					['label' => 'White', 'value' => '#ffffff'],
					['label' => 'Black', 'value' => '#000000'],
					['label' => 'Custom…', 'value' => 'custom'],
				],

				'opacity' => [
					['label' => 'Transparent', 'value' => '0'],
					['label' => 'Light', 'value' => '0.5'],
					['label' => 'Medium', 'value' => '0.8'],
					['label' => 'Solid', 'value' => '1'],
					['label' => 'Custom…', 'value' => 'custom'],
				],
			],
		];

		self::inject_trigger_preset_chips();

		return self::$cache_ui;
	}

	private static function inject_trigger_preset_chips(): void {
		$triggers = self::$cache_ui['animation']['triggers'] ?? [];
		if (! is_array($triggers)) {
			return;
		}

		$chips = [];
		foreach ($triggers as $row) {
			if (! is_array($row)) {
				continue;
			}
			$key   = isset($row['key']) ? (string) $row['key'] : '';
			$label = isset($row['label']) ? (string) $row['label'] : '';
			if ($key === '' || $label === '') {
				continue;
			}
			$chips[] = ['label' => $label, 'value' => $key];
		}

		if ($chips) {
			self::$cache_ui['animation']['fields']['triggerPreset']['chips'] = $chips;
		}
	}
}