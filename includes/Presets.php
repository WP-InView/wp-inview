<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Presets {

	public static function easing_options(): array {
		return [
			'smooth'   => ['label' => 'Smooth (recommended)', 'value' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
			'standard' => ['label' => 'Standard', 'value' => 'cubic-bezier(0.4, 0, 0.2, 1)'],
			'easeOut'  => ['label' => 'Ease out', 'value' => 'ease-out'],
			'easeIO'   => ['label' => 'Ease in-out', 'value' => 'ease-in-out'],
			'linear'   => ['label' => 'Linear', 'value' => 'linear'],
			'custom'   => ['label' => 'Custom…', 'value' => 'custom'],
		];
	}

	public static function trigger_presets(): array {
		return [
			'early'    => [
				'label'      => 'Early (start sooner)',
				'threshold'  => 0.10,
				'rootMargin' => '0px 0px -25% 0px',
			],
			'balanced' => [
				'label'      => 'Balanced (recommended)',
				'threshold'  => 0.15,
				'rootMargin' => '0px 0px -10% 0px',
			],
			'late'     => [
				'label'      => 'Late (start later)',
				'threshold'  => 0.30,
				'rootMargin' => '0px 0px 0px 0px',
			],
			'custom'   => [
				'label'      => 'Custom…',
				'threshold'  => 0.15,
				'rootMargin' => '0px 0px -10% 0px',
			],
		];
	}

	/**
	 * Sidebar/Admin UI schema.
	 * Single source of truth for:
	 * - easing presets
	 * - trigger presets
	 * - field ranges/steps and UX defaults
	 */
	public static function ui_schema(): array {
		$easing = [];
		foreach (self::easing_options() as $key => $row) {
			$easing[] = [
				'key'   => (string) $key,
				'label' => (string) ($row['label'] ?? $key),
				'value' => (string) ($row['value'] ?? ''),
				'type'  => $key === 'custom' ? 'custom' : 'preset',
			];
		}

		$triggers = [];
		foreach (self::trigger_presets() as $key => $row) {
			$triggers[] = [
				'key'        => (string) $key,
				'label'      => (string) ($row['label'] ?? $key),
				'threshold'  => (float) ($row['threshold'] ?? 0.15),
				'rootMargin' => (string) ($row['rootMargin'] ?? '0px 0px -10% 0px'),
				'type'       => $key === 'custom' ? 'custom' : 'preset',
			];
		}

		return [
			'animation' => [
				'easing'   => $easing,
				'triggers' => $triggers,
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
						'help'    => 'CSS margin string applied to IntersectionObserver rootMargin.',
						'example' => '0px 0px -10% 0px',
						'maxLen'  => 60,
					],
				],
			],
		];
	}

	// Keep your existing registry() below (unchanged).
	public static function registry(): array {
		return [
			'move' => [
				'label'       => 'Move',
				'description' => 'Slide with optional fade-in.',
				'fields'      => [
					'direction'   => [
						'type'    => 'select',
						'label'   => 'Direction',
						'options' => [
							'up'    => 'Up',
							'down'  => 'Down',
							'left'  => 'Left',
							'right' => 'Right',
						],
						'default' => 'up',
					],
					'distance'    => [
						'type'    => 'int',
						'label'   => 'Distance',
						'min'     => 0,
						'max'     => 200,
						'default' => 24,
					],
					'opacityFrom' => [
						'type'    => 'float',
						'label'   => 'Opacity from',
						'min'     => 0,
						'max'     => 1,
						'step'    => 0.05,
						'default' => 0,
					],
					'duration'    => [
						'type'    => 'int',
						'label'   => 'Duration',
						'min'     => 100,
						'max'     => 5000,
						'step'    => 50,
						'default' => 650,
					],
					'delay'       => [
						'type'    => 'int',
						'label'   => 'Delay',
						'min'     => 0,
						'max'     => 5000,
						'step'    => 50,
						'default' => 0,
					],
					'easing'      => [
						'type'    => 'string',
						'label'   => 'Easing',
						'default' => 'cubic-bezier(0.22, 1, 0.36, 1)',
					],
					'once'        => [
						'type'    => 'bool',
						'label'   => 'Animate once',
						'default' => true,
					],
					'threshold'   => [
						'type'    => 'float',
						'label'   => 'Threshold',
						'min'     => 0,
						'max'     => 1,
						'step'    => 0.05,
						'default' => 0.15,
					],
					'rootMargin'  => [
						'type'    => 'string',
						'label'   => 'Root margin',
						'default' => '0px 0px -10% 0px',
					],
				],
			],
			'fade' => [
				'label'       => 'Fade',
				'description' => 'Opacity only. No movement.',
				'fields'      => [
					'opacityFrom' => [
						'type'    => 'float',
						'label'   => 'Opacity from',
						'min'     => 0,
						'max'     => 1,
						'step'    => 0.05,
						'default' => 0,
					],
					'duration'    => [
						'type'    => 'int',
						'label'   => 'Duration',
						'min'     => 100,
						'max'     => 5000,
						'step'    => 50,
						'default' => 650,
					],
					'delay'       => [
						'type'    => 'int',
						'label'   => 'Delay',
						'min'     => 0,
						'max'     => 5000,
						'step'    => 50,
						'default' => 0,
					],
					'easing'      => [
						'type'    => 'string',
						'label'   => 'Easing',
						'default' => 'cubic-bezier(0.22, 1, 0.36, 1)',
					],
					'once'        => [
						'type'    => 'bool',
						'label'   => 'Animate once',
						'default' => true,
					],
					'threshold'   => [
						'type'    => 'float',
						'label'   => 'Threshold',
						'min'     => 0,
						'max'     => 1,
						'step'    => 0.05,
						'default' => 0.15,
					],
					'rootMargin'  => [
						'type'    => 'string',
						'label'   => 'Root margin',
						'default' => '0px 0px -10% 0px',
					],
				],
			],
		];
	}
}