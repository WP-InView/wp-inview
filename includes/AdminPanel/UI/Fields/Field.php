<?php
// includes/AdminPanel/UI/Fields/Field.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

if (! class_exists('WP_InView_Admin_UI_Field')) {

	abstract class WP_InView_Admin_UI_Field {

		protected $path = [];
		protected $id   = '';
		protected $name = '';

		protected $label = '';
		protected $help  = '';

		protected $value = null;
		protected $ui    = [];

		protected $attrs = [];

		public function __construct(array $path, $value, array $ui = [], array $attrs = []) {
			$this->path = $path;
			$this->id   = WP_InView_Admin_UI_FieldPath::id($path);
			$this->name = WP_InView_Admin_UI_FieldPath::name($path);

			$this->ui    = $ui;
			$this->value = $value;
			$this->attrs = $attrs;

			$this->label = isset($ui['label']) ? (string) $ui['label'] : '';
			$this->help  = isset($ui['help']) ? (string) $ui['help'] : '';
		}

		public function id(): string {
			return $this->id;
		}

		public function name(): string {
			return $this->name;
		}

		public function label(): string {
			return $this->label;
		}

		public function help(): string {
			return $this->help;
		}

		public function value() {
			return $this->value;
		}

		public function ui(): array {
			return $this->ui;
		}

		public function attrs(): array {
			return $this->attrs;
		}

		/**
		 * Render wrapper used by all fields.
		 */
		public function render(): void {
			echo '<div class="wp-inview-field">';

			if ($this->label !== '') {
				WP_InView_Admin_UI_Html::render_label($this->id, $this->label, $this->help);
			}

			echo '<div class="wp-inview-field__control">';
			$this->render_control();
			echo '</div>';

			echo '</div>';
		}

		/**
		 * Render the input/control itself.
		 */
		abstract protected function render_control(): void;

		protected function base_input_attrs(array $extra = []): array {
			$attrs = array_merge(
				[
					'id'   => $this->id,
					'name' => $this->name,
				],
				$extra
			);

			$help = $this->help();
			if ($help !== '') {
				$attrs['aria-describedby'] = WP_InView_Admin_UI_Html::aria_desc_id($this->id);
			}

			// allow external override
			foreach ($this->attrs as $k => $v) {
				$attrs[$k] = $v;
			}

			return $attrs;
		}

		protected function ui_num(string $key, $fallback = null) {
			return isset($this->ui[$key]) ? $this->ui[$key] : $fallback;
		}

		protected function ui_str(string $key, string $fallback = ''): string {
			return isset($this->ui[$key]) ? (string) $this->ui[$key] : $fallback;
		}
	}
}