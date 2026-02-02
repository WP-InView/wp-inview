<?php
namespace SF_Anim;

if (! defined('ABSPATH')) {
	exit;
}

final class Assets {
	public const HANDLE_RUNTIME      = 'sf-anim-runtime';
	public const HANDLE_STYLE        = 'sf-anim-style';
	public const HANDLE_EDITOR_STYLE = 'sf-anim-editor';

	public static function register(): void {
		add_action('wp_enqueue_scripts', [self::class, 'register_frontend_assets']);
		add_action('wp_enqueue_scripts', [self::class, 'enqueue_frontend_assets'], 20);

		add_action('enqueue_block_editor_assets', [self::class, 'register_editor_assets']);
	}

	/**
	 * Registers frontend assets (does not necessarily enqueue them).
	 * In beta, we also enqueue them globally via enqueue_frontend_assets().
	 */
	public static function register_frontend_assets(): void {
		$runtime_rel = 'build/runtime.js';
		if (! Helpers::file_exists($runtime_rel)) {
			return;
		}

		$runtime_ver = filemtime(Helpers::path($runtime_rel)) ?: SF_ANIM_VERSION;

		wp_register_script(
			self::HANDLE_RUNTIME,
			Helpers::url($runtime_rel),
			[],
			$runtime_ver,
			['in_footer' => true]
		);

		// Global preset defaults from WP Settings
		$globals = Defaults::get();
		if (! is_array($globals)) {
			$globals = [];
		}

		// Inject globals BEFORE runtime executes
		wp_add_inline_script(
			self::HANDLE_RUNTIME,
			'window.SF_ANIM_GLOBALS = ' . wp_json_encode($globals) . ';',
			'before'
		);

		$style_rel = 'build/style.css';
		if (Helpers::file_exists($style_rel)) {
			$style_ver = filemtime(Helpers::path($style_rel)) ?: SF_ANIM_VERSION;

			wp_register_style(
				self::HANDLE_STYLE,
				Helpers::url($style_rel),
				[],
				$style_ver
			);
		}
	}

	/**
	 * Beta rule: always enqueue runtime + style on frontend.
	 * This ensures animations work even if the sf/animation wrapper is not present on the page.
	 */
	public static function enqueue_frontend_assets(): void {
		if (is_admin()) {
			return;
		}

		// Ensure assets are registered (safe if already registered)
		self::register_frontend_assets();

		if (wp_script_is(self::HANDLE_RUNTIME, 'registered')) {
			wp_enqueue_script(self::HANDLE_RUNTIME);
		}

		if (wp_style_is(self::HANDLE_STYLE, 'registered')) {
			wp_enqueue_style(self::HANDLE_STYLE);
		}
	}

	/**
	 * Registers editor styles.
	 */
	public static function register_editor_assets(): void {
		$editor_rel = 'build/editor.css';
		if (! Helpers::file_exists($editor_rel)) {
			return;
		}

		$editor_ver = filemtime(Helpers::path($editor_rel)) ?: SF_ANIM_VERSION;

		wp_register_style(
			self::HANDLE_EDITOR_STYLE,
			Helpers::url($editor_rel),
			[],
			$editor_ver
		);
	}
}