<?php
// includes/Assets.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Assets {

	/** @var array<string,mixed>|null */
	private static $globals_cache = null;

	public static function register(): void {
		add_action('enqueue_block_editor_assets', [self::class, 'enqueue_editor']);
		add_action('wp_enqueue_scripts', [self::class, 'enqueue_frontend']);
	}

	public static function enqueue_editor(): void {
		$asset_file = WP_INVIEW_DIR . 'build/index.asset.php';

		if (! WP_InView_Debug::verify_file($asset_file, 'build asset manifest')) {
			// In development, this returns false and we should stop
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
	 * Single globals payload for editor and frontend.
	 * Cached per request.
	 *
	 * Contract:
	 * - animation, pageTransition: current settings
	 * - defaults, ui: schema-driven references
	 * - schemaVersion, pluginVersion: metadata
	 *
	 * @return array<string,mixed>
	 */
/**
 * Single globals payload for editor and frontend.
 * Cached per request + transient.
 *
 * @return array<string,mixed>
 */
	private static function get_globals(): array {
		// Static cache (per-request)
		if (is_array(self::$globals_cache)) {
			return self::$globals_cache;
		}

		// Try transient cache
		$cache_key = 'wp_inview_globals_v1';
		$cached    = get_transient($cache_key);

		if (is_array($cached) && ! empty($cached)) {
			self::$globals_cache = $cached;
			return $cached;
		}

		// Compute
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

		// Cache for 1 hour
		set_transient($cache_key, $globals, HOUR_IN_SECONDS);

		self::$globals_cache = $globals;

		return $globals;
	}
}