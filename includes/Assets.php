<?php
if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Assets {

	public static function register(): void {
		add_action('enqueue_block_editor_assets', [self::class, 'enqueue_editor']);
		add_action('wp_enqueue_scripts', [self::class, 'enqueue_frontend']);
	}

	public static function enqueue_editor(): void {
		$asset_file = WP_INVIEW_DIR . 'build/index.asset.php';
		if (! file_exists($asset_file)) {
			return;
		}

		$asset = require $asset_file;

		wp_enqueue_script(
			'wp-inview-editor',
			WP_INVIEW_URL . 'build/index.js',
			$asset['dependencies'] ?? [],
			$asset['version'] ?? WP_INVIEW_VERSION,
			true
		);

		if (file_exists(WP_INVIEW_DIR . 'build/editor.css')) {
			wp_enqueue_style('wp-inview-editor', WP_INVIEW_URL . 'build/editor.css', [], filemtime(WP_INVIEW_DIR . 'build/editor.css'));
		}

		wp_add_inline_script(
			'wp-inview-editor',
			'window.WP_INVIEW_GLOBALS=' . wp_json_encode(self::get_globals()) . ';',
			'before'
		);
	}

	public static function enqueue_frontend(): void {
		if (file_exists(WP_INVIEW_DIR . 'build/style.css')) {
			wp_enqueue_style('wp-inview', WP_INVIEW_URL . 'build/style.css', [], filemtime(WP_INVIEW_DIR . 'build/style.css'));
		}

		if (file_exists(WP_INVIEW_DIR . 'build/runtime.js')) {
			wp_enqueue_script('wp-inview-runtime', WP_INVIEW_URL . 'build/runtime.js', [], WP_INVIEW_VERSION, true);
			wp_add_inline_script(
				'wp-inview-runtime',
				'window.WP_INVIEW_GLOBALS=' . wp_json_encode(self::get_globals()) . ';',
				'before'
			);
		}
	}

	private static function get_globals(): array {
		$globals             = WP_InView_Settings::get();
		$globals['ui']       = WP_InView_Schema::ui_schema();
		$globals['defaults'] = WP_InView_Schema::defaults();
		return $globals;
	}
}