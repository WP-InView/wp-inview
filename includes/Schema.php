<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Schema {

	public static function presets_registry(): array {
		return [
			'move' => [
				'description' => 'Move + fade-in from a direction.',
				'fields'      => [
					'once'             => ['type' => 'bool', 'default' => true],
					'direction'        => ['type' => 'string', 'default' => 'up'],
					'distance'         => ['type' => 'int', 'default' => 24],
					'opacityFrom'      => ['type' => 'float', 'default' => 0],
					'duration'         => ['type' => 'int', 'default' => 650],
					'delay'            => ['type' => 'int', 'default' => 0],
					'easing'           => ['type' => 'string', 'default' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
					'threshold'        => ['type' => 'float', 'default' => 0.15],
					'rootMargin'       => ['type' => 'string', 'default' => '0px 0px -10% 0px'],
					'extendedDuration' => ['type' => 'bool', 'default' => false],
				],
			],
			'fade' => [
				'description' => 'Fade-in only.',
				'fields'      => [
					'once'             => ['type' => 'bool', 'default' => true],
					'opacityFrom'      => ['type' => 'float', 'default' => 0],
					'duration'         => ['type' => 'int', 'default' => 650],
					'delay'            => ['type' => 'int', 'default' => 0],
					'easing'           => ['type' => 'string', 'default' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
					'threshold'        => ['type' => 'float', 'default' => 0.15],
					'rootMargin'       => ['type' => 'string', 'default' => '0px 0px -10% 0px'],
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
					['key' => 'custom', 'label' => 'Custom…', 'value' => 'custom', 'type' => 'custom'],
				],
				'triggers' => [
					['key' => 'early', 'label' => 'Early', 'threshold' => 0.1, 'rootMargin' => '0px 0px -25% 0px', 'type' => 'preset'],
					['key' => 'balanced', 'label' => 'Balanced', 'threshold' => 0.15, 'rootMargin' => '0px 0px -10% 0px', 'type' => 'preset'],
					['key' => 'late', 'label' => 'Late', 'threshold' => 0.3, 'rootMargin' => '0px 0px 0px 0px', 'type' => 'preset'],
					['key' => 'custom', 'label' => 'Custom…', 'threshold' => 0.15, 'rootMargin' => '0px 0px -10% 0px', 'type' => 'custom'],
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

		return [
			'defaults' => $out,
			'ui'       => self::ui_schema(),
		];
	}

	public static function sanitize_settings(array $input): array {
		$out = self::defaults()['defaults'];

		$anim = $input['animation'] ?? [];
		if (! is_array($anim)) {
			$anim = [];
		}

		$presets = $anim['presets'] ?? [];
		if (! is_array($presets)) {
			$presets = [];
		}

		foreach (self::presets_registry() as $presetKey => $presetDef) {
			$src = is_array($presets[$presetKey] ?? null) ? $presets[$presetKey] : [];
			foreach (($presetDef['fields'] ?? []) as $fieldKey => $fieldDef) {
				$out['animation']['presets'][$presetKey][$fieldKey] = self::sanitize_field($src[$fieldKey] ?? null, $fieldDef);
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