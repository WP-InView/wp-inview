<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Render {

	public static function register(): void {
		add_filter('render_block', [self::class, 'inject_animation'], 10, 2);
	}

	public static function inject_animation(string $content, array $block): string {
		$attrs = $block['attrs'] ?? [];
		$sf    = $attrs['sfAnim'] ?? null;

		if (! is_array($sf) || empty($sf['enabled'])) {
			return $content;
		}

		$preset    = ! empty($sf['preset']) ? (string) $sf['preset'] : 'move';
		$useGlobal = ! isset($sf['useGlobal']) || $sf['useGlobal'] !== false;
		if ($useGlobal) {
			// Hard rule: never output per-block overrides when using globals.
			unset($sf['once']);
		}

		$data = [
			'data-sf-anim-preset' => $preset,
		];

		if (array_key_exists('once', $sf) && is_bool($sf['once'])) {
			$data['data-sf-anim-once'] = $sf['once'] ? '1' : '0';
		}

		if (! $useGlobal) {

			if ($preset === 'move') {
				if (! empty($sf['direction'])) {
					$data['data-sf-anim-direction'] = (string) $sf['direction'];
				}
				if (isset($sf['distance'])) {
					$data['data-sf-anim-distance'] = (string) $sf['distance'];
				}
			}

			if (isset($sf['opacityFrom'])) {
				$data['data-sf-anim-opacity-from'] = (string) $sf['opacityFrom'];
			}
			if (isset($sf['duration'])) {
				$data['data-sf-anim-duration'] = (string) $sf['duration'];
			}
			if (isset($sf['delay'])) {
				$data['data-sf-anim-delay'] = (string) $sf['delay'];
			}
			if (! empty($sf['easing'])) {
				$data['data-sf-anim-easing'] = (string) $sf['easing'];
			}
			if (isset($sf['threshold'])) {
				$data['data-sf-anim-threshold'] = (string) $sf['threshold'];
			}
			if (! empty($sf['rootMargin'])) {
				$data['data-sf-anim-rootmargin'] = (string) $sf['rootMargin'];
			}

			if (! empty($sf['cascade'])) {
				$data['data-sf-anim-cascade'] = '1';

				if (array_key_exists('cascadeUseGlobal', $sf) && $sf['cascadeUseGlobal'] === false) {
					if (isset($sf['cascadeStep'])) {
						$data['data-sf-anim-cascade-step'] = (string) $sf['cascadeStep'];
					}
					if (isset($sf['cascadeLimit'])) {
						$data['data-sf-anim-cascade-limit'] = (string) $sf['cascadeLimit'];
					}
					if (! empty($sf['cascadeSelector'])) {
						$data['data-sf-anim-cascade-selector'] = (string) $sf['cascadeSelector'];
					}
				}
			}
		}

		if (class_exists('WP_HTML_Tag_Processor')) {
			$p = new WP_HTML_Tag_Processor($content);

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

		return $content;
	}
}