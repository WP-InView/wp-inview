<?php
// includes/AdminPanel/UI/Fields/NumberField.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

if (! class_exists('WP_InView_Admin_UI_NumberField')) {

	final class WP_InView_Admin_UI_NumberField extends WP_InView_Admin_UI_Field {

		protected function render_control(): void {
			$ui = $this->ui();

			// number inputs accept both int/float, we render as number and pass step.
			$attrs = $this->base_input_attrs([
				'type'        => 'number',
				'value'       => $this->format_value($this->value()),
				'placeholder' => $this->ui_str('placeholder'),
			]);

			if (isset($ui['min'])) {
				$attrs['min'] = $ui['min'];
			}
			if (isset($ui['max'])) {
				$attrs['max'] = $ui['max'];
			}
			if (isset($ui['step'])) {
				$attrs['step'] = $ui['step'];
			}

			// Optional unit display hook for CSS/JS; does not change data.
			$unit = $this->ui_str('unit');
			if ($unit !== '') {
				$attrs['data-unit'] = $unit;
			}

			echo '<input' . WP_InView_Admin_UI_Html::input_attrs($attrs) . ' />';
		}

		private function format_value($v): string {
			if (is_int($v) || is_float($v)) {
				// Avoid locale issues, keep dot for decimals.
				return rtrim(rtrim(sprintf('%.12F', (float) $v), '0'), '.');
			}
			if (is_string($v)) {
				$v = trim($v);
				return $v;
			}
			return '';
		}
	}
}