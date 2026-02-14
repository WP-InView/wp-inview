<?php
// includes/Schema/Registry.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

trait WP_InView_Schema_Registry {

	public static function presets_registry(): array {
		if (is_array(self::$cache_registry)) {
			return self::$cache_registry;
		}

		// NOTE: triggerPreset is a UI helper field used to override threshold/rootMargin
		// during normalization. It must be present in registry, otherwise sanitize drops it.
		self::$cache_registry = [
			'move' => [
				'label'       => 'Move',
				'description' => 'Move + fade-in (directional translate).',
				'order'       => 10,
				'fields'      => [
					'once'          => [
						'type'    => 'bool',
						'default' => true,
						'group'   => 'base',
					],
					'triggerPreset' => [
						'type'    => 'string',
						'default' => 'natural',
						'group'   => 'trigger',
					],

					'direction'     => [
						'type'    => 'string',
						'default' => 'up',
						'group'   => 'motion',
					],
					'distance'      => [
						'type'    => 'int',
						'default' => 24,
						'group'   => 'motion',
					],

					'opacityFrom'   => [
						'type'    => 'float',
						'default' => 0,
						'group'   => 'timing',
					],
					'duration'      => [
						'type'    => 'int',
						'default' => 650,
						'group'   => 'timing',
					],
					'delay'         => [
						'type'    => 'int',
						'default' => 0,
						'group'   => 'timing',
					],
					'easing'        => [
						'type'    => 'string',
						'default' => 'cubic-bezier(0.22, 1, 0.36, 1)',
						'group'   => 'timing',
					],

					'threshold'     => [
						'type'    => 'float',
						'default' => 0.15,
						'group'   => 'trigger',
					],
					'rootMargin'    => [
						'type'    => 'string',
						'default' => '0px 0px -6% 0px',
						'group'   => 'trigger',
					],
				],
			],

			'fade' => [
				'label'       => 'Fade',
				'description' => 'Fade-in only (no translate).',
				'order'       => 20,
				'fields'      => [
					'once'          => [
						'type'    => 'bool',
						'default' => true,
						'group'   => 'base',
					],
					'triggerPreset' => [
						'type'    => 'string',
						'default' => 'natural',
						'group'   => 'trigger',
					],

					'opacityFrom'   => [
						'type'    => 'float',
						'default' => 0,
						'group'   => 'timing',
					],
					'duration'      => [
						'type'    => 'int',
						'default' => 650,
						'group'   => 'timing',
					],
					'delay'         => [
						'type'    => 'int',
						'default' => 0,
						'group'   => 'timing',
					],
					'easing'        => [
						'type'    => 'string',
						'default' => 'cubic-bezier(0.22, 1, 0.36, 1)',
						'group'   => 'timing',
					],

					'threshold'     => [
						'type'    => 'float',
						'default' => 0.15,
						'group'   => 'trigger',
					],
					'rootMargin'    => [
						'type'    => 'string',
						'default' => '0px 0px -6% 0px',
						'group'   => 'trigger',
					],
				],
			],

			'zoom' => [
				'label'       => 'Zoom',
				'description' => 'Zoom + fade-in with optional rubber finish.',
				'order'       => 30,
				'fields'      => [
					'once'          => [
						'type'    => 'bool',
						'default' => true,
						'group'   => 'base',
					],
					'triggerPreset' => [
						'type'    => 'string',
						'default' => 'natural',
						'group'   => 'trigger',
					],

					'zoomMode'      => [
						'type'    => 'string',
						'default' => 'in',
						'group'   => 'zoom',
					],
					'scaleFrom'     => [
						'type'    => 'float',
						'default' => 0.95,
						'group'   => 'zoom',
					],

					'rubberMode'    => [
						'type'    => 'string',
						'default' => 'off',
						'group'   => 'rubber',
					],
					'rubberAmp'     => [
						'type'    => 'float',
						'default' => 0.035,
						'group'   => 'rubber',
					],
					'rubber'        => [
						'type'    => 'bool',
						'default' => false,
						'group'   => 'rubber',
					],

					'opacityFrom'   => [
						'type'    => 'float',
						'default' => 0,
						'group'   => 'timing',
					],
					'duration'      => [
						'type'    => 'int',
						'default' => 650,
						'group'   => 'timing',
					],
					'delay'         => [
						'type'    => 'int',
						'default' => 0,
						'group'   => 'timing',
					],
					'easing'        => [
						'type'    => 'string',
						'default' => 'cubic-bezier(0.22, 1, 0.36, 1)',
						'group'   => 'timing',
					],

					'threshold'     => [
						'type'    => 'float',
						'default' => 0.15,
						'group'   => 'trigger',
					],
					'rootMargin'    => [
						'type'    => 'string',
						'default' => '0px 0px -6% 0px',
						'group'   => 'trigger',
					],
				],
			],
			'blur' => [
				'label'       => 'Blur',
				'description' => 'Blur description goes here.',
				'order'       => 20,
				'fields'      => [
					'once'          => [
						'type'    => 'bool',
						'default' => true,
						'group'   => 'base',
					],
					'blurFrom'      => [
						'type'    => 'float',
						'default' => 10,
					],
					'triggerPreset' => [
						'type'    => 'string',
						'default' => 'natural',
						'group'   => 'trigger',
					],

					'opacityFrom'   => [
						'type'    => 'float',
						'default' => 0,
						'group'   => 'timing',
					],
					'duration'      => [
						'type'    => 'int',
						'default' => 650,
						'group'   => 'timing',
					],
					'delay'         => [
						'type'    => 'int',
						'default' => 0,
						'group'   => 'timing',
					],
					'easing'        => [
						'type'    => 'string',
						'default' => 'cubic-bezier(0.22, 1, 0.36, 1)',
						'group'   => 'timing',
					],

					'threshold'     => [
						'type'    => 'float',
						'default' => 0.15,
						'group'   => 'trigger',
					],
					'rootMargin'    => [
						'type'    => 'string',
						'default' => '0px 0px -6% 0px',
						'group'   => 'trigger',
					],
				],
			], 'mask' => [
				'label'       => 'Mask reveal',
				'description' => 'Reveals content using a CSS mask. Looks modern and clean.',
				'fields'      => [
					// common
					'once'          => ['type' => 'bool', 'default' => true],
					'opacityFrom'   => ['type' => 'float', 'default' => 0],
					'duration'      => ['type' => 'int', 'default' => 650],
					'delay'         => ['type' => 'int', 'default' => 0],
					'easing'        => ['type' => 'string', 'default' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
					'triggerPreset' => ['type' => 'string', 'default' => 'natural'],
					'threshold'     => ['type' => 'float', 'default' => 0.15],
					'rootMargin'    => ['type' => 'string', 'default' => '0px 0px -6% 0px'],

					// mask specific
					'maskVariant'   => ['type' => 'string', 'default' => 'wipe'],
					'maskDirection' => ['type' => 'string', 'default' => 'up'],
					'maskFeather'   => ['type' => 'int', 'default' => 24],
					'maskInset'     => ['type' => 'int', 'default' => 20],
				],
			],

		];

		return self::$cache_registry;
	}
}