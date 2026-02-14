<?php
	// includes/Admin/Views/tabs/animation/partials/preset-mask.php

	if (! defined('ABSPATH')) {
	exit;
	}

	$ui_maskVariant   = is_array($ui_fields['maskVariant'] ?? null) ? $ui_fields['maskVariant'] : [];
	$ui_maskDirection = is_array($ui_fields['maskDirection'] ?? null) ? $ui_fields['maskDirection'] : [];
	$ui_maskFeather   = is_array($ui_fields['maskFeather'] ?? null) ? $ui_fields['maskFeather'] : [];
	$ui_maskInset     = is_array($ui_fields['maskInset'] ?? null) ? $ui_fields['maskInset'] : [];

	$variantAllowed = is_array($ui_maskVariant['allowed'] ?? null)
	? array_values(array_map('strval', $ui_maskVariant['allowed']))
	: ['wipe', 'radial'];

	$dirAllowed = is_array($ui_maskDirection['allowed'] ?? null)
	? array_values($ui_maskDirection['allowed'])
	: ['up', 'down', 'left', 'right', 'center-horizontal', 'center-vertical'];

?>

<div class="wp-inview-row">

  <div class="wp-inview-field">
    <div>
      <?php WP_InView_Admin_ViewHelpers::label_help('Mask variant', 'Wipe reveals content in one direction. Radial reveals from center.'); ?>
    </div>
    <div>
      <select name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][maskVariant]"); ?>">
        <?php foreach ($variantAllowed as $k): ?>
        <option value="<?php echo esc_attr($k); ?>" <?php selected((string) $maskVariant, $k); ?>>
          <?php echo esc_html(ucfirst($k)); ?>
        </option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <div class="wp-inview-field">
    <div>
      <?php WP_InView_Admin_ViewHelpers::label_help('Direction', 'Reveal direction for wipe.'); ?>
    </div>
    <div>
      <select name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][maskDirection]"); ?>">
        <?php foreach ($dirAllowed as $k): ?>
        <option value="<?php echo esc_attr($k); ?>" <?php selected((string) $maskDirection, $k); ?>>
          <?php echo esc_html(ucfirst($k)); ?>
        </option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <div class="wp-inview-field">
    <div>
      <?php WP_InView_Admin_ViewHelpers::label_help('Feather (px)', 'Softness of the mask edge in pixels.'); ?>
    </div>
    <div>
      <input type="number"
        name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][maskFeather]"); ?>"
        <?php echo WP_InView_Admin_ViewHelpers::num_attrs($ui_maskFeather); ?>
        value="<?php echo esc_attr((string) $maskFeather); ?>" />
    </div>
  </div>

  <div class="wp-inview-field">
    <div>
      <?php WP_InView_Admin_ViewHelpers::label_help('Inset (%)', 'How much is hidden at start, in percent.'); ?>
    </div>
    <div>
      <input type="number"
        name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][maskInset]"); ?>"
        <?php echo WP_InView_Admin_ViewHelpers::num_attrs($ui_maskInset); ?>
        value="<?php echo esc_attr((string) $maskInset); ?>" />
    </div>
  </div>

</div>