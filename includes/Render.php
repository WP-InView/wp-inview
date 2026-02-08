<?php
// includes/Render.php

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Render {

	public static function register(): void {
		// Very late, so other render_block filters don't overwrite our injected attrs.
		add_filter('render_block', [self::class, 'inject_animation'], 9999, 2);
	}

	// -------------------------
	// Small sanitizers
	// -------------------------

	private static function sanitize_key(string $s): string {
		$s = strtolower(trim($s));
		$s = preg_replace('/[^a-z0-9_-]+/', '', $s);
		return is_string($s) ? $s : '';
	}

	private static function sanitize_string($v, int $maxLen = 120): string {
		$s = is_string($v) ? trim($v) : '';
		if ($s === '') {
			return '';
		}
		$s = wp_strip_all_tags($s);

		if (function_exists('mb_substr')) {
			$s = mb_substr($s, 0, $maxLen);
		} else {
			$s = substr($s, 0, $maxLen);
		}

		return trim($s);
	}

	private static function sanitize_bool($v, bool $fallback): bool {
		if (is_bool($v)) {
			return $v;
		}
		if ($v === 1 || $v === '1' || $v === 'true' || $v === 'yes') {
			return true;
		}
		if ($v === 0 || $v === '0' || $v === 'false' || $v === 'no') {
			return false;
		}
		return $fallback;
	}

	private static function clamp_float($v, float $min, float $max, float $fallback): float {
		if (! is_numeric($v)) {
			return $fallback;
		}
		$n = (float) $v;
		if ($n < $min) {
			return $min;
		}
		if ($n > $max) {
			return $max;
		}
		return $n;
	}

	private static function clamp_int($v, int $min, int $max, int $fallback): int {
		if (! is_numeric($v)) {
			return $fallback;
		}
		$n = (int) $v;
		if ($n < $min) {
			return $min;
		}
		if ($n > $max) {
			return $max;
		}
		return $n;
	}

	private static function ui_num(array $fields, string $key, float $fallbackMin, float $fallbackMax, float $fallbackStep = 0.0): array {
		$f = $fields[$key] ?? [];
		if (! is_array($f)) {
			return ['min' => $fallbackMin, 'max' => $fallbackMax, 'step' => $fallbackStep];
		}

		$min  = isset($f['min']) ? (float) $f['min'] : $fallbackMin;
		$max  = isset($f['max']) ? (float) $f['max'] : $fallbackMax;
		$step = isset($f['step']) ? (float) $f['step'] : $fallbackStep;

		return ['min' => $min, 'max' => $max, 'step' => $step];
	}

	// -------------------------
	// Main hook
	// -------------------------

	public static function inject_animation(string $content, array $block): string {
		$attrs = $block['attrs'] ?? [];
		$cfg   = $attrs['wpInView'] ?? null;

		if (! is_array($cfg) || empty($cfg['enabled'])) {
			return $content;
		}

		$schema_ui = WP_InView_Schema::ui_schema();
		$anim_ui   = is_array($schema_ui['animation'] ?? null) ? $schema_ui['animation'] : [];
		$fields_ui = is_array($anim_ui['fields'] ?? null) ? $anim_ui['fields'] : [];

		$registry = WP_InView_Schema::presets_registry();

		$preset = isset($cfg['preset']) ? self::sanitize_key((string) $cfg['preset']) : 'move';
		if (! isset($registry[$preset])) {
			$preset = 'move';
		}

		$useGlobal = ! isset($cfg['useGlobal']) || $cfg['useGlobal'] !== false;

		// Base output.
		$data = [
			'data-wp-inview-preset' => $preset,
		];

		// Once can be used even with globals.
		if (array_key_exists('once', $cfg)) {
			$data['data-wp-inview-once'] = self::sanitize_bool($cfg['once'], true) ? '1' : '0';
		}

		// Cascade toggle only. Params remain global.
		if (! empty($cfg['cascade'])) {
			$data['data-wp-inview-cascade'] = '1';
		}

		// Per-block overrides only when custom mode.
		if (! $useGlobal) {
			// Common ranges from schema ui (fallbacks keep backwards behavior).
			$ui_opacity   = self::ui_num($fields_ui, 'opacityFrom', 0.0, 1.0, 0.05);
			$ui_duration  = self::ui_num($fields_ui, 'duration', 100.0, 6000.0, 50.0);
			$ui_delay     = self::ui_num($fields_ui, 'delay', 0.0, 5000.0, 50.0);
			$ui_threshold = self::ui_num($fields_ui, 'threshold', 0.0, 1.0, 0.05);

			if (array_key_exists('opacityFrom', $cfg)) {
				$data['data-wp-inview-opacity-from'] = (string) self::clamp_float(
					$cfg['opacityFrom'],
					(float) $ui_opacity['min'],
					(float) $ui_opacity['max'],
					0.0
				);
			}

			if (array_key_exists('duration', $cfg)) {
				$data['data-wp-inview-duration'] = (string) self::clamp_int(
					$cfg['duration'],
					(int) $ui_duration['min'],
					(int) $ui_duration['max'],
					650
				);
			}

			if (array_key_exists('delay', $cfg)) {
				$data['data-wp-inview-delay'] = (string) self::clamp_int(
					$cfg['delay'],
					(int) $ui_delay['min'],
					(int) $ui_delay['max'],
					0
				);
			}

			if (array_key_exists('easing', $cfg)) {
				$easing = self::sanitize_string($cfg['easing'], 120);
				if ($easing !== '') {
					$data['data-wp-inview-easing'] = $easing;
				}
			}

			if (array_key_exists('threshold', $cfg)) {
				$data['data-wp-inview-threshold'] = (string) self::clamp_float(
					$cfg['threshold'],
					(float) $ui_threshold['min'],
					(float) $ui_threshold['max'],
					0.15
				);
			}

			if (array_key_exists('rootMargin', $cfg)) {
				$rm = self::sanitize_string($cfg['rootMargin'], 80);
				if ($rm !== '') {
					$data['data-wp-inview-rootmargin'] = $rm;
				}
			}

			// Preset-specific overrides.
			if ($preset === 'move') {
				// TODO after refactor: move allowed direction list into schema.
				if (array_key_exists('direction', $cfg)) {
					$dir = self::sanitize_key((string) $cfg['direction']);
					if (in_array($dir, ['up', 'down', 'left', 'right'], true)) {
						$data['data-wp-inview-direction'] = $dir;
					}
				}

				$ui_distance = self::ui_num($fields_ui, 'distance', 0.0, 200.0, 1.0);
				if (array_key_exists('distance', $cfg)) {
					$data['data-wp-inview-distance'] = (string) self::clamp_int(
						$cfg['distance'],
						(int) $ui_distance['min'],
						(int) $ui_distance['max'],
						24
					);
				}
			}

			if ($preset === 'zoom') {
				$allowed_modes = [];
				if (is_array($fields_ui['zoomMode']['allowed'] ?? null)) {
					$allowed_modes = array_values($fields_ui['zoomMode']['allowed']);
				}
				if (! $allowed_modes) {
					$allowed_modes = ['in', 'out'];
				}

				$mode = array_key_exists('zoomMode', $cfg) ? self::sanitize_key((string) $cfg['zoomMode']) : 'in';
				if (! in_array($mode, $allowed_modes, true)) {
					$mode = 'in';
				}
				$data['data-wp-inview-zoom-mode'] = $mode;

				// Clamp scaleFrom per mode when schema provides modes.
				$scale_field = is_array($fields_ui['scaleFrom'] ?? null) ? $fields_ui['scaleFrom'] : [];
				$min         = isset($scale_field['min']) ? (float) $scale_field['min'] : 0.05;
				$max         = isset($scale_field['max']) ? (float) $scale_field['max'] : 3.0;

				$modes = is_array($scale_field['modes'] ?? null) ? $scale_field['modes'] : [];
				if (is_array($modes[$mode] ?? null)) {
					$min = isset($modes[$mode]['min']) ? (float) $modes[$mode]['min'] : $min;
					$max = isset($modes[$mode]['max']) ? (float) $modes[$mode]['max'] : $max;
				}

				if (array_key_exists('scaleFrom', $cfg)) {
					$fallback                          = ($mode === 'in') ? 0.9 : 1.15;
					$data['data-wp-inview-scale-from'] = (string) self::clamp_float($cfg['scaleFrom'], $min, $max, $fallback);
				}

				if (array_key_exists('rubber', $cfg)) {
					$data['data-wp-inview-rubber'] = self::sanitize_bool($cfg['rubber'], false) ? '1' : '0';
				}
			}
		}

		if (! class_exists('WP_HTML_Tag_Processor')) {
			return $content;
		}

		$p = new WP_HTML_Tag_Processor($content);

		// Find first meaningful tag to annotate.
		while ($p->next_tag()) {
			$tag = strtoupper((string) $p->get_tag());
			if ($tag === 'SCRIPT' || $tag === 'STYLE' || $tag === 'NOSCRIPT') {
				continue;
			}

			$existing = (string) $p->get_attribute('class');
			$classes  = preg_split('/\s+/', trim($existing)) ?: [];
			if (! in_array('wp-inview', $classes, true)) {
				$classes[] = 'wp-inview';
			}
			$p->set_attribute('class', trim(implode(' ', $classes)));

			foreach ($data as $k => $v) {
				$p->set_attribute($k, $v);
			}

			return $p->get_updated_html();
		}

		return $content;
	}
}