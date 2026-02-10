<?php
	// includes/AdminPanel/Tabs/Chunks/Cascade/40-selector.php

	declare (strict_types = 1);

	if (! defined('ABSPATH')) {
	exit;
	}

	/**
 * Cascade: selector.
 *
 * Expects:
 * - $cascade (array) OR $cascade_selector
 */

	$val = '';
	if (isset($cascade_selector)) {
	$val = trim((string) $cascade_selector);
	} elseif (isset($cascade) && is_array($cascade)) {
	$val = trim((string) ($cascade['selector'] ?? '> *'));
	}
	if ($val === '') {
	$val = '> *';
	}

?>

<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label"><?php echo esc_html('Cascade selector'); ?></div>
    <p class="wp-inview-field__help"><?php echo esc_html('CSS selector used to target children.'); ?></p>
  </div>

  <div>
    <input type="text" maxlength="80" name="<?php echo esc_attr('wp_inview_settings[animation][cascade][selector]'); ?>"
      value="<?php echo esc_attr($val); ?>" placeholder="> *" />
  </div>
</div>