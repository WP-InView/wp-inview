<?php
	// includes/AdminPanel/Tabs/Chunks/Presets/20-move.php

	if (! defined('ABSPATH')) {
	exit;
	}

	$ui_schema = WP_InView_Schema::ui_schema();
	$ui_anim   = is_array($ui_schema['animation'] ?? null) ? $ui_schema['animation'] : [];
	$ui_fields = is_array($ui_anim['fields'] ?? null) ? $ui_anim['fields'] : [];

	// Direction chips/options from schema.
	$dirChips = [];
	if (is_array($ui_fields['direction']['chips'] ?? null)) {
	$dirChips = $ui_fields['direction']['chips'];
	} elseif (is_array($ui_fields['direction']['options'] ?? null)) {
	$dirChips = $ui_fields['direction']['options'];
	}

	if (! is_array($dirChips) || ! $dirChips) {
	$dirChips = [
		['label' => 'Up', 'value' => 'up'],
		['label' => 'Down', 'value' => 'down'],
		['label' => 'Left', 'value' => 'left'],
		['label' => 'Right', 'value' => 'right'],
	];
	}
?>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label">
      <?php echo esc_html((string) (($ui_fields['direction']['label'] ?? 'Direction'))); ?>
    </div>
    <p class="wp-inview-field__help">
      <?php echo esc_html((string) (($ui_fields['direction']['help'] ?? 'Where the element comes from.'))); ?>
    </p>
  </div>

  <div>
    <div data-wp-inview-chip-group="direction">
      <?php
      	WP_InView_Admin_Render::hidden_value_input(
      		"wp_inview_settings[animation][presets][$preset_key][direction]",
      		(string) $direction
      	);

      	WP_InView_Admin_Render::chips_list(
      		$dirChips,
      		'data-value',
      		(string) $direction
      	);
      ?>
    </div>
  </div>
</div>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label">
      <?php echo esc_html((string) (($ui_fields['distance']['label'] ?? 'Distance'))); ?>
    </div>
    <p class="wp-inview-field__help">
      <?php echo esc_html((string) (($ui_fields['distance']['help'] ?? 'How far the element moves (px).'))); ?>
    </p>
  </div>

  <div>
    <input type="number" <?php echo self::num_attrs($ui_distance); ?>
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][distance]"); ?>"
      value="<?php echo esc_attr((string) $distance); ?>" />
  </div>
</div>