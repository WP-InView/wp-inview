<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a class method: its variables are local to that method, not globals.
	// Duration field. Expects: $variant_key, $duration_ui, $duration, $duration_help_fallback.
	if (! defined('ABSPATH')) {exit;}
?>
  <div class="wp-inview-field">
    <div>
      <div class="wp-inview-field__label"><?php echo esc_html($duration_ui['label'] ?? 'Duration'); ?></div>
      <p class="wp-inview-field__help"><?php echo esc_html($duration_ui['help'] ?? $duration_help_fallback); ?></p>
    </div>
    <div>
      <input type="number" <?php WP_InView_Admin_ViewHelpers::print_num_attrs($duration_ui); ?>
        name="<?php echo esc_attr("wp_inview_settings[pageTransition][variants][$variant_key][duration]"); ?>"
        value="<?php echo esc_attr((string) $duration); ?>" />
    </div>
  </div>
