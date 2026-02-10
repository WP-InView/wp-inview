<?php
	// includes/AdminPanel/Tabs/Chunks/Presets/50-trigger.php

	declare (strict_types = 1);

	if (! defined('ABSPATH')) {
	exit;
	}

	// UI bits (single source of truth)
	$ui_schema = WP_InView_Schema::ui_schema();
	$ui_anim   = is_array($ui_schema['animation'] ?? null) ? $ui_schema['animation'] : [];
	$ui_fields = is_array($ui_anim['fields'] ?? null) ? $ui_anim['fields'] : [];

	$thr_ui = is_array($ui_fields['threshold'] ?? null) ? $ui_fields['threshold'] : [];
	$rm_ui  = is_array($ui_fields['rootMargin'] ?? null) ? $ui_fields['rootMargin'] : [];

	$tp_ui = is_array($ui_fields['triggerPreset'] ?? null) ? $ui_fields['triggerPreset'] : [];

	$thr_label = (string) (($thr_ui['label'] ?? 'Trigger threshold'));
	$thr_help  = (string) (($thr_ui['help'] ?? 'How much needs to be visible (0–1).'));

	$rm_label = (string) (($rm_ui['label'] ?? 'Root margin'));
	$rm_help  = (string) (($rm_ui['help'] ?? 'Adjusts how early the animation can trigger. Negative bottom starts earlier.'));
	$rm_ex    = (string) (($rm_ui['example'] ?? '0px 0px -6% 0px'));

	// Trigger rows come from Animation.php scope (already prepared as $trigger_rows)
	$rows = isset($trigger_rows) && is_array($trigger_rows) ? $trigger_rows : [];

	// Resolve current triggerPreset (must exist in POST, otherwise normalize will override manual values)
	$defaults_all  = WP_InView_Schema::defaults();
	$defaults_pres = $defaults_all['animation']['presets'] ?? [];
	if (! is_array($defaults_pres)) {
	$defaults_pres = [];
	}
	$defaults_preset = $defaults_pres[$preset_key] ?? [];
	if (! is_array($defaults_preset)) {
	$defaults_preset = [];
	}

	$triggerPreset = isset($p['triggerPreset'])
	? (string) $p['triggerPreset']
	: (string) ($defaults_preset['triggerPreset'] ?? 'natural');

	if ($triggerPreset === '') {
	$triggerPreset = 'natural';
	}

	// Map schema rows -> chips
	$chip_items = [];
	foreach ($rows as $row) {
	if (! is_array($row)) {
		continue;
	}

	$key = (string) ($row['key'] ?? '');
	$lbl = (string) ($row['label'] ?? '');
	if ($key === '' || $lbl === '') {
		continue;
	}

	// Must include "custom" to unlock manual inputs.
	$chip_items[] = ['label' => $lbl, 'value' => $key];
	}

	// Ensure "custom" exists even if missing in schema (safety)
	$has_custom = false;
	foreach ($chip_items as $ci) {
	if (($ci['value'] ?? '') === 'custom') {
		$has_custom = true;
		break;
	}
	}
	if (! $has_custom) {
	$chip_items[] = ['label' => 'Custom…', 'value' => 'custom'];
	}
?>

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

    <?php WP_InView_Admin_Render::chips_list($chip_items, 'data-key', ''); ?>

    <div class="wp-inview-row wp-inview-hidden" data-wp-inview-custom-wrap="1">
      <div class="wp-inview-field">
        <div>
          <div class="wp-inview-field__label"><?php echo esc_html($thr_label); ?></div>
          <p class="wp-inview-field__help"><?php echo esc_html($thr_help); ?></p>
        </div>
        <div>
          <input type="number" <?php echo self::num_attrs($thr_ui); ?> data-wp-inview-trigger-threshold="1"
            name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][threshold]"); ?>"
            value="<?php echo esc_attr((string) $threshold); ?>" />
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
          <input type="text" <?php echo self::text_attrs($rm_ui); ?> data-wp-inview-trigger-rootMargin="1"
            name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][rootMargin]"); ?>"
            value="<?php echo esc_attr((string) $rootMargin); ?>" placeholder="<?php echo esc_attr($rm_ex); ?>" />
        </div>
      </div>
    </div>
  </div>
</div>