<?php $ui_fields = WP_InView_Schema::ui_schema()['animation']['fields'] ?? []; ?>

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
    <select name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][direction]"); ?>">
      <?php
      	$ui   = WP_InView_Schema::ui_schema();
      	$opts = $ui['animation']['fields']['direction']['options'] ?? [];

      	if (! is_array($opts) || ! $opts) {
      		$opts = [
      			['label' => 'Up', 'value' => 'up'],
      			['label' => 'Down', 'value' => 'down'],
      			['label' => 'Left', 'value' => 'left'],
      			['label' => 'Right', 'value' => 'right'],
      		];
      	}

      	foreach ($opts as $opt) {
      		if (! is_array($opt)) {
      			continue;
      		}
      		$val = (string) ($opt['value'] ?? '');
      		$lbl = (string) ($opt['label'] ?? '');
      		if ($val === '' || $lbl === '') {
      			continue;
      		}
      		printf(
      			'<option value="%s"%s>%s</option>',
      			esc_attr($val),
      			selected($direction, $val, false),
      			esc_html($lbl)
      		);
      	}
      ?>
    </select>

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