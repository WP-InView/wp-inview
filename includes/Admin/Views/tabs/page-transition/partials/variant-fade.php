<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a class method: its variables are local to that method, not globals.
	// includes/Admin/Views/tabs/page-transition/partials/variant-fade.php
	// FADE variant settings. Shared fields: partials/shared/*.

	if (! defined('ABSPATH')) {
	exit;
	}

	$variant_key       = $variant_ctx['variant_key'] ?? 'fade';
	$duration_fallback = 450;
	require __DIR__ . '/shared/setup.php';

	$opacity_rows   = $variant_ctx['opacity_rows'] ?? [];
	$overlayOpacity = $v['overlayOpacity'] ?? $variant_defaults['overlayOpacity'] ?? 1.0;
	$opacity_ui     = $fields_ui['overlayOpacity'] ?? [];

	$lbl_c_opacity = (string) ($pt_copy['customOpacity'] ?? __('Custom opacity', 'wp-inview'));
	$lbl_c_op_help = (string) ($pt_copy['customOpacityHelp'] ?? __('Value between 0 (transparent) and 1 (solid).', 'wp-inview'));

	$opacity_chips = [];
	foreach ($opacity_rows as $row) {
	if (! is_array($row) || empty($row['label']) || empty($row['value'])) {
		continue;
	}
	$opacity_chips[] = ['label' => $row['label'], 'value' => $row['value']];
	}

	$duration_help_fallback = 'Transition time in milliseconds. Recommended: 400–600ms';
	$color_label            = $color_ui['label'] ?? 'Overlay color';
	$color_help             = $color_ui['help'] ?? 'Color of the overlay during transition.';
?>
<div class="wp-inview-row wp-inview-card__content">
  <?php require __DIR__ . '/shared/duration.php'; ?>
  <?php require __DIR__ . '/shared/easing.php'; ?>
  <?php require __DIR__ . '/shared/color.php'; ?>

  <!-- Overlay Opacity -->
  <div class="wp-inview-field">
    <div>
      <div class="wp-inview-field__label"><?php echo esc_html($opacity_ui['label'] ?? 'Overlay opacity'); ?></div>
      <p class="wp-inview-field__help"><?php echo esc_html($opacity_ui['help'] ?? 'How solid the overlay appears. 1.0 = completely opaque.'); ?></p>
    </div>
    <div data-wp-inview-chip-group="opacity-fade">
      <?php WP_InView_Admin_ViewHelpers::chips_list($opacity_chips, 'data-value', ''); ?>

      <input type="hidden" data-wp-inview-value="1"
        name="<?php echo esc_attr("wp_inview_settings[pageTransition][variants][$variant_key][overlayOpacity]"); ?>"
        value="<?php echo esc_attr((string) $overlayOpacity); ?>" />

      <div class="wp-inview-row wp-inview-hidden" data-wp-inview-custom-wrap="1">
        <div class="wp-inview-field">
          <div>
            <div class="wp-inview-field__label"><?php echo esc_html($lbl_c_opacity); ?></div>
            <p class="wp-inview-field__help"><?php echo esc_html($lbl_c_op_help); ?></p>
          </div>
          <div>
            <input type="number" <?php WP_InView_Admin_ViewHelpers::print_num_attrs($opacity_ui); ?>
              data-wp-inview-custom-input="1" value="<?php echo esc_attr((string) $overlayOpacity); ?>" />
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
