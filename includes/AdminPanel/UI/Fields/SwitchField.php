<?php
// includes/AdminPanel/UI/Fields/SwitchField.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

if (! class_exists('WP_InView_Admin_UI_SwitchField')) {

	final class WP_InView_Admin_UI_SwitchField extends WP_InView_Admin_UI_Field {

		protected function render_control(): void {
			$checked = (bool) $this->value();

			$attrs = $this->base_input_attrs([
				'type'  => 'checkbox',
				'value' => '1',
			]);

			if ($checked) {
				$attrs['checked'] = true;
			}

			/**
			 * IMPORTANT:
			 * - no CSS classes are added here
			 * - existing switch styles must be passed via $attrs['class']
			 * - this keeps renderer decoupled from visual system
			 */

			echo '<input' . WP_InView_Admin_UI_Html::input_attrs($attrs) . ' />';
		}
	}
}