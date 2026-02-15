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
// ============================================
// CRITICAL FIX #5: Verify core files exist
// ============================================
$core_files = [
	'includes/Plugin.php',
	'includes/Loader.php',
];

$missing_files = [];
foreach ($core_files as $file) {
	$full_path = WP_INVIEW_DIR . $file;
	if (! file_exists($full_path)) {
		$missing_files[] = $file;
	}
}

if (! empty($missing_files)) {
	// Critical files missing - show error and don't load
	add_action('admin_notices', function () use ($missing_files) {
		echo '<div class="notice notice-error"><p>';
		echo '<strong>WP InView Critical Error:</strong> ';
		echo esc_html__('Plugin files are missing or corrupted. Please reinstall the plugin.', 'wp-inview');
		echo '<br><small>' . esc_html__('Missing files:', 'wp-inview') . ' ';
		echo esc_html(implode(', ', $missing_files));
		echo '</small></p></div>';
	});

	// Log to error log
	error_log('[WP InView] CRITICAL: Missing core files: ' . implode(', ', $missing_files));

	// Stop plugin loading
	return;
}

// Files exist, safe to require
require_once WP_INVIEW_DIR . 'includes/Plugin.php';
require_once WP_INVIEW_DIR . 'includes/Loader.php';

// Additional safety: wrap in try-catch
try {
	WP_InView_Loader::load();
	WP_InView_Plugin::init();
} catch (\Throwable $e) {
	// Log the error
	error_log('[WP InView] Plugin initialization failed: ' . $e->getMessage());

	// Show admin notice
	add_action('admin_notices', function () use ($e) {
		echo '<div class="notice notice-error"><p>';
		echo '<strong>WP InView Error:</strong> ';
		echo esc_html__('Plugin failed to initialize. Error: ', 'wp-inview');
		echo esc_html($e->getMessage());
		echo '</p></div>';
	});
}