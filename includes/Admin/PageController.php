<?php
// includes/Admin/PageController.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Admin_PageController {

	public static function render(string $menu_slug): void {
		$tabs = self::get_tabs();

		$tab_raw = $_GET['tab'] ?? '';
		$tab_raw = is_string($tab_raw) ? $tab_raw : '';
		$tab     = $tab_raw !== '' ? sanitize_key((string) wp_unslash($tab_raw)) : 'animation';

		if (! isset($tabs[$tab])) {
			if ($tab !== '' && class_exists('WP_InView_Debug')) {
				WP_InView_Debug::warn('Unknown admin tab, falling back to animation', [
					'tab' => $tab,
				]);
			}
			$tab = 'animation';
		}

		$current_tab = $tab;

		$view_path = WP_InView_Helpers::path('includes/Admin/Views/layout.php');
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
			'cascade'    => [
				'label'  => 'Cascade',
				'render' => [WP_InView_Admin_Tab_Cascade::class, 'render'],
			],
			'transition' => [
				'label'  => 'Page transition',
				'render' => [WP_InView_Admin_Tab_PageTransition::class, 'render'],
			],
		];
	}
}