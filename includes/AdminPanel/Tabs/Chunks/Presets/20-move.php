<?php
	// includes/AdminPanel/Tabs/Chunks/Presets/20-move.php

	declare (strict_types = 1);

	if (! defined('ABSPATH')) {
	exit;
	}

	/**
 * Motion chunk for "move" preset (direction + distance).
 *
 * Expects:
 * - $preset_key
 * - $direction, $distance
 * - helper: self::num_attrs()
 */

	$ui_schema = WP_InView_Schema::ui_schema();
	$ui_anim   = is_array($ui_schema['animation'] ?? null) ? $ui_schema['animation'] : [];
	$ui_fields = is_array($ui_anim['fields'] ?? null) ? $ui_anim['fields'] : [];

	$dir_ui = is_array($ui_fields['direction'] ?? null) ? $ui_fields['direction'] : [];
	$dst_ui = is_array($ui_fields['distance'] ?? null) ? $ui_fields['distance'] : [];

	$dir_label = (string) ($dir_ui['label'] ?? 'Direction');
	$dir_help  = (string) ($dir_ui['help'] ?? '');

	$dst_label = (string) ($dst_ui['label'] ?? 'Distance');
	$dst_help  = (string) ($dst_ui['help'] ?? '');
	$dst_unit  = (string) ($dst_ui['unit'] ?? 'px');

	$direction_val = isset($direction) ? (string) $direction : 'up';
	if ($direction_val === '') {
	$direction_val = 'up';
	}

	$distance_val = isset($distance) ? (string) $distance : '24';

	// Chips list for direction comes from schema UI (preferred), otherwise fallback.
	$direction_chips = [];
	if (isset($dir_ui['chips']) && is_array($dir_ui['chips'])) {
	foreach ($dir_ui['chips'] as $chip) {
		if (! is_array($chip)) {
			continue;
		}

		$lbl = (string) ($chip['label'] ?? '');
		$val = (string) ($chip['value'] ?? '');
		if ($lbl === '' || $val === '') {
			continue;
		}

		$direction_chips[] = ['label' => $lbl, 'value' => $val];
	}
	}

	if (! $direction_chips) {
	$direction_chips = [
		['label' => 'Up', 'value' => 'up'],
		['label' => 'Down', 'value' => 'down'],
		['label' => 'Left', 'value' => 'left'],
		['label' => 'Right', 'value' => 'right'],
	];
	}
?>

<!-- Direction -->
<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label"><?php echo esc_html($dir_label); ?></div>
    <?php if ($dir_help !== ''): ?>
    <p class="wp-inview-field__help"><?php echo esc_html($dir_help); ?></p>
    <?php endif; ?>
  </div>

  <div data-wp-inview-chip-group="direction">
    <?php
    	// chips.js expects chips with data-value, and a hidden input with data-wp-inview-value="1".
    	WP_InView_Admin_Render::chips_list($direction_chips, 'data-value', $direction_val);
    ?>

    <input type="hidden" data-wp-inview-value="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][direction]"); ?>"
      value="<?php echo esc_attr($direction_val); ?>" />
  </div>
</div>

<!-- Distance -->
<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label"><?php echo esc_html($dst_label); ?></div>
    <?php if ($dst_help !== ''): ?>
    <p class="wp-inview-field__help"><?php echo esc_html($dst_help); ?></p>
    <?php endif; ?>
  </div>

  <div class="wp-inview-inline">
    <input type="number" <?php echo self::num_attrs($dst_ui); ?>
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][distance]"); ?>"
      value="<?php echo esc_attr($distance_val); ?>" />
    <span class="wp-inview-suffix"><?php echo esc_html($dst_unit); ?></span>
  </div>
</div>