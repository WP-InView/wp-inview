<?php
	// includes/AdminPanel/Tabs/Chunks/Presets/30-zoom.php

	if (! defined('ABSPATH')) {
	exit;
	}

	$ui_schema = WP_InView_Schema::ui_schema();
	$ui_anim   = is_array($ui_schema['animation'] ?? null) ? $ui_schema['animation'] : [];
	$ui_fields = is_array($ui_anim['fields'] ?? null) ? $ui_anim['fields'] : [];
	$ui_copy   = is_array($ui_anim['copy'] ?? null) ? $ui_anim['copy'] : [];
	$ui_ph     = is_array($ui_anim['placeholders'] ?? null) ? $ui_anim['placeholders'] : [];

	// Zoom mode chips/options from schema.
	$zoomModeChips = [];
	if (is_array($ui_fields['zoomMode']['chips'] ?? null)) {
	$zoomModeChips = $ui_fields['zoomMode']['chips'];
	} elseif (is_array($ui_fields['zoomMode']['options'] ?? null)) {
	$zoomModeChips = $ui_fields['zoomMode']['options'];
	}

	if (! is_array($zoomModeChips) || ! $zoomModeChips) {
	$zoomModeChips = [
		['label' => 'Zoom in', 'value' => 'in'],
		['label' => 'Zoom out', 'value' => 'out'],
	];
	}

	// Rubber chips from schema (already prepared in Animation.php as $ui_rubberMode).
	$rubberChips = is_array($ui_rubberMode['chips'] ?? null) ? $ui_rubberMode['chips'] : [];

	$zoomModeLabel = (string) ($ui_fields['zoomMode']['label'] ?? 'Zoom mode');
	$zoomModeHelp  = (string) ($ui_fields['zoomMode']['help'] ?? 'In starts below 1, Out starts above 1. Always ends at 1.');

	$scaleLabel = (string) ($ui_fields['scaleFrom']['label'] ?? 'Scale start');
	$scaleHelp  = (string) ($ui_fields['scaleFrom']['help'] ?? ($ui_copy['scaleFromHint'] ?? 'Shown as percent. Stored as scale. Example: 92% equals 0.92.'));

	$rubberLabel = (string) ($ui_fields['rubberMode']['label'] ?? 'Rubber');
	$rubberHelp  = (string) ($ui_fields['rubberMode']['help'] ?? 'Adds a small overshoot at the end. Custom unlocks amplitude.');

	$rubberExample = (string) ($ui_copy['rubberAmpHint'] ?? 'Example: 3.5% equals 0.035');

	// Percent input fallbacks (JS clamps to schema anyway).
	$pct_min  = 50;
	$pct_max  = 150;
	$pct_step = 1;

?>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label"><?php echo esc_html($zoomModeLabel); ?></div>
    <p class="wp-inview-field__help"><?php echo esc_html($zoomModeHelp); ?></p>
  </div>

  <div>
    <div data-wp-inview-chip-group="zoomMode">
      <input type="hidden" data-wp-inview-value="1"
        name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][zoomMode]"); ?>"
        value="<?php echo esc_attr((string) $zoomMode); ?>" />

      <?php
      	// Hidden select kept for initScaleSync() which reads [data-wp-inview-zoom-mode="1"].value
      	// IMPORTANT: no "name" attribute, so it will not submit.
      ?>
      <select class="wp-inview-hidden" data-wp-inview-zoom-mode="1">
        <?php foreach ($zoomModeChips as $opt): ?>
        <?php
        	if (! is_array($opt)) {
        		continue;
        	}
        	$val = (string) ($opt['value'] ?? '');
        	$lbl = (string) ($opt['label'] ?? '');
        	if ($val === '' || $lbl === '') {
        		continue;
        	}
        ?>
        <option value="<?php echo esc_attr($val); ?>" <?php echo selected($zoomMode, $val, false); ?>>
          <?php echo esc_html($lbl); ?>
        </option>
        <?php endforeach; ?>
      </select>

      <div class="wp-inview-chips">
        <?php foreach ($zoomModeChips as $opt): ?>
        <?php
        	if (! is_array($opt)) {
        		continue;
        	}
        	$val = (string) ($opt['value'] ?? '');
        	$lbl = (string) ($opt['label'] ?? '');
        	if ($val === '' || $lbl === '') {
        		continue;
        	}
        	$is_active = ((string) $zoomMode === $val);
        ?>
        <div class="wp-inview-chip<?php echo $is_active ? ' is-active' : ''; ?>"
          data-value="<?php echo esc_attr($val); ?>">
          <span class="wp-inview-chip__dot" aria-hidden="true"></span>
          <span class="wp-inview-chip__label"><?php echo esc_html($lbl); ?></span>
        </div>
        <?php endforeach; ?>
      </div>

    </div>
  </div>
</div>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label"><?php echo esc_html($scaleLabel); ?></div>
    <p class="wp-inview-field__help"><?php echo esc_html($scaleHelp); ?></p>
  </div>

  <div class="wp-inview-inline" data-wp-inview-scale-wrap="1">
    <input type="hidden" data-wp-inview-scale-value="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][scaleFrom]"); ?>"
      value="<?php echo esc_attr((string) $scaleFrom); ?>" />

    <input type="number" data-wp-inview-scale-percent="1"
      value="<?php echo esc_attr((string) round(((float) $scaleFrom) * 100)); ?>"
      min="<?php echo esc_attr((string) $pct_min); ?>" max="<?php echo esc_attr((string) $pct_max); ?>"
      step="<?php echo esc_attr((string) $pct_step); ?>" />
    <span class="wp-inview-suffix">%</span>

    <span class="wp-inview-field__help">
      <?php echo esc_html((string) ($ui_copy['savedAs'] ?? 'Saved as')); ?>
      <code
        data-wp-inview-scale-readout="1"><?php echo esc_html(number_format((float) $scaleFrom, 2, '.', '')); ?></code>
    </span>
  </div>
</div>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label"><?php echo esc_html($rubberLabel); ?></div>
    <p class="wp-inview-field__help"><?php echo esc_html($rubberHelp); ?></p>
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
      <?php foreach ($rubberChips as $chip): ?>
      <?php
      	if (! is_array($chip)) {
      		continue;
      	}
      	$val = (string) ($chip['value'] ?? '');
      	$lbl = (string) ($chip['label'] ?? '');
      	if ($val === '' || $lbl === '') {
      		continue;
      	}
      	$is_active = ((string) $rubberMode === $val);
      ?>
      <div class="wp-inview-chip<?php echo $is_active ? ' is-active' : ''; ?>" data-key="<?php echo esc_attr($val); ?>">
        <span class="wp-inview-chip__dot" aria-hidden="true"></span>
        <span class="wp-inview-chip__label"><?php echo esc_html($lbl); ?></span>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="wp-inview-inline wp-inview-hidden" data-wp-inview-custom-wrap="1">
      <input type="number" data-wp-inview-rubber-amp-percent="1"
        value="<?php echo esc_attr((string) (round(((float) $rubberAmp) * 1000) / 10)); ?>" min="0" max="10"
        step="0.5" />
      <span class="wp-inview-suffix">%</span>
      <span class="wp-inview-field__help"><?php echo esc_html($rubberExample); ?></span>
    </div>
  </div>
</div>