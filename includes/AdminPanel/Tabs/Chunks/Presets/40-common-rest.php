<?php
	$ui_schema = WP_InView_Schema::ui_schema();
	$ui_fields = $ui_schema['animation']['fields'] ?? [];
	$ui_copy   = $ui_schema['animation']['copy'] ?? [];
?>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label">
      <?php echo esc_html((string) (($ui_fields['opacityFrom']['label'] ?? 'Opacity from'))); ?>
    </div>
    <p class="wp-inview-field__help">
      <?php echo esc_html((string) (($ui_fields['opacityFrom']['help'] ?? 'Pick a start transparency. Custom unlocks manual value.'))); ?>
    </p>

  </div>
  <div data-wp-inview-chip-group="opacity">
    <input type="hidden" data-wp-inview-value="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][opacityFrom]"); ?>"
      value="<?php echo esc_attr((string) $opacityFrom); ?>" />

    <div class="wp-inview-chips">
      <?php foreach ($opacity_chips as $chip): ?>
      <div class="wp-inview-chip" data-value="<?php echo esc_attr((string) ($chip['value'] ?? '')); ?>">
        <span class="wp-inview-chip__dot" aria-hidden="true"></span>
        <span><?php echo esc_html((string) ($chip['label'] ?? '')); ?></span>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="wp-inview-inline" data-wp-inview-custom-wrap="1">
      <input type="number" <?php echo self::num_attrs($ui_opacityFrom); ?> data-wp-inview-custom-input="1"
        value="<?php echo esc_attr((string) $opacityFrom); ?>" />
      <div class="wp-inview-field__help">Example: 0.35</div>
    </div>
  </div>
</div>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label">Duration</div>
    <p class="wp-inview-field__help">Animation time (ms).</p>
  </div>
  <div class="wp-inview-inline">
    <input type="number" <?php echo self::num_attrs($ui_duration, true); ?> data-wp-inview-duration-input="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][duration]"); ?>"
      value="<?php echo esc_attr((string) $duration); ?>" />
  </div>
</div>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label">Delay</div>
    <p class="wp-inview-field__help">Wait before starting (ms).</p>
  </div>
  <div>
    <input type="number" <?php echo self::num_attrs($ui_delay); ?>
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][delay]"); ?>"
      value="<?php echo esc_attr((string) $delay); ?>" />
  </div>
</div>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label">Easing</div>
    <p class="wp-inview-field__help">Pick a feel. Custom unlocks the curve input.</p>
  </div>
  <div data-wp-inview-chip-group="easing">
    <input type="hidden" data-wp-inview-value="1"
      name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][easing]"); ?>"
      value="<?php echo esc_attr((string) $easing); ?>" />

    <div class="wp-inview-chips">
      <?php foreach ($easing_rows as $row): ?>
      <?php
      	$type = is_string($row['type'] ?? null) ? (string) $row['type'] : 'preset';
      	if ($type === 'custom') {
      		continue;
      	}
      	$val = (string) ($row['value'] ?? '');
      	$lbl = (string) ($row['label'] ?? 'Preset');
      ?>
      <div class="wp-inview-chip" data-value="<?php echo esc_attr($val); ?>">
        <span class="wp-inview-chip__dot" aria-hidden="true"></span>
        <span><?php echo esc_html($lbl); ?></span>
      </div>
      <?php endforeach; ?>

      <div class="wp-inview-chip" data-value="custom">
        <span class="wp-inview-chip__dot" aria-hidden="true"></span>
        <span>Custom…</span>
      </div>
    </div>

    <div class="wp-inview-inline" data-wp-inview-custom-wrap="1">
      <input type="text" data-wp-inview-custom-input="1" value="<?php echo esc_attr((string) $easing); ?>"
        placeholder="cubic-bezier(0.22, 1, 0.36, 1)" <?php echo self::text_attrs(['maxLen' => 120]); ?> />
    </div>

    <p class="wp-inview-field__help wp-inview-field__help--spaced">
      <?php echo esc_html((string) (($ui_copy['easingTip'] ?? 'Tip: if you don’t know what to pick, choose Smooth.'))); ?>
    </p>

  </div>
</div>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label">
      <?php echo esc_html((string) (($ui_fields['trigger']['label'] ?? 'Trigger'))); ?>
    </div>
    <p class="wp-inview-field__help">
      <?php echo esc_html((string) (($ui_fields['trigger']['help'] ?? 'Choose when the animation starts. Custom unlocks manual values.'))); ?>
    </p>

  </div>

  <div data-wp-inview-chip-group="trigger">
    <div class="wp-inview-chips">
      <?php foreach ($trigger_rows as $row): ?>
      <?php
      	$type = is_string($row['type'] ?? null) ? (string) $row['type'] : 'preset';
      	if ($type !== 'preset') {
      		continue;
      	}

      	$key = is_string($row['key'] ?? null) ? (string) $row['key'] : '';
      	$lbl = is_string($row['label'] ?? null) ? (string) $row['label'] : 'Preset';
      	if (! $key) {
      		continue;
      	}
      ?>
      <div class="wp-inview-chip" data-key="<?php echo esc_attr($key); ?>">
        <span class="wp-inview-chip__dot" aria-hidden="true"></span>
        <span><?php echo esc_html($lbl); ?></span>
      </div>
      <?php endforeach; ?>

      <div class="wp-inview-chip" data-key="custom">
        <span class="wp-inview-chip__dot" aria-hidden="true"></span>
        <span>Custom…</span>
      </div>
    </div>

    <div class="wp-inview-row" data-wp-inview-custom-wrap="1">
      <div class="wp-inview-field">
        <div>
          <div class="wp-inview-field__label">
            <?php echo esc_html((string) (($ui_fields['threshold']['label'] ?? 'Trigger threshold'))); ?>
          </div>
          <p class="wp-inview-field__help">
            <?php echo esc_html((string) (($ui_fields['threshold']['help'] ?? 'How much needs to be visible (0–1).'))); ?>
          </p>

        </div>
        <div>
          <input type="number" <?php echo self::num_attrs($ui_threshold); ?> data-wp-inview-trigger-threshold="1"
            name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][threshold]"); ?>"
            value="<?php echo esc_attr((string) $threshold); ?>" />
        </div>

      </div>

      <div class="wp-inview-field">
        <div>
          <div class="wp-inview-field__label">
            <?php echo esc_html((string) (($ui_fields['rootMargin']['label'] ?? 'Root margin'))); ?>
          </div>
          <p class="wp-inview-field__help">
            <?php
            	$rm_help = (string) (($ui_fields['rootMargin']['help'] ?? 'Example:'));
            	$rm_ex   = (string) (($ui_fields['rootMargin']['example'] ?? '0px 0px -10% 0px'));
            	echo esc_html($rm_help);
            ?>
            <code><?php echo esc_html($rm_ex); ?></code>.
          </p>

        </div>
        <div>
          <input type="text" <?php echo self::text_attrs($ui_rootMargin); ?> data-wp-inview-trigger-rootMargin="1"
            name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][rootMargin]"); ?>"
            value="<?php echo esc_attr((string) $rootMargin); ?>"
            placeholder="<?php echo esc_attr((string) ($ui_rootMargin['example'] ?? '0px 0px -10% 0px')); ?>" />
        </div>
      </div>
    </div>
    <p class="wp-inview-field__help wp-inview-field__help--spaced">
      <?php echo esc_html((string) (($ui_copy['triggerTip'] ?? 'Tip: if you don’t know what to pick, choose Natural.'))); ?>
    </p>
  </div>
</div>
<?php