<?php
/**
 * Plugin Name: WP InView
 * Description: Lightweight, modern animations for blocks via sidebar controls.
 * Version: 0.2.1
 * Author: Social Factory
 * Text Domain: wp-inview
 */

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Core plugin constants.
 * Keep aliases for backward-compatibility with current codebase.
 */
if (! defined('WP_INVIEW_VERSION')) {
	define('WP_INVIEW_VERSION', '0.2.1');
}

if (! defined('WP_INVIEW_FILE')) {
	define('WP_INVIEW_FILE', __FILE__);
}

if (! defined('WP_INVIEW_DIR')) {
	define('WP_INVIEW_DIR', plugin_dir_path(__FILE__));
}

if (! defined('WP_INVIEW_URL')) {
	define('WP_INVIEW_URL', plugin_dir_url(__FILE__));
}

if (! defined('WP_INVIEW_BASENAME')) {
	define('WP_INVIEW_BASENAME', plugin_basename(__FILE__));
}

/**
 * Legacy aliases used across the codebase.
 * Do not remove until all references are migrated.
 */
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