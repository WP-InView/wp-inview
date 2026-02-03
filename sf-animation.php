<?php
/**
 * Plugin Name: SF Animation
 * Description: Lightweight, modern animations for blocks via sidebar controls.
 * Version: 0.2.0
 * Author: Social Factory
 * Text Domain: sf-animation
 */

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Canonical constants used by this plugin.
 */
define('SF_ANIM_DIR', plugin_dir_path(__FILE__));
define('SF_ANIM_URL', plugin_dir_url(__FILE__));
define('SF_ANIM_VERSION', '0.2.0');

/**
 * Back-compat aliases (some files still reference these).
 * This prevents fatals like "Undefined constant SF_ANIM_PATH".
 */
if (! defined('SF_ANIM_PATH')) {
	define('SF_ANIM_PATH', SF_ANIM_DIR);
}
if (! defined('SF_ANIM_BASE_URL')) {
	define('SF_ANIM_BASE_URL', SF_ANIM_URL);
}

require_once SF_ANIM_DIR . 'includes/Helpers.php';
require_once SF_ANIM_DIR . 'includes/Defaults.php';
require_once SF_ANIM_DIR . 'includes/Settings.php';
require_once SF_ANIM_DIR . 'includes/Globals.php';
require_once SF_ANIM_DIR . 'includes/Assets.php';
require_once SF_ANIM_DIR . 'includes/Admin.php';
require_once SF_ANIM_DIR . 'includes/Render.php';

add_action('plugins_loaded', function () {
	if (class_exists('SF_Anim_Settings')) {
		SF_Anim_Settings::register();
	}
	if (class_exists('SF_Anim_Assets')) {
		SF_Anim_Assets::register();
	}
	if (is_admin() && class_exists('SF_Anim_Admin')) {
		SF_Anim_Admin::register();
	}
	if (class_exists('SF_Anim_Render')) {
		SF_Anim_Render::register();
	}
});