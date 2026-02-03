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
}