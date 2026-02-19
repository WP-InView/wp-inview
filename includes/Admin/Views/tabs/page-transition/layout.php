<?php
	// includes/Admin/Views/tabs/page-transition/layout.php

	if (! defined('ABSPATH')) {
	exit;
	}

	$enabled       = $ctx['enabled'] ?? false;
	$activeVariant = $ctx['activeVariant'] ?? 'fade';
	$variants      = $ctx['variants'] ?? [];
	$registry      = $ctx['registry'] ?? [];
	$ui            = $ctx['ui'] ?? [];
	$fields_ui     = $ui['fields'] ?? [];

	$available_variants   = [];
	$coming_soon_variants = [];
	foreach ($registry as $key => $def) {
	if ($def['available'] ?? false) {
		$available_variants[$key] = $def;
	} elseif ($def['comingSoon'] ?? false) {
		$coming_soon_variants[$key] = $def;
	}
	}

	$variant_chips = [];
	foreach ($available_variants as $key => $def) {
	$variant_chips[] = [
		'label' => $def['label'] ?? ucfirst($key),
		'value' => $key,
	];
	}
?>

<div class="wp-inview-card-wrap">

  <!-- Global Settings -->
  <div class="wp-inview-card">
    <h2 class="wp-inview-card__title">Page Transitions</h2>
    <p class="wp-inview-card__desc">
      Smooth animated transitions between pages. Your visitors will experience seamless navigation
      similar to modern single-page applications.
    </p>

    <!-- Enable Toggle -->
    <div class="wp-inview-row">
      <div class="wp-inview-field">
        <div>
          <div class="wp-inview-field__label">Enable page transitions</div>
          <p class="wp-inview-field__help">Turn on smooth transitions across your entire site.</p>
        </div>
        <div>
          <label class="wp-inview-switch">
            <input type="checkbox" name="wp_inview_settings[pageTransition][enabled]" value="1"
              <?php checked($enabled, true); ?> />
            <span class="wp-inview-switch__control" aria-hidden="true"></span>
            <span class="wp-inview-switch__text"><?php echo $enabled ? 'On' : 'Off'; ?></span>
          </label>
        </div>
      </div>
    </div>

    <!-- Variant Selection -->
    <?php if (count($variant_chips) > 1): ?>
    <div class="wp-inview-field">
      <div>
        <div class="wp-inview-field__label">Transition effect</div>
        <p class="wp-inview-field__help">Choose the animation style for page transitions.</p>
      </div>
      <div data-wp-inview-chip-group="variant" data-wp-inview-variant-switcher="1">
        <?php WP_InView_Admin_ViewHelpers::chips_list($variant_chips, 'data-value', $activeVariant); ?>
        <input type="hidden" data-wp-inview-value="1" name="wp_inview_settings[pageTransition][activeVariant]"
          value="<?php echo esc_attr($activeVariant); ?>" />
      </div>
    </div>
    <?php else: ?>
    <input type="hidden" name="wp_inview_settings[pageTransition][activeVariant]" value="fade" />
    <?php endif; ?>

    <!-- Coming Soon Notice -->
    <?php if (! empty($coming_soon_variants)): ?>
    <div class="wp-inview-notice wp-inview-notice--info">
      <p>
        <strong>Coming Soon:</strong>
        <?php
        	$soon_labels = array_map(fn($def) => $def['label'] ?? '', $coming_soon_variants);
        	echo esc_html(implode(' and ', $soon_labels));
        ?>
        transition effects will be available in the next update.
      </p>
    </div>
    <?php endif; ?>
  </div>

  <!-- Variant Configuration Cards -->
  <?php foreach ($available_variants as $variant_key => $variant_def):
  		$variant_data = $variants[$variant_key] ?? [];
  		$is_active    = ($variant_key === $activeVariant);
  ?>
  <div class="wp-inview-card wp-inview-variant-config" data-variant="<?php echo esc_attr($variant_key); ?>"
    <?php if (! $is_active): ?>style="display:none;" <?php endif; ?>>

    <h3 class="wp-inview-card__subtitle">
      <?php echo esc_html($variant_def['label'] ?? ucfirst($variant_key)); ?> Settings
    </h3>

    <?php if (! empty($variant_def['description'])): ?>
    <p class="wp-inview-card__desc">
      <?php echo esc_html($variant_def['description']); ?>
    </p>
    <?php endif; ?>

    <?php
    	$variant_ctx = [
    		'variant_key'  => $variant_key,
    		'variant_data' => $variant_data,
    		'variant_def'  => $variant_def,
    		'fields_ui'    => $fields_ui,
    		'easing_rows'  => $ui['easing'] ?? [],
    		'colors_rows'  => $ui['colors'] ?? [],
    		'opacity_rows' => $ui['opacity'] ?? [],
    	];

    	$partial_path = WP_InView_Helpers::path("includes/Admin/Views/tabs/page-transition/partials/variant-{$variant_key}.php");

    	if (file_exists($partial_path)) {
    		require $partial_path;
    	} else {
    		require WP_InView_Helpers::path('includes/Admin/Views/tabs/page-transition/partials/variant-common.php');
    	}
    ?>
  </div>
  <?php endforeach; ?>

</div>