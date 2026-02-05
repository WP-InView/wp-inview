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
if (! defined('SF_ANIM_FILE')) {
	define('SF_ANIM_FILE', __FILE__);
}
define('SF_ANIM_DIR', plugin_dir_path(__FILE__));
define('SF_ANIM_URL', plugin_dir_url(__FILE__));
define('SF_ANIM_VERSION', '0.2.0');

// Back-compat alias used by some files.
if (! defined('SF_ANIM_PATH')) {
	define('SF_ANIM_PATH', SF_ANIM_DIR);
}
if (! defined('SF_ANIM_BASE_URL')) {
	define('SF_ANIM_BASE_URL', SF_ANIM_URL);
}

/**
 * Load dependencies in correct order (no missing classes).
 * Keep Helpers first.
 */
require_once SF_ANIM_DIR . 'includes/Helpers.php';
require_once SF_ANIM_DIR . 'includes/Schema.php';
require_once SF_ANIM_DIR . 'includes/Settings.php';
require_once SF_ANIM_DIR . 'includes/Assets.php';
require_once SF_ANIM_DIR . 'includes/Render.php';
require_once SF_ANIM_DIR . 'includes/Admin.php';

require_once SF_ANIM_DIR . 'includes/admin/Page.php';
require_once SF_ANIM_DIR . 'includes/admin/Tabs/Animation.php';
require_once SF_ANIM_DIR . 'includes/admin/Tabs/General.php';
require_once SF_ANIM_DIR . 'includes/admin/Tabs/Transition.php';

add_action('plugins_loaded', function () {
	SF_Anim_Settings::register();
	SF_Anim_Assets::register();
	SF_Anim_Admin::register();
});

add_action('init', function () {
	SF_Anim_Render::register();
}, 20);