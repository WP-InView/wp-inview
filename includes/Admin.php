<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Admin {

	private const SLUG = 'sf-animation';

	public static function register(): void {
		add_action('admin_menu', [self::class, 'add_menu']);
		add_action('admin_enqueue_scripts', [self::class, 'enqueue_assets']);
	}

	public static function add_menu(): void {
		add_options_page('SF Animation', 'SF Animation', 'manage_options', self::SLUG, [self::class, 'render_page']);
	}

	public static function enqueue_assets(string $hook): void {
		if ($hook !== 'settings_page_' . self::SLUG) {
			return;
		}

		$css_rel = 'assets/css/admin/admin.css';
		$js_rel  = 'assets/js/admin/admin.js';

		wp_enqueue_style('sf-anim-admin', SF_Anim_Helpers::url($css_rel), [], (string) filemtime(SF_Anim_Helpers::path($css_rel)));
		wp_enqueue_script('sf-anim-admin', SF_Anim_Helpers::url($js_rel), [], (string) filemtime(SF_Anim_Helpers::path($js_rel)), true);

		$globals             = SF_Anim_Settings::get();
		$globals['ui']       = SF_Anim_Schema::ui_schema();
		$globals['defaults'] = SF_Anim_Schema::defaults();

		wp_add_inline_script('sf-anim-admin', 'window.SF_ANIM_GLOBALS=' . wp_json_encode($globals) . ';', 'before');
	}

	public static function render_page(): void {
		if (! current_user_can('manage_options')) {
			return;
		}

		SF_Anim_Admin_Page::render(self::SLUG);
	}
}