<?php
/**
 * Plugin Name: WP InView
 * Description: Lightweight, modern animations for blocks via sidebar controls.
 * Version: 0.2.0
 * Author: Social Factory
 * Text Domain: wp-inview
 */

if (! defined('ABSPATH')) {
	exit;
}
if (! defined('WP_INVIEW_FILE')) {
	define('WP_INVIEW_FILE', __FILE__);
}
define('WP_INVIEW_DIR', plugin_dir_path(__FILE__));
define('WP_INVIEW_URL', plugin_dir_url(__FILE__));
define('WP_INVIEW_VERSION', '0.2.0');

// Back-compat alias used by some files.
if (! defined('WP_INVIEW_PATH')) {
	define('WP_INVIEW_PATH', WP_INVIEW_DIR);
}
if (! defined('WP_INVIEW_BASE_URL')) {
	define('WP_INVIEW_BASE_URL', WP_INVIEW_URL);
}

/**
 * Load dependencies in correct order (no missing classes).
 * Keep Helpers first.
 */
require_once WP_INVIEW_DIR . 'includes/Helpers.php';
require_once WP_INVIEW_DIR . 'includes/Schema.php';
require_once WP_INVIEW_DIR . 'includes/Settings.php';
require_once WP_INVIEW_DIR . 'includes/Assets.php';
require_once WP_INVIEW_DIR . 'includes/Render.php';
require_once WP_INVIEW_DIR . 'includes/Admin.php';

require_once WP_INVIEW_DIR . 'includes/admin/Page.php';
require_once WP_INVIEW_DIR . 'includes/admin/Tabs/Animation.php';
require_once WP_INVIEW_DIR . 'includes/admin/Tabs/General.php';
require_once WP_INVIEW_DIR . 'includes/admin/Tabs/Transition.php';

add_action('plugins_loaded', function () {
	WP_InView_Settings::register();
	WP_InView_Assets::register();
	WP_InView_Admin::register();
});

add_action('init', function () {
	WP_InView_Render::register();
}, 20);