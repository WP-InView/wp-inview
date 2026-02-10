<?php
// includes/AdminPanel/UI/Fields/SelectField.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

if (! class_exists('WP_InView_Admin_UI_SelectField')) {

	final class WP_InView_Admin_UI_SelectField extends WP_InView_Admin_UI_Field {

		protected function render_control(): void {
			$ui = $this->ui();

			$attrs = $this->base_input_attrs([
				'id'   => $this->id(),
				'name' => $this->name(),
			]);

			echo '<select' . WP_InView_Admin_UI_Html::input_attrs($attrs) . '>';

			$options = $this->options();
			$current = (string) $this->value();

			foreach ($options as $opt) {
				$val   = (string) ($opt['value'] ?? '');
				$label = (string) ($opt['label'] ?? $val);

				$selected = ($val !== '' && $val === $current) ? ' selected' : '';

				echo '<option value="' . WP_InView_Admin_UI_Html::attr($val) . '"' . $selected . '>';
				echo WP_InView_Admin_UI_Html::esc($label);
				echo '</option>';
			}

			echo '</select>';
		}

		private function options(): array {
			$ui = $this->ui();

			// Prefer explicit chips if present.
			if (isset($ui['chips']) && is_array($ui['chips'])) {
				return $ui['chips'];
			}

			// Fallback to allowed values.
			if (isset($ui['allowed']) && is_array($ui['allowed'])) {
				$out = [];
				foreach ($ui['allowed'] as $v) {
					$out[] = [
						'label' => (string) $v,
						'value' => (string) $v,
					];
				}
				return $out;
			}

			return [];
		}
	}
}