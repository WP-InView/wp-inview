<?php
/**
 * Plugin Name: SF Animation
 * Description: Sidebar-only animation system for blocks (beta).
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

$required = [
	'includes/Helpers.php',
	'includes/Defaults.php',
	'includes/Settings.php',
	'includes/Assets.php',
	'includes/Render.php',
	'includes/Admin.php',
	'includes/Plugin.php',
];

foreach ($required as $rel) {
	$path = SF_ANIM_DIR . $rel;

	if (! file_exists($path)) {
		add_action('admin_notices', function () use ($rel) {
			echo '<div class="notice notice-error"><p>';
			echo 'SF Animation is missing a required file: <code>' . esc_html($rel) . '</code>';
			echo '</p></div>';
		});
		return;
	}

	require_once $path;
}

add_action('plugins_loaded', function () {
	SF_Anim_Plugin::instance()->init();
});