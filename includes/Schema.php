<?php
// includes/Schema.php

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Schema {

	public static function presets_registry(): array {
		return [
			'move' => [
				'label'       => 'Move',
				'description' => 'Move + fade-in (directional translate).',
				'fields'      => [
					'once'        => ['type' => 'bool', 'default' => true],
					'direction'   => ['type' => 'string', 'default' => 'up'],
					'distance'    => ['type' => 'int', 'default' => 24],
					'opacityFrom' => ['type' => 'float', 'default' => 0.8],
					'duration'    => ['type' => 'int', 'default' => 650],
					'delay'       => ['type' => 'int', 'default' => 0],
					'easing'      => ['type' => 'string', 'default' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
					'threshold'   => ['type' => 'float', 'default' => 0.15],
					'rootMargin'  => ['type' => 'string', 'default' => '0px 0px -6% 0px'],
				],
			],
			'fade' => [
				'label'       => 'Fade',
				'description' => 'Fade-in only (no translate).',
				'fields'      => [
					'once'        => ['type' => 'bool', 'default' => true],
					'opacityFrom' => ['type' => 'float', 'default' => 0.2],
					'duration'    => ['type' => 'int', 'default' => 650],
					'delay'       => ['type' => 'int', 'default' => 0],
					'easing'      => ['type' => 'string', 'default' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
					'threshold'   => ['type' => 'float', 'default' => 0.15],
					'rootMargin'  => ['type' => 'string', 'default' => '0px 0px -6% 0px'],
				],
			],
			'zoom' => [
				'label'       => 'Zoom',
				'description' => 'Zoom + fade-in with optional rubber finish.',
				'fields'      => [
					'once'        => ['type' => 'bool', 'default' => true],
					'zoomMode'    => ['type' => 'string', 'default' => 'in'],
					'scaleFrom'   => ['type' => 'float', 'default' => 0.9],
					'rubberMode'  => ['type' => 'string', 'default' => 'off'],
					'rubberAmp'   => ['type' => 'float', 'default' => 0.035],
					'rubber'      => ['type' => 'bool', 'default' => false],
					'opacityFrom' => ['type' => 'float', 'default' => 1],
					'duration'    => ['type' => 'int', 'default' => 650],
					'delay'       => ['type' => 'int', 'default' => 0],
					'easing'      => ['type' => 'string', 'default' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
					'threshold'   => ['type' => 'float', 'default' => 0.15],
					'rootMargin'  => ['type' => 'string', 'default' => '0px 0px -6% 0px'],
				],
			],
		];
	}

	public static function ui_schema(): array {
		return [
			'animation'      => [
				'copy'         => [
					'presetCardDescTpl' => 'Applies to blocks using preset {preset}.',
					'easingTip'         => 'Tip: if you don’t know what to pick, choose Smooth.',
					'triggerTip'        => 'Tip: if you don’t know what to pick, choose Natural.',
					'scaleFromHint'     => 'Shown as percent. Stored as scale. Example: 92% equals 0.92.',
					'rubberAmpHint'     => 'Example: 3.5% equals 0.035',
				],
				'fields'       => [
					'once'        => [
						'label'     => 'Animate once',
						'help'      => 'Run only on first view.',
						'direction' => [
							'allowed' => ['up', 'down', 'left', 'right'],
							'chips'   => [
								['label' => 'Up', 'value' => 'up'],
								['label' => 'Down', 'value' => 'down'],
								['label' => 'Left', 'value' => 'left'],
								['label' => 'Right', 'value' => 'right'],
							],
						],
					],
					'direction'   => [
						'label'   => 'Direction',
						'help'    => 'Where the element comes from.',
						'allowed' => ['up', 'down', 'left', 'right'],
						'options' => [
							['label' => 'Up', 'value' => 'up'],
							['label' => 'Down', 'value' => 'down'],
							['label' => 'Left', 'value' => 'left'],
							['label' => 'Right', 'value' => 'right'],
						],
					],
					'duration'    => [
						'label' => 'Duration',
						'help'  => 'Animation time (ms).',
						'min'   => 100,
						'max'   => 6000,
						'step'  => 50,
					],
					'delay'       => [
						'label' => 'Delay',
						'help'  => 'Wait before starting (ms).',
						'min'   => 0,
						'max'   => 5000,
						'step'  => 50,
					],
					'distance'    => [
						'label' => 'Distance',
						'help'  => 'How far the element moves (px).',
						'min'   => 0,
						'max'   => 200,
						'step'  => 1,
					],
					'zoomMode'    => [
						'label'   => 'Zoom mode',
						'help'    => 'In starts below 1, Out starts above 1. Always ends at 1.',
						'allowed' => ['in', 'out'],
						'options' => [
							['label' => 'Zoom in', 'value' => 'in'],
							['label' => 'Zoom out', 'value' => 'out'],
						],
					],
					'scaleFrom'   => [
						'label'     => 'Scale start',
						'help'      => 'Shown as percent. Stored as scale. Example: 92% equals 0.92.',
						// UI clamps per mode.
						// This is the safe overall range for storage.
						'min'       => 0.05,
						'max'       => 3.0,
						'step'      => 0.01,
						'modes'     => [
							'in'  => ['min' => 0.75, 'max' => 0.99],
							'out' => ['min' => 1.01, 'max' => 1.25],
						],
						'uiPercent' => [
							'min'  => 50,
							'max'  => 150,
							'step' => 1,
						],
					],
					'rubberMode'  => [
						'label'   => 'Rubber',
						'allowed' => ['off', 'soft', 'medium', 'hard', 'custom'],
						'chips'   => [
							['label' => 'Off', 'value' => 'off'],
							['label' => 'Soft', 'value' => 'soft'],
							['label' => 'Medium', 'value' => 'medium'],
							['label' => 'Hard', 'value' => 'hard'],
							['label' => 'Custom…', 'value' => 'custom'],
						],
						'help'    => 'Adds a small overshoot at the end. Custom unlocks amplitude.',
					],
					'rubberAmp'   => [
						'label' => 'Rubber amplitude',
						'help'  => 'Example: 3.5% equals 0.035',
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
						'label' => 'Opacity from',
						'help'  => 'Pick a start transparency. Custom unlocks manual value.',
						'min'   => 0,
						'max'   => 1,
						'step'  => 0.05,
						'chips' => [
							['label' => 'Invisible start', 'value' => '0'],
							['label' => 'Soft fade', 'value' => '0.2'],
							['label' => 'Half ghost', 'value' => '0.5'],
							['label' => 'Almost there', 'value' => '0.8'],
							['label' => 'Visible', 'value' => '1'],
							['label' => 'Custom…', 'value' => 'custom'],
						],
					],
					'easing'      => [
						'label' => 'Easing',
						'help'  => 'Pick a feel. Custom unlocks the curve input.',
					],
					'trigger'     => [
						'label' => 'Trigger',
						'help'  => 'Choose when the animation starts. Custom unlocks manual values.',
					],
					'threshold'   => [
						'label' => 'Trigger threshold',
						'help'  => 'How much needs to be visible (0–1).',
						'min'   => 0,
						'max'   => 1,
						'step'  => 0.05,
					],
					'rootMargin'  => [
						'label'   => 'Root margin',
						'help'    => 'Adjusts how early the animation can trigger. Negative bottom starts earlier.',
						'example' => '0px 0px -10% 0px',
						'maxLen'  => 80,
					],
				],
				'placeholders' => [
					'blur' => [
						'label'     => 'Blur',
						'help'      => 'Placeholder. Feature will be added after refactor.',
						'text'      => 'Coming soon',
						'visibleIn' => ['zoom'],
					],
				],
				'speeds'       => [
					['key' => 'fast', 'label' => 'Fast', 'apply' => ['duration' => 450, 'delay' => 0]],
					['key' => 'regular', 'label' => 'Regular', 'apply' => ['duration' => 650, 'delay' => 0]],
					['key' => 'slow', 'label' => 'Slow', 'apply' => ['duration' => 900, 'delay' => 50]],
					['key' => 'custom', 'label' => 'Custom', 'type' => 'custom'],
				],
				'easing'       => [
					['key' => 'smooth', 'label' => 'Smooth', 'value' => 'cubic-bezier(0.22, 1, 0.36, 1)', 'type' => 'preset'],
					['key' => 'standard', 'label' => 'Standard', 'value' => 'cubic-bezier(0.4, 0, 0.2, 1)', 'type' => 'preset'],
					['key' => 'easeOut', 'label' => 'Ease out', 'value' => 'cubic-bezier(0, 0, 0.58, 1)', 'type' => 'preset'],
					['key' => 'easeIO', 'label' => 'Ease in-out', 'value' => 'cubic-bezier(0.42, 0, 0.58, 1)', 'type' => 'preset'],
					['key' => 'linear', 'label' => 'Linear', 'value' => 'cubic-bezier(0, 0, 1, 1)', 'type' => 'preset'],
					['key' => 'custom', 'label' => 'Custom…', 'value' => 'cubic-bezier(0.4, 0, 0.2, 1)', 'type' => 'custom'],
				],
				'triggers'     => [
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

		// Start from defaults, so defaults remain the single source of truth.
		$out = $defaults;

		$src_animation = $src['animation'] ?? [];
		if (! is_array($src_animation)) {
			$src_animation = [];
		}

		$src_presets = $src_animation['presets'] ?? [];
		if (! is_array($src_presets)) {
			$src_presets = [];
		}

		// Normalize presets strictly by registry.
		foreach (self::presets_registry() as $presetKey => $presetDef) {
			$srcPreset = is_array($src_presets[$presetKey] ?? null) ? $src_presets[$presetKey] : [];

			$out['animation']['presets'][$presetKey] = self::normalize_preset_settings(
				$presetKey,
				$srcPreset,
				$defaults['animation']['presets'][$presetKey] ?? []
			);
		}

		// Normalize cascade, keep defaults as base.
		$src_cascade = $src_animation['cascade'] ?? [];
		if (! is_array($src_cascade)) {
			$src_cascade = [];
		}

		$def_cascade = $defaults['animation']['cascade'] ?? [];
		if (! is_array($def_cascade)) {
			$def_cascade = [
				'mode'     => 'useDelay',
				'step'     => 120,
				'limit'    => 12,
				'selector' => '> *',
			];
		}

		$out['animation']['cascade'] = [
			'mode'     => isset($src_cascade['mode']) ? (string) $src_cascade['mode'] : (string) ($def_cascade['mode'] ?? 'useDelay'),
			'step'     => isset($src_cascade['step']) ? (int) $src_cascade['step'] : (int) ($def_cascade['step'] ?? 120),
			'limit'    => isset($src_cascade['limit']) ? (int) $src_cascade['limit'] : (int) ($def_cascade['limit'] ?? 12),
			'selector' => isset($src_cascade['selector']) ? (string) $src_cascade['selector'] : (string) ($def_cascade['selector'] ?? '> *'),
		];

		// Normalize pageTransition, keep defaults as base.
		$src_pt = $src['pageTransition'] ?? [];
		if (! is_array($src_pt)) {
			$src_pt = [];
		}

		$def_pt = $defaults['pageTransition'] ?? [];
		if (! is_array($def_pt)) {
			$def_pt = [
				'variant'  => 'fade',
				'duration' => 450,
				'easing'   => 'cubic-bezier(0.22, 1, 0.36, 1)',
			];
		}

		$out['pageTransition'] = [
			'variant'  => isset($src_pt['variant']) ? (string) $src_pt['variant'] : (string) ($def_pt['variant'] ?? 'fade'),
			'duration' => isset($src_pt['duration']) ? (int) $src_pt['duration'] : (int) ($def_pt['duration'] ?? 450),
			'easing'   => isset($src_pt['easing']) ? (string) $src_pt['easing'] : (string) ($def_pt['easing'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)'),
		];

		return $out;
	}

	public static function sanitize_settings(array $src): array {
		// Backward-compatible alias.
		return self::normalize_settings($src);
	}
}