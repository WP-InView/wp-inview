<?php
// includes/AdminPanel/UI/Fields/TextField.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

if (! class_exists('WP_InView_Admin_UI_TextField')) {

	final class WP_InView_Admin_UI_TextField extends WP_InView_Admin_UI_Field {

		protected function render_control(): void {
			$attrs = $this->base_input_attrs([
				'type'        => 'text',
				'value'       => (string) $this->value(),
				'placeholder' => $this->ui_str('placeholder'),
			]);

			$maxLen = $this->ui_num('maxLen');
			if ($maxLen !== null) {
				$attrs['maxlength'] = (int) $maxLen;
			}

			$example = $this->ui_str('example');
			if ($example !== '') {
				$attrs['data-example'] = $example;
			}

			echo '<input' . WP_InView_Admin_UI_Html::input_attrs($attrs) . ' />';
		}
	}
}