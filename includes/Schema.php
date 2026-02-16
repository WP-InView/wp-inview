<?php
// includes/Schema.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

$__wp_inview_schema_files = [
	__DIR__ . '/Schema/Registry.php',
	__DIR__ . '/Schema/UI.php',
	__DIR__ . '/Schema/Defaults.php',
	__DIR__ . '/Schema/Helpers.php',
	__DIR__ . '/Schema/Normalize.php',
];

// ============================================
// CRITICAL FIX #5: Prevent Fatal Errors
// ============================================
foreach ($__wp_inview_schema_files as $__file) {
	// Check if file exists BEFORE requiring
	if (! file_exists($__file)) {
		// Log the error
		if (class_exists('WP_InView_Debug')) {
			WP_InView_Debug::error('Missing required schema file', [
				'path'     => $__file,
				'exists'   => file_exists($__file),
				'readable' => is_readable($__file),
			]);
		}

		// Show user-friendly error instead of fatal PHP error
		if (is_admin()) {
			// In admin, show notice
			add_action('admin_notices', function () use ($__file) {
				$filename = basename($__file);
				echo '<div class="notice notice-error"><p>';
				echo '<strong>WP InView Error:</strong> ';
				echo sprintf(
					esc_html__('Critical plugin file missing: %s. Please reinstall the plugin.', 'wp-inview'),
					esc_html($filename)
				);
				echo '</p></div>';
			});

			// Don't load the rest of the plugin
			return;
		} else {
			// On frontend, fail silently but log
			error_log('[WP InView] CRITICAL: Missing schema file: ' . $__file);

			// Don't break the frontend, just don't load animations
			return;
		}
	}

	// File exists and is readable, safe to require
	require_once $__file;
}
unset($__wp_inview_schema_files, $__file);

/**
 * IMPORTANT
 * This file must be loaded before any Settings/Admin code.
 * Loader should guarantee this order.
 */
final class WP_InView_Schema {

	public const SCHEMA_VERSION = 1;

	/** @var array<string,mixed>|null */
	private static $cache_registry = null;

	/** @var array<string,mixed>|null */
	private static $cache_ui = null;

	/** @var array<string,mixed>|null */
	private static $cache_defaults = null;

	/** @var array<string,mixed>|null */
	private static $cache_package = null;

	use WP_InView_Schema_Registry;
	use WP_InView_Schema_UI;
	use WP_InView_Schema_Defaults;
	use WP_InView_Schema_Helpers;
	use WP_InView_Schema_Normalize;

	private function __construct() {
	}

/**
 * Flush all cache layers.
 * Called after settings update.
 */
	public static function flush_cache(): void {
		// Clear static cache
		self::$cache = null;

		// Clear transient cache (all versions for safety)
		global $wpdb;
		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",
				$wpdb->esc_like('_transient_' . self::CACHE_KEY) . '%'
			)
		);
		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",
				$wpdb->esc_like('_transient_timeout_' . self::CACHE_KEY) . '%'
			)
		);
		delete_transient('wp_inview_globals_v1');
		delete_transient(self::CACHE_KEY . '_' . self::CACHE_VERSION);
	}
}