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
			'custom'   => ['label' => 'Custom', 'value' => 'custom'],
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
				'label'      => 'Custom',
				'threshold'  => 0.15,
				'rootMargin' => '0px 0px -10% 0px',
			],
		];
	}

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
						'min'     => 50,
						'max'     => 5000,
						'default' => 650,
					],
					'delay'       => [
						'type'    => 'int',
						'label'   => 'Delay',
						'min'     => 0,
						'max'     => 5000,
						'default' => 0,
					],
					'easing'      => [
						'type'    => 'string',
						'label'   => 'Easing',
						'default' => 'cubic-bezier(0.22, 1, 0.36, 1)',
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
					'once'        => [
						'type'    => 'bool',
						'label'   => 'Animate once',
						'default' => true,
					],
				],
			],

			'fade' => [
				'label'       => 'Fade',
				'description' => 'Opacity-only fade in.',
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
						'min'     => 50,
						'max'     => 5000,
						'default' => 550,
					],
					'delay'       => [
						'type'    => 'int',
						'label'   => 'Delay',
						'min'     => 0,
						'max'     => 5000,
						'default' => 0,
					],
					'easing'      => [
						'type'    => 'string',
						'label'   => 'Easing',
						'default' => 'cubic-bezier(0.22, 1, 0.36, 1)',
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
					'once'        => [
						'type'    => 'bool',
						'label'   => 'Animate once',
						'default' => true,
					],
				],
			],
		];
	}
}