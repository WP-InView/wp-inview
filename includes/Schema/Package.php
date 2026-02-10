<?php
// includes/Schema/Package.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

trait WP_InView_Schema_Package {

	/**
	 * Payload for wp-admin JS.
	 * Keep this stable and cacheable. This is the single export point.
	 */
	public static function package(): array {
		if (is_array(self::$cache_package)) {
			return self::$cache_package;
		}

		$settings = [];
		if (class_exists('WP_InView_Settings') && method_exists('WP_InView_Settings', 'get')) {
			$settings = (array) WP_InView_Settings::get();
		}

		self::$cache_package = [
			'schemaVersion' => (int) self::SCHEMA_VERSION,
			'pluginVersion' => defined('WP_INVIEW_VERSION') ? (string) WP_INVIEW_VERSION : '',
			'settings'      => $settings,
			'ui'            => (array) self::ui_schema(),
			'defaults'      => (array) self::defaults(),
		];

		return self::$cache_package;
	}
}