<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Assets {

	public static function register(): void {
		add_action('enqueue_block_editor_assets', [self::class, 'enqueue_editor']);
		add_action('wp_enqueue_scripts', [self::class, 'enqueue_frontend']);
		add_action('admin_enqueue_scripts', [self::class, 'enqueue_admin']);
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

		$editor_css = SF_ANIM_PATH . 'build/editor.css';
		if (file_exists($editor_css)) {
			wp_enqueue_style(
				'sf-anim-editor',
				SF_ANIM_URL . 'build/editor.css',
				[],
				filemtime($editor_css)
			);
		}

		wp_add_inline_script(
			'sf-anim-editor',
			'window.SF_ANIM_GLOBALS = ' . wp_json_encode(self::get_globals()) . ';',
			'before'
		);
	}

	public static function enqueue_frontend(): void {
		$style_css = SF_ANIM_PATH . 'build/style.css';
		if (file_exists($style_css)) {
			wp_enqueue_style(
				'sf-anim',
				SF_ANIM_URL . 'build/style.css',
				[],
				filemtime($style_css)
			);
		}

		$runtime_js = SF_ANIM_PATH . 'build/runtime.js';
		if (file_exists($runtime_js)) {
			wp_enqueue_script(
				'sf-anim-runtime',
				SF_ANIM_URL . 'build/runtime.js',
				[],
				SF_ANIM_VERSION,
				true
			);

			wp_add_inline_script(
				'sf-anim-runtime',
				'window.SF_ANIM_GLOBALS = ' . wp_json_encode(self::get_globals()) . ';',
				'before'
			);
		}
	}

	public static function enqueue_admin(string $hook): void {
		// Debug: sprawdź w debug.log jaki jest hook tej strony
		if (defined('WP_DEBUG') && WP_DEBUG) {
			error_log('[SF Animation] admin hook: ' . $hook);
		}

		// slug z add_options_page(..., 'sf-animation', ...) powinien dać:
		// settings_page_sf-animation
		if ($hook !== 'settings_page_sf-animation') {
			return;
		}

		// Najpierw próbujemy assets/css/admin.css
		wp_enqueue_style(
			'sf-anim-admin',
			SF_ANIM_URL . 'assets/css/admin/admin.css',
			[],
			SF_ANIM_VERSION
		);

		// Fallback, jeśli kiedyś trzymasz w build/
		wp_enqueue_style(
			'sf-anim-admin-build',
			SF_ANIM_URL . 'build/admin.css',
			[],
			SF_ANIM_VERSION
		);

		// Panel JS
		wp_enqueue_script(
			'sf-anim-admin-panel',
			SF_ANIM_URL . 'assets/js/admin/panel.js',
			[],
			SF_ANIM_VERSION,
			true
		);
	}

	private static function get_globals(): array {
		if (! class_exists('SF_Anim_Settings')) {
			return [];
		}
		if (method_exists('SF_Anim_Settings', 'get')) {
			$g = SF_Anim_Settings::get();
			return is_array($g) ? $g : [];
		}
		if (method_exists('SF_Anim_Settings', 'get_settings')) {
			$g = SF_Anim_Settings::get_settings();
			return is_array($g) ? $g : [];
		}
		return [];
	}
}