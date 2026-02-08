<?php
if (! defined('ABSPATH')) {
	exit;
}
final class WP_InView_Loader {

	public static function load(): void {
		require_once WP_INVIEW_DIR . 'includes/Helpers.php';
		require_once WP_INVIEW_DIR . 'includes/Schema.php';
		require_once WP_INVIEW_DIR . 'includes/Settings.php';
		require_once WP_INVIEW_DIR . 'includes/Assets.php';
		require_once WP_INVIEW_DIR . 'includes/Render.php';
		require_once WP_INVIEW_DIR . 'includes/Admin.php';
		require_once WP_INVIEW_DIR . 'includes/AdminPanel/Render.php';
		require_once WP_INVIEW_DIR . 'includes/AdminPanel/Page/Page.php';
		require_once WP_INVIEW_DIR . 'includes/AdminPanel/Tabs/Animation.php';
		require_once WP_INVIEW_DIR . 'includes/AdminPanel/Tabs/General.php';
		require_once WP_INVIEW_DIR . 'includes/AdminPanel/Tabs/Transition.php';
	}
}