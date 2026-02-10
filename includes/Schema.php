<?php
// includes/Schema.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

require_once __DIR__ . '/Schema/Registry.php';
require_once __DIR__ . '/Schema/UI.php';
require_once __DIR__ . '/Schema/Defaults.php';
require_once __DIR__ . '/Schema/Helpers.php';
require_once __DIR__ . '/Schema/Normalize.php';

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

	public static function flush_cache(): void {
		self::$cache_registry = null;
		self::$cache_ui       = null;
		self::$cache_defaults = null;
		self::$cache_package  = null;
	}
}