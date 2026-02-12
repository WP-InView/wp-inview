<?php
// includes/AdminPanel/Page/Page.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Admin_Page {

	public static function render(string $menu_slug): void {
		$tabs = self::get_tabs();

		$tab = isset($_GET['tab']) ? sanitize_key((string) wp_unslash($_GET['tab'])) : 'animation';
		if (! isset($tabs[$tab])) {
			if ($tab !== '' && class_exists('WP_InView_Debug')) {
				WP_InView_Debug::warn('Unknown admin tab, falling back to animation', [
					'tab' => $tab,
				]);
			}
			$tab = 'animation';
		}

		$current_tab = $tab;

		$view_path = WP_INVIEW_DIR . 'includes/AdminPanel/Page/View.php';
		if (! file_exists($view_path)) {
			if (class_exists('WP_InView_Debug')) {
				WP_InView_Debug::error('Missing admin page view file', ['path' => $view_path]);
			}
			return;
		}

		require $view_path;
	}

	/**
	 * @return array<string,array{label:string,render:callable}>
	 */
	private static function get_tabs(): array {
		return [
			'animation'  => [
				'label'  => 'Animation',
				'render' => [WP_InView_Admin_Tab_Animation::class, 'render'],
			],
			'general'    => [
				'label'  => 'General',
				'render' => [WP_InView_Admin_Tab_General::class, 'render'],
			],
			'transition' => [
				'label'  => 'Page transition',
				'render' => [WP_InView_Admin_Tab_Transition::class, 'render'],
			],
		];
	}
}