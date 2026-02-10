<?php
	// includes/AdminPanel/Tabs/Chunks/PageTransition/10-variant.php

	declare (strict_types = 1);

	if (! defined('ABSPATH')) {
	exit;
	}

	/**
 * Page transition: variant chips + hidden value.
 *
 * Expects:
 * - $pt_variant
 */

	$ui     = WP_InView_Schema::ui_schema();
	$pt     = is_array($ui['pageTransition'] ?? null) ? $ui['pageTransition'] : [];
	$fields = is_array($pt['fields'] ?? null) ? $pt['fields'] : [];

	$variant_ui = is_array($fields['variant'] ?? null) ? $fields['variant'] : [];
	$chips_ui   = is_array($fields['variantChips'] ?? null) ? $fields['variantChips'] : [];

	$label = (string) ($variant_ui['label'] ?? 'Variant');
	$help  = (string) ($variant_ui['help'] ?? '');

	$val = isset($pt_variant) ? trim((string) $pt_variant) : (string) ($variant_ui['default'] ?? 'fade');
	if ($val === '') {
	$val = 'fade';
	}

	$chips = is_array($chips_ui['chips'] ?? null) ? (array) $chips_ui['chips'] : [];
	if (! $chips) {
	$chips = [
		['label' => 'Fade', 'value' => 'fade'],
		['label' => 'Slide', 'value' => 'slide'],
	];
	}
?>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label"><?php echo esc_html($label); ?></div>
    <?php if ($help !== ''): ?>
    <p class="wp-inview-field__help"><?php echo esc_html($help); ?></p>
    <?php endif; ?>
  </div>

  <div data-wp-inview-chip-group="ptVariant">
    <?php WP_InView_Admin_Render::chips_list($chips, 'data-value', $val); ?>

    <input type="hidden" data-wp-inview-value="1"
      name="<?php echo esc_attr('wp_inview_settings[pageTransition][variant]'); ?>"
      value="<?php echo esc_attr($val); ?>" />
  </div>
</div>