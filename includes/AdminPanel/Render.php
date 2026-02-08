<?php
// includes/AdminPanel/Render.php

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Admin_Render {

	/**
	 * Render chips list for a group.
	 *
	 * $chips item format: ['label' => '...', 'value' => '...'] OR for rubber ['label' => '...', 'value' => 'soft'].
	 * $attr defaults to "data-value". For rubber use "data-key".
	 */
	public static function chips_list(array $chips, string $attr = 'data-value', string $active = ''): void {
		if (! $chips) {
			return;
		}

		echo '<div class="wp-inview-chips">';
		foreach ($chips as $chip) {
			if (! is_array($chip)) {
				continue;
			}
			$val = (string) ($chip['value'] ?? '');
			$lbl = (string) ($chip['label'] ?? '');
			if ($val === '' || $lbl === '') {
				continue;
			}

			$classes = 'wp-inview-chip';
			if ((string) $active !== '' && (string) $active === $val) {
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
}