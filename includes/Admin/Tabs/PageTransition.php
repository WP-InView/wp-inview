<?php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Admin_Tab_PageTransition extends WP_InView_Admin_Tab_Base {



	public static function render(): void {
		$settings = self::safe_settings('PageTransition');

		$pt = isset($settings['pageTransition']) && is_array($settings['pageTransition'])
			? $settings['pageTransition']
			: [];

		$registry = WP_InView_Schema::page_transition_registry();
		$registry = is_array($registry) ? $registry : [];

		// Defaults as safety net (registry-driven)
		$defaults   = WP_InView_Schema::defaults();
		$ptDefaults = is_array($defaults['pageTransition'] ?? null) ? $defaults['pageTransition'] : [];

		// Enabled: strict checkbox semantics (prefer stored value, fallback default)
		$enabled = isset($pt['enabled'])
			? (bool) $pt['enabled']
			: (bool) ($ptDefaults['enabled'] ?? false);

		// Active variant: fallback to default, then to first registry key
		$activeVariant = isset($pt['activeVariant']) && is_string($pt['activeVariant']) && $pt['activeVariant'] !== ''
			? (string) $pt['activeVariant']
			: (string) ($ptDefaults['activeVariant'] ?? 'fade');

		$variants = isset($pt['variants']) && is_array($pt['variants']) ? $pt['variants'] : [];

		// Ensure all registry variants exist in ctx (important right after adding new variants like blur)
		foreach ($registry as $k => $_def) {
			$k = (string) $k;
			if (! isset($variants[$k]) || ! is_array($variants[$k])) {
				// fallback from defaults if present, else empty
				$variants[$k] = is_array(($ptDefaults['variants'][$k] ?? null)) ? $ptDefaults['variants'][$k] : [];
			}
		}

		$ui    = self::safe_schema_ui('PageTransition');
		$pt_ui = is_array($ui['pageTransition'] ?? null) ? $ui['pageTransition'] : [];

		$ctx = [
			'settings'      => $settings, // future-proof, header may want it
			'enabled'       => $enabled,
			'activeVariant' => $activeVariant,
			'variants'      => $variants,
			'registry'      => $registry,
			'ui'            => $pt_ui,
		];

		self::render_view(
			'includes/Admin/Views/tabs/page-transition/layout.php',
			$ctx,
			__('Page Transition view missing. Check plugin deployment.', 'wp-inview')
		);
	}
}