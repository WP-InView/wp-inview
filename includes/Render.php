<?php
if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Render {

	public static function register(): void {
		// Very late, so other render_block filters don't overwrite our injected attrs.
		add_filter('render_block', [self::class, 'inject_animation'], 9999, 2);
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

	private static function sanitize_key(string $s): string {
		$s = strtolower(trim($s));
		$s = preg_replace('/[^a-z0-9_-]+/', '', $s) ?? '';
		return $s;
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

	public static function inject_animation(string $content, array $block): string {
		$attrs = $block['attrs'] ?? [];
		$cfg   = $attrs['wpInView'] ?? null;

		if (! is_array($cfg) || empty($cfg['enabled'])) {
			return $content;
		}

		$registry = WP_InView_Schema::presets_registry();
		$preset   = isset($cfg['preset']) ? self::sanitize_key((string) $cfg['preset']) : 'move';
		if (! isset($registry[$preset])) {
			$preset = 'move';
		}

		$useGlobal = ! isset($cfg['useGlobal']) || $cfg['useGlobal'] !== false;

		// Base data output.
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

		// Per-block overrides (only when custom mode).
		if (! $useGlobal) {
			// Shared fields.
			if (array_key_exists('opacityFrom', $cfg)) {
				$data['data-wp-inview-opacity-from'] = (string) self::clamp_float($cfg['opacityFrom'], 0.0, 1.0, 0.0);
			}
			if (array_key_exists('duration', $cfg)) {
				$data['data-wp-inview-duration'] = (string) self::clamp_int($cfg['duration'], 100, 6000, 650);
			}
			if (array_key_exists('delay', $cfg)) {
				$data['data-wp-inview-delay'] = (string) self::clamp_int($cfg['delay'], 0, 5000, 0);
			}
			if (array_key_exists('easing', $cfg)) {
				$easing = self::sanitize_string($cfg['easing'], 120);
				if ($easing !== '') {
					$data['data-wp-inview-easing'] = $easing;
				}
			}
			if (array_key_exists('threshold', $cfg)) {
				$data['data-wp-inview-threshold'] = (string) self::clamp_float($cfg['threshold'], 0.0, 1.0, 0.15);
			}
			if (array_key_exists('rootMargin', $cfg)) {
				$rm = self::sanitize_string($cfg['rootMargin'], 80);
				if ($rm !== '') {
					$data['data-wp-inview-rootmargin'] = $rm;
				}
			}

			// Preset-specific fields.
			if ($preset === 'move') {
				if (array_key_exists('direction', $cfg)) {
					$dir = self::sanitize_key((string) $cfg['direction']);
					if (in_array($dir, ['up', 'down', 'left', 'right'], true)) {
						$data['data-wp-inview-direction'] = $dir;
					}
				}
				if (array_key_exists('distance', $cfg)) {
					$data['data-wp-inview-distance'] = (string) self::clamp_int($cfg['distance'], 0, 200, 24);
				}
			}

			if ($preset === 'zoom') {
				$mode = array_key_exists('zoomMode', $cfg) ? self::sanitize_key((string) $cfg['zoomMode']) : 'in';
				if (! in_array($mode, ['in', 'out'], true)) {
					$mode = 'in';
				}
				$data['data-wp-inview-zoom-mode'] = $mode;

				// Clamp scaleFrom depending on mode.
				if (array_key_exists('scaleFrom', $cfg)) {
					$min                               = ($mode === 'in') ? 0.05 : 1.01;
					$max                               = ($mode === 'in') ? 0.99 : 3.0;
					$data['data-wp-inview-scale-from'] = (string) self::clamp_float($cfg['scaleFrom'], $min, $max, ($mode === 'in') ? 0.85 : 1.15);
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