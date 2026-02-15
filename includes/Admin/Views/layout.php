<?php
	// includes/Admin/Views/layout.php

	declare (strict_types = 1);

	if (! defined('ABSPATH')) {
	exit;
	}

	/** @var array  $tabs */
	/** @var string $current_tab */
	/** @var string $menu_slug */

	$logo = WP_InView_Helpers::url('assets/img/inview_logo.png');

?>
<div class="wrap">
  <form method="post" action="options.php" data-wp-inview-form="1">
    <?php settings_fields('wp_inview'); ?>

    <div class="wp-inview-admin" data-wp-inview-admin="1">
      <div class="wp-inview-admin__header">
        <div class="wp-inview-admin__header__brand">
          <img src="<?php echo esc_url($logo); ?>" alt="WP InView logo" class="wp-inview-admin__logo" />
        </div>

        <nav class="wp-inview-admin__tabs">
          <?php foreach ($tabs as $key => $tab): ?>
          <?php
          	$key_s = sanitize_key((string) $key);
          	$label = is_array($tab) ? (string) ($tab['label'] ?? '') : '';

          	// FIX #6: Add nonce to tab URLs
          	$base_url = admin_url('options-general.php');
          	$url      = add_query_arg([
          		'page' => $menu_slug,
          		'tab'  => $key_s,
          	], $base_url);

          	// Optional: Add nonce for extra security
          	$url = wp_nonce_url($url, 'wp_inview_tab_' . $key_s);

          	$active = ($key_s === $current_tab) ? ' is-active' : '';
          ?>
          <a class="wp-inview-admin__tab<?php echo esc_attr($active); ?>" href="<?php echo esc_url($url); ?>">
            <?php echo esc_html($label); ?>
          </a>
          <?php endforeach; ?>
        </nav>
      </div>

      <h1 class="wp-inview-admin__main-title">WP InView</h1>

      <div class="wp-inview-admin__content">
        <?php
        	$render = $tabs[$current_tab]['render'] ?? null;

        	if (is_callable($render)) {
        		try {
        			call_user_func($render);
        		} catch (\Throwable $e) {
        			if (class_exists('WP_InView_Debug')) {
        				WP_InView_Debug::error('Admin tab render failed', [
        					'tab'     => $current_tab,
        					'message' => $e->getMessage(),
        				]);
        			}
        			echo '<div class="notice notice-error"><p>' . esc_html__('Tab render failed.', 'wp-inview') . '</p></div>';
        		}
        	} else {
        		echo '<div class="notice notice-error"><p>' . esc_html__('Tab renderer not available.', 'wp-inview') . '</p></div>';
        	}

        ?>
      </div>
      <div class="wp-inview-admin__footer">
        <button type="submit" class="button button-primary wp-inview-admin__btn--save">
          <?php echo esc_html__('Save changes', 'wp-inview'); ?>
        </button>
      </div>
    </div>
  </form>
</div>