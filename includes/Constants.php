<?php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Identifiers shared across the plugin (option names, admin page, tabs).
 *
 * wp-inview.php (bootstrap, runs before the classes are loaded) and
 * uninstall.php (runs without the plugin loaded) repeat OPTION_KEY,
 * INSTALL_VERSION_OPTION and PAGE_SLUG as literals: keep them in sync.
 */
final class WP_InView_Constants {

	/** Main settings option (wp_options). */
	public const OPTION_KEY = 'wp_inview_settings';

	/** Settings API group (register_setting / settings_fields / option_page). */
	public const OPTION_GROUP = 'wp_inview';

	/** Plugin version that made a fresh install (set on activation). */
	public const INSTALL_VERSION_OPTION = 'wp_inview_install_version';

	/** Admin page slug (Settings → WP InView). */
	public const PAGE_SLUG = 'wp-inview';

	/** Admin tabs, in menu order. */
	public const TABS = ['animation', 'cascade', 'transition', 'settings'];

	/** Tab used when none (or an unknown one) is requested. */
	public const DEFAULT_TAB = 'animation';
}
