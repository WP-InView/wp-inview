<?php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Admin_Tab_Cascade extends WP_InView_Admin_Tab_Base {





	public static function render(): void {
		$settings = self::safe_settings('Cascade');
		$ui       = self::safe_schema_ui('Cascade');

		$animation = self::arr($settings['animation'] ?? null);
		$cascade   = self::arr($animation['cascade'] ?? null);

		$anim_ui   = self::arr($ui['animation'] ?? null);
		$cas_ui    = self::arr($anim_ui['cascade'] ?? null);
		$ui_fields = self::arr($cas_ui['fields'] ?? null);

		$ui_cascade_info = self::arr($cas_ui['info'] ?? null);
		$ui_cascade_copy = self::arr($cas_ui['copy'] ?? null);

		$selector = array_key_exists('selector', $cascade) ? (string) $cascade['selector'] : '';
		$limit    = array_key_exists('limit', $cascade) ? (int) $cascade['limit'] : 12;
		$step     = array_key_exists('step', $cascade) ? (int) $cascade['step'] : 120;

		$ui_selector = self::arr($ui_fields['selector'] ?? null);
		$ui_limit    = self::arr($ui_fields['limit'] ?? null);
		$ui_step     = self::arr($ui_fields['step'] ?? null);

		$ctx = [
			// values
			'selector'        => $selector,
			'limit'           => $limit,
			'step'            => $step,

			// ui
			'ui_selector'     => $ui_selector,
			'ui_limit'        => $ui_limit,
			'ui_step'         => $ui_step,
			'ui_cascade_info' => $ui_cascade_info,
			'ui_cascade_copy' => $ui_cascade_copy,
		];

		self::render_view(
			'includes/Admin/Views/tabs/cascade/layout.php',
			$ctx,
			__('Cascade tab view file is missing. Check plugin deployment.', 'wp-inview'),
			'Missing cascade tab view file'
		);
	}
}
