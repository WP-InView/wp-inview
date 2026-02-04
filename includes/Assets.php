<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Assets {

	public static function register(): void {
		add_action('enqueue_block_editor_assets', [self::class, 'enqueue_editor']);
		add_action('wp_enqueue_scripts', [self::class, 'enqueue_frontend']);
	}

	public static function enqueue_editor(): void {
		$asset_file = SF_ANIM_PATH . 'build/index.asset.php';
		if (! file_exists($asset_file)) {
			return;
		}

		$asset = require $asset_file;

		wp_enqueue_script(
			'sf-anim-editor',
			SF_ANIM_URL . 'build/index.js',
			$asset['dependencies'] ?? [],
			$asset['version'] ?? SF_ANIM_VERSION,
			true
		);

		if (file_exists(SF_ANIM_PATH . 'build/editor.css')) {
			wp_enqueue_style('sf-anim-editor', SF_ANIM_URL . 'build/editor.css', [], filemtime(SF_ANIM_PATH . 'build/editor.css'));
		}

		wp_add_inline_script(
			'sf-anim-editor',
			'window.SF_ANIM_GLOBALS=' . wp_json_encode(self::get_globals()) . ';',
			'before'
		);
	}

	public static function enqueue_frontend(): void {
		if (file_exists(SF_ANIM_PATH . 'build/style.css')) {
			wp_enqueue_style('sf-anim', SF_ANIM_URL . 'build/style.css', [], filemtime(SF_ANIM_PATH . 'build/style.css'));
		}

		if (file_exists(SF_ANIM_PATH . 'build/runtime.js')) {
			wp_enqueue_script('sf-anim-runtime', SF_ANIM_URL . 'build/runtime.js', [], SF_ANIM_VERSION, true);
			wp_add_inline_script(
				'sf-anim-runtime',
				'window.SF_ANIM_GLOBALS=' . wp_json_encode(self::get_globals()) . ';',
				'before'
			);
		}
	}

	private static function get_globals(): array {
		$globals             = SF_Anim_Settings::get();
		$globals['ui']       = SF_Anim_Schema::ui_schema();
		$globals['defaults'] = SF_Anim_Schema::defaults();
		return $globals;
	}
}