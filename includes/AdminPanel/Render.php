<?php
// includes/AdminPanel/Render.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Admin_Render {

	/**
	 * Render chips list for a group.
	 *
	 * $chips item format: ['label' => '...', 'value' => '...'] OR for rubber ['label' => '...', 'value' => 'soft'].
	 * $attr defaults to "data-value". For rubber use "data-key".
	 *
	 * @param array<int,mixed> $chips
	 */
	public static function chips_list(array $chips, string $attr = 'data-value', string $active = ''): void {
		if (! $chips) {
			return;
		}

		$attr = self::sanitize_attr_name($attr, 'data-value');

		$had_invalid = false;

		echo '<div class="wp-inview-chips">';

		foreach ($chips as $chip) {
			if (! is_array($chip)) {
				$had_invalid = true;
				continue;
			}

			$val = (string) ($chip['value'] ?? '');
			$lbl = (string) ($chip['label'] ?? '');

			if ($val === '' || $lbl === '') {
				$had_invalid = true;
				continue;
			}

			$classes = 'wp-inview-chip';
			if ($active !== '' && $active === $val) {
				$classes .= ' is-active';
			}

			printf(
				'<div class="%s" %s="%s"><span class="wp-inview-chip__dot" aria-hidden="true"></span><span class="wp-inview-chip__label">%s</span></div>',
				esc_attr($classes),
				esc_attr($attr),
				esc_attr($val),
				esc_html($lbl)
			);
		}

		echo '</div>';

		if ($had_invalid && class_exists('WP_InView_Debug')) {
			WP_InView_Debug::warn('Chips list contained invalid items', [
				'attr'   => $attr,
				'active' => $active,
			]);
		}
	}

	/**
	 * Hidden input used by chips.js to store the selected value.
	 */
	public static function hidden_value_input(string $name, string $value): void {
		printf(
			'<input type="hidden" data-wp-inview-value="1" name="%s" value="%s" />',
			esc_attr($name),
			esc_attr($value)
		);
	}

	private static function sanitize_attr_name(string $attr, string $fallback): string {
		$a = trim($attr);

		// Allow only safe attribute name characters: letters, digits, colon, underscore, hyphen, dot.
		if ($a === '' || preg_match('/^[a-zA-Z_:][a-zA-Z0-9:._-]*$/', $a) !== 1) {
			if (class_exists('WP_InView_Debug')) {
				WP_InView_Debug::warn('Invalid attribute name for chips_list, using fallback', [
					'attr'     => $attr,
					'fallback' => $fallback,
				]);
			}
			return $fallback;
		}

		return $a;
	}
}