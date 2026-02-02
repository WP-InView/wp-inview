<?php
namespace SF_Anim;

if (! defined('ABSPATH')) {
	exit;
}

final class Render {
	public static function register(): void {
		add_filter('render_block', [self::class, 'inject'], 10, 2);
	}

	public static function inject(string $content, array $block): string {
		if ($content === '') {
			return $content;
		}

		$attrs = $block['attrs'] ?? [];
		$sf    = $attrs['sfAnim'] ?? null;

		if (! is_array($sf) || empty($sf['enabled'])) {
			return $content;
		}

		// Beta rule: nested wrapper should be prevented by editor guard.
		// Here we trust sfAnim.enabled as source of truth.

		$preset     = isset($sf['preset']) && $sf['preset'] ? (string) $sf['preset'] : 'move';
		$use_global = ! isset($sf['useGlobal']) || $sf['useGlobal'] !== false;

		$data = [
			'data-sf-anim-preset' => $preset,
		];

		if (! $use_global) {
			if (! empty($sf['direction'])) {
				$data['data-sf-anim-direction'] = (string) $sf['direction'];
			}

			if (isset($sf['distance']) && is_numeric($sf['distance'])) {
				$data['data-sf-anim-distance'] = (string) $sf['distance'];
			}

			if (isset($sf['duration']) && is_numeric($sf['duration'])) {
				$data['data-sf-anim-duration'] = (string) $sf['duration'];
			}

			if (isset($sf['delay']) && is_numeric($sf['delay'])) {
				$data['data-sf-anim-delay'] = (string) $sf['delay'];
			}

			if (array_key_exists('once', $sf)) {
				$data['data-sf-anim-once'] = ! empty($sf['once']) ? '1' : '0';
			}

		}

		// WP 6.2+ provides WP_HTML_Tag_Processor
		if (class_exists('\WP_HTML_Tag_Processor')) {
			$p = new \WP_HTML_Tag_Processor($content);

			if ($p->next_tag()) {
				$existing = (string) $p->get_attribute('class');
				$class    = trim(($existing ? $existing . ' ' : '') . 'sf-anim');
				$p->set_attribute('class', $class);

				foreach ($data as $k => $v) {
					$p->set_attribute($k, $v);
				}

				return $p->get_updated_html();
			}
		}

		// Fallback: wrap (rare, but safe)
		return '<div class="sf-anim" ' . self::attrs_to_string($data) . '>' . $content . '</div>';
	}

	private static function attrs_to_string(array $data): string {
		$out = [];
		foreach ($data as $k => $v) {
			$out[] = esc_attr($k) . '="' . esc_attr($v) . '"';
		}
		return implode(' ', $out);
	}
}