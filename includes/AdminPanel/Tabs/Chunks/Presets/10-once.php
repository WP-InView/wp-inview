<?php
	// includes/AdminPanel/Tabs/Chunks/Presets/10-once.php

	declare (strict_types = 1);

	if (! defined('ABSPATH')) {
	exit;
	}

	$ui_schema = WP_InView_Schema::ui_schema();
	$ui_anim   = is_array($ui_schema['animation'] ?? null) ? $ui_schema['animation'] : [];
	$ui_fields = is_array($ui_anim['fields'] ?? null) ? $ui_anim['fields'] : [];

	$once_ui = is_array($ui_fields['once'] ?? null) ? $ui_fields['once'] : [];

	$label = (string) ($once_ui['label'] ?? 'Animate once');
	$help  = (string) ($once_ui['help'] ?? 'Run only on first view.');

	$once_bool = ! empty($once);
	$name      = "wp_inview_settings[animation][presets][$preset_key][once]";
	$id        = "wp-inview-{$preset_key}-once";
?>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label">
      <?php echo esc_html($label); ?>
    </div>
    <p class="wp-inview-field__help">
      <?php echo esc_html($help); ?>
    </p>
  </div>

  <div>
    <label class="wp-inview-switch" for="<?php echo esc_attr($id); ?>">
      <input type="hidden" name="<?php echo esc_attr($name); ?>" value="0" />
      <input id="<?php echo esc_attr($id); ?>" type="checkbox" name="<?php echo esc_attr($name); ?>" value="1"
        <?php checked($once_bool, true); ?> />
      <span class="wp-inview-switch__control" aria-hidden="true"></span>
      <span class="wp-inview-switch__text"><?php echo esc_html($once_bool ? 'On' : 'Off'); ?></span>
    </label>
  </div>
</div>