<?php
if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Render {

	public static function register(): void {
		// Very late, so other render_block filters don't overwrite our injected attrs.
		add_filter('render_block', [self::class, 'inject_animation'], 9999, 2);
	}

	public static function inject_animation(string $content, array $block): string {
		$attrs = $block['attrs'] ?? [];
		$sf    = $attrs['sfAnim'] ?? null;

		if (! is_array($sf) || empty($sf['enabled'])) {
			return $content;
		}

		$preset    = self::sanitize_preset($sf['preset'] ?? null);
		$useGlobal = ! isset($sf['useGlobal']) || $sf['useGlobal'] !== false;

		if ($useGlobal) {
			// Hard rule: never output per-block overrides when using globals.
			unset(
				$sf['once'],
				$sf['direction'],
				$sf['distance'],
				$sf['opacityFrom'],
				$sf['duration'],
				$sf['delay'],
				$sf['easing'],
				$sf['threshold'],
				$sf['rootMargin']
			);
		}

		$data = [
			'data-wp-inview-preset' => $preset,
		];

		// "once" can still be output even in global mode (it's a safe boolean),
		// but keep it strictly boolean.
		if (array_key_exists('once', $sf) && is_bool($sf['once'])) {
			$data['data-wp-inview-once'] = $sf['once'] ? '1' : '0';
		}

		if (! $useGlobal) {

			if ($preset === 'move') {
				$dir = self::sanitize_direction($sf['direction'] ?? null);
				if ($dir !== '') {
					$data['data-wp-inview-direction'] = $dir;
				}

				if (array_key_exists('distance', $sf)) {
					$dist                            = self::sanitize_int($sf['distance'], 24, 0, 200);
					$data['data-wp-inview-distance'] = (string) $dist;
				}
			}

			if (array_key_exists('opacityFrom', $sf)) {
				$op = self::sanitize_float($sf['opacityFrom'], 0.0, 0.0, 1.0);
				// Keep stable string formatting for data-attrs.
				$data['data-wp-inview-opacity-from'] = rtrim(rtrim(sprintf('%.4F', $op), '0'), '.');
			}

			if (array_key_exists('duration', $sf)) {
				$dur                             = self::sanitize_int($sf['duration'], 650, 100, 6000);
				$data['data-wp-inview-duration'] = (string) $dur;
			}

			if (array_key_exists('delay', $sf)) {
				$del                          = self::sanitize_int($sf['delay'], 0, 0, 5000);
				$data['data-wp-inview-delay'] = (string) $del;
			}

			if (! empty($sf['easing'])) {
				$easing = self::sanitize_easing($sf['easing']);
				if ($easing !== '') {
					$data['data-wp-inview-easing'] = $easing;
				}
			}

			if (array_key_exists('threshold', $sf)) {
				$thr                              = self::sanitize_float($sf['threshold'], 0.15, 0.0, 1.0);
				$data['data-wp-inview-threshold'] = rtrim(rtrim(sprintf('%.4F', $thr), '0'), '.');
			}

			if (! empty($sf['rootMargin'])) {
				$rm = self::sanitize_root_margin($sf['rootMargin']);
				if ($rm !== '') {
					$data['data-wp-inview-rootmargin'] = $rm;
				}
			}
		}

		// Cascade toggle only. Params are global (for now).
		if (! empty($sf['cascade'])) {
			$data['data-wp-inview-cascade'] = '1';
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
				$p->set_attribute($k, (string) $v);
			}

			return $p->get_updated_html();
		}

		return $content;
	}

	/**
	 * Allowed presets are hard-coded by design for now.
	 * This keeps output stable even if someone manually edits block JSON in post_content.
	 */
	private static function sanitize_preset($value): string {
		$v = is_string($value) ? trim($value) : '';
		return in_array($v, ['move', 'fade'], true) ? $v : 'move';
	}

	private static function sanitize_direction($value): string {
		$v = is_string($value) ? trim($value) : '';
		return in_array($v, ['up', 'down', 'left', 'right'], true) ? $v : '';
	}

	private static function sanitize_int($value, int $default, int $min, int $max): int {
		$v = is_numeric($value) ? (int) $value : $default;
		if ($v < $min) {
			return $min;
		}
		if ($v > $max) {
			return $max;
		}
		return $v;
	}

	private static function sanitize_float($value, float $default, float $min, float $max): float {
		$v = is_numeric($value) ? (float) $value : $default;
		if ($v < $min) {
			return $min;
		}
		if ($v > $max) {
			return $max;
		}
		return $v;
	}

	private static function sanitize_string($value, int $maxLen): string {
		$v = is_string($value) ? $value : '';
		$v = sanitize_text_field($v);
		$v = trim($v);
		if ($v === '') {
			return '';
		}
		if (function_exists('mb_substr')) {
			return mb_substr($v, 0, $maxLen);
		}
		return substr($v, 0, $maxLen);
	}

	/**
	 * Easing: allow safe, short strings.
	 * We don't fully validate CSS syntax here to avoid breaking legitimate custom curves,
	 * but we cap length and strip unsafe chars/tags.
	 */
	private static function sanitize_easing($value): string {
		return self::sanitize_string($value, 120);
	}

	/**
	 * rootMargin: keep short, sanitized string.
	 * Clamp length to schema maxLen (80).
	 */
	private static function sanitize_root_margin($value): string {
		return self::sanitize_string($value, 80);
	}
}