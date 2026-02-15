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

					// SECURITY FIX #2: Strict validation based on field type
					switch ($fieldKey) {
					case 'easing':
						// Validate easing format: alphanumeric, dash, dot, parens, comma
						if ($s !== '' && ! preg_match('/^[a-zA-Z0-9\-\.\(\),\s]+$/', $s)) {
							WP_InView_Debug::warn('Invalid easing value rejected', [
								'field' => $fieldKey,
								'value' => $s,
							]);
							$s = $defaultStr;
						}
						break;

					case 'rootMargin':
						// Validate rootMargin format: CSS margin syntax
						if ($s !== '' && ! preg_match('/^-?\d+(\.\d+)?(px|%)?(\s+-?\d+(\.\d+)?(px|%)?){0,3}$/', $s)) {
							WP_InView_Debug::warn('Invalid rootMargin value rejected', [
								'field' => $fieldKey,
								'value' => $s,
							]);
							$s = '0px 0px -10% 0px'; // Safe default
						}
						break;

					case 'direction':
						// Validate direction: only allowed values
						$allowed = ['up', 'down', 'left', 'right'];
						if ($s !== '' && ! in_array($s, $allowed, true)) {
							WP_InView_Debug::warn('Invalid direction value rejected', [
								'field'   => $fieldKey,
								'value'   => $s,
								'allowed' => $allowed,
							]);
							$s = $defaultStr;
						}
						break;

					case 'maskDirection':
						// Validate mask direction
						$allowed = ['up', 'down', 'left', 'right', 'center-horizontal', 'center-vertical'];
						if ($s !== '' && ! in_array($s, $allowed, true)) {
							$s = $defaultStr;
						}
						break;

					case 'maskVariant':
						// Validate mask variant
						$allowed = ['wipe', 'radial'];
						if ($s !== '' && ! in_array($s, $allowed, true)) {
							$s = $defaultStr;
						}
						break;

					case 'zoomMode':
						// Validate zoom mode
						$allowed = ['in', 'out'];
						if ($s !== '' && ! in_array($s, $allowed, true)) {
							$s = $defaultStr;
						}
						break;

					case 'cascadeMode':
						// Validate cascade mode
						$allowed = ['useDelay', 'fixed'];
						if ($s !== '' && ! in_array($s, $allowed, true)) {
							$s = $defaultStr;
						}
						break;

					case 'cascadeSelector':
						// Validate CSS selector (basic check)
						if ($s !== '') {
							// Remove potentially dangerous characters
							$s = preg_replace('/[<>{}]/', '', $s);
							// Limit length
							if (mb_strlen($s) > 200) {
								$s = mb_substr($s, 0, 200);
							}
						}
						break;
					}

					// Apply max length from UI schema
					$maxlen = isset($fieldDef['maxLen']) ? (int) $fieldDef['maxLen'] : 200;
					if (mb_strlen($s) > $maxlen) {
						$s = mb_substr($s, 0, $maxlen);
					}

					$out[$fieldKey] = $s !== '' ? $s : $defaultStr;
					break;
				}
			}
		}

		return $out;
	}

	public static function normalize_settings(array $src): array {
		$defaults = self::defaults();

		// Base output = defaults (single source of truth)
		$out = is_array($defaults) ? $defaults : [];

		// Force current schema version
		$out['schemaVersion'] = (int) self::SCHEMA_VERSION;

		// Hard safety in case defaults were modified/partial
		if (! isset($out['animation']) || ! is_array($out['animation'])) {
			$out['animation'] = ['presets' => [], 'cascade' => []];
		}
		if (! isset($out['animation']['presets']) || ! is_array($out['animation']['presets'])) {
			$out['animation']['presets'] = [];
		}
		if (! isset($out['animation']['cascade']) || ! is_array($out['animation']['cascade'])) {
			$out['animation']['cascade'] = [];
		}
		if (! isset($out['pageTransition']) || ! is_array($out['pageTransition'])) {
			$out['pageTransition'] = [];
		}

		// -------------------------
		// Presets
		// -------------------------
		$presetsSrc = $src['animation']['presets'] ?? [];
		if (! is_array($presetsSrc)) {
			$presetsSrc = [];
		}

		foreach (self::presets_registry() as $presetKey => $_presetDef) {
			$presetKey = (string) $presetKey;

			$srcPreset = is_array($presetsSrc[$presetKey] ?? null) ? $presetsSrc[$presetKey] : [];
			$fallback  = is_array($defaults['animation']['presets'][$presetKey] ?? null) ? $defaults['animation']['presets'][$presetKey] : [];

			$out['animation']['presets'][$presetKey] = self::normalize_preset_settings(
				$presetKey,
				$srcPreset,
				$fallback
			);
		}

		// -------------------------
		// Cascade (global)
		// -------------------------
		$cascadeSrc = $src['animation']['cascade'] ?? [];
		if (! is_array($cascadeSrc)) {
			$cascadeSrc = [];
		}

		$ui        = self::ui_schema();
		$animUi    = is_array($ui['animation'] ?? null) ? $ui['animation'] : [];
		$casBlock  = is_array($animUi['cascade'] ?? null) ? $animUi['cascade'] : [];
		$cascadeUi = is_array($casBlock['fields'] ?? null) ? $casBlock['fields'] : [];

		$defaultsCascade = is_array($defaults['animation']['cascade'] ?? null) ? $defaults['animation']['cascade'] : [];

		$modeAllowed = is_array($cascadeUi['mode']['allowed'] ?? null)
			? array_values($cascadeUi['mode']['allowed'])
			: ['useDelay', 'fixed'];

		$modeDefault = (string) ($defaultsCascade['mode'] ?? 'useDelay');
		$mode        = isset($cascadeSrc['mode']) ? trim((string) $cascadeSrc['mode']) : $modeDefault;
		$mode        = self::sanitize_enum_value($modeAllowed, $mode, $modeDefault);

		$limitMin = isset($cascadeUi['limit']['min']) ? (int) $cascadeUi['limit']['min'] : 1;
		$limitMax = isset($cascadeUi['limit']['max']) ? (int) $cascadeUi['limit']['max'] : 200;

		$stepMin = isset($cascadeUi['step']['min']) ? (int) $cascadeUi['step']['min'] : 0;
		$stepMax = isset($cascadeUi['step']['max']) ? (int) $cascadeUi['step']['max'] : 2000;

		$limitDefault = (int) ($defaultsCascade['limit'] ?? 12);
		$stepDefault  = (int) ($defaultsCascade['step'] ?? 120);

		$limit = isset($cascadeSrc['limit'])
			? self::clamp_int($cascadeSrc['limit'], $limitMin, $limitMax)
			: $limitDefault;

		$step = isset($cascadeSrc['step'])
			? self::clamp_int($cascadeSrc['step'], $stepMin, $stepMax)
			: $stepDefault;

		$selectorDefault = (string) ($defaultsCascade['selector'] ?? '> *');

		$selectorRaw = isset($cascadeSrc['selector']) ? (string) $cascadeSrc['selector'] : $selectorDefault;
		$selectorRaw = trim($selectorRaw);

		$selectorMaxLen = isset($cascadeUi['selector']['maxLen']) ? (int) $cascadeUi['selector']['maxLen'] : 120;
		$selector       = self::sanitize_text_maxlen($selectorRaw, $selectorMaxLen);
		$selector       = trim($selector);

		if ($selector === '') {
			$selector = $selectorDefault !== '' ? $selectorDefault : '> *';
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

		$ptDefaults = is_array($defaults['pageTransition'] ?? null) ? $defaults['pageTransition'] : [];

		$ptVariantDefault = (string) ($ptDefaults['variant'] ?? 'fade');
		$ptVariant        = isset($pt['variant']) ? trim((string) $pt['variant']) : $ptVariantDefault;
		$ptVariantAllowed = self::allowed_for_pt('variant');
		$ptVariant        = self::sanitize_enum_value($ptVariantAllowed, $ptVariant, $ptVariantDefault);

		$ptDurationUi = self::ui_pt_field('duration');
		$ptMin        = isset($ptDurationUi['min']) ? (int) $ptDurationUi['min'] : 0;
		$ptMax        = isset($ptDurationUi['max']) ? (int) $ptDurationUi['max'] : 60000;

		$ptDurationDefault = (int) ($ptDefaults['duration'] ?? 450);
		$ptDuration        = isset($pt['duration'])
			? self::clamp_int($pt['duration'], $ptMin, $ptMax)
			: $ptDurationDefault;

		$ptEasingUi     = self::ui_pt_field('easing');
		$ptEasingMaxLen = isset($ptEasingUi['maxLen']) ? (int) $ptEasingUi['maxLen'] : 120;

		$ptEasingDefault = (string) ($ptDefaults['easing'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)');
		$ptEasing        = isset($pt['easing']) ? trim((string) $pt['easing']) : $ptEasingDefault;
		$ptEasing        = self::sanitize_text_maxlen($ptEasing, $ptEasingMaxLen);
		$ptEasing        = trim($ptEasing);

		if ($ptEasing === '') {
			$ptEasing = $ptEasingDefault !== '' ? $ptEasingDefault : 'cubic-bezier(0.22, 1, 0.36, 1)';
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