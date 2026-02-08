<?php
/**
 * Plugin Name: WP InView
 * Description: Lightweight, modern animations for blocks via sidebar controls.
 * Version: 0.2.1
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
define('WP_INVIEW_VERSION', '0.2.1');

if (! defined('WP_INVIEW_PATH')) {
	define('WP_INVIEW_PATH', WP_INVIEW_DIR);
}
if (! defined('WP_INVIEW_BASE_URL')) {
	define('WP_INVIEW_BASE_URL', WP_INVIEW_URL);
}

require_once WP_INVIEW_DIR . 'includes/Plugin.php';
require_once WP_INVIEW_DIR . 'includes/Loader.php';
WP_InView_Loader::load();
WP_InView_Plugin::init();