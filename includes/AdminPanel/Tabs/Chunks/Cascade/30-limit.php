<?php
	// includes/AdminPanel/Tabs/Chunks/Cascade/30-limit.php

	declare (strict_types = 1);

	if (! defined('ABSPATH')) {
	exit;
	}

	/**
 * Cascade: limit.
 *
 * Expects:
 * - $cascade (array) OR $cascade_limit
 */

	$val = '';
	if (isset($cascade_limit)) {
	$val = (string) $cascade_limit;
	} elseif (isset($cascade) && is_array($cascade)) {
	$val = (string) ($cascade['limit'] ?? 12);
	}
	if ($val === '') {
	$val = '12';
	}

?>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label"><?php echo esc_html('Cascade limit'); ?></div>
    <p class="wp-inview-field__help"><?php echo esc_html('Maximum number of children affected.'); ?></p>
  </div>

  <div>
    <input type="number" min="0" max="200" step="1"
      name="<?php echo esc_attr('wp_inview_settings[animation][cascade][limit]'); ?>"
      value="<?php echo esc_attr($val); ?>" />
  </div>
</div>