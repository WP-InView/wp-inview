<?php
/**
 * Plugin Name: WP InView
 * Description: Lightweight animation plugin that adds modern scroll and page transition effects to WordPress blocks. Configure animations directly from the block sidebar, with precise control over triggers, timing, easing and global settings.
 * Plugin URI: https://wpinview.com
 * Version: 1.0.5
 * Author: WP InSuite
 * Author URI: https://wpinsuite.com
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wp-inview
 * Domain Path: /languages
 * Requires at least: 6.6
 * Requires PHP: 7.4
 */

if (! defined('ABSPATH')) {
	exit;
}

define('WP_INVIEW_MIN_PHP', '7.4');
// 6.6 = minimum dla handle'a skryptu 'react-jsx-runtime' (zależność build/index.js).
define('WP_INVIEW_MIN_WP', '6.6');

/**
 * Quick link "Ustawienia" in Plugins list.
 * Target: /wp-admin/options-general.php?page=wp-inview
 */
add_filter('plugin_action_links_wp-inview/wp-inview.php', function (array $links): array {
	$url = admin_url('options-general.php?page=wp-inview');
	array_unshift(
		$links,
		sprintf('<a href="%s">%s</a>', esc_url($url), esc_html__('Settings', 'wp-inview'))
	);
	return $links;
});
/**
 * Row meta links under plugin description in Plugins list.
 * Adds: "Documentation" -> docs URL
 */
add_filter('plugin_row_meta', function (array $links, string $file): array {
	if ($file !== 'wp-inview/wp-inview.php') {
		return $links;
	}

	$docs_url = 'https://wpinview.com/docs/';

	$links[] = sprintf(
		'<a href="%s" target="_blank" rel="noopener">%s</a>',
		esc_url($docs_url),
		esc_html__('Documentation', 'wp-inview')
	);

	return $links;
}, 10, 2);
/**
 * Admin notice helper.
 */
function wpinview_admin_notice_error(string $message): void {
	add_action('admin_notices', function () use ($message) {
		echo '<div class="notice notice-error"><p>' . esc_html($message) . '</p></div>';
	});
}

/**
 * Deactivate self (only in admin).
 */
function wpinview_deactivate_self(): void {
	if (is_admin() && function_exists('deactivate_plugins')) {
		deactivate_plugins(plugin_basename(__FILE__));
	}
}

/**
 * Logging gate used before the plugin classes are loaded
 * (afterwards WP_InView_Debug::enabled() is used instead).
 */
function wpinview_should_log(): bool {
	return (defined('WP_DEBUG') && WP_DEBUG)
		|| (defined('WP_INVIEW_DEBUG') && WP_INVIEW_DEBUG);
}

/**
 * Core files that must exist before any strict_types code is required.
 *
 * @return string[] Relative paths of missing files (empty when all present).
 */
function wpinview_missing_core_files(): array {
	$missing = [];
	foreach (['includes/Plugin.php', 'includes/Loader.php'] as $relative) {
		if (! file_exists(WP_INVIEW_DIR . $relative)) {
			$missing[] = $relative;
		}
	}
	return $missing;
}

/**
 * Loads and initialises the plugin. Wrapped in a function so that no
 * variables leak into the global scope.
 */
function wpinview_boot(): void {
	$missing_files = wpinview_missing_core_files();

	if (! empty($missing_files)) {
		add_action('admin_notices', function () use ($missing_files) {
			echo '<div class="notice notice-error"><p>';
			echo '<strong>WP InView Critical Error:</strong> ';
			echo esc_html__('Plugin files are missing or corrupted. Please reinstall the plugin.', 'wp-inview');
			echo '<br><small>' . esc_html__('Missing files:', 'wp-inview') . ' ';
			echo esc_html(implode(', ', $missing_files));
			echo '</small></p></div>';
		});

		if (wpinview_should_log()) {
			error_log('[WP InView] CRITICAL: Missing core files: ' . implode(', ', $missing_files)); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Only with WP_DEBUG / WP_INVIEW_DEBUG.
		}
		add_action('admin_init', 'wpinview_deactivate_self');
		return;
	}

	// Now safe to require strict_types code
	require_once WP_INVIEW_DIR . 'includes/Plugin.php';
	require_once WP_INVIEW_DIR . 'includes/Loader.php';

	try {
		WP_InView_Loader::load();
		WP_InView_Plugin::init();
	} catch (\Throwable $e) {
		if (wpinview_should_log()) {
			error_log('[WP InView] Plugin initialization failed: ' . $e->getMessage()); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Only with WP_DEBUG / WP_INVIEW_DEBUG.
		}

		$message = $e->getMessage();
		add_action('admin_notices', function () use ($message) {
			echo '<div class="notice notice-error"><p>';
			echo '<strong>WP InView Error:</strong> ';
			echo esc_html__('Plugin failed to initialize. Error: ', 'wp-inview');
			echo esc_html($message);
			echo '</p></div>';
		});

		add_action('admin_init', 'wpinview_deactivate_self');
	}
}

/**
 * 1) PHP version check BEFORE loading any strict_types files.
 */
if (version_compare(PHP_VERSION, WP_INVIEW_MIN_PHP, '<')) {
	wpinview_admin_notice_error(sprintf('WP InView requires PHP %s or higher.', WP_INVIEW_MIN_PHP));
	add_action('admin_init', 'wpinview_deactivate_self');
	return;
}

/**
 * 2) WP version check.
 */
if (version_compare((string) get_bloginfo('version'), WP_INVIEW_MIN_WP, '<')) {
	wpinview_admin_notice_error(sprintf('WP InView requires WordPress %s or higher.', WP_INVIEW_MIN_WP));
	add_action('admin_init', 'wpinview_deactivate_self');
	return;
}

/**
 * Core plugin constants.
 */
if (! defined('WP_INVIEW_VERSION')) {
	// Musi być zsynchronizowane z nagłówkiem "Version" powyżej.
	define('WP_INVIEW_VERSION', '1.0.5');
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
 * Activation: on a fresh install (no saved settings yet) remember the plugin
 * version that installed it. Defaults that differ between new and existing
 * installs (animation.settings.animateOnLoad, since 1.0.4) read this option.
 * Updates do not run the activation hook, so existing sites never get it.
 */
function wpinview_activate(): void {
	if (get_option('wp_inview_settings', null) !== null || get_option('wp_inview_install_version', null) !== null) {
		return;
	}

	add_option('wp_inview_install_version', WP_INVIEW_VERSION);

	if (class_exists('WP_InView_Settings')) {
		WP_InView_Settings::flush_cache();
	}
}
register_activation_hook(__FILE__, 'wpinview_activate');

wpinview_boot();
