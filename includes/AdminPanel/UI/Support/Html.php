<?php
// includes/AdminPanel/UI/Support/Html.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

if (! class_exists('WP_InView_Admin_UI_Html')) {

	final class WP_InView_Admin_UI_Html {

		public static function esc($s): string {
			return esc_html((string) $s);
		}

		public static function attr($s): string {
			return esc_attr((string) $s);
		}

		public static function aria_desc_id(string $id): string {
			return $id . '__desc';
		}

		public static function render_label(string $for_id, string $label, string $help = ''): void {
			echo '<label class="wp-inview-field__label" for="' . self::attr($for_id) . '">';
			echo self::esc($label);
			echo '</label>';

			if ($help !== '') {
				$desc_id = self::aria_desc_id($for_id);
				echo '<p class="wp-inview-field__help" id="' . self::attr($desc_id) . '">';
				echo self::esc($help);
				echo '</p>';
			}
		}

		public static function input_attrs(array $attrs): string {
			$out = [];

			foreach ($attrs as $k => $v) {
				if ($v === null || $v === false) {
					continue;
				}

				$key = esc_attr((string) $k);

				if ($v === true) {
					$out[] = $key;
					continue;
				}

				$out[] = $key . '="' . esc_attr((string) $v) . '"';
			}

			return $out ? ' ' . implode(' ', $out) : '';
		}
	}
}