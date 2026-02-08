<?php $ui_fields = WP_InView_Schema::ui_schema()['animation']['fields'] ?? []; ?>
<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label">
      <?php echo esc_html((string) (($ui_fields['once']['label'] ?? 'Animate once'))); ?>
    </div>
    <p class="wp-inview-field__help">
      <?php echo esc_html((string) (($ui_fields['once']['help'] ?? 'Run only on first view.'))); ?>
    </p>

  </div>
  <div>
    <label class="wp-inview-switch">
      <input type="hidden" name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][once]"); ?>"
        value="0" />
      <input type="checkbox" name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][once]"); ?>"
        value="1" <?php checked($once, true); ?> />
      <span class="wp-inview-switch__control" aria-hidden="true"></span>
      <span class="wp-inview-switch__text"><?php echo $once ? 'On' : 'Off'; ?></span>
    </label>
  </div>
</div>