<?php

	if (! defined('ABSPATH')) {
	exit;
	}

	/**
 * Common preset fields: opacity, duration, delay, easing, trigger preset + custom trigger values.
 *
 * Expects:
 * - $preset_key
 * - $p (current preset settings array)
 * - $opacityFrom, $duration, $delay, $easing, $threshold, $rootMargin
 * - $easing_rows, $trigger_rows
 * - $opacity_chips (optional)
 * - $ui_fields (optional, preferred)
 * - WP_InView_Admin_ViewHelpers::num_attrs(), self::text_attrs()
 */

	// Resolve UI fields once. Do not re-fetch later in the file.
	if (! isset($ui_fields) || ! is_array($ui_fields)) {
	$ui_schema = WP_InView_Schema::ui_schema();
	$ui_anim   = is_array($ui_schema['animation'] ?? null) ? $ui_schema['animation'] : [];
	$ui_fields = is_array($ui_anim['fields'] ?? null) ? $ui_anim['fields'] : [];
	}

	$op_ui = is_array($ui_fields['opacityFrom'] ?? null) ? $ui_fields['opacityFrom'] : [];
	$du_ui = is_array($ui_fields['duration'] ?? null) ? $ui_fields['duration'] : [];
	$de_ui = is_array($ui_fields['delay'] ?? null) ? $ui_fields['delay'] : [];
	$ea_ui = is_array($ui_fields['easing'] ?? null) ? $ui_fields['easing'] : [];

	$thr_ui = is_array($ui_fields['threshold'] ?? null) ? $ui_fields['threshold'] : [];
	$rm_ui  = is_array($ui_fields['rootMargin'] ?? null) ? $ui_fields['rootMargin'] : [];
	$tp_ui  = is_array($ui_fields['triggerPreset'] ?? null) ? $ui_fields['triggerPreset'] : [];

	// Labels + help
	$op_label = (string) ($op_ui['label'] ?? 'Opacity from');
	$op_help  = (string) ($op_ui['help'] ?? '');

	$du_label = (string) ($du_ui['label'] ?? 'Duration');
	$du_help  = (string) ($du_ui['help'] ?? '');

	$de_label = (string) ($de_ui['label'] ?? 'Delay');
	$de_help  = (string) ($de_ui['help'] ?? '');

	$ea_label = (string) ($ea_ui['label'] ?? 'Easing');
	$ea_help  = (string) ($ea_ui['help'] ?? '');

	$thr_label = (string) ($thr_ui['label'] ?? 'Trigger threshold');
	$thr_help  = (string) ($thr_ui['help'] ?? 'How much needs to be visible (0–1).');

	$rm_label = (string) ($rm_ui['label'] ?? 'Root margin');
	$rm_help  = (string) ($rm_ui['help'] ?? 'Adjusts how early the animation can trigger. Negative bottom starts earlier.');
	$rm_ex    = (string) ($rm_ui['example'] ?? '0px 0px -6% 0px');

	// Values (stringified for inputs)
	$opacity_val  = isset($opacityFrom) ? (string) $opacityFrom : '0';
	$duration_val = isset($duration) ? (string) $duration : '650';
	$delay_val    = isset($delay) ? (string) $delay : '0';

	$easing_val = isset($easing)
	? (string) $easing
	: (string) ($ea_ui['placeholder'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)');

	// Small local renderer to keep markup consistent in this file.
	$render_label_help = static function (string $label, string $help): void {
	?>
<div class="wp-inview-field__label"><?php echo esc_html($label); ?></div>
<?php if ($help !== ''): ?>
<p class="wp-inview-field__help"><?php echo esc_html($help); ?></p>
<?php endif; ?>
<?php
	};

	// -------------------------
	// Opacity chips (prefer prepared $opacity_chips)
	// -------------------------
	$opacity_chips_local = [];

	if (isset($opacity_chips) && is_array($opacity_chips) && $opacity_chips) {
	$opacity_chips_local = $opacity_chips;
	} else {
	if (isset($op_ui['chips']) && is_array($op_ui['chips'])) {
		foreach ($op_ui['chips'] as $chip) {
			if (! is_array($chip)) {
				continue;
			}
			$lbl = (string) ($chip['label'] ?? '');
			$val = (string) ($chip['value'] ?? '');
			if ($lbl === '' || $val === '') {
				continue;
			}
			$opacity_chips_local[] = ['label' => $lbl, 'value' => $val];
		}
	}

	if (! $opacity_chips_local) {
		$opacity_chips_local = [
			['label' => 'Invisible start', 'value' => '0'],
			['label' => 'Custom…', 'value' => 'custom'],
		];
	}
	}

	// -------------------------
	// Easing chips (preset rows + Custom)
	// -------------------------
	$rows         = isset($easing_rows) && is_array($easing_rows) ? $easing_rows : [];
	$easing_chips = [];

	foreach ($rows as $row) {
	if (! is_array($row)) {
		continue;
	}

	$type  = (string) ($row['type'] ?? '');
	$label = (string) ($row['label'] ?? '');
	$value = (string) ($row['value'] ?? '');

	if ($type !== 'preset') {
		continue;
	}
	if ($label === '' || $value === '') {
		continue;
	}

	$easing_chips[] = ['label' => $label, 'value' => $value];
	}

	$easing_chips[] = ['label' => 'Custom…', 'value' => 'custom'];

	// -------------------------
	// Trigger preset chips + current value resolution
	// -------------------------
	$trigger_rows_local = isset($trigger_rows) && is_array($trigger_rows) ? $trigger_rows : [];

	// Resolve current triggerPreset (must exist in POST, otherwise normalize may override manual values)
	$defaults_all  = WP_InView_Schema::defaults();
	$defaults_pres = $defaults_all['animation']['presets'] ?? [];
	if (! is_array($defaults_pres)) {
	$defaults_pres = [];
	}

	$defaults_preset = $defaults_pres[$preset_key] ?? [];
	if (! is_array($defaults_preset)) {
	$defaults_preset = [];
	}

	$triggerPreset = isset($p) && is_array($p) && isset($p['triggerPreset'])
	? (string) $p['triggerPreset']
	: (string) ($defaults_preset['triggerPreset'] ?? 'natural');

	if ($triggerPreset === '') {
	$triggerPreset = 'natural';
	}

	$trigger_chips = [];
	foreach ($trigger_rows_local as $row) {
	if (! is_array($row)) {
		continue;
	}
	$key = (string) ($row['key'] ?? '');
	$lbl = (string) ($row['label'] ?? '');
	if ($key === '' || $lbl === '') {
		continue;
	}
	$trigger_chips[] = ['label' => $lbl, 'value' => $key];
	}

	$has_custom = false;
	foreach ($trigger_chips as $ci) {
	if (($ci['value'] ?? '') === 'custom') {
		$has_custom = true;
		break;
	}
	}
	if (! $has_custom) {
	$trigger_chips[] = ['label' => 'Custom…', 'value' => 'custom'];
	}
?>

<!-- Opacity (chips + custom) -->
<div class="wp-inview-field">
  <div>
    <?php $render_label_help($op_label, $op_help); ?>
  </div>

  <div data-wp-inview-chip-group="opacity">
    <?php
    	// chips.js expects .wp-inview-chip[data-value]
    	WP_InView_Admin_ViewHelpers::chips_list($opacity_chips_local, 'data-value', '');
    ?>

    <input type="hidden" data-wp-inview-value="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][opacityFrom]"); ?>"
      value="<?php echo esc_attr($opacity_val); ?>" />

    <div class="wp-inview-row wp-inview-hidden" data-wp-inview-custom-wrap="1">
      <div class="wp-inview-field">
        <div>
          <?php $render_label_help($op_label, $op_help); ?>
        </div>
        <div>
          <input type="number" <?php echo WP_InView_Admin_ViewHelpers::num_attrs($op_ui); ?>
            data-wp-inview-custom-input="1" value="<?php echo esc_attr($opacity_val); ?>" />
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Duration + Delay -->
<div class="wp-inview-row">
  <div class="wp-inview-field">
    <div>
      <?php $render_label_help($du_label, $du_help); ?>
    </div>
    <div>
      <input type="number" <?php echo WP_InView_Admin_ViewHelpers::num_attrs($du_ui); ?>
        name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][duration]"); ?>"
        value="<?php echo esc_attr($duration_val); ?>" />
    </div>
  </div>

  <div class="wp-inview-field">
    <div>
      <?php $render_label_help($de_label, $de_help); ?>
    </div>
    <div>
      <input type="number" <?php echo WP_InView_Admin_ViewHelpers::num_attrs($de_ui); ?>
        name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][delay]"); ?>"
        value="<?php echo esc_attr($delay_val); ?>" />
    </div>
  </div>
</div>

<!-- Easing (chips + custom) -->
<div class="wp-inview-field">
  <div>
    <?php $render_label_help($ea_label, $ea_help); ?>
  </div>

  <div data-wp-inview-chip-group="easing">
    <?php WP_InView_Admin_ViewHelpers::chips_list($easing_chips, 'data-value', ''); ?>

    <input type="hidden" data-wp-inview-value="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][easing]"); ?>"
      value="<?php echo esc_attr($easing_val); ?>" />

    <div class="wp-inview-row wp-inview-hidden" data-wp-inview-custom-wrap="1">
      <div class="wp-inview-field">
        <div>
          <?php $render_label_help($ea_label, $ea_help); ?>
        </div>
        <div>
          <input type="text" <?php echo WP_InView_Admin_ViewHelpers::text_attrs($ea_ui); ?>
            data-wp-inview-custom-input="1" value="<?php echo esc_attr($easing_val); ?>"
            placeholder="<?php echo esc_attr((string) ($ea_ui['placeholder'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)')); ?>" />
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Trigger preset (chips + custom threshold/rootMargin) -->
<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label">
      <?php echo esc_html((string) ($tp_ui['label'] ?? 'Trigger preset')); ?>
    </div>
    <p class="wp-inview-field__help">
      <?php echo esc_html((string) ($tp_ui['help'] ?? 'Pick a trigger profile. Custom lets you set threshold and root margin manually.')); ?>
    </p>
  </div>

  <div data-wp-inview-chip-group="trigger">
    <input type="hidden" data-wp-inview-trigger-preset="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][triggerPreset]"); ?>"
      value="<?php echo esc_attr($triggerPreset); ?>" />

    <?php WP_InView_Admin_ViewHelpers::chips_list($trigger_chips, 'data-key', ''); ?>

    <div class="wp-inview-row wp-inview-hidden" data-wp-inview-custom-wrap="1">
      <div class="wp-inview-field">
        <div>
          <div class="wp-inview-field__label"><?php echo esc_html($thr_label); ?></div>
          <p class="wp-inview-field__help"><?php echo esc_html($thr_help); ?></p>
        </div>
        <div>
          <input type="number" <?php echo WP_InView_Admin_ViewHelpers::num_attrs($thr_ui); ?>
            data-wp-inview-trigger-threshold="1"
            name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][threshold]"); ?>"
            value="<?php echo esc_attr(isset($threshold) ? (string) $threshold : '0.15'); ?>" />
        </div>
      </div>

      <div class="wp-inview-field">
        <div>
          <div class="wp-inview-field__label"><?php echo esc_html($rm_label); ?></div>
          <p class="wp-inview-field__help">
            <?php echo esc_html($rm_help); ?>
            <span>Example: <code><?php echo esc_html($rm_ex); ?></code>.</span>
          </p>
        </div>
        <div>
          <input type="text" <?php echo WP_InView_Admin_ViewHelpers::text_attrs($rm_ui); ?>
            data-wp-inview-trigger-rootMargin="1"
            name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][rootMargin]"); ?>"
            value="<?php echo esc_attr(isset($rootMargin) ? (string) $rootMargin : $rm_ex); ?>"
            placeholder="<?php echo esc_attr($rm_ex); ?>" />
        </div>
      </div>
    </div>
  </div>
  <!-- --------TO DO LATER--------------- -->
  <!--<div class="wp-inview-preview" data-wp-inview-preview="1">
    <div class="wp-inview-preview__row">
      <div class="wp-inview-preview__item wp-inview--preview-in">
        <span class="wp-inview-preview__label">Preview</span>
      </div>

      <a href="#" class="button button-secondary wp-inview-preview__replay" data-wp-inview-preview-replay="1">Replay</a>
    </div>
  </div>-->
</div>