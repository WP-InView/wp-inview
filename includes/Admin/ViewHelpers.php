<?php
// includes/Admin/ViewHelpers.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Admin_ViewHelpers {
	private function __construct() {}

	/**
	 * Build numeric input attributes from UI schema field definition.
	 * Supports: min, max, step, extendedMax.
	 */
	public static function num_attrs(array $field, bool $extended = false): string {
		$min  = array_key_exists('min', $field) ? (float) $field['min'] : null;
		$max  = null;
		$step = array_key_exists('step', $field) ? (float) $field['step'] : null;

		if ($extended && array_key_exists('extendedMax', $field)) {
			$max = (float) $field['extendedMax'];
		} elseif (array_key_exists('max', $field)) {
			$max = (float) $field['max'];
		}

		$out = '';
		if ($min !== null) {
			$out .= ' min="' . esc_attr((string) $min) . '"';
		}
		if ($max !== null) {
			$out .= ' max="' . esc_attr((string) $max) . '"';
		}
		if ($step !== null) {
			$out .= ' step="' . esc_attr((string) $step) . '"';
		}

		return $out;
	}

	/**
	 * Build text input attributes from UI schema field definition.
	 * Supports: maxLen.
	 */
	public static function text_attrs(array $field): string {
		$maxLen = array_key_exists('maxLen', $field) ? (int) $field['maxLen'] : 0;
		return $maxLen > 0 ? ' maxlength="' . esc_attr((string) $maxLen) . '"' : '';
	}

	/**
	 * Render a label + optional help text for a field.
	 */
	public static function label_help(string $label, string $help = ''): void {
		echo '<div class="wp-inview-field__label">' . esc_html($label) . '</div>';

		if ($help !== '') {
			echo '<p class="wp-inview-field__help">' . esc_html($help) . '</p>';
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

	/**
	 * Render chips list for a group.
	 *
	 * $chips item format: ['label' => '...', 'value' => '...'].
	 * $attr defaults to "data-value". For trigger presets etc. you might use "data-key".
	 *
	 * @param array<int,mixed> $chips
	 */
	public static function chips_list(array $chips, string $attr = 'data-value', string $active = ''): void {
		if (! $chips) {
			return;
		}

		$attr        = self::sanitize_attr_name($attr, 'data-value');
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