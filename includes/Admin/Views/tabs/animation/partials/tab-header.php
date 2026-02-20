<?php
	declare (strict_types = 1);

	if (! defined('ABSPATH')) {exit;}

	/** @var array<string,mixed> $ctx */

	$settings_all  = isset($ctx['settings']) && is_array($ctx['settings']) ? $ctx['settings'] : [];
	$anim_settings = is_array($settings_all['animation']['settings'] ?? null) ? $settings_all['animation']['settings'] : [];
	$anim_enabled  = array_key_exists('enabled', $anim_settings) ? (bool) $anim_settings['enabled'] : true;

	// Copy
	$ui   = WP_InView_Schema::ui_schema();
	$info = is_array($ui['animation']['info'] ?? null) ? $ui['animation']['info'] : [];

	$title = (string) ($info['title'] ?? 'Animations');
	$desc  = (string) ($info['tabDesc'] ?? 'Global settings and presets for in-view animations.');
	$help  = (string) ($info['masterToggleHelp'] ?? 'Disables all in-view animations site-wide. Page transitions are unaffected.');
?>

<header data-wp-inview-tabhead="1">
  <div class="wp-inview-card-wrap">
    <h2 class="wp-inview-card__title"><?php echo esc_html($title); ?></h2>
    <p class="wp-inview-card__desc"><?php echo esc_html($desc); ?></p>
    <div class="wp-inview-row">
      <div class="wp-inview-field bg--transparent">
        <div>
          <div class="wp-inview-field__label"><?php echo esc_html__('Enable animations', 'wp-inview'); ?></div>
          <div class="wp-inview-field__help"><?php echo esc_html($help); ?></div>
        </div>
        <div>
          <label class="wp-inview-switch">
            <input type="hidden" name="wp_inview_settings[animation][settings][enabled]" value="0" />
            <input type="checkbox" name="wp_inview_settings[animation][settings][enabled]" value="1"
              <?php checked($anim_enabled, true); ?> />
            <span class="wp-inview-switch__control" aria-hidden="true"></span>
          </label>
        </div>
      </div>
    </div>
  </div>


</header>