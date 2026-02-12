<?php
	// includes/Admin/Views/tabs/cascade/layout.php

	declare (strict_types = 1);

	if (! defined('ABSPATH')) {
	exit;
	}

	/** @var array<string,mixed> $ctx */
	$ctx = isset($ctx) && is_array($ctx) ? $ctx : [];

	$selector = (string) ($ctx['selector'] ?? '> *');
	$limit    = (int) ($ctx['limit'] ?? 12);
	$mode     = (string) ($ctx['mode'] ?? 'useDelay');
	$step     = (int) ($ctx['step'] ?? 120);

	$ui_selector          = isset($ctx['ui_selector']) && is_array($ctx['ui_selector']) ? $ctx['ui_selector'] : [];
	$ui_limit             = isset($ctx['ui_limit']) && is_array($ctx['ui_limit']) ? $ctx['ui_limit'] : [];
	$ui_mode              = isset($ctx['ui_mode']) && is_array($ctx['ui_mode']) ? $ctx['ui_mode'] : [];
	$ui_step              = isset($ctx['ui_step']) && is_array($ctx['ui_step']) ? $ctx['ui_step'] : [];
	$selector_placeholder = (string) ($ctx['selector_placeholder'] ?? '> *');

	$modes       = isset($ctx['modes']) && is_array($ctx['modes']) ? $ctx['modes'] : ['useDelay', 'fixed'];
	$mode_labels = isset($ctx['mode_labels']) && is_array($ctx['mode_labels']) ? $ctx['mode_labels'] : [];

	$reset_url = (string) ($ctx['reset_url'] ?? '');
?>

<div class="wp-inview-card-wrap">
  <div class="">
    <div>
      <h2 class="wp-inview-card__title">Cascade</h2>
      <p class="wp-inview-card__desc">
        Cascade staggers child animations. Enable Cascade per-block in the sidebar, global settings define which
        children are affected.
      </p>
    </div>
  </div>

  <div class="wp-inview-row">
    <div class="wp-inview-field">
      <div>
        <?php
        	WP_InView_Admin_ViewHelpers::label_help(
        		'Child selector',
        		'Choose which child elements should animate. * animates every child element. Example: li animates only list items.'
        	);
        ?>
      </div>
      <div>
        <input name="wp_inview_settings[animation][cascade][selector]" type="text"
          <?php echo WP_InView_Admin_ViewHelpers::text_attrs($ui_selector); ?>
          value="<?php echo esc_attr($selector); ?>" placeholder="<?php echo esc_attr($selector_placeholder); ?>" />

      </div>
    </div>

    <div class="wp-inview-field">
      <div>
        <?php WP_InView_Admin_ViewHelpers::label_help('Limit', 'Maximum number of children to animate.'); ?>
      </div>
      <div>
        <input name="wp_inview_settings[animation][cascade][limit]" type="number"
          <?php echo WP_InView_Admin_ViewHelpers::num_attrs($ui_limit); ?>
          value="<?php echo esc_attr((string) $limit); ?>" />
      </div>
    </div>

    <div class="wp-inview-field">
      <div>
        <?php WP_InView_Admin_ViewHelpers::label_help('Step mode', 'Use the block delay as step, or set a fixed step value.'); ?>
      </div>
      <div>
        <select name="wp_inview_settings[animation][cascade][mode]">
          <?php foreach ($modes as $m): ?>
          <?php
          	$m     = (string) $m;
          	$label = isset($mode_labels[$m]) ? (string) $mode_labels[$m] : $m;
          ?>
          <option value="<?php echo esc_attr($m); ?>" <?php selected($mode, $m); ?>>
            <?php echo esc_html($label); ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="wp-inview-field">
      <div>
        <?php WP_InView_Admin_ViewHelpers::label_help('Fixed step', 'Used only when Step mode is Fixed.'); ?>
      </div>
      <div>
        <input name="wp_inview_settings[animation][cascade][step]" type="number"
          <?php echo WP_InView_Admin_ViewHelpers::num_attrs($ui_step); ?>
          value="<?php echo esc_attr((string) $step); ?>" />
      </div>
    </div>
  </div>

  <?php if ($reset_url !== ''): ?>
  <p><a href="<?php echo esc_url($reset_url); ?>">Reset settings to defaults</a></p>
  <?php endif; ?>
</div>