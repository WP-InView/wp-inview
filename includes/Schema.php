<?php
// includes/Schema.php

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Schema {

	public static function presets_registry(): array {
		return [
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
					'rootMargin'  => ['type' => 'string', 'default' => '0px 0px -10% 0px'],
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
					'rootMargin'  => ['type' => 'string', 'default' => '0px 0px -10% 0px'],
				],
			],
			'zoom' => [
				'description' => 'Zoom + fade-in with optional rubber finish.',
				'fields'      => [
					'once'        => ['type' => 'bool', 'default' => true],
					'zoomMode'    => ['type' => 'string', 'default' => 'in'],
					'scaleFrom'   => ['type' => 'float', 'default' => 0.9],
					'rubberMode'  => ['type' => 'string', 'default' => 'off'],
					'rubberAmp'   => ['type' => 'float', 'default' => 0.035],
					'rubber'      => ['type' => 'bool', 'default' => false],
					'opacityFrom' => ['type' => 'float', 'default' => 0],
					'duration'    => ['type' => 'int', 'default' => 650],
					'delay'       => ['type' => 'int', 'default' => 0],
					'easing'      => ['type' => 'string', 'default' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
					'threshold'   => ['type' => 'float', 'default' => 0.15],
					'rootMargin'  => ['type' => 'string', 'default' => '0px 0px -10% 0px'],
				],
			],
		];
	}

	public static function ui_schema(): array {
		return [
			'animation'      => [
				'fields'   => [
					'duration'    => ['min' => 100, 'max' => 6000, 'step' => 50],
					'delay'       => ['min' => 0, 'max' => 5000, 'step' => 50],
					'distance'    => ['min' => 0, 'max' => 200, 'step' => 1],
					'zoomMode'    => ['allowed' => ['in', 'out']],
					'scaleFrom'   => [
						// UI clamps per mode.
						// This is the safe overall range for storage.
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
						'example' => '0px 0px -10% 0px',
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
					['key' => 'custom', 'label' => 'Custom…', 'desc' => 'Set values manually.', 'threshold' => 0.15, 'rootMargin' => '0px 0px -10% 0px', 'type' => 'custom'],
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
	}

	public static function defaults(): array {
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

		return $out;
	}

	public static function package(): array {
		return [
			'defaults' => self::defaults(),
			'ui'       => self::ui_schema(),
		];
	}

	private static function resolve_trigger_override(array $src): array {
		$trigger = isset($src['triggerPreset']) ? trim((string) $src['triggerPreset']) : '';
		if (! $trigger || $trigger === 'custom') {
			return [null, null];
		}

		$ui   = self::ui_schema();
		$rows = $ui['animation']['triggers'] ?? [];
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

		// Apply trigger preset overrides (UI helper).
		[$thresholdOverride, $rootMarginOverride] = self::resolve_trigger_override($src);

		foreach ($fields as $fieldKey => $fieldDef) {
			$type    = (string) ($fieldDef['type'] ?? 'string');
			$default = $fieldDef['default'] ?? null;

			// base value from src -> fallback -> default
			$val = array_key_exists($fieldKey, $src)
				? $src[$fieldKey]
				: (array_key_exists($fieldKey, $fallback) ? $fallback[$fieldKey] : $default);

			// Apply overrides if needed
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
			case 'int':
				$out[$fieldKey] = (int) $val;
				break;
			case 'float':
				$out[$fieldKey] = (float) $val;
				break;
			default:
				$out[$fieldKey] = is_string($val) ? trim($val) : (string) $val;
				break;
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

		$out['pageTransition'] = [
			'variant'  => isset($pt['variant']) ? (string) $pt['variant'] : 'fade',
			'duration' => isset($pt['duration']) ? (int) $pt['duration'] : 450,
			'easing'   => isset($pt['easing']) ? (string) $pt['easing'] : 'cubic-bezier(0.22, 1, 0.36, 1)',
		];

		return $out;
	}

	public static function sanitize_settings(array $src): array {
		// Backward-compatible alias.
		return self::normalize_settings($src);
	}
}