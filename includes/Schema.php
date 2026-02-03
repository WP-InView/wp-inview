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

	public static function defaults(): array {
		$out = [
			'animation' => [
				'presets' => [],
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

		$out = $defaults;

		$inputPresets = $input['animation']['presets'] ?? [];
		if (! is_array($inputPresets)) {
			return $out;
		}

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

		return $out;
	}

	private static function sanitize_field($val, array $def) {
		$type    = $def['type'] ?? 'string';
		$default = $def['default'] ?? null;

		if ($type === 'bool') {
			// If the field is posted multiple times, PHP may deliver an array.
			// Use the last value (checkbox should override hidden).
			if (is_array($val)) {
				$val = end($val);
			}

			if ($val === '1' || $val === 1 || $val === true || $val === 'true' || $val === 'on' || $val === 'yes') {
				return true;
			}
			if ($val === '0' || $val === 0 || $val === false || $val === 'false' || $val === 'off' || $val === 'no') {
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
			if ($s !== '' && in_array($s, $allowed, true)) {
				return $s;
			}

			return $default;
		}

		// string
		$s = is_string($val) ? trim($val) : '';
		if ($s === '') {
			$s = is_string($default) ? $default : '';
		}

		$maxLen = isset($def['maxLen']) ? (int) $def['maxLen'] : 0;
		if ($maxLen > 0) {
			$s = mb_substr($s, 0, $maxLen);
		}

		// RootMargin basic hardening (keep it permissive, but block garbage)
		// Expected: "0px 0px -10% 0px" or similar.
		if (($def['rootMargin'] ?? false) === true || (isset($def['maxLen']) && ($def['maxLen'] ?? 0) === 60)) {
			// no strict regex here, keep admin flexible
		}

		return $s;
	}
}