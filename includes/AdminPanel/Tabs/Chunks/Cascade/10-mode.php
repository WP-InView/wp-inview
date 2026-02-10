<?php
	// includes/AdminPanel/Tabs/Chunks/Cascade/10-mode.php

	declare (strict_types = 1);

	if (! defined('ABSPATH')) {
	exit;
	}

	/**
 * Cascade: mode select.
 *
 * Expects:
 * - $cascade (array) OR $cascade_mode string
 */

	$val = '';
	if (isset($cascade_mode)) {
	$val = trim((string) $cascade_mode);
	} elseif (isset($cascade) && is_array($cascade)) {
	$val = trim((string) ($cascade['mode'] ?? 'useDelay'));
	}

	if ($val === '') {
	$val = 'useDelay';
	}

	$options = [
	'useDelay' => 'Use delay',
	'stagger'  => 'Stagger children',
	'off'      => 'Off',
	];

?>
<div class="wp-inview-field">
  <div>
    <div class="wp-inview-field__label"><?php echo esc_html('Cascade mode'); ?></div>
    <p class="wp-inview-field__help">
      <?php echo esc_html('Controls how animation delays are applied across children.'); ?></p>
  </div>

  <div>
    <select name="<?php echo esc_attr('wp_inview_settings[animation][cascade][mode]'); ?>">
      <?php foreach ($options as $k => $label): ?>
      <option value="<?php echo esc_attr($k); ?>" <?php selected($val, $k); ?>>
        <?php echo esc_html($label); ?>
      </option>
      <?php endforeach; ?>
    </select>
  </div>
</div>