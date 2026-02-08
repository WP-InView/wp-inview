<?php
if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Admin_Page {

	public static function render(string $menu_slug): void {
		$tabs = self::get_tabs();

		$current_tab = isset($_GET['tab']) ? sanitize_key((string) $_GET['tab']) : 'animation';
		if (! isset($tabs[$current_tab])) {
			$current_tab = 'animation';
		}

		require WP_INVIEW_DIR . 'includes/AdminPanel/Page/View.php';
	}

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