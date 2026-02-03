<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Settings {

	public const OPTION_KEY = 'sf_anim_settings';

	public static function register(): void {
		add_action('admin_init', [self::class, 'register_setting']);
	}

	public static function register_setting(): void {
		register_setting(
			'sf_anim',
			self::OPTION_KEY,
			[
				'type'              => 'array',
				'sanitize_callback' => [self::class, 'sanitize'],
				'default'           => self::defaults(),
			]
		);
	}

	public static function defaults(): array {
		if (class_exists('SF_Anim_Defaults') && method_exists('SF_Anim_Defaults', 'get_defaults')) {
			$d = SF_Anim_Defaults::get_defaults();
			if (is_array($d)) {
				$d = self::ensure_once_defaults($d);
				return $d;
			}
		}

		$registry = SF_Anim_Presets::registry();
		$presets  = [];

		foreach ($registry as $key => $def) {
			$fields = $def['fields'] ?? [];
			$preset = [];
			foreach ($fields as $fieldKey => $fieldDef) {
				$preset[$fieldKey] = $fieldDef['default'] ?? null;
			}
			$presets[$key] = $preset;
		}

		$base = [
			'animation' => [
				'presets' => $presets,
				'cascade' => [
					'step'     => 120,
					'limit'    => 12,
					'selector' => '> *',
				],
			],
		];

		return self::ensure_once_defaults($base);
	}

	private static function ensure_once_defaults(array $settings): array {
		if (! isset($settings['animation']) || ! is_array($settings['animation'])) {
			$settings['animation'] = [];
		}
		if (! isset($settings['animation']['presets']) || ! is_array($settings['animation']['presets'])) {
			$settings['animation']['presets'] = [];
		}

		foreach (SF_Anim_Presets::registry() as $presetKey => $presetDef) {
			if (! isset($settings['animation']['presets'][$presetKey]) || ! is_array($settings['animation']['presets'][$presetKey])) {
				$settings['animation']['presets'][$presetKey] = [];
			}
			if (! array_key_exists('once', $settings['animation']['presets'][$presetKey])) {
				$settings['animation']['presets'][$presetKey]['once'] = true;
			}
			if (! is_bool($settings['animation']['presets'][$presetKey]['once'])) {
				$settings['animation']['presets'][$presetKey]['once'] = true;
			}
		}

		return $settings;
	}

	public static function get(): array {
		$opt = get_option(self::OPTION_KEY);
		if (! is_array($opt)) {
			$opt = [];
		}

		$merged = wp_parse_args($opt, self::defaults());
		return self::ensure_once_defaults($merged);
	}

	public static function get_settings(): array {
		return self::get();
	}

	public static function sanitize($input): array {
		$defaults = self::defaults();
		$out      = $defaults;

		if (! is_array($input)) {
			return $out;
		}

		$reg = SF_Anim_Presets::registry();

		$inAnim    = isset($input['animation']) && is_array($input['animation']) ? $input['animation'] : [];
		$inPresets = isset($inAnim['presets']) && is_array($inAnim['presets']) ? $inAnim['presets'] : [];

		foreach ($reg as $presetKey => $presetDef) {
			$fields    = $presetDef['fields'] ?? [];
			$inPreset  = isset($inPresets[$presetKey]) && is_array($inPresets[$presetKey]) ? $inPresets[$presetKey] : [];
			$outPreset = $out['animation']['presets'][$presetKey] ?? [];

			foreach ($fields as $fieldKey => $fieldDef) {
				$val                  = $inPreset[$fieldKey] ?? null;
				$outPreset[$fieldKey] = self::sanitize_field($val, $fieldDef, $outPreset[$fieldKey] ?? ($fieldDef['default'] ?? null));
			}

			if (! isset($outPreset['once']) || ! is_bool($outPreset['once'])) {
				$outPreset['once'] = true;
			}

			$out['animation']['presets'][$presetKey] = $outPreset;
		}

		$inCascade  = isset($inAnim['cascade']) && is_array($inAnim['cascade']) ? $inAnim['cascade'] : [];
		$outCascade = $out['animation']['cascade'] ?? ['step' => 120, 'limit' => 12, 'selector' => '> *'];

		if (isset($inCascade['step'])) {
			$outCascade['step'] = max(0, min(5000, intval($inCascade['step'])));
		}
		if (isset($inCascade['limit'])) {
			$outCascade['limit'] = max(1, min(200, intval($inCascade['limit'])));
		}
		if (isset($inCascade['selector']) && is_string($inCascade['selector'])) {
			$s                      = trim($inCascade['selector']);
			$outCascade['selector'] = $s !== '' ? $s : '> *';
		}

		$out['animation']['cascade'] = $outCascade;

		return $out;
	}

	private static function sanitize_field($value, array $def, $fallback) {
		$type = $def['type'] ?? 'string';

		if ($type === 'bool') {
			return (bool) $value;
		}

		if ($type === 'int') {
			$i = intval($value);
			if (isset($def['min'])) {
				$i = max(intval($def['min']), $i);
			}
			if (isset($def['max'])) {
				$i = min(intval($def['max']), $i);
			}
			return $i;
		}

		if ($type === 'float') {
			$f   = is_numeric($value) ? (float) $value : (is_numeric($fallback) ? (float) $fallback : 0.0);
			$min = isset($def['min']) ? (float) $def['min'] : 0.0;
			$max = isset($def['max']) ? (float) $def['max'] : 1.0;
			$f   = max($min, min($max, $f));
			return $f;
		}

		if (is_string($value)) {
			$s = trim($value);
			return substr($s, 0, 128);
		}

		return $fallback;
	}
}