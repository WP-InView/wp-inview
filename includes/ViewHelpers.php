<?php
// includes/Render.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_ViewHelpers {

	private const CLASS_MARKER = 'wp-inview';

	public static function register(): void {
		// Very late, so other render_block filters don't overwrite our injected attrs.
		add_filter('render_block', [self::class, 'inject_animation'], 9999, 2);
	}

	public static function inject_animation(string $content, array $block): string {
		$attrs = isset($block['attrs']) && is_array($block['attrs']) ? $block['attrs'] : [];
		$cfg   = $attrs['wpInView'] ?? null;

		if (! is_array($cfg) || empty($cfg['enabled'])) {
			return $content;
		}

		$registry = WP_InView_Schema::presets_registry();

		$preset_raw = isset($cfg['preset']) ? (string) $cfg['preset'] : 'move';
		$preset     = self::sanitize_key($preset_raw);

		if (! isset($registry[$preset])) {
			if ($preset !== 'move') {
				WP_InView_Debug::warn('Unknown preset requested, falling back to move', [
					'preset' => $preset_raw,
				]);
			}
			$preset = 'move';
		}

		$use_global = ! isset($cfg['useGlobal']) || $cfg['useGlobal'] !== false;

		// Base always present.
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

		// UI schema is the single source for ranges/allowed.
		$ui        = WP_InView_Schema::ui_schema();
		$anim_ui   = is_array($ui['animation'] ?? null) ? $ui['animation'] : [];
		$fields_ui = is_array($anim_ui['fields'] ?? null) ? $anim_ui['fields'] : [];

		/**
		 * Apply parameters either from:
		 * - block overrides ($cfg) when useGlobal = false
		 * - global settings (animation common + preset) when useGlobal = true
		 */
		if ($use_global) {
			$global_common = self::get_global_common();
			$global_preset = self::get_global_preset($preset);

			// Common fields (applied to all presets if present in global common).
			self::apply_float($data, $global_common, $fields_ui, 'opacityFrom', 'data-wp-inview-opacity-from', 0.0);
			self::apply_int($data, $global_common, $fields_ui, 'duration', 'data-wp-inview-duration', 650);
			self::apply_int($data, $global_common, $fields_ui, 'delay', 'data-wp-inview-delay', 0);
			self::apply_float($data, $global_common, $fields_ui, 'threshold', 'data-wp-inview-threshold', 0.15);

			if (array_key_exists('easing', $global_common)) {

				$easing = self::sanitize_string($global_common['easing'], 120);
				if ($easing !== '') {
					// sanitize_string already includes esc_attr, no double escaping
					$data['data-wp-inview-easing'] = $easing;
				}
			}

			if (array_key_exists('rootMargin', $global_common)) {

				$rm = self::sanitize_rootmargin($global_common['rootMargin']);
				if ($rm !== '') {
					$data['data-wp-inview-rootmargin'] = $rm;
				}
			}

			// Preset-specific fields from global preset settings.
			if ($preset === 'move') {
				if (array_key_exists('direction', $global_preset)) {
					$dir     = self::sanitize_key((string) $global_preset['direction']);
					$allowed = self::ui_allowed($fields_ui, 'direction', ['up', 'down', 'left', 'right']);
					if (in_array($dir, $allowed, true)) {
						$data['data-wp-inview-direction'] = $dir;
					}
				}

				self::apply_int($data, $global_preset, $fields_ui, 'distance', 'data-wp-inview-distance', 24);
			}

			if ($preset === 'zoom') {
				$allowed_modes = self::ui_allowed($fields_ui, 'zoomMode', ['in', 'out']);
				$mode          = array_key_exists('zoomMode', $global_preset) ? self::sanitize_key((string) $global_preset['zoomMode']) : 'in';
				if (! in_array($mode, $allowed_modes, true)) {
					$mode = 'in';
				}
				$data['data-wp-inview-zoom-mode'] = $mode;

				// Clamp scaleFrom per mode if UI defines modes ranges.
				if (array_key_exists('scaleFrom', $global_preset)) {
					$range                             = self::ui_scale_range($fields_ui, $mode);
					$val                               = self::clamp_float($global_preset['scaleFrom'], $range['min'], $range['max'], ($mode === 'in') ? 0.9 : 1.15);
					$data['data-wp-inview-scale-from'] = (string) $val;
				}

				if (array_key_exists('rubber', $global_preset)) {
					$data['data-wp-inview-rubber'] = self::sanitize_bool($global_preset['rubber'], false) ? '1' : '0';
				}
			}

			if ($preset === 'blur') {
				// Blur (px). Clamp by UI schema.
				self::apply_int($data, $global_preset, $fields_ui, 'blurFrom', 'data-wp-inview-blur-from', 25);
			}

			if ($preset === 'mask') {
				if (array_key_exists('maskVariant', $global_preset)) {
					$allowed = self::ui_allowed($fields_ui, 'maskVariant', ['wipe']);
					$v       = self::sanitize_key((string) $global_preset['maskVariant']);
					if (in_array($v, $allowed, true)) {
						$data['data-wp-inview-mask-variant'] = $v;
					}
				}

				if (array_key_exists('maskDirection', $global_preset)) {
					$allowed = self::ui_allowed(
						$fields_ui,
						'maskDirection',
						['up', 'down', 'left', 'right', 'center-horizontal', 'center-vertical']
					);

					$v = self::sanitize_key((string) $global_preset['maskDirection']);
					if (in_array($v, $allowed, true)) {
						$data['data-wp-inview-mask-direction'] = $v;
					}
				}

				self::apply_int($data, $global_preset, $fields_ui, 'maskFeather', 'data-wp-inview-mask-feather', 24);
				self::apply_int($data, $global_preset, $fields_ui, 'maskInset', 'data-wp-inview-mask-inset', 20);
			}

		} else {
			// Block-level overrides, as before.

			// Common fields (applied to all presets if present in cfg).
			self::apply_float($data, $cfg, $fields_ui, 'opacityFrom', 'data-wp-inview-opacity-from', 0.0);
			self::apply_int($data, $cfg, $fields_ui, 'duration', 'data-wp-inview-duration', 650);
			self::apply_int($data, $cfg, $fields_ui, 'delay', 'data-wp-inview-delay', 0);
			self::apply_float($data, $cfg, $fields_ui, 'threshold', 'data-wp-inview-threshold', 0.15);

			if (array_key_exists('easing', $cfg)) {
				$easing = self::sanitize_string($cfg['easing'], (int) ($fields_ui['easing']['maxLen'] ?? 120));
				if ($easing !== '') {
					$data['data-wp-inview-easing'] = $easing;
				}
			}

			if (array_key_exists('rootMargin', $cfg)) {
				$rm = self::sanitize_string($cfg['rootMargin'], (int) ($fields_ui['rootMargin']['maxLen'] ?? 80));
				if ($rm !== '') {
					$data['data-wp-inview-rootmargin'] = $rm;
				}
			}

			// Preset-specific fields.
			if ($preset === 'move') {
				// Direction from UI allowed.
				if (array_key_exists('direction', $cfg)) {
					$dir     = self::sanitize_key((string) $cfg['direction']);
					$allowed = self::ui_allowed($fields_ui, 'direction', ['up', 'down', 'left', 'right']);
					if (in_array($dir, $allowed, true)) {
						$data['data-wp-inview-direction'] = $dir;
					}
				}

				self::apply_int($data, $cfg, $fields_ui, 'distance', 'data-wp-inview-distance', 24);
			}

			if ($preset === 'zoom') {
				$allowed_modes = self::ui_allowed($fields_ui, 'zoomMode', ['in', 'out']);
				$mode          = array_key_exists('zoomMode', $cfg) ? self::sanitize_key((string) $cfg['zoomMode']) : 'in';
				if (! in_array($mode, $allowed_modes, true)) {
					$mode = 'in';
				}
				$data['data-wp-inview-zoom-mode'] = $mode;

				// Clamp scaleFrom per mode if UI defines modes ranges.
				if (array_key_exists('scaleFrom', $cfg)) {
					$range                             = self::ui_scale_range($fields_ui, $mode);
					$val                               = self::clamp_float($cfg['scaleFrom'], $range['min'], $range['max'], ($mode === 'in') ? 0.9 : 1.15);
					$data['data-wp-inview-scale-from'] = (string) $val;
				}

				if (array_key_exists('rubber', $cfg)) {
					$data['data-wp-inview-rubber'] = self::sanitize_bool($cfg['rubber'], false) ? '1' : '0';
				}
			}

			if ($preset === 'blur') {
				// Blur (px). Clamp by UI schema.
				self::apply_int($data, $cfg, $fields_ui, 'blurFrom', 'data-wp-inview-blur-from', 25);
			}
			if ($preset === 'mask') {
				if (array_key_exists('maskVariant', $cfg)) {
					$allowed = self::ui_allowed($fields_ui, 'maskVariant', ['wipe']);
					$v       = self::sanitize_key((string) $cfg['maskVariant']);
					if (in_array($v, $allowed, true)) {
						$data['data-wp-inview-mask-variant'] = $v;
					}
				}

				if (array_key_exists('maskDirection', $cfg)) {
					$allowed = self::ui_allowed($fields_ui, 'maskDirection', ['up', 'down', 'left', 'right']);
					$v       = self::sanitize_key((string) $cfg['maskDirection']);
					if (in_array($v, $allowed, true)) {
						$data['data-wp-inview-mask-direction'] = $v;
					}
				}

				self::apply_int($data, $cfg, $fields_ui, 'maskFeather', 'data-wp-inview-mask-feather', 24);
				self::apply_int($data, $cfg, $fields_ui, 'maskInset', 'data-wp-inview-mask-inset', 20);
			}
		}

		// If we cannot parse HTML safely, do nothing.
		if (! class_exists('WP_HTML_Tag_Processor')) {
			WP_InView_Debug::warn('WP_HTML_Tag_Processor not available, cannot inject attrs');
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
			if (! in_array(self::CLASS_MARKER, $classes, true)) {
				$classes[] = self::CLASS_MARKER;
			}

			if (! in_array('wp-inview--ready', $classes, true)) {
				$classes[] = 'wp-inview--ready';
			}

			$presetClass = 'wp-inview--preset-' . $preset;
			if (! in_array($presetClass, $classes, true)) {
				$classes[] = $presetClass;
			}

// Bardzo ważne: NIE dodawaj tu wp-inview--inview
// Jeśli gdzieś “zostało” w HTML, usuń:
			$classes = array_values(array_diff($classes, ['wp-inview--inview']));

			if ($preset === 'blur' && ! in_array('wp-inview--preset-blur', $classes, true)) {
				$classes[] = 'wp-inview--preset-blur';
			}

			//USE IF MASK MAKES ISSUES IN VIEWPORT ====

			//if ($preset === 'mask' && ! in_array('wp-inview--preset-mask', $classes, true)) {
			//	$classes[] = 'wp-inview--preset-mask';
			//}

			$p->set_attribute('class', trim(implode(' ', array_filter($classes))));

			foreach ($data as $k => $v) {
				$p->set_attribute($k, $v);
			}
// For blur: set CSS var inline so above-the-fold elements start blurred.
			if ($preset === 'blur' && isset($data['data-wp-inview-blur-from'])) {
				$blur  = (int) $data['data-wp-inview-blur-from'];
				$style = (string) $p->get_attribute('style');

				$style = trim($style);
				if ($style !== '' && substr($style, -1) !== ';') {
					$style .= ';';
				}
				$style .= ' --wp-inview-blur-from: ' . $blur . 'px;';

				$p->set_attribute('style', trim($style));
			}

			if ($preset !== 'mask') {
				$p->remove_attribute('data-wp-inview-mask-variant');
				$p->remove_attribute('data-wp-inview-mask-direction');
				$p->remove_attribute('data-wp-inview-mask-feather');
				$p->remove_attribute('data-wp-inview-mask-inset');
			}

			return $p->get_updated_html();
		}

		WP_InView_Debug::warn('No suitable tag found to inject wp-inview attributes', [
			'blockName' => isset($block['blockName']) ? (string) $block['blockName'] : '',
		]);

		return $content;
	}

	// -------------------------
	// Global settings helpers
	// -------------------------

	/**
	 * Global common animation settings (without presets subtree).
	 *
	 * @return array<string,mixed>
	 */
	private static function get_global_common(): array {
		if (! class_exists('WP_InView_Settings') || ! method_exists('WP_InView_Settings', 'get')) {
			return [];
		}

		$s = (array) WP_InView_Settings::get();
		$a = isset($s['animation']) && is_array($s['animation']) ? $s['animation'] : [];

		// Remove presets, leave only common animation fields.
		if (isset($a['presets'])) {
			unset($a['presets']);
		}

		return $a;
	}

	/**
	 * Global preset settings for a given preset key.
	 *
	 * @return array<string,mixed>
	 */
	private static function get_global_preset(string $preset): array {
		if (! class_exists('WP_InView_Settings') || ! method_exists('WP_InView_Settings', 'get')) {
			return [];
		}

		$s = (array) WP_InView_Settings::get();
		$a = isset($s['animation']) && is_array($s['animation']) ? $s['animation'] : [];
		$p = isset($a['presets']) && is_array($a['presets']) ? $a['presets'] : [];

		$gp = $p[$preset] ?? [];
		return is_array($gp) ? $gp : [];
	}

	// -------------------------
	// UI helpers
	// -------------------------

	/**
	 * @param array<string,mixed> $fields_ui
	 * @return array<int,string>
	 */
	private static function ui_allowed(array $fields_ui, string $key, array $fallback): array {
		$f = $fields_ui[$key] ?? null;
		if (! is_array($f)) {
			return $fallback;
		}
		$a = $f['allowed'] ?? null;
		if (! is_array($a) || ! $a) {
			return $fallback;
		}
		return array_values(array_map('strval', $a));
	}

	/**
	 * scaleFrom ranges can depend on zoomMode.
	 *
	 * @param array<string,mixed> $fields_ui
	 * @return array{min:float,max:float}
	 */
	private static function ui_scale_range(array $fields_ui, string $mode): array {
		$f = $fields_ui['scaleFrom'] ?? null;
		if (! is_array($f)) {
			return [
				'min' => ($mode === 'out') ? 1.01 : 0.85,
				'max' => ($mode === 'out') ? 1.20 : 0.99,
			];
		}

		$min = isset($f['min']) ? (float) $f['min'] : 0.05;
		$max = isset($f['max']) ? (float) $f['max'] : 3.0;

		$modes = $f['modes'] ?? null;
		if (is_array($modes) && is_array($modes[$mode] ?? null)) {
			$mr  = $modes[$mode];
			$min = isset($mr['min']) ? (float) $mr['min'] : $min;
			$max = isset($mr['max']) ? (float) $mr['max'] : $max;
		}

		return ['min' => $min, 'max' => $max];
	}

	// -------------------------
	// Small sanitizers
	// -------------------------

	private static function sanitize_key(string $s): string {
		$s = strtolower(trim($s));
		$s = preg_replace('/[^a-z0-9_-]+/', '', $s);
		return is_string($s) ? $s : '';
	}

/**
 * Sanitize string value with strict security rules.
 *
 * SECURITY: This is used for HTML attributes, so we apply multiple layers:
 * 1. Type checking
 * 2. Length limiting
 * 3. HTML tag removal
 * 4. Attribute escaping
 *
 * @param mixed $val Input value
 * @param int $maxlen Maximum allowed length
 * @return string Sanitized and escaped string
 */
	private static function sanitize_string($val, int $maxlen = 200): string {
		// Step 1: Ensure it's a string
		if (! is_string($val) && ! is_numeric($val)) {
			return '';
		}

		$str = (string) $val;

		// Step 2: Remove any HTML/XML tags
		$str = wp_strip_all_tags($str);

		// Step 3: Trim whitespace
		$str = trim($str);

		// Step 4: Limit length
		if (mb_strlen($str) > $maxlen) {
			$str = mb_substr($str, 0, $maxlen);
		}

		// Step 5: Remove any control characters
		$str = preg_replace('/[\x00-\x1F\x7F]/u', '', $str);

		                       // Step 6: For easing strings, validate against allowed characters
		                       // Easing can be: letters, numbers, dash, dot, parentheses, comma
		                       // Example: "cubic-bezier(0.4, 0, 0.2, 1)"
		if ($maxlen === 120) { // This is easing field
			if (! preg_match('/^[a-zA-Z0-9\-\.\(\),\s]+$/', $str)) {
				WP_InView_Debug::warn('Invalid characters in easing string', [
					'input' => $str,
				]);
				return ''; // Reject invalid easing
			}
		}

		// Step 7: Final escape for HTML attributes
		return esc_attr($str);
	}
/**
 * Sanitize rootMargin value with strict format validation.
 *
 * SECURITY: rootMargin must match CSS margin format exactly.
 * Format: "10px" or "10px 20px" or "10px 20px 30px 40px" or "10%"
 *
 * @param mixed $val Input value
 * @return string Sanitized rootMargin or empty string if invalid
 */
	private static function sanitize_rootmargin($val): string {
		if (! is_string($val) && ! is_numeric($val)) {
			return '';
		}

		$str = trim((string) $val);

		// Remove all HTML tags
		$str = wp_strip_all_tags($str);

		// Validate format: only numbers, px, %, spaces, and minus sign
		if (! preg_match('/^-?\d+(\.\d+)?(px|%)?(\s+-?\d+(\.\d+)?(px|%)?){0,3}$/', $str)) {
			WP_InView_Debug::warn('Invalid rootMargin format', [
				'input' => $str,
			]);
			return '0px'; // Safe default
		}

		// Limit length
		if (mb_strlen($str) > 80) {
			$str = mb_substr($str, 0, 80);
		}

		return esc_attr($str);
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

	// -------------------------
	// Apply helpers
	// -------------------------

	/**
	 * @param array<string,string> $data
	 * @param array<string,mixed>  $cfg
	 * @param array<string,mixed>  $fields_ui
	 */
	private static function apply_float(array &$data, array $cfg, array $fields_ui, string $key, string $attr, float $fallback): void {
		if (! array_key_exists($key, $cfg)) {
			return;
		}

		$f   = $fields_ui[$key] ?? null;
		$min = is_array($f) && isset($f['min']) ? (float) $f['min'] : -PHP_FLOAT_MAX;
		$max = is_array($f) && isset($f['max']) ? (float) $f['max'] : PHP_FLOAT_MAX;

		$data[$attr] = (string) self::clamp_float($cfg[$key], $min, $max, $fallback);
	}

	/**
	 * @param array<string,string> $data
	 * @param array<string,mixed>  $cfg
	 * @param array<string,mixed>  $fields_ui
	 */
	private static function apply_int(array &$data, array $cfg, array $fields_ui, string $key, string $attr, int $fallback): void {
		if (! array_key_exists($key, $cfg)) {
			return;
		}

		$f   = $fields_ui[$key] ?? null;
		$min = is_array($f) && isset($f['min']) ? (int) $f['min'] : PHP_INT_MIN;
		$max = is_array($f) && isset($f['max']) ? (int) $f['max'] : PHP_INT_MAX;

		$data[$attr] = (string) self::clamp_int($cfg[$key], $min, $max, $fallback);
	}
}