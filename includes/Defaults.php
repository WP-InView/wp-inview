<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Defaults {

	public static function get_defaults(): array {
		if (class_exists('SF_Anim_Schema')) {
			return SF_Anim_Schema::defaults();
		}

		// Fallback (should never happen)
		return [
			'animation' => [
				'presets' => [
					'move' => [
						'once'             => true,
						'direction'        => 'up',
						'distance'         => 24,
						'opacityFrom'      => 0,
						'duration'         => 650,
						'delay'            => 0,
						'easing'           => 'cubic-bezier(0.22, 1, 0.36, 1)',
						'threshold'        => 0.15,
						'rootMargin'       => '0px 0px -10% 0px',
						'extendedDuration' => false,
					],
					'fade' => [
						'once'             => true,
						'opacityFrom'      => 0,
						'duration'         => 650,
						'delay'            => 0,
						'easing'           => 'cubic-bezier(0.22, 1, 0.36, 1)',
						'threshold'        => 0.15,
						'rootMargin'       => '0px 0px -10% 0px',
						'extendedDuration' => false,
					],
				],
			],
		];
	}
}