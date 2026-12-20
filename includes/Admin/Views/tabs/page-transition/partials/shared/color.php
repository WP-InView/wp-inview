<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a class method: its variables are local to that method, not globals.
	// Overlay color field: preset chips, a "Custom" chip with swatch and a color picker.
	// Expects: $variant_key, $color_label, $color_help, $color_chips, $color_is_custom,
	// $color_picker_value, $overlayColor, $lbl_custom, $lbl_c_color.
	if (! defined('ABSPATH')) {exit;}
?>
  <div class="wp-inview-field">
    <div>
      <div class="wp-inview-field__label"><?php echo esc_html($color_label); ?></div>
      <p class="wp-inview-field__help"><?php echo esc_html($color_help); ?></p>
    </div>
    <div data-wp-inview-chip-group="<?php echo esc_attr('color-' . $variant_key); ?>">

      <div class="wp-inview-chips">
        <?php WP_InView_Admin_ViewHelpers::chips_list($color_chips, 'data-value', ''); ?>

        <!-- Custom chip — inline with presets, contains swatch preview -->
        <div class="wp-inview-chip <?php echo $color_is_custom ? 'is-active' : ''; ?>" data-value="custom"
          data-wp-inview-color-chip="1">
          <span class="wp-inview-chip__dot" aria-hidden="true"></span>
          <span class="wp-inview-chip__label"><?php echo esc_html($lbl_custom); ?></span>
          <span class="wp-inview-chip__color-swatch" style="background: <?php echo esc_attr($color_picker_value); ?>"
            aria-hidden="true"></span>
        </div>
      </div>

      <input type="hidden" data-wp-inview-value="1"
        name="<?php echo esc_attr("wp_inview_settings[pageTransition][variants][$variant_key][overlayColor]"); ?>"
        value="<?php echo esc_attr($overlayColor); ?>" />

      <!-- Color picker — shown when Custom chip is active -->
      <div class="wp-inview-row wp-inview-hidden" data-wp-inview-custom-wrap="1">
        <div class="wp-inview-field">
          <div>
            <div class="wp-inview-field__label"><?php echo esc_html($lbl_c_color); ?></div>
          </div>
          <div>
            <input type="color" data-wp-inview-custom-input="1" data-wp-inview-color-input="1"
              value="<?php echo esc_attr($color_picker_value); ?>" />
          </div>
        </div>
      </div>

    </div>
  </div>
