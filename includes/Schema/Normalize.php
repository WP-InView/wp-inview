<?php
// includes/Schema/Normalize.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

trait WP_InView_Schema_Normalize {

	/**
	 * If triggerPreset points to a preset trigger (not custom), override threshold/rootMargin.
	 *
	 * @return array{0: float|null, 1: string|null}
	 */
	private static function resolve_trigger_override(array $src): array {
		$trigger = isset($src['triggerPreset']) ? trim((string) $src['triggerPreset']) : '';
		if ($trigger === '' || $trigger === 'custom') {
			return [null, null];
		}

		$ui   = self::ui_schema();
		$anim = is_array($ui['animation'] ?? null) ? $ui['animation'] : [];
		$rows = $anim['triggers'] ?? [];

		if (! is_array($rows)) {
			return [null, null];
		}

		foreach ($rows as $row) {
			if (! is_array($row)) {
				continue;
			}

			$type = (string) ($row['type'] ?? '');
			$key  = (string) ($row['key'] ?? '');

			if ($type !== 'preset' || $key !== $trigger) {
				continue;
			}

			$thr = array_key_exists('threshold', $row) ? (float) $row['threshold'] : null;
			$rm  = array_key_exists('rootMargin', $row) ? (string) $row['rootMargin'] : null;

			return [$thr, $rm];
		}

		return [null, null];
	}

	private static function normalize_preset_settings(string $presetKey, array $src, array $fallback = []): array {
		$registry = self::presets_registry();
		$def      = $registry[$presetKey] ?? null;
		$fields   = is_array($def['fields'] ?? null) ? $def['fields'] : [];

		$out = [];

		[$thresholdOverride, $rootMarginOverride] = self::resolve_trigger_override($src);

		foreach ($fields as $fieldKey => $fieldDef) {
			$type    = (string) ($fieldDef['type'] ?? 'string');
			$default = $fieldDef['default'] ?? null;

			$val = array_key_exists($fieldKey, $src)
				? $src[$fieldKey]
				: (array_key_exists($fieldKey, $fallback) ? $fallback[$fieldKey] : $default);

			// Trigger preset overrides (UI helper field must be preserved in registry)
			if ($fieldKey === 'threshold' && $thresholdOverride !== null) {
				$val = $thresholdOverride;
			}
			if ($fieldKey === 'rootMargin' && $rootMarginOverride !== null) {
				$val = $rootMarginOverride;
			}

			switch ($type) {
			case 'bool':
				$out[$fieldKey] = (bool) $val;
				break;

			case 'int':{
					$ui             = self::ui_field($fieldKey);
					$min            = isset($ui['min']) ? (int) $ui['min'] : PHP_INT_MIN;
					$max            = isset($ui['max']) ? (int) $ui['max'] : PHP_INT_MAX;
					$out[$fieldKey] = self::clamp_int($val, $min, $max);
					break;
				}

			case 'float':{
					$ui             = self::ui_field($fieldKey);
					$min            = isset($ui['min']) ? (float) $ui['min'] : -PHP_FLOAT_MAX;
					$max            = isset($ui['max']) ? (float) $ui['max'] : PHP_FLOAT_MAX;
					$out[$fieldKey] = self::clamp_float($val, $min, $max);
					break;
				}

			default: {
					$defaultStr = is_string($default) ? $default : (string) ($default ?? '');
					$s          = trim(is_string($val) ? $val : ($val === null ? '' : (string) $val));

					if ($fieldKey === 'rootMargin') {
						$out[$fieldKey] = self::sanitize_root_margin($s, $defaultStr);
						break;
					}

					$ui     = self::ui_field($fieldKey);
					$maxLen = isset($ui['maxLen']) ? (int) $ui['maxLen'] : 0;
					$s      = self::sanitize_text_maxlen($s, $maxLen);
					$s      = self::sanitize_enum($fieldKey, $s, $defaultStr);

					$out[$fieldKey] = $s;
					break;
				}
			}
		}

		return $out;
	}

	public static function normalize_settings(array $src): array {
		$defaults = self::defaults();

		$out = [
			'schemaVersion'  => (int) self::SCHEMA_VERSION,

			'animation'      => [
				'presets' => [],
				'cascade' => [
					'mode'     => 'useDelay',
					'step'     => 120,
					'limit'    => 12,
					'selector' => '> *',
				],
			],

			// Placeholder tab for now, but data must be sanitized anyway.
			'pageTransition' => [
				'variant'  => 'fade',
				'duration' => 450,
				'easing'   => 'cubic-bezier(0.22, 1, 0.36, 1)',
			],
		];

		// -------------------------
		// Presets
		// -------------------------
		$presets = $src['animation']['presets'] ?? [];
		if (! is_array($presets)) {
			$presets = [];
		}

		foreach (self::presets_registry() as $presetKey => $_presetDef) {
			$srcPreset                               = is_array($presets[$presetKey] ?? null) ? $presets[$presetKey] : [];
			$out['animation']['presets'][$presetKey] = self::normalize_preset_settings(
				(string) $presetKey,
				$srcPreset,
				$defaults['animation']['presets'][$presetKey] ?? []
			);
		}

		// -------------------------
		// Cascade (global)
		// -------------------------
		$cascade = $src['animation']['cascade'] ?? [];
		if (! is_array($cascade)) {
			$cascade = [];
		}

		$ui        = self::ui_schema();
		$animUi    = is_array($ui['animation'] ?? null) ? $ui['animation'] : [];
		$cascadeUi = is_array($animUi['cascade']['fields'] ?? null) ? $animUi['cascade']['fields'] : [];

		$modeAllowed = ['useDelay', 'fixed'];
		$mode        = isset($cascade['mode']) ? trim((string) $cascade['mode']) : 'useDelay';
		if (! in_array($mode, $modeAllowed, true)) {
			$mode = 'useDelay';
		}

		$limitMin = isset($cascadeUi['limit']['min']) ? (int) $cascadeUi['limit']['min'] : 1;
		$limitMax = isset($cascadeUi['limit']['max']) ? (int) $cascadeUi['limit']['max'] : 200;

		$stepMin = isset($cascadeUi['step']['min']) ? (int) $cascadeUi['step']['min'] : 0;
		$stepMax = isset($cascadeUi['step']['max']) ? (int) $cascadeUi['step']['max'] : 2000;

		$limit = isset($cascade['limit']) ? self::clamp_int($cascade['limit'], $limitMin, $limitMax) : 12;
		$step  = isset($cascade['step']) ? self::clamp_int($cascade['step'], $stepMin, $stepMax) : 120;

		$selectorRaw = isset($cascade['selector']) ? (string) $cascade['selector'] : '> *';
		$selectorRaw = trim($selectorRaw) === '' ? '> *' : $selectorRaw;
		$selector    = self::sanitize_text_maxlen(wp_strip_all_tags($selectorRaw), 120);
		if ($selector === '') {
			$selector = '> *';
		}

		$out['animation']['cascade'] = [
			'mode'     => $mode,
			'step'     => $step,
			'limit'    => $limit,
			'selector' => $selector,
		];

		// -------------------------
		// Page transition (placeholder, but sanitize)
		// -------------------------
		$pt = $src['pageTransition'] ?? [];
		if (! is_array($pt)) {
			$pt = [];
		}

		$ptVariant        = isset($pt['variant']) ? trim((string) $pt['variant']) : 'fade';
		$ptVariantAllowed = self::allowed_for_pt('variant');
		$ptVariant        = self::sanitize_enum_value($ptVariantAllowed, $ptVariant, 'fade');

		$ptDurationUi = self::ui_pt_field('duration');
		$ptMin        = isset($ptDurationUi['min']) ? (int) $ptDurationUi['min'] : 0;
		$ptMax        = isset($ptDurationUi['max']) ? (int) $ptDurationUi['max'] : 60000;
		$ptDuration   = isset($pt['duration']) ? self::clamp_int($pt['duration'], $ptMin, $ptMax) : 450;

		$ptEasingUi     = self::ui_pt_field('easing');
		$ptEasingMaxLen = isset($ptEasingUi['maxLen']) ? (int) $ptEasingUi['maxLen'] : 120;
		$ptEasing       = isset($pt['easing']) ? trim((string) $pt['easing']) : 'cubic-bezier(0.22, 1, 0.36, 1)';
		$ptEasing       = self::sanitize_text_maxlen(wp_strip_all_tags($ptEasing), $ptEasingMaxLen);
		if ($ptEasing === '') {
			$ptEasing = 'cubic-bezier(0.22, 1, 0.36, 1)';
		}

		$out['pageTransition'] = [
			'variant'  => $ptVariant,
			'duration' => $ptDuration,
			'easing'   => $ptEasing,
		];

		return $out;
	}

	public static function sanitize_settings(array $src): array {
		return self::normalize_settings($src);
	}
}