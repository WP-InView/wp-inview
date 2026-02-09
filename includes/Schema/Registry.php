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

		self::$cache_registry = [
			'move' => [
				'description' => 'Move + fade-in (directional translate).',
				'fields'      => [
					'once'        => ['type' => 'bool', 'default' => true],
					'direction'   => ['type' => 'string', 'default' => 'up'],
					'distance'    => ['type' => 'int', 'default' => 24],
					'opacityFrom' => ['type' => 'float', 'default' => 0],
					'duration'    => ['type' => 'int', 'default' => 650],
					'delay'       => ['type' => 'int', 'default' => 0],
					'easing'      => ['type' => 'string', 'default' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
					'threshold'   => ['type' => 'float', 'default' => 0.15],
					'rootMargin'  => ['type' => 'string', 'default' => '0px 0px -6% 0px'],
				],
			],
			'fade' => [
				'description' => 'Fade-in only (no translate).',
				'fields'      => [
					'once'        => ['type' => 'bool', 'default' => true],
					'opacityFrom' => ['type' => 'float', 'default' => 0],
					'duration'    => ['type' => 'int', 'default' => 650],
					'delay'       => ['type' => 'int', 'default' => 0],
					'easing'      => ['type' => 'string', 'default' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
					'threshold'   => ['type' => 'float', 'default' => 0.15],
					'rootMargin'  => ['type' => 'string', 'default' => '0px 0px -6% 0px'],
				],
			],
			'zoom' => [
				'description' => 'Zoom + fade-in with optional rubber finish.',
				'fields'      => [
					'once'        => ['type' => 'bool', 'default' => true],
					'zoomMode'    => ['type' => 'string', 'default' => 'in'],
					'scaleFrom'   => ['type' => 'float', 'default' => 0.95],
					'rubberMode'  => ['type' => 'string', 'default' => 'off'],
					'rubberAmp'   => ['type' => 'float', 'default' => 0.035],
					'rubber'      => ['type' => 'bool', 'default' => false],
					'opacityFrom' => ['type' => 'float', 'default' => 0],
					'duration'    => ['type' => 'int', 'default' => 650],
					'delay'       => ['type' => 'int', 'default' => 0],
					'easing'      => ['type' => 'string', 'default' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
					'threshold'   => ['type' => 'float', 'default' => 0.15],
					'rootMargin'  => ['type' => 'string', 'default' => '0px 0px -6% 0px'],
				],
			],
		];

		return self::$cache_registry;
	}
}