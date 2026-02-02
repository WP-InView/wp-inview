<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Assets {

	public const HANDLE_RUNTIME = 'sf-anim-runtime';
	public const HANDLE_STYLE   = 'sf-anim-style';

	public const HANDLE_EDITOR_SCRIPT = 'sf-anim-editor-script';
	public const HANDLE_EDITOR_STYLE  = 'sf-anim-editor-style';

	public static function register(): void {
		add_action('wp_enqueue_scripts', [self::class, 'register_frontend_assets']);
		add_action('enqueue_block_editor_assets', [self::class, 'enqueue_editor_assets']);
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

	public static function enqueue_editor_assets(): void {
		$editor_js    = 'build/index.js';
		$editor_asset = 'build/index.asset.php';
		$editor_css   = 'build/editor.css';

		if (SF_Anim_Helpers::file_exists($editor_js)) {
			$deps = [];
			$ver  = filemtime(SF_Anim_Helpers::path($editor_js));

			if (SF_Anim_Helpers::file_exists($editor_asset)) {
				$asset = include SF_Anim_Helpers::path($editor_asset);
				if (is_array($asset)) {
					$deps = $asset['dependencies'] ?? [];
					$ver  = $asset['version'] ?? $ver;
				}
			}

			wp_register_script(
				self::HANDLE_EDITOR_SCRIPT,
				SF_Anim_Helpers::url($editor_js),
				$deps,
				$ver,
				true
			);

			wp_enqueue_script(self::HANDLE_EDITOR_SCRIPT);
		}

		if (SF_Anim_Helpers::file_exists($editor_css)) {
			wp_register_style(
				self::HANDLE_EDITOR_STYLE,
				SF_Anim_Helpers::url($editor_css),
				[],
				filemtime(SF_Anim_Helpers::path($editor_css))
			);

			wp_enqueue_style(self::HANDLE_EDITOR_STYLE);
		}
	}

	private static function globals(): array {
		return [
			'version'        => SF_ANIM_VERSION,
			'animation'      => SF_Anim_Defaults::animation(),
			'pageTransition' => SF_Anim_Defaults::page_transition(),
		];
	}
}