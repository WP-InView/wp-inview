<?php
// includes/Admin/Tabs/PageTransition.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Admin_Tab_PageTransition {

	private static function notice_missing_includes(): void {
		echo '<div class="notice notice-error"><p>';
		echo esc_html('Page Transition tab view file is missing. Check plugin deployment.');
		echo '</p></div>';
	}

	public static function render(): void {
		$view_path = WP_InView_Helpers::path('includes/Admin/Views/tabs/page-transition/layout.php');

		if (! file_exists($view_path)) {
			self::notice_missing_includes();
			return;
		}

		require $view_path;
	}
}