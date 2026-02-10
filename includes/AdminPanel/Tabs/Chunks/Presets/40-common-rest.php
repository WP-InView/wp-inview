<?php
	// includes/AdminPanel/Tabs/Chunks/Presets/40-common-rest.php

	declare (strict_types = 1);

	if (! defined('ABSPATH')) {
	exit;
	}

	/**
 * Expects:
 * - $preset_key
 * - $opacityFrom, $duration, $delay, $easing
 * - $easing_rows (from Animation tab render scope)
 * - $opacity_chips (optional, prepared upstream; fallback to schema UI)
 * - $ui_fields (optional, prepared upstream as $ui['animation']['fields'])
 * - self::num_attrs(), self::text_attrs()
 */

	if (! isset($ui_fields) || ! is_array($ui_fields)) {
	$ui_schema = WP_InView_Schema::ui_schema();
	$ui_anim   = is_array($ui_schema['animation'] ?? null) ? $ui_schema['animation'] : [];
	$ui_fields = is_array($ui_anim['fields'] ?? null) ? $ui_anim['fields'] : [];
	}

	$op_ui = is_array($ui_fields['opacityFrom'] ?? null) ? $ui_fields['opacityFrom'] : [];
	$du_ui = is_array($ui_fields['duration'] ?? null) ? $ui_fields['duration'] : [];
	$de_ui = is_array($ui_fields['delay'] ?? null) ? $ui_fields['delay'] : [];
	$ea_ui = is_array($ui_fields['easing'] ?? null) ? $ui_fields['easing'] : [];

	$op_label = (string) ($op_ui['label'] ?? 'Opacity from');
	$op_help  = (string) ($op_ui['help'] ?? '');

	$du_label = (string) ($du_ui['label'] ?? 'Duration');
	$du_help  = (string) ($du_ui['help'] ?? '');

	$de_label = (string) ($de_ui['label'] ?? 'Delay');
	$de_help  = (string) ($de_ui['help'] ?? '');

	$ea_label = (string) ($ea_ui['label'] ?? 'Easing');
	$ea_help  = (string) ($ea_ui['help'] ?? '');

	$opacity_val  = isset($opacityFrom) ? (string) $opacityFrom : '0';
	$duration_val = isset($duration) ? (string) $duration : '650';
	$delay_val    = isset($delay) ? (string) $delay : '0';
	$easing_val   = isset($easing) ? (string) $easing : (string) ($ea_ui['placeholder'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)');

	$render_label_help = static function (string $label, string $help): void {
	?>
<div class="wp-inview-field__label"><?php echo esc_html($label); ?></div>
<?php if ($help !== ''): ?>
<p class="wp-inview-field__help"><?php echo esc_html($help); ?></p>
<?php endif; ?>
<?php
	};

	// Opacity chips: prefer prepared $opacity_chips from parent scope (DRY + stable)
	$opacity_chips_local = [];
	if (isset($opacity_chips) && is_array($opacity_chips) && $opacity_chips) {
	$opacity_chips_local = $opacity_chips;
	} else {
	// fallback to schema UI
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

	// Easing chips: only preset rows + one explicit Custom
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
?>

<!-- Opacity (chips + custom) -->
<div class="wp-inview-field">
  <div>
    <?php $render_label_help($op_label, $op_help); ?>
  </div>

  <div data-wp-inview-chip-group="opacity">
    <?php
    	// chips.js expects .wp-inview-chip[data-value]
    	WP_InView_Admin_Render::chips_list($opacity_chips_local, 'data-value', '');
    ?>

    <!-- Hidden value used by chips.js -->
    <input type="hidden" data-wp-inview-value="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][opacityFrom]"); ?>"
      value="<?php echo esc_attr($opacity_val); ?>" />

    <!-- custom input shown only when "custom" selected -->
    <div class="wp-inview-row wp-inview-hidden" data-wp-inview-custom-wrap="1">
      <div class="wp-inview-field">
        <div>
          <?php $render_label_help($op_label, $op_help); ?>
        </div>
        <div>
          <input type="number" <?php echo self::num_attrs($op_ui); ?> data-wp-inview-custom-input="1"
            value="<?php echo esc_attr($opacity_val); ?>" />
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
      <input type="number" <?php echo self::num_attrs($du_ui); ?>
        name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][duration]"); ?>"
        value="<?php echo esc_attr($duration_val); ?>" />
    </div>
  </div>

  <div class="wp-inview-field">
    <div>
      <?php $render_label_help($de_label, $de_help); ?>
    </div>
    <div>
      <input type="number" <?php echo self::num_attrs($de_ui); ?>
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
    <?php
    	WP_InView_Admin_Render::chips_list($easing_chips, 'data-value', '');
    ?>

    <input type="hidden" data-wp-inview-value="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][easing]"); ?>"
      value="<?php echo esc_attr($easing_val); ?>" />

    <div class="wp-inview-row wp-inview-hidden" data-wp-inview-custom-wrap="1">
      <div class="wp-inview-field">
        <div>
          <?php $render_label_help($ea_label, $ea_help); ?>
        </div>
        <div>
          <input type="text" <?php echo self::text_attrs($ea_ui); ?> data-wp-inview-custom-input="1"
            value="<?php echo esc_attr($easing_val); ?>"
            placeholder="<?php echo esc_attr((string) ($ea_ui['placeholder'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)')); ?>" />
        </div>
      </div>
    </div>
  </div>
</div>