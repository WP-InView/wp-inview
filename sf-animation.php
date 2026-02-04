<?php
/**
 * Plugin Name: SF Animation
 * Description: Lightweight animation system with global presets and per-block overrides.
 * Version: 0.1.0
 * Author: Social Factory
 */

if (! defined('ABSPATH')) {
	exit;
}

define('SF_ANIM_VERSION', '0.1.0');
define('SF_ANIM_DIR', plugin_dir_path(__FILE__));
define('SF_ANIM_URL', plugin_dir_url(__FILE__));

require_once SF_ANIM_DIR . 'includes/Schema.php';
require_once SF_ANIM_DIR . 'includes/Settings.php';
require_once SF_ANIM_DIR . 'includes/Assets.php';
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