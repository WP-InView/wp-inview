<?php
	/**
 * Common Page Transition Variant Fields
 * includes/Admin/Views/tabs/page-transition/partials/variant-common.php
 *
 * Expects:
 * - $variant_ctx array with: variant_key, variant_data, ui_fields, easing_rows, speeds_rows, colors_rows, opacity_rows
 */

	if (! defined('ABSPATH')) {
	exit;
	}

	$variant_key  = $variant_ctx['variant_key'] ?? '';
	$v            = $variant_ctx['variant_data'] ?? [];
	$ui_fields    = $variant_ctx['ui_fields'] ?? [];
	$easing_rows  = $variant_ctx['easing_rows'] ?? [];
	$speeds_rows  = $variant_ctx['speeds_rows'] ?? [];
	$colors_rows  = $variant_ctx['colors_rows'] ?? [];
	$opacity_rows = $variant_ctx['opacity_rows'] ?? [];

	$ui_duration       = $variant_ctx['ui_duration'] ?? [];
	$ui_easing         = $variant_ctx['ui_easing'] ?? [];
	$ui_overlayColor   = $variant_ctx['ui_overlayColor'] ?? [];
	$ui_overlayOpacity = $variant_ctx['ui_overlayOpacity'] ?? [];
	$ui_blurAmount     = $variant_ctx['ui_blurAmount'] ?? [];
	$ui_direction      = $variant_ctx['ui_direction'] ?? [];
	$ui_splitMode      = $variant_ctx['ui_splitMode'] ?? [];

	// Get current values
	$enabled        = $v['enabled'] ?? true;
	$duration       = $v['duration'] ?? 450;
	$easing         = $v['easing'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)';
	$overlayColor   = $v['overlayColor'] ?? '#ffffff';
	$overlayOpacity = $v['overlayOpacity'] ?? 1.0;
	$blurAmount     = $v['blurAmount'] ?? 10;
	$direction      = $v['direction'] ?? 'left';
	$splitMode      = $v['splitMode'] ?? false;

	// Helper for labels
	$render_label_help = static function (string $label, string $help): void {
	?>
<div class="wp-inview-field__label"><?php echo esc_html($label); ?></div>
<?php if ($help !== ''): ?>
<p class="wp-inview-field__help"><?php echo esc_html($help); ?></p>
<?php endif;
	};

	// Build easing chips
	$easing_chips = [];
	foreach ($easing_rows as $row) {
	if (! is_array($row)) {
		continue;
	}

	$type  = $row['type'] ?? '';
	$label = $row['label'] ?? '';
	$value = $row['value'] ?? '';
	if ($type !== 'preset') {
		continue;
	}

	if ($label === '' || $value === '') {
		continue;
	}

	$easing_chips[] = ['label' => $label, 'value' => $value];
	}
	$easing_chips[] = ['label' => 'Custom…', 'value' => 'custom'];

	// Build color chips
	$color_chips = [];
	foreach ($colors_rows as $row) {
	if (! is_array($row)) {
		continue;
	}

	$label = $row['label'] ?? '';
	$value = $row['value'] ?? '';
	if ($label === '' || $value === '') {
		continue;
	}

	$color_chips[] = ['label' => $label, 'value' => $value];
	}

	// Build opacity chips
	$opacity_chips = [];
	foreach ($opacity_rows as $row) {
	if (! is_array($row)) {
		continue;
	}

	$label = $row['label'] ?? '';
	$value = $row['value'] ?? '';
	if ($label === '' || $value === '') {
		continue;
	}

	$opacity_chips[] = ['label' => $label, 'value' => $value];
	}

?>

<!-- Enable/Disable This Variant -->
<div class="wp-inview-row">
  <div class="wp-inview-field">
    <div>
      <div class="wp-inview-field__label">
        <?php esc_html_e('Enable this transition', 'wp-inview'); ?>
      </div>
      <p class="wp-inview-field__help">
        <?php esc_html_e('Activate this variant for use in page transitions.', 'wp-inview'); ?>
      </p>
    </div>
    <div>
      <label class="wp-inview-switch">
        <input type="checkbox"
          name="<?php echo esc_attr("wp_inview_settings[pageTransition][variants][$variant_key][enabled]"); ?>"
          value="1" <?php checked($enabled, true); ?> />
        <span class="wp-inview-switch__slider"></span>
      </label>
    </div>
  </div>
</div>

<!-- Duration -->
<div class="wp-inview-field">
  <div>
    <?php $render_label_help(
    		$ui_duration['label'] ?? 'Duration',
    		$ui_duration['help'] ?? 'Transition time in milliseconds.'
    ); ?>
  </div>
  <div>
    <input type="number" <?php echo WP_InView_Admin_ViewHelpers::num_attrs($ui_duration); ?>
      name="<?php echo esc_attr("wp_inview_settings[pageTransition][variants][$variant_key][duration]"); ?>"
      value="<?php echo esc_attr((string) $duration); ?>" />
  </div>
</div>

<!-- Easing (chips + custom) -->
<div class="wp-inview-field">
  <div>
    <?php $render_label_help(
    		$ui_easing['label'] ?? 'Easing',
    		$ui_easing['help'] ?? 'Choose the timing function.'
    ); ?>
  </div>

  <div data-wp-inview-chip-group="easing">
    <?php WP_InView_Admin_ViewHelpers::chips_list($easing_chips, 'data-value', ''); ?>

    <input type="hidden" data-wp-inview-value="1"
      name="<?php echo esc_attr("wp_inview_settings[pageTransition][variants][$variant_key][easing]"); ?>"
      value="<?php echo esc_attr($easing); ?>" />

    <div class="wp-inview-row wp-inview-hidden" data-wp-inview-custom-wrap="1">
      <div class="wp-inview-field">
        <div>
          <?php $render_label_help(
          		$ui_easing['label'] ?? 'Easing',
          		$ui_easing['help'] ?? ''
          ); ?>
        </div>
        <div>
          <input type="text" data-wp-inview-custom-input="1" value="<?php echo esc_attr($easing); ?>"
            placeholder="<?php echo esc_attr($ui_easing['placeholder'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)'); ?>"
            maxlength="<?php echo esc_attr((string) ($ui_easing['maxLen'] ?? 120)); ?>" />
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Overlay Color (chips + custom) -->
<div class="wp-inview-field">
  <div>
    <?php $render_label_help(
    		$ui_overlayColor['label'] ?? 'Overlay color',
    		$ui_overlayColor['help'] ?? 'Color of the transition overlay.'
    ); ?>
  </div>

  <div data-wp-inview-chip-group="color">
    <?php WP_InView_Admin_ViewHelpers::chips_list($color_chips, 'data-value', ''); ?>

    <input type="hidden" data-wp-inview-value="1"
      name="<?php echo esc_attr("wp_inview_settings[pageTransition][variants][$variant_key][overlayColor]"); ?>"
      value="<?php echo esc_attr($overlayColor); ?>" />

    <div class="wp-inview-row wp-inview-hidden" data-wp-inview-custom-wrap="1">
      <div class="wp-inview-field">
        <div>
          <?php $render_label_help(
          		$ui_overlayColor['label'] ?? 'Overlay color',
          		$ui_overlayColor['help'] ?? ''
          ); ?>
        </div>
        <div>
          <input type="text" data-wp-inview-custom-input="1" value="<?php echo esc_attr($overlayColor); ?>"
            placeholder="<?php echo esc_attr($ui_overlayColor['placeholder'] ?? '#ffffff'); ?>"
            maxlength="<?php echo esc_attr((string) ($ui_overlayColor['maxLen'] ?? 9)); ?>" />
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Overlay Opacity (chips + custom) -->
<div class="wp-inview-field">
  <div>
    <?php $render_label_help(
    		$ui_overlayOpacity['label'] ?? 'Overlay opacity',
    		$ui_overlayOpacity['help'] ?? 'Opacity of the overlay (0-1).'
    ); ?>
  </div>

  <div data-wp-inview-chip-group="opacity">
    <?php WP_InView_Admin_ViewHelpers::chips_list($opacity_chips, 'data-value', ''); ?>

    <input type="hidden" data-wp-inview-value="1"
      name="<?php echo esc_attr("wp_inview_settings[pageTransition][variants][$variant_key][overlayOpacity]"); ?>"
      value="<?php echo esc_attr((string) $overlayOpacity); ?>" />

    <div class="wp-inview-row wp-inview-hidden" data-wp-inview-custom-wrap="1">
      <div class="wp-inview-field">
        <div>
          <?php $render_label_help(
          		$ui_overlayOpacity['label'] ?? 'Overlay opacity',
          		$ui_overlayOpacity['help'] ?? ''
          ); ?>
        </div>
        <div>
          <input type="number" <?php echo WP_InView_Admin_ViewHelpers::num_attrs($ui_overlayOpacity); ?>
            data-wp-inview-custom-input="1" value="<?php echo esc_attr((string) $overlayOpacity); ?>" />
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Blur Amount (only for blur variant) -->
<?php if ($variant_key === 'blur'): ?>
<div class="wp-inview-field">
  <div>
    <?php $render_label_help(
    		$ui_blurAmount['label'] ?? 'Blur amount',
    		$ui_blurAmount['help'] ?? 'Blur intensity in pixels.'
    ); ?>
  </div>
  <div>
    <input type="number" <?php echo WP_InView_Admin_ViewHelpers::num_attrs($ui_blurAmount); ?>
      name="<?php echo esc_attr("wp_inview_settings[pageTransition][variants][$variant_key][blurAmount]"); ?>"
      value="<?php echo esc_attr((string) $blurAmount); ?>" />
  </div>
</div>
<?php endif; ?>

<!-- Direction (only for curtain variant) -->
<?php if ($variant_key === 'curtain'):
	$direction_chips = is_array($ui_direction['chips'] ?? null) ? $ui_direction['chips'] : [];
?>
<div class="wp-inview-field">
  <div>
    <?php $render_label_help(
    			$ui_direction['label'] ?? 'Direction',
    			$ui_direction['help'] ?? 'Direction the curtain slides from.'
    	); ?>
  </div>
  <div data-wp-inview-chip-group="direction">
    <?php WP_InView_Admin_ViewHelpers::chips_list($direction_chips, 'data-value', ''); ?>

    <input type="hidden" data-wp-inview-value="1"
      name="<?php echo esc_attr("wp_inview_settings[pageTransition][variants][$variant_key][direction]"); ?>"
      value="<?php echo esc_attr($direction); ?>" />
  </div>
	</div>

	<!-- Split Mode (only for curtain variant with center direction) -->
	<div class="wp-inview-row">
  <div class="wp-inview-field">
    <div>
      <?php $render_label_help(
      			$ui_splitMode['label'] ?? 'Split mode',
      			$ui_splitMode['help'] ?? 'Divide curtain into two panels from center.'
      	); ?>
    </div>
    <div>
      <label class="wp-inview-switch">
        <input type="checkbox"
          name="<?php echo esc_attr("wp_inview_settings[pageTransition][variants][$variant_key][splitMode]"); ?>"
          value="1" <?php checked($splitMode, true); ?> />
        <span class="wp-inview-switch__slider"></span>
      </label>
    </div>
  </div>
	</div>
<?php endif; ?>