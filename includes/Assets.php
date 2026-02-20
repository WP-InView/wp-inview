<?php
// includes/Assets.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Assets {

	/** @var array<string,mixed>|null */
	private static $globals_cache = null;

	/**
	 * Must match runtime key.
	 */
	private const PAGE_TRANSITION_STORAGE_KEY = 'wp_inview_page_transition_v1';

	/**
	 * Must match runtime overlay id.
	 */
	private const PAGE_TRANSITION_OVERLAY_ID = 'wp-inview-pt-overlay';

	public static function register(): void {
		add_action('enqueue_block_editor_assets', [self::class, 'enqueue_editor']);
		add_action('wp_enqueue_scripts', [self::class, 'enqueue_frontend']);

		// Earliest possible in head.
		add_action('wp_head', [self::class, 'output_page_transition_bootstrap'], 0);

		// Fallback for templates missing wp_head().
		add_action('wp_body_open', [self::class, 'output_page_transition_bootstrap'], 0);
	}

	/**
	 * Early bootstrap to prevent intro flicker.
	 * Locks body visibility when sessionStorage contains intro payload.
	 * Does NOT create the overlay — that is done by runtime JS after body exists.
	 */private static function read_inline_asset(string $path, string $type): string {
		if (! file_exists($path)) {
			WP_InView_Debug::warn("Missing inline {$type}", ['path' => $path]);
			return '';
		}

		$contents = file_get_contents($path);
		if (! is_string($contents) || $contents === '') {
			WP_InView_Debug::warn("Empty inline {$type}", ['path' => $path]);
			return '';
		}

		// Minimal sanity checks
		if ($type === 'css') {
			// Prevent accidental </style>
			if (stripos($contents, '</style') !== false) {
				WP_InView_Debug::warn('Inline CSS contains </style>', ['path' => $path]);
				return '';
			}
			return $contents;
		}

		if ($type === 'js') {
			// Prevent accidental </script>
			if (stripos($contents, '</script') !== false) {
				WP_InView_Debug::warn('Inline JS contains </script>', ['path' => $path]);
				return '';
			}
			// Optional: strip BOM
			$contents = preg_replace('/^\xEF\xBB\xBF/', '', $contents);
			return $contents;
		}

		return '';
	}
	public static function output_page_transition_bootstrap(): void {
		static $printed = false;
		if ($printed) {return;}
		$printed = true;

		$settings = class_exists('WP_InView_Settings') && method_exists('WP_InView_Settings', 'get')
			? (array) WP_InView_Settings::get()
			: [];

		$page_transition = isset($settings['pageTransition']) && is_array($settings['pageTransition']) ? $settings['pageTransition'] : [];
		$enabled         = (bool) ($page_transition['enabled'] ?? false);
		if (! $enabled) {return;}

		$css = self::read_inline_asset(WP_INVIEW_DIR . 'assets/css/bootstrap/__page-transition-bootstrap.css', 'css');
		if ($css !== '') {
			echo '<style id="wp-inview-pt-pre">' . $css . '</style>' . "\n";
		}

		// 2) Config inline (tiny, no long strings)
		$config = [
			'storageKey' => self::PAGE_TRANSITION_STORAGE_KEY,
			'className'  => 'wp-inview-pt-pre',
			'cssVarBg'   => '--wp-inview-pt-pre-bg',
			'fallbackMs' => 4000,
			'defaultBg'  => '#ffffff',
		];

		echo '<script>window.WP_INVIEW_PT_BOOTSTRAP_CONFIG=' . wp_json_encode($config) . ';</script>' . "\n";

		// 3) JS from file
		$js = self::read_inline_asset(WP_INVIEW_DIR . 'assets/js/bootstrap/__page-transition-bootstrap.js', 'js');
		if ($js !== '') {
			echo '<script>' . $js . '</script>' . "\n";
		}
	}
	public static function enqueue_editor(): void {
		$asset_file = WP_INVIEW_DIR . 'build/index.asset.php';

		if (! WP_InView_Debug::verify_file($asset_file, 'build asset manifest')) {
			if (WP_InView_Debug::is_development()) {
				return;
			}
		}

		$asset = require $asset_file;

		$deps    = isset($asset['dependencies']) && is_array($asset['dependencies']) ? $asset['dependencies'] : [];
		$version = isset($asset['version']) ? (string) $asset['version'] : (string) WP_INVIEW_VERSION;

		$index_js_path = WP_INVIEW_DIR . 'build/index.js';

		if (! WP_InView_Debug::verify_file($index_js_path, 'build asset manifest')) {
			if (WP_InView_Debug::is_development()) {
				return;
			}
		}

		wp_enqueue_script(
			'wp-inview-editor',
			trailingslashit(WP_INVIEW_URL) . 'build/index.js',
			$deps,
			$version,
			true
		);

		$editor_css_path = WP_INVIEW_DIR . 'build/editor.css';

		WP_InView_Debug::verify_file($editor_css_path, 'editor stylesheet');

		if (file_exists($editor_css_path)) {
			$mtime = filemtime($editor_css_path);
			if ($mtime === false) {
				WP_InView_Debug::warn('Could not read mtime for editor stylesheet', ['path' => $editor_css_path]);
			}
			$css_ver = $mtime !== false ? (string) $mtime : $version;

			wp_enqueue_style(
				'wp-inview-editor',
				trailingslashit(WP_INVIEW_URL) . 'build/editor.css',
				[],
				$css_ver
			);
		} else {
			WP_InView_Debug::warn('Missing editor stylesheet', ['path' => $editor_css_path]);
		}

		wp_add_inline_script(
			'wp-inview-editor',
			'window.WP_INVIEW_GLOBALS=' . wp_json_encode(self::get_globals()) . ';',
			'before'
		);
	}

	public static function enqueue_frontend(): void {
		$style_path = WP_INVIEW_DIR . 'build/style.css';
		if (file_exists($style_path)) {
			$mtime = filemtime($style_path);
			if ($mtime === false) {
				WP_InView_Debug::warn('Could not read mtime for frontend stylesheet', ['path' => $style_path]);
			}
			$css_ver = $mtime !== false ? (string) $mtime : (string) WP_INVIEW_VERSION;

			wp_enqueue_style(
				'wp-inview',
				trailingslashit(WP_INVIEW_URL) . 'build/style.css',
				[],
				$css_ver
			);
		} else {
			WP_InView_Debug::warn('Missing frontend stylesheet', ['path' => $style_path]);
		}

		$runtime_path = WP_INVIEW_DIR . 'build/runtime.js';
		if (file_exists($runtime_path)) {
			$mtime = filemtime($runtime_path);
			if ($mtime === false) {
				WP_InView_Debug::warn('Could not read mtime for runtime script', ['path' => $runtime_path]);
			}
			$js_ver = $mtime !== false ? (string) $mtime : (string) WP_INVIEW_VERSION;

			wp_enqueue_script(
				'wp-inview-runtime',
				trailingslashit(WP_INVIEW_URL) . 'build/runtime.js',
				[],
				$js_ver,
				true
			);

			wp_add_inline_script(
				'wp-inview-runtime',
				'window.WP_INVIEW_GLOBALS=' . wp_json_encode(self::get_globals()) . ';',
				'before'
			);
		} else {
			WP_InView_Debug::warn('Missing runtime script', ['path' => $runtime_path]);
		}
	}

	/**
	 * @return array<string,mixed>
	 */
	private static function get_globals(): array {
		$settings = [];
		if (class_exists('WP_InView_Settings') && method_exists('WP_InView_Settings', 'get')) {
			$settings = (array) WP_InView_Settings::get();
		}

		$animation       = isset($settings['animation']) && is_array($settings['animation']) ? $settings['animation'] : [];
		$page_transition = isset($settings['pageTransition']) && is_array($settings['pageTransition']) ? $settings['pageTransition'] : [];

		$schema_version = 1;
		if (class_exists('WP_InView_Schema') && defined('WP_InView_Schema::SCHEMA_VERSION')) {
			$schema_version = (int) WP_InView_Schema::SCHEMA_VERSION;
		}

		$globals = [
			'schemaVersion'  => $schema_version,
			'pluginVersion'  => defined('WP_INVIEW_VERSION') ? (string) WP_INVIEW_VERSION : '',
			'animation'      => $animation,
			'pageTransition' => $page_transition,
			'ui'             => (array) WP_InView_Schema::ui_schema(),
			'defaults'       => (array) WP_InView_Schema::defaults(),
		];

		return $globals;
	}
}