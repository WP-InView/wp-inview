<?php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Requires the schema part files. Returns false (after showing a notice or
 * logging) when one is missing, so this file stops before declaring the class.
 * Wrapped in a function so that no variables leak into the global scope.
 */
function wpinview_require_schema_files(): bool {
	$files = [
		__DIR__ . '/Schema/Registry.php',
		__DIR__ . '/Schema/UI.php',
		__DIR__ . '/Schema/Defaults.php',
		__DIR__ . '/Schema/Helpers.php',
		__DIR__ . '/Schema/Normalize.php',
	];

	foreach ($files as $file) {
		if (! file_exists($file)) {
			if (class_exists('WP_InView_Debug')) {
				WP_InView_Debug::error('Missing required schema file', [
					'path'     => $file,
					'exists'   => false,
					'readable' => is_readable($file),
				]);
			}

			if (is_admin()) {
				add_action('admin_notices', function () use ($file) {
					echo '<div class="notice notice-error"><p>';
					echo '<strong>' . esc_html__('WP InView Error', 'wp-inview') . ':</strong> ';
					echo esc_html(
						sprintf(
							/* translators: %s: file name of the missing plugin file. */
							__('Critical plugin file missing: %s. Please reinstall the plugin.', 'wp-inview'),
							basename($file)
						)
					);
					echo '</p></div>';
				});
			} elseif (function_exists('wpinview_should_log') && wpinview_should_log()) {
				error_log('[WP InView] CRITICAL: Missing schema file: ' . $file); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Only with WP_DEBUG / WP_INVIEW_DEBUG.
			}
			return false;
		}

		require_once $file;
	}

	return true;
}

if (! wpinview_require_schema_files()) {
	return;
}

/* This file must be loaded before any Settings/Admin code. */

final class WP_InView_Schema {

	public const SCHEMA_VERSION = 1;

	/** Nazwa atrybutu bloku z konfiguracją animacji. */
	public const BLOCK_ATTRIBUTE_NAME = 'wpInView';

	/**
	 * Definicja atrybutu bloku `wpInView` — jedyne źródło prawdy dla PHP i JS.
	 *
	 * PHP: rejestrowana dla bloków przez WP_InView_BlockAttributes (filtr register_block_type_args).
	 * JS:  przekazywana do edytora jako WP_INVIEW_GLOBALS.blockAttribute i używana w
	 *      src/editor/features/animation/extension/filters.js.
	 *
	 * Bez __(): stała jest czytana przed init (rejestracja bloków), gdy tłumaczeń jeszcze nie ma.
	 *
	 * NIE zmieniać nazwy, struktury, wartości ani kolejności kluczy `default`:
	 * edytor pomija w treści bloku wartość równą domyślnej (porównuje serializowany JSON),
	 * więc każda zmiana zmienia serializację już zapisanych bloków.
	 *
	 * @var array{type:string,default:array<string,mixed>}
	 */
	public const BLOCK_ATTRIBUTE = [
		'type'    => 'object',
		'default' => [
			'enabled'   => false,
			'preset'    => 'move',
			'useGlobal' => true,
			// Per-block toggle. Global cascade parameters live in plugin settings.
			'cascade'   => false,
		],
	];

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

	public static function flush_cache(): void {
		self::$cache_registry = null;
		self::$cache_ui       = null;
		self::$cache_defaults = null;
		self::$cache_package  = null;

	}
}