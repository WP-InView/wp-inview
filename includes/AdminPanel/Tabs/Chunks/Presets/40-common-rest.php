<?php
	// includes/AdminPanel/Tabs/Chunks/Presets/40-common-rest.php

	if (! defined('ABSPATH')) {
	exit;
	}

	$ui_schema = WP_InView_Schema::ui_schema();
	$ui_anim   = is_array($ui_schema['animation'] ?? null) ? $ui_schema['animation'] : [];
	$ui_fields = is_array($ui_anim['fields'] ?? null) ? $ui_anim['fields'] : [];
	$ui_copy   = is_array($ui_anim['copy'] ?? null) ? $ui_anim['copy'] : [];

	$duration_ui = is_array($ui_fields['duration'] ?? null) ? $ui_fields['duration'] : [];
	$delay_ui    = is_array($ui_fields['delay'] ?? null) ? $ui_fields['delay'] : [];
	$opacity_ui  = is_array($ui_fields['opacityFrom'] ?? null) ? $ui_fields['opacityFrom'] : [];
	$easing_ui   = is_array($ui_fields['easing'] ?? null) ? $ui_fields['easing'] : [];
	$thr_ui      = is_array($ui_fields['threshold'] ?? null) ? $ui_fields['threshold'] : [];
	$rm_ui       = is_array($ui_fields['rootMargin'] ?? null) ? $ui_fields['rootMargin'] : [];

	$easing_placeholder = (string) ($easing_ui['placeholder'] ?? ($ui_copy['easingPlaceholder'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)'));
	$easing_max_len     = (int) ($easing_ui['maxLen'] ?? 120);

	$rm_help = (string) ($rm_ui['help'] ?? 'Adjusts how early the animation can trigger. Negative bottom starts earlier.');
	$rm_ex   = (string) ($rm_ui['example'] ?? '0px 0px -10% 0px');
?>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label">
      <?php echo esc_html((string) ($opacity_ui['label'] ?? 'Opacity from')); ?>
    </div>
    <p class="wp-inview-field__help">
      <?php echo esc_html((string) ($opacity_ui['help'] ?? 'Pick a start transparency. Custom unlocks manual value.')); ?>
    </p>
  </div>

  <div data-wp-inview-chip-group="opacity">
    <input type="hidden" data-wp-inview-value="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][opacityFrom]"); ?>"
      value="<?php echo esc_attr((string) $opacityFrom); ?>" />

    <div class="wp-inview-chips">
      <?php foreach ($opacity_chips as $chip): ?>
      <?php
      	$val = (string) ($chip['value'] ?? '');
      	$lbl = (string) ($chip['label'] ?? '');
      	if ($val === '' || $lbl === '') {
      		continue;
      	}
      ?>
      <div class="wp-inview-chip" data-value="<?php echo esc_attr($val); ?>">
        <span class="wp-inview-chip__dot" aria-hidden="true"></span>
        <span class="wp-inview-chip__label"><?php echo esc_html($lbl); ?></span>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="wp-inview-inline wp-inview-hidden" data-wp-inview-custom-wrap="1">
      <input type="number" <?php echo self::num_attrs($ui_opacityFrom); ?> data-wp-inview-custom-input="1" value=""
        placeholder="<?php echo esc_attr((string) ($opacity_ui['example'] ?? ($ui_copy['opacityExample'] ?? '0.35'))); ?>" />
      <div class="wp-inview-field__help">
        <?php echo esc_html((string) ($opacity_ui['exampleHelp'] ?? ($ui_copy['opacityExampleHelp'] ?? 'Example: 0.35'))); ?>
      </div>
    </div>
  </div>
</div>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label">
      <?php echo esc_html((string) ($duration_ui['label'] ?? 'Duration')); ?>
    </div>
    <p class="wp-inview-field__help">
      <?php echo esc_html((string) ($duration_ui['help'] ?? 'Animation time (ms).')); ?>
    </p>
  </div>
  <div class="wp-inview-inline">
    <input type="number" <?php echo self::num_attrs($ui_duration, true); ?> data-wp-inview-duration-input="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][duration]"); ?>"
      value="<?php echo esc_attr((string) $duration); ?>" />
  </div>
</div>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label">
      <?php echo esc_html((string) ($delay_ui['label'] ?? 'Delay')); ?>
    </div>
    <p class="wp-inview-field__help">
      <?php echo esc_html((string) ($delay_ui['help'] ?? 'Wait before starting (ms).')); ?>
    </p>
  </div>
  <div>
    <input type="number" <?php echo self::num_attrs($ui_delay); ?>
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][delay]"); ?>"
      value="<?php echo esc_attr((string) $delay); ?>" />
  </div>
</div>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label">
      <?php echo esc_html((string) ($easing_ui['label'] ?? 'Easing')); ?>
    </div>
    <p class="wp-inview-field__help">
      <?php echo esc_html((string) ($easing_ui['help'] ?? 'Pick a feel. Custom unlocks the curve input.')); ?>
    </p>
  </div>

  <div data-wp-inview-chip-group="easing">
    <input type="hidden" data-wp-inview-value="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][easing]"); ?>"
      value="<?php echo esc_attr((string) $easing); ?>" />

    <div class="wp-inview-chips">
      <?php foreach ($easing_rows as $row): ?>
      <?php
      	if (! is_array($row)) {
      		continue;
      	}
      	$type = (string) ($row['type'] ?? 'preset');
      	if ($type === 'custom') {
      		continue;
      	}
      	$val = (string) ($row['value'] ?? '');
      	$lbl = (string) ($row['label'] ?? '');
      	if ($val === '' || $lbl === '') {
      		continue;
      	}
      ?>
      <div class="wp-inview-chip" data-value="<?php echo esc_attr($val); ?>">
        <span class="wp-inview-chip__dot" aria-hidden="true"></span>
        <span class="wp-inview-chip__label"><?php echo esc_html($lbl); ?></span>
      </div>
      <?php endforeach; ?>

      <div class="wp-inview-chip" data-value="custom">
        <span class="wp-inview-chip__dot" aria-hidden="true"></span>
        <span class="wp-inview-chip__label">
          <?php echo esc_html((string) ($easing_ui['customLabel'] ?? 'Custom…')); ?>
        </span>
      </div>
    </div>

    <div class="wp-inview-inline wp-inview-hidden" data-wp-inview-custom-wrap="1">
      <input type="text" data-wp-inview-custom-input="1" value=""
        placeholder="<?php echo esc_attr($easing_placeholder); ?>"
        maxlength="<?php echo esc_attr((string) $easing_max_len); ?>" />
    </div>

    <p class="wp-inview-field__help wp-inview-field__help--spaced">
      <?php echo esc_html((string) ($ui_copy['easingTip'] ?? 'Tip: if you don’t know what to pick, choose Smooth.')); ?>
    </p>
  </div>
</div>