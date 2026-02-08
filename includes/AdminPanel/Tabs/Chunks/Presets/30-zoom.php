<?php
	$ui_schema = WP_InView_Schema::ui_schema();
	$ui_fields = $ui_schema['animation']['fields'] ?? [];
	$ui_copy   = $ui_schema['animation']['copy'] ?? [];
	$ui_ph     = $ui_schema['animation']['placeholders'] ?? [];
?>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label">
      <?php echo esc_html((string) (($ui_fields['zoomMode']['label'] ?? 'Zoom mode'))); ?>
    </div>
    <p class="wp-inview-field__help">
      <?php echo esc_html((string) (($ui_fields['zoomMode']['help'] ?? 'In starts below 1, Out starts above 1. Always ends at 1.'))); ?>
    </p>

  </div>
  <div>
    <select data-wp-inview-zoom-mode="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][zoomMode]"); ?>">
      <?php
      	$ui   = WP_InView_Schema::ui_schema();
      	$opts = $ui['animation']['fields']['zoomMode']['options'] ?? [];

      	if (! is_array($opts) || ! $opts) {
      		$opts = [
      			['label' => 'Zoom in', 'value' => 'in'],
      			['label' => 'Zoom out', 'value' => 'out'],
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
      			selected($zoomMode, $val, false),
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
      <?php echo esc_html((string) (($ui_fields['scaleFrom']['label'] ?? 'Scale start'))); ?>
    </div>
    <p class="wp-inview-field__help">
      <?php echo esc_html((string) (($ui_fields['scaleFrom']['help'] ?? ($ui_copy['scaleFromHint'] ?? 'Shown as percent. Stored as scale. Example: 92% equals 0.92.')))); ?>
    </p>

  </div>
  <div class="wp-inview-inline" data-wp-inview-scale-wrap="1">
    <input type="hidden" data-wp-inview-scale-value="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][scaleFrom]"); ?>"
      value="<?php echo esc_attr((string) $scaleFrom); ?>" />

    <input type="number" data-wp-inview-scale-percent="1"
      value="<?php echo esc_attr((string) round($scaleFrom * 100)); ?>" min="50" max="150" step="1" />
    <span class="wp-inview-suffix">%</span>
    <span class="wp-inview-field__help">Saved as <code
        data-wp-inview-scale-readout="1"><?php echo esc_html(number_format((float) $scaleFrom, 2, '.', '')); ?></code></span>
  </div>
</div>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label">
      <?php echo esc_html((string) (($ui_fields['rubberMode']['label'] ?? 'Rubber'))); ?>
    </div>
    <p class="wp-inview-field__help">
      <?php echo esc_html((string) (($ui_fields['rubberMode']['help'] ?? 'Adds a small overshoot at the end. Custom unlocks amplitude.'))); ?>
    </p>

  </div>

  <div data-wp-inview-chip-group="rubber">
    <input type="hidden" data-wp-inview-value="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][rubberMode]"); ?>"
      value="<?php echo esc_attr((string) $rubberMode); ?>" />

    <input type="hidden" data-wp-inview-rubber-amp="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][rubberAmp]"); ?>"
      value="<?php echo esc_attr((string) $rubberAmp); ?>" />

    <input type="hidden" data-wp-inview-rubber-bool="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][rubber]"); ?>"
      value="<?php echo esc_attr($rubberBool ? '1' : '0'); ?>" />

    <div class="wp-inview-chips">
      <?php
      	$rubberChips = is_array($ui_rubberMode['chips'] ?? null) ? $ui_rubberMode['chips'] : [];
      	foreach ($rubberChips as $chip) {
      		$val = (string) ($chip['value'] ?? '');
      		$lbl = (string) ($chip['label'] ?? '');
      		if ($val === '' || $lbl === '') {
      			continue;
      		}
      		printf(
      			'<div class="wp-inview-chip" data-key="%s"><span class="wp-inview-chip__dot" aria-hidden="true"></span><span>%s</span></div>',
      			esc_attr($val),
      			esc_html($lbl)
      		);
      	}
      ?>
    </div>

    <div class="wp-inview-inline" data-wp-inview-custom-wrap="1">
      <input type="number" data-wp-inview-rubber-amp-percent="1"
        value="<?php echo esc_attr((string) round($rubberAmp * 1000) / 10); ?>" min="0" max="10" step="0.5" />
      <span class="wp-inview-suffix">%</span>
      <span class="wp-inview-field__help">Example: 3.5% equals 0.035</span>
    </div>
  </div>
</div>

<div class="wp-inview-field">
  <div>
    <?php $blur = is_array($ui_ph['blur'] ?? null) ? $ui_ph['blur'] : []; ?>
    <div class="wp-inview-field__label">
      <?php echo esc_html((string) (($blur['label'] ?? 'Blur'))); ?>
    </div>
    <p class="wp-inview-field__help">
      <?php echo esc_html((string) (($blur['help'] ?? 'Placeholder. Feature will be added after refactor.'))); ?>
    </p>
    ...
    <em><?php echo esc_html((string) (($blur['text'] ?? 'Coming soon'))); ?></em>

  </div>
  <div>
    <em>Coming soon</em>
  </div>
</div>
<?php