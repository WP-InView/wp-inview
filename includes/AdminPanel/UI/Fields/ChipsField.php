<?php
// includes/AdminPanel/UI/Fields/ChipsField.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

if (! class_exists('WP_InView_Admin_UI_ChipsField')) {

	final class WP_InView_Admin_UI_ChipsField extends WP_InView_Admin_UI_Field {

		protected function render_control(): void {
			$ui = $this->ui();

			$items   = $this->items();
			$current = (string) $this->value();

			/**
			 * IMPORTANT:
			 * - no visual classes are hardcoded here
			 * - pass existing chip classes via attrs:
			 *   - container class: $attrs['data-chips-class'] or $attrs['class']
			 *   - item class: $attrs['data-chip-class']
			 *   - active class: $attrs['data-chip-active-class']
			 *
			 * We render only semantic structure + data attributes needed by JS.
			 */

			$containerAttrs = [
				'id'                   => $this->id(),
				'data-wp-inview-chips' => '1',
			];

			// Keep a stable key attribute used by existing JS (if any).
			// You can override it from renderer via attrs.
			$keyAttr                         = isset($this->attrs['data-key-attr']) ? (string) $this->attrs['data-key-attr'] : 'data-key';
			$containerAttrs['data-key-attr'] = $keyAttr;

			// Selected value (for JS init).
			$containerAttrs['data-current'] = $current;

			// Forward optional classes without inventing new ones.
			if (isset($this->attrs['class'])) {
				$containerAttrs['class'] = (string) $this->attrs['class'];
			}

			// Optional: expose preferred item/active classes to JS (not mandatory).
			if (isset($this->attrs['data-chip-class'])) {
				$containerAttrs['data-chip-class'] = (string) $this->attrs['data-chip-class'];
			}
			if (isset($this->attrs['data-chip-active-class'])) {
				$containerAttrs['data-chip-active-class'] = (string) $this->attrs['data-chip-active-class'];
			}

			// Hidden input is required so chips always submit a value.
			$inputAttrs = [
				'type'                 => 'hidden',
				'name'                 => $this->name(),
				'value'                => $current,
				'data-wp-inview-value' => '1',
			];

			echo '<div' . WP_InView_Admin_UI_Html::input_attrs($containerAttrs) . '>';
			echo '<input' . WP_InView_Admin_UI_Html::input_attrs($inputAttrs) . ' />';

			foreach ($items as $item) {
				$val   = (string) ($item['value'] ?? '');
				$label = (string) ($item['label'] ?? $val);

				if ($val === '') {
					continue;
				}

				$isActive = ($val === $current);

				$btnAttrs = [
					'type'                => 'button',
					$keyAttr              => $val,
					'data-wp-inview-chip' => '1',
					'aria-pressed'        => $isActive ? 'true' : 'false',
				];

				// Optional per-item class (from renderer). No defaults here.
				if (isset($this->attrs['data-chip-class'])) {
					$btnAttrs['class'] = (string) $this->attrs['data-chip-class'] . ($isActive && isset($this->attrs['data-chip-active-class']) ? ' ' . (string) $this->attrs['data-chip-active-class'] : '');
				}

				echo '<button' . WP_InView_Admin_UI_Html::input_attrs($btnAttrs) . '>';
				echo WP_InView_Admin_UI_Html::esc($label);
				echo '</button>';
			}

			echo '</div>';
		}

		private function items(): array {
			$ui = $this->ui();

			if (isset($ui['chips']) && is_array($ui['chips'])) {
				return $ui['chips'];
			}

			if (isset($ui['allowed']) && is_array($ui['allowed'])) {
				$out = [];
				foreach ($ui['allowed'] as $v) {
					$v = (string) $v;
					if ($v === '') {
						continue;
					}
					$out[] = ['label' => $v, 'value' => $v];
				}
				return $out;
			}

			return [];
		}
	}
}