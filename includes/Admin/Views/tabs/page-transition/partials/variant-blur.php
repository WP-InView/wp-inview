<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a class method: its variables are local to that method, not globals.
	// includes/Admin/Views/tabs/page-transition/partials/variant-blur.php
	// BLUR variant settings. Shared fields: partials/shared/*.

	if (! defined('ABSPATH')) {
	exit;
	}

	$variant_key       = $variant_ctx['variant_key'] ?? 'blur';
	$duration_fallback = 500;
	require __DIR__ . '/shared/setup.php';

	$blurAmount = $v['blurAmount'] ?? $variant_defaults['blurAmount'] ?? 10;
	$blur_ui    = $fields_ui['blurAmount'] ?? [];

	$duration_help_fallback = 'Transition time in milliseconds.';
	$color_label            = $color_ui['label'] ?? 'Overlay color';
	$color_help             = $color_ui['help'] ?? 'Color of the overlay during transition.';
?>
<div class="wp-inview-row wp-inview-card__content">
  <?php require __DIR__ . '/shared/duration.php'; ?>
  <?php require __DIR__ . '/shared/easing.php'; ?>

  <!-- Blur Amount -->
  <div class="wp-inview-field">
    <div>
      <div class="wp-inview-field__label"><?php echo esc_html($blur_ui['label'] ?? 'Blur amount'); ?></div>
      <p class="wp-inview-field__help"><?php echo esc_html($blur_ui['help'] ?? 'Blur intensity in pixels.'); ?></p>
    </div>
    <div>
      <input type="number" <?php WP_InView_Admin_ViewHelpers::print_num_attrs($blur_ui); ?>
        name="<?php echo esc_attr("wp_inview_settings[pageTransition][variants][$variant_key][blurAmount]"); ?>"
        value="<?php echo esc_attr((string) $blurAmount); ?>" />
    </div>
  </div>

  <?php require __DIR__ . '/shared/color.php'; ?>
</div>
