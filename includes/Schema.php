<?php
// includes/Schema.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Schema {

	/** @var array<string,mixed>|null */
	private static $cache_registry = null;

	/** @var array<string,mixed>|null */
	private static $cache_ui = null;

	/** @var array<string,mixed>|null */
	private static $cache_defaults = null;

	/** @var array<string,mixed>|null */
	private static $cache_package = null;

	private function __construct() {}

	/**
	 * Dev helper, safe to call any time.
	 */
	public static function flush_cache(): void {
		self::$cache_registry = null;
		self::$cache_ui       = null;
		self::$cache_defaults = null;
		self::$cache_package  = null;
	}

	/* =========================
	 * Registry + UI schema
	 * ========================= */

	public static function presets_registry(): array {
		if (is_array(self::$cache_registry)) {
			return self::$cache_registry;
		}

		self::$cache_registry = [
			'move' => [
				'description' => 'Move + fade-in (directional translate).',
				'fields'      => [
					'once'        => ['type' => 'bool', 'default' => true],
					'direction'   => ['type' => 'string', 'default' => 'up'],
					'distance'    => ['type' => 'int', 'default' => 24],
					'opacityFrom' => ['type' => 'float', 'default' => 0],
					'duration'    => ['type' => 'int', 'default' => 650],
					'delay'       => ['type' => 'int', 'default' => 0],
					'easing'      => ['type' => 'string', 'default' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
					'threshold'   => ['type' => 'float', 'default' => 0.15],
					'rootMargin'  => ['type' => 'string', 'default' => '0px 0px -6% 0px'],
				],
			],
			'fade' => [
				'description' => 'Fade-in only (no translate).',
				'fields'      => [
					'once'        => ['type' => 'bool', 'default' => true],
					'opacityFrom' => ['type' => 'float', 'default' => 0],
					'duration'    => ['type' => 'int', 'default' => 650],
					'delay'       => ['type' => 'int', 'default' => 0],
					'easing'      => ['type' => 'string', 'default' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
					'threshold'   => ['type' => 'float', 'default' => 0.15],
					'rootMargin'  => ['type' => 'string', 'default' => '0px 0px -6% 0px'],
				],
			],
			'zoom' => [
				'description' => 'Zoom + fade-in with optional rubber finish.',
				'fields'      => [
					'once'        => ['type' => 'bool', 'default' => true],
					'zoomMode'    => ['type' => 'string', 'default' => 'in'],
					'scaleFrom'   => ['type' => 'float', 'default' => 0.95],
					'rubberMode'  => ['type' => 'string', 'default' => 'off'],
					'rubberAmp'   => ['type' => 'float', 'default' => 0.035],
					'rubber'      => ['type' => 'bool', 'default' => false],
					'opacityFrom' => ['type' => 'float', 'default' => 0],
					'duration'    => ['type' => 'int', 'default' => 650],
					'delay'       => ['type' => 'int', 'default' => 0],
					'easing'      => ['type' => 'string', 'default' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
					'threshold'   => ['type' => 'float', 'default' => 0.15],
					'rootMargin'  => ['type' => 'string', 'default' => '0px 0px -6% 0px'],
				],
			],
		];

		return self::$cache_registry;
	}

	public static function ui_schema(): array {
		if (is_array(self::$cache_ui)) {
			return self::$cache_ui;
		}

		self::$cache_ui = [
			'animation'      => [
				'fields'   => [
					'duration'    => ['min' => 100, 'max' => 6000, 'step' => 50],
					'delay'       => ['min' => 0, 'max' => 5000, 'step' => 50],
					'distance'    => ['min' => 0, 'max' => 200, 'step' => 1],

					'direction'   => [
						'allowed' => ['up', 'down', 'left', 'right'],
						'chips'   => [
							['label' => 'Up', 'value' => 'up'],
							['label' => 'Down', 'value' => 'down'],
							['label' => 'Left', 'value' => 'left'],
							['label' => 'Right', 'value' => 'right'],
						],
					],

					'zoomMode'    => [
						'allowed' => ['in', 'out'],
						'chips'   => [
							['label' => 'Zoom in', 'value' => 'in'],
							['label' => 'Zoom out', 'value' => 'out'],
						],
					],

					'scaleFrom'   => [
						'min'   => 0.05,
						'max'   => 3.0,
						'step'  => 0.01,
						'modes' => [
							'in'  => ['min' => 0.75, 'max' => 0.99],
							'out' => ['min' => 1.01, 'max' => 1.25],
						],
					],

					'rubberMode'  => [
						'allowed' => ['off', 'soft', 'medium', 'hard', 'custom'],
						'chips'   => [
							['label' => 'Off', 'value' => 'off'],
							['label' => 'Soft', 'value' => 'soft'],
							['label' => 'Medium', 'value' => 'medium'],
							['label' => 'Hard', 'value' => 'hard'],
							['label' => 'Custom…', 'value' => 'custom'],
						],
						'help'    => 'Adds an overshoot finish. Use sparingly.',
					],

					'rubberAmp'   => [
						'min'   => 0,
						'max'   => 0.1,
						'step'  => 0.005,
						'chips' => [
							['label' => 'Soft', 'value' => '0.02'],
							['label' => 'Medium', 'value' => '0.035'],
							['label' => 'Hard', 'value' => '0.055'],
						],
					],

					'opacityFrom' => [
						'min'   => 0,
						'max'   => 1,
						'step'  => 0.05,
						'chips' => [
							['label' => 'Invisible start', 'value' => '0'],
							['label' => 'Soft fade', 'value' => '0.2'],
							['label' => 'Half ghost', 'value' => '0.5'],
							['label' => 'Almost there', 'value' => '0.8'],
							['label' => 'Custom…', 'value' => 'custom'],
						],
					],

					'threshold'   => ['min' => 0, 'max' => 1, 'step' => 0.05],

					'rootMargin'  => [
						'help'    => 'Adjusts how early the animation can trigger. Negative bottom starts earlier.',
						'example' => '0px 0px -6% 0px',
						'maxLen'  => 80,
					],
				],

				'speeds'   => [
					['key' => 'fast', 'label' => 'Fast', 'apply' => ['duration' => 450, 'delay' => 0]],
					['key' => 'regular', 'label' => 'Regular', 'apply' => ['duration' => 650, 'delay' => 0]],
					['key' => 'slow', 'label' => 'Slow', 'apply' => ['duration' => 900, 'delay' => 50]],
					['key' => 'custom', 'label' => 'Custom', 'type' => 'custom'],
				],

				'easing'   => [
					['key' => 'smooth', 'label' => 'Smooth', 'value' => 'cubic-bezier(0.22, 1, 0.36, 1)', 'type' => 'preset'],
					['key' => 'standard', 'label' => 'Standard', 'value' => 'cubic-bezier(0.4, 0, 0.2, 1)', 'type' => 'preset'],
					['key' => 'easeOut', 'label' => 'Ease out', 'value' => 'ease-out', 'type' => 'preset'],
					['key' => 'easeIO', 'label' => 'Ease in-out', 'value' => 'ease-in-out', 'type' => 'preset'],
					['key' => 'linear', 'label' => 'Linear', 'value' => 'linear', 'type' => 'preset'],
					['key' => 'custom', 'label' => 'Custom…', 'value' => 'cubic-bezier(0.4, 0, 0.2, 1)', 'type' => 'custom'],
				],

				'triggers' => [
					['key' => 'natural', 'label' => 'Natural', 'desc' => 'Clear entry into viewport, best default.', 'threshold' => 0.15, 'rootMargin' => '0px 0px -6% 0px', 'type' => 'preset'],
					['key' => 'early_bird', 'label' => 'Early bird', 'desc' => 'Starts a bit earlier, feels snappier.', 'threshold' => 0, 'rootMargin' => '0px 0px -2% 0px', 'type' => 'preset'],
					['key' => 'on_focus', 'label' => 'On focus', 'desc' => 'Triggers when it is more in view.', 'threshold' => 0.4, 'rootMargin' => '0px 0px -4% 0px', 'type' => 'preset'],
					['key' => 'just_in_time', 'label' => 'Just in time', 'desc' => 'Triggers exactly on entry, very predictable.', 'threshold' => 0, 'rootMargin' => '0px', 'type' => 'preset'],
					['key' => 'late_entrance', 'label' => 'Late entrance', 'desc' => 'Waits longer, more subtle.', 'threshold' => 0, 'rootMargin' => '0px 0px -8% 0px', 'type' => 'preset'],
					['key' => 'custom', 'label' => 'Custom…', 'desc' => 'Set values manually.', 'threshold' => 0.15, 'rootMargin' => '0px 0px -6% 0px', 'type' => 'custom'],
				],
			],

			'pageTransition' => [
				'fields' => [
					'variant'  => ['allowed' => ['fade', 'slide'], 'default' => 'fade'],
					'duration' => ['min' => 100, 'max' => 4000, 'step' => 50],
					'easing'   => ['default' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
				],
			],
		];

		return self::$cache_ui;
	}

	/* =========================
	 * Defaults + package
	 * ========================= */

	public static function defaults(): array {
		if (is_array(self::$cache_defaults)) {
			return self::$cache_defaults;
		}

		$out = [
			'animation'      => [
				'presets' => [],
				'cascade' => [
					'mode'     => 'useDelay',
					'step'     => 120,
					'limit'    => 12,
					'selector' => '> *',
				],
			],
			'pageTransition' => [
				'variant'  => 'fade',
				'duration' => 450,
				'easing'   => 'cubic-bezier(0.22, 1, 0.36, 1)',
			],
		];

		foreach (self::presets_registry() as $presetKey => $presetDef) {
			$fields                                  = is_array($presetDef['fields'] ?? null) ? $presetDef['fields'] : [];
			$out['animation']['presets'][$presetKey] = [];

			foreach ($fields as $fieldKey => $fieldDef) {
				$out['animation']['presets'][$presetKey][$fieldKey] = $fieldDef['default'] ?? null;
			}
		}

		self::$cache_defaults = $out;
		return self::$cache_defaults;
	}

	public static function package(): array {
		if (is_array(self::$cache_package)) {
			return self::$cache_package;
		}

		self::$cache_package = [
			'defaults' => self::defaults(),
			'ui'       => self::ui_schema(),
		];

		return self::$cache_package;
	}

	/* =========================
	 * UI helpers
	 * ========================= */

	private static function ui_anim_fields(): array {
		$ui     = self::ui_schema();
		$anim   = is_array($ui['animation'] ?? null) ? $ui['animation'] : [];
		$fields = is_array($anim['fields'] ?? null) ? $anim['fields'] : [];
		return $fields;
	}

	private static function ui_field(string $key): array {
		$fields = self::ui_anim_fields();
		$f      = $fields[$key] ?? [];
		return is_array($f) ? $f : [];
	}

	private static function allowed_for(string $fieldKey): array {
		$f       = self::ui_field($fieldKey);
		$allowed = $f['allowed'] ?? [];
		return is_array($allowed) ? array_values($allowed) : [];
	}

	private static function ui_pt_fields(): array {
		$ui     = self::ui_schema();
		$pt     = is_array($ui['pageTransition'] ?? null) ? $ui['pageTransition'] : [];
		$fields = is_array($pt['fields'] ?? null) ? $pt['fields'] : [];
		return $fields;
	}

	private static function ui_pt_field(string $key): array {
		$fields = self::ui_pt_fields();
		$f      = $fields[$key] ?? [];
		return is_array($f) ? $f : [];
	}

	private static function allowed_for_pt(string $fieldKey): array {
		$f       = self::ui_pt_field($fieldKey);
		$allowed = $f['allowed'] ?? [];
		return is_array($allowed) ? array_values($allowed) : [];
	}

	/* =========================
	 * Sanitizers / clamps
	 * ========================= */

	private static function sanitize_enum_value(array $allowed, string $val, string $default): string {
		if (! $allowed) {
			return $val;
		}
		return in_array($val, $allowed, true) ? $val : $default;
	}

	private static function sanitize_enum(string $fieldKey, string $val, string $default): string {
		$allowed = self::allowed_for($fieldKey);
		return self::sanitize_enum_value($allowed, $val, $default);
	}

	private static function clamp_int($val, int $min, int $max): int {
		$n = (int) $val;
		if ($n < $min) {
			return $min;
		}

		if ($n > $max) {
			return $max;
		}

		return $n;
	}

	private static function clamp_float($val, float $min, float $max): float {
		$n = (float) $val;
		if ($n < $min) {
			return $min;
		}

		if ($n > $max) {
			return $max;
		}

		return $n;
	}

	private static function sanitize_text_maxlen($val, int $maxLen): string {
		$s = is_string($val) ? trim($val) : ($val === null ? '' : trim((string) $val));

		if ($maxLen > 0) {
			if (function_exists('mb_strlen') && function_exists('mb_substr')) {
				if (mb_strlen($s) > $maxLen) {
					$s = (string) mb_substr($s, 0, $maxLen);
				}
			} else {
				if (strlen($s) > $maxLen) {
					$s = substr($s, 0, $maxLen);
				}
			}
		}

		return $s;
	}

	private static function sanitize_root_margin($val, string $default): string {
		$ui     = self::ui_field('rootMargin');
		$maxLen = isset($ui['maxLen']) ? (int) $ui['maxLen'] : 0;

		$s = self::sanitize_text_maxlen($val, $maxLen);
		if ($s === '') {
			return $default;
		}
		return $s;
	}

	/* =========================
	 * Normalization
	 * ========================= */

	private static function resolve_trigger_override(array $src): array {
		$trigger = isset($src['triggerPreset']) ? trim((string) $src['triggerPreset']) : '';
		if (! $trigger || $trigger === 'custom') {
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

					// Special case: rootMargin
					if ($fieldKey === 'rootMargin') {
						$out[$fieldKey] = self::sanitize_root_margin($s, $defaultStr);
						break;
					}

					$ui     = self::ui_field($fieldKey);
					$maxLen = isset($ui['maxLen']) ? (int) $ui['maxLen'] : 0;
					$s      = self::sanitize_text_maxlen($s, $maxLen);

					// allowed enum check (if exists)
					$s = self::sanitize_enum($fieldKey, $s, $defaultStr);

					$out[$fieldKey] = $s;
					break;
				}
			}
		}

		return $out;
	}

	/**
	 * Normalize full settings array (admin).
	 */
	public static function normalize_settings(array $src): array {
		$defaults = self::defaults();

		$out = [
			'animation'      => [
				'presets' => [],
				'cascade' => [
					'mode'     => 'useDelay',
					'step'     => 120,
					'limit'    => 12,
					'selector' => '> *',
				],
			],
			'pageTransition' => [
				'variant'  => 'fade',
				'duration' => 450,
				'easing'   => 'cubic-bezier(0.22, 1, 0.36, 1)',
			],
		];

		$presets = $src['animation']['presets'] ?? [];
		if (! is_array($presets)) {
			$presets = [];
		}

		foreach (self::presets_registry() as $presetKey => $presetDef) {
			$srcPreset                               = is_array($presets[$presetKey] ?? null) ? $presets[$presetKey] : [];
			$out['animation']['presets'][$presetKey] = self::normalize_preset_settings(
				$presetKey,
				$srcPreset,
				$defaults['animation']['presets'][$presetKey] ?? []
			);
		}

		$cascade = $src['animation']['cascade'] ?? [];
		if (! is_array($cascade)) {
			$cascade = [];
		}

		$out['animation']['cascade'] = [
			'mode'     => isset($cascade['mode']) ? (string) $cascade['mode'] : 'useDelay',
			'step'     => isset($cascade['step']) ? (int) $cascade['step'] : 120,
			'limit'    => isset($cascade['limit']) ? (int) $cascade['limit'] : 12,
			'selector' => isset($cascade['selector']) ? (string) $cascade['selector'] : '> *',
		];

		$pt = $src['pageTransition'] ?? [];
		if (! is_array($pt)) {
			$pt = [];
		}

		// pageTransition: harden
		$ptVariant        = isset($pt['variant']) ? trim((string) $pt['variant']) : 'fade';
		$ptVariantAllowed = self::allowed_for_pt('variant');
		$ptVariant        = self::sanitize_enum_value($ptVariantAllowed, $ptVariant, 'fade');

		$ptDurationUi = self::ui_pt_field('duration');
		$ptMin        = isset($ptDurationUi['min']) ? (int) $ptDurationUi['min'] : 0;
		$ptMax        = isset($ptDurationUi['max']) ? (int) $ptDurationUi['max'] : 60000;
		$ptDuration   = isset($pt['duration']) ? self::clamp_int($pt['duration'], $ptMin, $ptMax) : 450;

		$ptEasing = isset($pt['easing']) ? trim((string) $pt['easing']) : 'cubic-bezier(0.22, 1, 0.36, 1)';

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