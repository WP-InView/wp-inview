<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a class method: its variables are local to that method, not globals.
	// Easing field with preset chips and a custom input.
	// Expects: $variant_key, $easing_ui, $easing_chips, $easing, $lbl_c_easing, $lbl_c_e_help.
	if (! defined('ABSPATH')) {exit;}
?>
  <div class="wp-inview-field">
    <div>
      <div class="wp-inview-field__label"><?php echo esc_html($easing_ui['label'] ?? 'Easing'); ?></div>
      <p class="wp-inview-field__help"><?php echo esc_html($easing_ui['help'] ?? 'Animation timing function.'); ?></p>
    </div>
    <div data-wp-inview-chip-group="<?php echo esc_attr('easing-' . $variant_key); ?>">
      <?php WP_InView_Admin_ViewHelpers::chips_list($easing_chips, 'data-value', ''); ?>

      <input type="hidden" data-wp-inview-value="1"
        name="<?php echo esc_attr("wp_inview_settings[pageTransition][variants][$variant_key][easing]"); ?>"
        value="<?php echo esc_attr($easing); ?>" />

      <div class="wp-inview-row wp-inview-hidden" data-wp-inview-custom-wrap="1">
        <div class="wp-inview-field">
          <div>
            <div class="wp-inview-field__label"><?php echo esc_html($lbl_c_easing); ?></div>
            <p class="wp-inview-field__help"><?php echo esc_html($lbl_c_e_help); ?></p>
          </div>
          <div>
            <input type="text" data-wp-inview-custom-input="1" value="<?php echo esc_attr($easing); ?>"
              placeholder="<?php echo esc_attr($easing_ui['placeholder'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)'); ?>"
              maxlength="<?php echo esc_attr((string) ($easing_ui['maxLen'] ?? 120)); ?>" />
          </div>
        </div>
      </div>
    </div>
  </div>
