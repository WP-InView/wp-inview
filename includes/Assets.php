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
		if (! file_exists($asset_file)) {
			return;
		}

		$asset = require $asset_file;

		$deps    = isset($asset['dependencies']) && is_array($asset['dependencies']) ? $asset['dependencies'] : [];
		$version = isset($asset['version']) ? (string) $asset['version'] : (string) WP_INVIEW_VERSION;

		wp_enqueue_script(
			'wp-inview-editor',
			trailingslashit(WP_INVIEW_URL) . 'build/index.js',
			$deps,
			$version,
			true
		);

		$editor_css_path = WP_INVIEW_DIR . 'build/editor.css';
		if (file_exists($editor_css_path)) {
			$css_ver = (string) @filemtime($editor_css_path);
			wp_enqueue_style(
				'wp-inview-editor',
				trailingslashit(WP_INVIEW_URL) . 'build/editor.css',
				[],
				$css_ver ?: $version
			);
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
			$css_ver = (string) @filemtime($style_path);
			wp_enqueue_style(
				'wp-inview',
				trailingslashit(WP_INVIEW_URL) . 'build/style.css',
				[],
				$css_ver ?: (string) WP_INVIEW_VERSION
			);
		}

		$runtime_path = WP_INVIEW_DIR . 'build/runtime.js';
		if (file_exists($runtime_path)) {
			$js_ver = (string) @filemtime($runtime_path);

			wp_enqueue_script(
				'wp-inview-runtime',
				trailingslashit(WP_INVIEW_URL) . 'build/runtime.js',
				[],
				$js_ver ?: (string) WP_INVIEW_VERSION,
				true
			);

			wp_add_inline_script(
				'wp-inview-runtime',
				'window.WP_INVIEW_GLOBALS=' . wp_json_encode(self::get_globals()) . ';',
				'before'
			);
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
	private static function get_globals(): array {
		if (is_array(self::$globals_cache)) {
			return self::$globals_cache;
		}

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

		self::$globals_cache = [
			'schemaVersion'  => $schema_version,
			'pluginVersion'  => defined('WP_INVIEW_VERSION') ? (string) WP_INVIEW_VERSION : '',
			'animation'      => $animation,
			'pageTransition' => $page_transition,
			'ui'             => (array) WP_InView_Schema::ui_schema(),
			'defaults'       => (array) WP_InView_Schema::defaults(),
		];

		return self::$globals_cache;
	}
}