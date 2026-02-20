<?php
	// includes/Admin/Views/tabs/animation/partials/preset-mask.php

	if (! defined('ABSPATH')) {exit;}

	/**
 * Expects (in scope from layout.php):
 * - $preset_key                    string
 * - $maskVariant, $maskDirection   string
 * - $maskFeather, $maskInset       int
 * - $ui_fields                     array
 */

	$ui_maskVariant   = is_array($ui_fields['maskVariant'] ?? null) ? $ui_fields['maskVariant'] : [];
	$ui_maskDirection = is_array($ui_fields['maskDirection'] ?? null) ? $ui_fields['maskDirection'] : [];
	$ui_maskFeather   = is_array($ui_fields['maskFeather'] ?? null) ? $ui_fields['maskFeather'] : [];
	$ui_maskInset     = is_array($ui_fields['maskInset'] ?? null) ? $ui_fields['maskInset'] : [];

	$variantAllowed = is_array($ui_maskVariant['allowed'] ?? null)
	? array_values(array_map('strval', $ui_maskVariant['allowed']))
	: ['wipe'];

	$dirAllowed = is_array($ui_maskDirection['allowed'] ?? null)
	? array_values($ui_maskDirection['allowed'])
	: ['up', 'down', 'left', 'right', 'horizontal', 'vertical'];

	$dir_chips = [];
	foreach ($dirAllowed as $d) {
	$d = (string) $d;
	if ($d === '') {continue;}
	$dir_chips[] = ['label' => ucwords(str_replace('-', ' ', $d)), 'value' => $d];
	}

	$name = "wp_inview_settings[animation][presets][$preset_key][maskVariant]";
?>

<div class="wp-inview-row">

  <div class="wp-inview-field">
    <div>
      <?php WP_InView_Admin_ViewHelpers::label_help('Mask variant', 'Wipe reveals content in one direction. Radial reveals from center.'); ?>
    </div>
    <div class="wp-inview-chips" role="radiogroup" aria-label="<?php echo esc_attr__('Mask variant', 'wp-inview'); ?>">
      <?php foreach ($variantAllowed as $k): $k = (string) $k; ?>
      <label class="wp-inview-chip">
        <input type="radio" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($k); ?>"
          <?php checked($maskVariant, $k); ?> />
        <span><?php echo esc_html(ucfirst($k)); ?></span>
      </label>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="wp-inview-field">
    <div>
      <?php WP_InView_Admin_ViewHelpers::label_help('Direction', 'Reveal direction for wipe.'); ?>
    </div>
    <div data-wp-inview-chip-group="maskDirection">
      <?php WP_InView_Admin_ViewHelpers::chips_list($dir_chips, 'data-value', $maskDirection); ?>
      <input type="hidden" data-wp-inview-value="1"
        name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][maskDirection]"); ?>"
        value="<?php echo esc_attr($maskDirection); ?>" />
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