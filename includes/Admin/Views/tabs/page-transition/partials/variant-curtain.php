<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a class method: its variables are local to that method, not globals.
	// includes/Admin/Views/tabs/page-transition/partials/variant-curtain.php
	// CURTAIN variant settings. Shared fields: partials/shared/*.

	if (! defined('ABSPATH')) {
	exit;
	}

	$variant_key       = $variant_ctx['variant_key'] ?? 'curtain';
	$duration_fallback = 600;
	require __DIR__ . '/shared/setup.php';

	$direction    = $v['direction'] ?? $variant_defaults['direction'] ?? 'left';
	$direction_ui = $fields_ui['direction'] ?? [];

	// Direction chips from Schema (fields_ui['direction']['chips'])
	$direction_chips = is_array($direction_ui['chips'] ?? null) ? $direction_ui['chips'] : [
	['label' => __('Left', 'wp-inview'), 'value' => 'left'],
	['label' => __('Right', 'wp-inview'), 'value' => 'right'],
	['label' => __('Top', 'wp-inview'), 'value' => 'top'],
	['label' => __('Bottom', 'wp-inview'), 'value' => 'bottom'],
	['label' => __('Center', 'wp-inview'), 'value' => 'center'],
	];

	$duration_help_fallback = 'Transition time in milliseconds. Recommended: 500–700ms';
	$color_label            = $color_ui['label'] ?? 'Curtain color';
	$color_help             = (string) ($pt_copy['curtainColorHelp'] ?? __('Color of the curtain overlay.', 'wp-inview'));
?>

<!-- Direction -->
<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label"><?php echo esc_html($direction_ui['label'] ?? 'Enter from'); ?></div>
    <p class="wp-inview-field__help">
      <?php echo esc_html((string) ($pt_copy['curtainDirectionHelp'] ?? __('The curtain slides in from this side.', 'wp-inview'))); ?>
    </p>
  </div>
  <div data-wp-inview-chip-group="curtain-direction">
    <?php WP_InView_Admin_ViewHelpers::chips_list($direction_chips, 'data-value', $direction); ?>
    <input type="hidden" data-wp-inview-value="1"
      name="<?php echo esc_attr("wp_inview_settings[pageTransition][variants][$variant_key][direction]"); ?>"
      value="<?php echo esc_attr($direction); ?>" />
  </div>
</div>
<div class="wp-inview-row wp-inview-card__content">
  <?php require __DIR__ . '/shared/duration.php'; ?>
  <?php require __DIR__ . '/shared/easing.php'; ?>
  <?php require __DIR__ . '/shared/color.php'; ?>
</div>
