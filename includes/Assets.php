<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Assets {

	public const HANDLE_RUNTIME = 'sf-anim-runtime';
	public const HANDLE_STYLE   = 'sf-anim-style';
	public const HANDLE_EDITOR  = 'sf-anim-editor';

	public static function register(): void {
		add_action('wp_enqueue_scripts', [self::class, 'register_frontend_assets']);
		add_action('enqueue_block_editor_assets', [self::class, 'register_editor_assets']);
	}

	public static function register_frontend_assets(): void {
		$runtime = 'build/runtime.js';
		$style   = 'build/style.css';

		if (SF_Anim_Helpers::file_exists($runtime)) {
			wp_register_script(
				self::HANDLE_RUNTIME,
				SF_Anim_Helpers::url($runtime),
				[],
				filemtime(SF_Anim_Helpers::path($runtime)),
				true
			);

			wp_add_inline_script(
				self::HANDLE_RUNTIME,
				'window.SF_ANIM_GLOBALS = ' . wp_json_encode(self::globals()) . ';',
				'before'
			);
		}

		if (SF_Anim_Helpers::file_exists($style)) {
			wp_register_style(
				self::HANDLE_STYLE,
				SF_Anim_Helpers::url($style),
				[],
				filemtime(SF_Anim_Helpers::path($style))
			);
		}
	}

	public static function register_editor_assets(): void {
		$editor = 'build/editor.css';
		if (! SF_Anim_Helpers::file_exists($editor)) {
			return;
		}

		wp_register_style(
			self::HANDLE_EDITOR,
			SF_Anim_Helpers::url($editor),
			[],
			filemtime(SF_Anim_Helpers::path($editor))
		);
	}

	private static function globals(): array {
		return [
			'version'        => SF_ANIM_VERSION,
			'animation'      => SF_Anim_Defaults::animation(),
			'pageTransition' => SF_Anim_Defaults::page_transition(),
		];
	}
}