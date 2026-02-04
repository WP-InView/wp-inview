<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Schema {

	public static function presets_registry(): array {
		return [
			'move' => [
				'fields' => [
					'once'             => ['type' => 'bool', 'default' => true],
					'direction'        => ['type' => 'enum', 'default' => 'up', 'allowed' => ['up', 'down', 'left', 'right']],
					'distance'         => ['type' => 'int', 'default' => 24, 'min' => 0, 'max' => 200],
					'opacityFrom'      => ['type' => 'float', 'default' => 0.0, 'min' => 0, 'max' => 1],
					'duration'         => ['type' => 'int', 'default' => 650, 'min' => 100, 'max' => 5000],
					'delay'            => ['type' => 'int', 'default' => 0, 'min' => 0, 'max' => 5000],
					'easing'           => ['type' => 'string', 'default' => 'cubic-bezier(0.22, 1, 0.36, 1)', 'maxLen' => 120],
					'threshold'        => ['type' => 'float', 'default' => 0.15, 'min' => 0, 'max' => 1],
					'rootMargin'       => ['type' => 'string', 'default' => '0px 0px -10% 0px', 'maxLen' => 60],
					'extendedDuration' => ['type' => 'bool', 'default' => false],
				],
			],
			'fade' => [
				'fields' => [
					'once'             => ['type' => 'bool', 'default' => true],
					'opacityFrom'      => ['type' => 'float', 'default' => 0.0, 'min' => 0, 'max' => 1],
					'duration'         => ['type' => 'int', 'default' => 650, 'min' => 100, 'max' => 5000],
					'delay'            => ['type' => 'int', 'default' => 0, 'min' => 0, 'max' => 5000],
					'easing'           => ['type' => 'string', 'default' => 'cubic-bezier(0.22, 1, 0.36, 1)', 'maxLen' => 120],
					'threshold'        => ['type' => 'float', 'default' => 0.15, 'min' => 0, 'max' => 1],
					'rootMargin'       => ['type' => 'string', 'default' => '0px 0px -10% 0px', 'maxLen' => 60],
					'extendedDuration' => ['type' => 'bool', 'default' => false],
				],
			],
		];
	}

	public static function ui_schema(): array {
		return [
			'animation'      => [
				'fields'   => [
					'duration'    => ['min' => 100, 'max' => 1200, 'extendedMax' => 5000, 'step' => 50],
					'delay'       => ['min' => 0, 'max' => 5000, 'step' => 50],
					'distance'    => ['min' => 0, 'max' => 200, 'step' => 1],
					'opacityFrom' => ['min' => 0, 'max' => 1, 'step' => 0.05],
					'threshold'   => ['min' => 0, 'max' => 1, 'step' => 0.05],
					'rootMargin'  => [
						'help'    => 'IntersectionObserver rootMargin. Example: "0px 0px -10% 0px".',
						'example' => '0px 0px -10% 0px',
						'maxLen'  => 60,
					],
				],

				'cascade'  => [
					'fields' => [
						'step'     => ['min' => 0, 'max' => 2000, 'step' => 20],
						'limit'    => ['min' => 1, 'max' => 200, 'step' => 1],
						'selector' => [
							'help'    => 'CSS selector relative to the block root. Default is "> *".',
							'example' => '> *',
							'maxLen'  => 80,
						],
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
					['key' => 'custom', 'label' => 'Custom…', 'value' => 'custom', 'type' => 'custom'],
				],

				'triggers' => [
					['key' => 'early', 'label' => 'Early', 'threshold' => 0.10, 'rootMargin' => '0px 0px -25% 0px', 'type' => 'preset'],
					['key' => 'balanced', 'label' => 'Balanced', 'threshold' => 0.15, 'rootMargin' => '0px 0px -10% 0px', 'type' => 'preset'],
					['key' => 'late', 'label' => 'Late', 'threshold' => 0.30, 'rootMargin' => '0px 0px 0px 0px', 'type' => 'preset'],
					['key' => 'custom', 'label' => 'Custom…', 'threshold' => 0.15, 'rootMargin' => '0px 0px -10% 0px', 'type' => 'custom'],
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
					'step'     => 100,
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

	public static function sanitize_settings(array $input): array {
		$defaults = self::defaults();
		$registry = self::presets_registry();
		$out      = $defaults;

		$inputPresets = $input['animation']['presets'] ?? [];
		if (is_array($inputPresets)) {
			foreach ($registry as $presetKey => $presetDef) {
				$fields = $presetDef['fields'] ?? [];
				$src    = $inputPresets[$presetKey] ?? [];
				if (! is_array($src)) {
					$src = [];
				}

				foreach ($fields as $fieldKey => $fieldDef) {
					$val                                                = $src[$fieldKey] ?? null;
					$out['animation']['presets'][$presetKey][$fieldKey] = self::sanitize_field($val, $fieldDef);
				}
			}
		}

		// Cascade globals
		$cascade = $input['animation']['cascade'] ?? [];
		if (! is_array($cascade)) {
			$cascade = [];
		}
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

	private static function sanitize_field($val, array $def) {
		$type    = $def['type'] ?? 'string';
		$default = $def['default'] ?? null;

		if ($type === 'bool') {
			if (is_array($val)) {
				$val = end($val);
			}

			if ($val === '1' || $val === 1 || $val === true || $val === 'true' || $val === 'on') {
				return true;
			}

			if ($val === '0' || $val === 0 || $val === false || $val === 'false' || $val === 'off') {
				return false;
			}

			return (bool) $default;
		}

		if ($type === 'int') {
			$n   = is_numeric($val) ? (int) $val : (int) $default;
			$min = isset($def['min']) ? (int) $def['min'] : null;
			$max = isset($def['max']) ? (int) $def['max'] : null;
			if ($min !== null) {
				$n = max($min, $n);
			}

			if ($max !== null) {
				$n = min($max, $n);
			}

			return $n;
		}

		if ($type === 'float') {
			$n   = is_numeric($val) ? (float) $val : (float) $default;
			$min = isset($def['min']) ? (float) $def['min'] : null;
			$max = isset($def['max']) ? (float) $def['max'] : null;
			if ($min !== null) {
				$n = max($min, $n);
			}

			if ($max !== null) {
				$n = min($max, $n);
			}

			return $n;
		}

		if ($type === 'enum') {
			$allowed = $def['allowed'] ?? [];
			$s       = is_string($val) ? trim($val) : '';
			return ($s !== '' && in_array($s, $allowed, true)) ? $s : $default;
		}

		$s = is_string($val) ? trim($val) : '';
		if ($s === '') {
			$s = is_string($default) ? $default : '';
		}

		$maxLen = isset($def['maxLen']) ? (int) $def['maxLen'] : 0;
		if ($maxLen > 0) {
			$s = mb_substr($s, 0, $maxLen);
		}

		return $s;
	}
}