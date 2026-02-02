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

		// wrapper handles itself in save.js
		if (($block['blockName'] ?? '') === 'sf/animation') {
			return $content;
		}

		// must start with an HTML tag
		if (! preg_match('/^<([a-zA-Z0-9\-]+)/', $content)) {
			return $content;
		}

		$preset    = ! empty($sf['preset']) ? (string) $sf['preset'] : 'move';
		$useGlobal = ! isset($sf['useGlobal']) || $sf['useGlobal'] !== false;

		$data = [
			'data-sf-anim-preset' => $preset,
		];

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

		$attrString = '';
		foreach ($data as $k => $v) {
			$attrString .= ' ' . esc_attr($k) . '="' . esc_attr($v) . '"';
		}

		// Inject sf-anim + data-* into the first tag.
		// If the tag already has class="", we append; otherwise we add class.
		if (preg_match('/^<([a-zA-Z0-9\-]+)([^>]*)class="([^"]*)"/', $content)) {
			$content = preg_replace(
				'/^<([a-zA-Z0-9\-]+)([^>]*)class="([^"]*)"/',
				'<$1$2class="$3 sf-anim"' . $attrString,
				$content,
				1
			);
			return $content;
		}

		$content = preg_replace(
			'/^<([a-zA-Z0-9\-]+)([^>]*)>/',
			'<$1$2 class="sf-anim"' . $attrString . '>',
			$content,
			1
		);

		return $content;
	}
}