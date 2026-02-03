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

		$data = ['data-sf-anim-preset' => $preset];

		if (! $useGlobal) {
			if (! empty($sf['direction'])) {
				$data['data-sf-anim-direction'] = (string) $sf['direction'];
			}

			if (isset($sf['distance'])) {
				$data['data-sf-anim-distance'] = (string) $sf['distance'];
			}

			if (isset($sf['duration'])) {
				$data['data-sf-anim-duration'] = (string) $sf['duration'];
			}

			if (isset($sf['delay'])) {
				$data['data-sf-anim-delay'] = (string) $sf['delay'];
			}

			if (isset($sf['once'])) {
				$data['data-sf-anim-once'] = ! empty($sf['once']) ? '1' : '0';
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