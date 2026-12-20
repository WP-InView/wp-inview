<?php

declare (strict_types = 1);

if (! defined('WP_UNINSTALL_PLUGIN')) {
	exit;
}

/**
 * Removes plugin data only when the user opted in (Settings → General).
 * Wrapped in a function so that no variables leak into the global scope.
 */
function wpinview_uninstall(): void {
	$settings = get_option('wp_inview_settings', null);

	$remove = is_array($settings) && ! empty($settings['general']['removeDataOnUninstall']);
	if (! $remove) {
		return;
	}

	// Options
	delete_option('wp_inview_settings');
	delete_option('wp_inview_install_version');
	delete_option('_wp_inview_debug_last_posted');
	delete_option('_wp_inview_debug_last_sanitized');

	// Transients (rate limit + settings cache). The cache key contains the
	// schema and plugin version (WP_InView_Settings::cache_key()).
	delete_transient('wp_inview_last_reset');
	delete_transient('wp_inview_settings_cache_v1');

	$plugin_data = get_file_data(__DIR__ . '/wp-inview.php', ['Version' => 'Version']);
	if (! empty($plugin_data['Version'])) {
		delete_transient('wp_inview_settings_cache_v1_' . $plugin_data['Version']);
	}
}

wpinview_uninstall();
