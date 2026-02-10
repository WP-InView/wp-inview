<?php
	// includes/AdminPanel/Tabs/Chunks/Cascade/20-step.php

	declare (strict_types = 1);

	if (! defined('ABSPATH')) {
	exit;
	}

	/**
 * Cascade: step (ms).
 *
 * Expects:
 * - $cascade (array) OR $cascade_step
 */

	$val = '';
	if (isset($cascade_step)) {
	$val = (string) $cascade_step;
	} elseif (isset($cascade) && is_array($cascade)) {
	$val = (string) ($cascade['step'] ?? 120);
	}
	if ($val === '') {
	$val = '120';
	}

?>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label"><?php echo esc_html('Cascade step'); ?></div>
    <p class="wp-inview-field__help"><?php echo esc_html('Delay added between children (ms).'); ?></p>
  </div>

  <div class="wp-inview-inline">
    <input type="number" min="0" max="2000" step="10"
      name="<?php echo esc_attr('wp_inview_settings[animation][cascade][step]'); ?>"
      value="<?php echo esc_attr($val); ?>" />
    <span class="wp-inview-suffix"><?php echo esc_html('ms'); ?></span>
  </div>
</div>