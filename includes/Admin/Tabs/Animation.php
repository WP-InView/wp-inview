<?php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Admin_Tab_Animation extends WP_InView_Admin_Tab_Base {





	public static function render(): void {

		// ── Data ────────────────────────────────────────────────────────────
		$settings = self::safe_settings('Animation');
		$ui       = self::safe_schema_ui('Animation');

		$animation = self::arr($settings['animation'] ?? null);
		$presets   = self::arr($animation['presets'] ?? null);

		$registry = self::arr(WP_InView_Schema::presets_registry());
		$keys     = array_keys($registry);

		$defaults     = self::arr(WP_InView_Schema::defaults());
		$defaults_all = self::arr($defaults['animation']['presets'] ?? null);

		// ── UI schema (single extraction, passed down via $ctx) ──────────────
		$anim_ui   = self::arr($ui['animation'] ?? null);
		$ui_fields = self::arr($anim_ui['fields'] ?? null);
		$ui_copy   = self::arr($anim_ui['copy'] ?? null);
		$ui_info   = self::arr($anim_ui['info'] ?? null);

		$easing_rows  = self::arr($anim_ui['easing'] ?? null);
		$trigger_rows = self::arr($anim_ui['triggers'] ?? null);

		$opacity_chips = self::arr($ui_fields['opacityFrom']['chips'] ?? null);

		$preset_card_desc_tpl = (string) ($ui_copy['presetCardDescTpl'] ?? 'Applies to blocks using preset {preset}.');

		// ── ctx ─────────────────────────────────────────────────────────────
		$ctx = [
			// settings data
			'settings'             => $settings,
			'keys'                 => $keys,
			'presets'              => $presets,
			'defaults_all'         => $defaults_all,
			'registry'             => $registry,

			// ui schema — partials must NOT call Schema::* themselves
			'ui_fields'            => $ui_fields,
			'ui_copy'              => $ui_copy,
			'ui_info'              => $ui_info,
			'easing_rows'          => $easing_rows,
			'trigger_rows'         => $trigger_rows,
			'opacity_chips'        => $opacity_chips,
			'preset_card_desc_tpl' => $preset_card_desc_tpl,

			// path helper for partials
			'view_base'            => WP_InView_Helpers::path('includes/Admin/Views/tabs/animation/'),
		];

		self::render_view(
			'includes/Admin/Views/tabs/animation/layout.php',
			$ctx,
			__('Animation tab view file is missing. Check plugin deployment.', 'wp-inview'),
			'Missing animation tab view file'
		);
	}
}