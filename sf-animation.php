<?php
/**
 * Plugin Name: SF Animation
 * Description: Lekki blok animacji wejścia w viewport, oparty o IntersectionObserver.
 * Version: 0.1.0
 * Author: Social Factory
 * Text Domain: sf-animation
 */

if (! defined('ABSPATH')) {
	exit;
}

define('SF_ANIM_VERSION', '0.1.0');
define('SF_ANIM_FILE', __FILE__);
define('SF_ANIM_DIR', plugin_dir_path(__FILE__));
define('SF_ANIM_URL', plugin_dir_url(__FILE__));

require_once SF_ANIM_DIR . 'includes/Helpers.php';
require_once SF_ANIM_DIR . 'includes/Assets.php';
require_once SF_ANIM_DIR . 'includes/Block.php';
require_once SF_ANIM_DIR . 'includes/Plugin.php';
require_once SF_ANIM_DIR . 'includes/Defaults.php';
require_once SF_ANIM_DIR . 'includes/Settings.php';
require_once SF_ANIM_DIR . 'includes/Render.php';

add_action('plugins_loaded', function () {
	\SF_Anim\Plugin::instance()->init();
});