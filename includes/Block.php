<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Block {

	public static function register(): void {
		add_action('init', [self::class, 'register_block']);
	}

	public static function register_block(): void {
		$dir = SF_Anim_Helpers::path('blocks/animation');
		if (! file_exists($dir . '/block.json')) {
			return;
		}

		register_block_type($dir);
	}
}