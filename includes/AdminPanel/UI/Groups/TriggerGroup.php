<?php
// includes/AdminPanel/UI/Groups/TriggerGroup.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

if (! class_exists('WP_InView_Admin_UI_TriggerGroup')) {

	/**
	 * Renders "Trigger" group for a single preset:
	 * - triggerPreset (chips)
	 * - threshold (number)
	 * - rootMargin (text)
	 *
	 * IMPORTANT:
	 * - does not invent visual CSS classes
	 * - accepts wrapper classes via $attrs
	 * - uses data attributes for JS progressive enhancement
	 */
	final class WP_InView_Admin_UI_TriggerGroup {

		/**
		 * @param string $presetKey e.g. "move"
		 * @param array  $presetValues current values for this preset
		 * @param array  $uiAnim animation UI schema chunk (ui_schema()['animation'])
		 * @param array  $attrs optional rendering attrs (classes, data-*)
		 */
		public static function render(string $presetKey, array $presetValues, array $uiAnim, array $attrs = []): void {

			$fields = is_array($uiAnim['fields'] ?? null) ? (array) $uiAnim['fields'] : [];
			$trUI   = is_array($fields['triggerPreset'] ?? null) ? (array) $fields['triggerPreset'] : [];

			// Current value
			$triggerPreset = isset($presetValues['triggerPreset']) ? (string) $presetValues['triggerPreset'] : 'natural';
			if ($triggerPreset === '') {
				$triggerPreset = 'natural';
			}

			$isCustom = ($triggerPreset === 'custom');

			// Wrapper attrs (no new CSS class assumptions)
			$wrap = [
				'data-wp-inview-trigger-group' => '1',
				'data-preset'                  => $presetKey,
				'data-current'                 => $triggerPreset,
			];

			if (isset($attrs['class'])) {
				$wrap['class'] = (string) $attrs['class'];
			}

			echo '<div' . WP_InView_Admin_UI_Html::input_attrs($wrap) . '>';

			// Group title/label – keep semantic, styling comes from existing CSS if any.
			if (! empty($attrs['label'])) {
				echo '<div>';
				echo '<strong>' . WP_InView_Admin_UI_Html::esc((string) $attrs['label']) . '</strong>';
				echo '</div>';
			}

			// 1) Trigger preset chips
			self::render_trigger_preset($presetKey, $triggerPreset, $trUI, $attrs);

			// 2) Threshold + RootMargin
			self::render_threshold($presetKey, $presetValues, $fields, $isCustom, $attrs);
			self::render_root_margin($presetKey, $presetValues, $fields, $isCustom, $attrs);

			echo '</div>';
		}

		private static function render_trigger_preset(string $presetKey, string $current, array $fieldUI, array $attrs): void {

			$name = 'wp_inview_settings[animation][presets][' . $presetKey . '][triggerPreset]';
			$id   = 'wp-inview-' . $presetKey . '-triggerPreset';

			// ChipsField expects ui() to contain chips. You already build chips from triggers in Schema/UI.php.
			$chipsAttrs = [
				// pass existing chip classes if you have them (do not hardcode here)
				'class'                  => $attrs['chips_class'] ?? '',
				'data-chip-class'        => $attrs['chip_class'] ?? '',
				'data-chip-active-class' => $attrs['chip_active_class'] ?? '',
				'data-key-attr'          => 'data-value',
			];

			$field = new WP_InView_Admin_UI_ChipsField([
				'id'    => $id,
				'name'  => $name,
				'value' => $current,
				'ui'    => $fieldUI,
				'attrs' => $chipsAttrs,
			]);

			$field->render();
		}

		private static function render_threshold(string $presetKey, array $values, array $fields, bool $isCustom, array $attrs): void {

			$fieldUI = is_array($fields['threshold'] ?? null) ? (array) $fields['threshold'] : [];

			$name = 'wp_inview_settings[animation][presets][' . $presetKey . '][threshold]';
			$id   = 'wp-inview-' . $presetKey . '-threshold';

			$val = $values['threshold'] ?? ($fieldUI['default'] ?? 0.15);

			$inputAttrs = [
				'step'                     => isset($fieldUI['step']) ? (string) $fieldUI['step'] : '0.05',
				'min'                      => isset($fieldUI['min']) ? (string) $fieldUI['min'] : '0',
				'max'                      => isset($fieldUI['max']) ? (string) $fieldUI['max'] : '1',
				'data-wp-inview-threshold' => '1',
			];

			if (! $isCustom) {
				$inputAttrs['disabled']      = 'disabled';
				$inputAttrs['aria-disabled'] = 'true';
			}

			// no new classes
			if (! empty($attrs['control_class'])) {
				$inputAttrs['class'] = (string) $attrs['control_class'];
			}

			echo '<div data-wp-inview-trigger-row="threshold">';

			if (! empty($fieldUI['label'])) {
				echo '<label for="' . esc_attr($id) . '">' . esc_html((string) $fieldUI['label']) . '</label>';
			}

			echo '<input type="number"'
			. ' id="' . esc_attr($id) . '"'
			. ' name="' . esc_attr($name) . '"'
			. ' value="' . esc_attr((string) $val) . '"'
			. WP_InView_Admin_UI_Html::input_attrs($inputAttrs)
				. ' />';

			if (! empty($fieldUI['help'])) {
				echo '<div>' . WP_InView_Admin_UI_Html::esc((string) $fieldUI['help']) . '</div>';
			}

			echo '</div>';
		}

		private static function render_root_margin(string $presetKey, array $values, array $fields, bool $isCustom, array $attrs): void {

			$fieldUI = is_array($fields['rootMargin'] ?? null) ? (array) $fields['rootMargin'] : [];

			$name = 'wp_inview_settings[animation][presets][' . $presetKey . '][rootMargin]';
			$id   = 'wp-inview-' . $presetKey . '-rootMargin';

			$val = $values['rootMargin'] ?? ($fieldUI['placeholder'] ?? '0px 0px -6% 0px');

			$inputAttrs = [
				'maxlength'                 => isset($fieldUI['maxLen']) ? (string) $fieldUI['maxLen'] : '80',
				'placeholder'               => isset($fieldUI['placeholder']) ? (string) $fieldUI['placeholder'] : '',
				'data-wp-inview-rootmargin' => '1',
			];

			if (! $isCustom) {
				$inputAttrs['disabled']      = 'disabled';
				$inputAttrs['aria-disabled'] = 'true';
			}

			// no new classes
			if (! empty($attrs['control_class'])) {
				$inputAttrs['class'] = (string) $attrs['control_class'];
			}

			echo '<div data-wp-inview-trigger-row="rootMargin">';

			if (! empty($fieldUI['label'])) {
				echo '<label for="' . esc_attr($id) . '">' . esc_html((string) $fieldUI['label']) . '</label>';
			}

			echo '<input type="text"'
			. ' id="' . esc_attr($id) . '"'
			. ' name="' . esc_attr($name) . '"'
			. ' value="' . esc_attr((string) $val) . '"'
			. WP_InView_Admin_UI_Html::input_attrs($inputAttrs)
				. ' />';

			if (! empty($fieldUI['help'])) {
				echo '<div>' . WP_InView_Admin_UI_Html::esc((string) $fieldUI['help']) . '</div>';
			}

			echo '</div>';
		}
	}
}