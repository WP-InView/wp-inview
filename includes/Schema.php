<?php
if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Schema {

	public static function presets_registry(): array {
		return [
			'move' => [
				'description' => 'Move + fade-in from a direction.',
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
				'description' => 'Fade-in only.',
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
		];
	}

	public static function ui_schema(): array {
		return [
			'animation'      => [
				'fields'   => [
					'duration'    => ['min' => 100, 'max' => 6000, 'step' => 50],
					'delay'       => ['min' => 0, 'max' => 5000, 'step' => 50],
					'distance'    => ['min' => 0, 'max' => 200, 'step' => 1],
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
					[
						'key'        => 'natural',
						'label'      => 'Natural',
						'desc'       => 'Clear entry into viewport, best default.',
						'threshold'  => 0.15,
						'rootMargin' => '0px 0px -6% 0px',
						'type'       => 'preset',
					],
					[
						'key'        => 'early_bird',
						'label'      => 'Early bird',
						'desc'       => 'Starts a bit earlier, feels snappier.',
						'threshold'  => 0.0,
						'rootMargin' => '0px 0px -2% 0px',
						'type'       => 'preset',
					],
					[
						'key'        => 'on_focus',
						'label'      => 'On focus',
						'desc'       => 'Triggers when it is more in view.',
						'threshold'  => 0.4,
						'rootMargin' => '0px 0px -4% 0px',
						'type'       => 'preset',
					],
					[
						'key'        => 'just_in_time',
						'label'      => 'Just in time',
						'desc'       => 'Triggers exactly on entry, very predictable.',
						'threshold'  => 0.0,
						'rootMargin' => '0px',
						'type'       => 'preset',
					],
					[
						'key'        => 'late_entrance',
						'label'      => 'Late entrance',
						'desc'       => 'Waits longer, more subtle.',
						'threshold'  => 0.25,
						'rootMargin' => '0px 0px -8% 0px',
						'type'       => 'preset',
					],
					[
						'key'        => 'custom',
						'label'      => 'Custom…',
						'desc'       => 'Set values manually.',
						'threshold'  => 0.15,
						'rootMargin' => '0px 0px -10% 0px',
						'type'       => 'custom',
					],
				],
				'cascade'  => [
					'fields' => [
						'mode'     => ['allowed' => ['useDelay', 'fixed']],
						'step'     => ['min' => 0, 'max' => 2000, 'step' => 10],
						'limit'    => ['min' => 1, 'max' => 200, 'step' => 1],
						'selector' => [
							'help'    => 'CSS selector relative to the block root. Default is "> *".',
							'example' => '> *',
							'maxLen'  => 80,
						],
					],
				],
			],
			'pageTransition' => [
				'fields' => [
					'variant'  => ['allowed' => ['fade']],
					'duration' => ['min' => 100, 'max' => 2000, 'step' => 50],
				],
			],
		];
	}

	public static function defaults(): array {
		$out = [
			'animation'      => [
				'presets' => [],
				// Children-only cascade defaults (global parameters).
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
			$out['animation']['presets'][$presetKey] = [];
			foreach (($presetDef['fields'] ?? []) as $fieldKey => $fieldDef) {
				$out['animation']['presets'][$presetKey][$fieldKey] = $fieldDef['default'] ?? null;
			}
		}

		return $out;
	}

	/**
	 * Convenience bundle for consumers that want both runtime defaults and UI metadata.
	 */
	public static function package(): array {
		return [
			'defaults' => self::defaults(),
			'ui'       => self::ui_schema(),
		];
	}
	private static function trigger_presets_map(): array {
		$ui   = self::ui_schema();
		$list = $ui['animation']['triggers'] ?? [];

		$out = [];
		foreach ($list as $row) {
			$key = (string) ($row['key'] ?? '');
			if ($key === '' || ($row['type'] ?? '') === 'custom') {
				continue;
			}
			$out[$key] = [
				'threshold'  => (float) ($row['threshold'] ?? 0.15),
				'rootMargin' => (string) ($row['rootMargin'] ?? '0px 0px -10% 0px'),
			];
		}
		return $out;
	}

/**
 * UI-only field. If preset selected, force threshold/rootMargin to preset values.
 * Returns [$thresholdOverride, $rootMarginOverride] or [null, null] if no override.
 */
	private static function resolve_trigger_override(array $src): array {
		$key = isset($src['_triggerPreset']) && is_string($src['_triggerPreset'])
			? trim($src['_triggerPreset'])
			: '';

		if ($key === '' || $key === 'custom') {
			return [null, null];
		}

		$map = self::trigger_presets_map();
		if (! isset($map[$key])) {
			return [null, null];
		}

		return [$map[$key]['threshold'], $map[$key]['rootMargin']];
	}

	public static function sanitize_settings(array $input): array {
		$out = self::defaults();

		$anim = $input['animation'] ?? [];
		if (! is_array($anim)) {
			$anim = [];
		}

		$presets = $anim['presets'] ?? [];
		if (! is_array($presets)) {
			$presets = [];
		}

		foreach (self::presets_registry() as $presetKey => $presetDef) {
			$src                      = is_array($presets[$presetKey] ?? null) ? $presets[$presetKey] : [];
			[$tOverride, $rmOverride] = self::resolve_trigger_override($src);

			foreach (($presetDef['fields'] ?? []) as $fieldKey => $fieldDef) {
				$raw = $src[$fieldKey] ?? null;

				// If preset selected in UI, override only these two fields.
				if ($fieldKey === 'threshold' && $tOverride !== null) {
					$raw = $tOverride;
				}
				if ($fieldKey === 'rootMargin' && $rmOverride !== null) {
					$raw = $rmOverride;
				}

				$out['animation']['presets'][$presetKey][$fieldKey] = self::sanitize_field($raw, $fieldDef);
			}

		}

		// Cascade globals
		$cascade = $input['animation']['cascade'] ?? [];
		if (! is_array($cascade)) {
			$cascade = [];
		}
		$mode                                    = is_string($cascade['mode'] ?? null) ? trim((string) $cascade['mode']) : '';
		$out['animation']['cascade']['mode']     = in_array($mode, ['useDelay', 'fixed'], true) ? $mode : 'useDelay';
		$out['animation']['cascade']['step']     = self::sanitize_field($cascade['step'] ?? null, ['type' => 'int', 'default' => 120, 'min' => 0, 'max' => 2000]);
		$out['animation']['cascade']['limit']    = self::sanitize_field($cascade['limit'] ?? null, ['type' => 'int', 'default' => 12, 'min' => 1, 'max' => 200]);
		$out['animation']['cascade']['selector'] = self::sanitize_field($cascade['selector'] ?? null, ['type' => 'string', 'default' => '> *', 'maxLen' => 80]);

		$pt = $input['pageTransition'] ?? [];
		if (! is_array($pt)) {
			$pt = [];
		}

		$out['pageTransition']['variant']  = in_array(($pt['variant'] ?? ''), ['fade'], true) ? 'fade' : 'fade';
		$out['pageTransition']['duration'] = self::sanitize_field($pt['duration'] ?? null, ['type' => 'int', 'default' => 450, 'min' => 100, 'max' => 2000]);
		$out['pageTransition']['easing']   = self::sanitize_field($pt['easing'] ?? null, ['type' => 'string', 'default' => 'cubic-bezier(0.22, 1, 0.36, 1)', 'maxLen' => 120]);

		return $out;
	}

	private static function sanitize_field($value, array $def) {
		$type    = (string) ($def['type'] ?? 'string');
		$default = $def['default'] ?? null;

		if ($type === 'bool') {
			return (bool) $value;
		}

		if ($type === 'int') {
			$v = is_numeric($value) ? (int) $value : (int) $default;
			if (isset($def['min'])) {
				$v = max((int) $def['min'], $v);
			}
			if (isset($def['max'])) {
				$v = min((int) $def['max'], $v);
			}
			return $v;
		}

		if ($type === 'float') {
			$v = is_numeric($value) ? (float) $value : (float) $default;
			if (isset($def['min'])) {
				$v = max((float) $def['min'], $v);
			}
			if (isset($def['max'])) {
				$v = min((float) $def['max'], $v);
			}
			return $v;
		}

		$v = is_string($value) ? trim($value) : (is_string($default) ? $default : '');
		if (isset($def['maxLen'])) {
			$v = mb_substr($v, 0, (int) $def['maxLen']);
		}
		return $v;
	}
}