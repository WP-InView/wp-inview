<?php
	// includes/AdminPanel/Page/View.php

	declare (strict_types = 1);

	if (! defined('ABSPATH')) {
	exit;
	}

	/** @var array  $tabs */
	/** @var string $current_tab */
	/** @var string $menu_slug */

	$logo = trailingslashit(WP_INVIEW_URL) . 'assets/img/inview_logo.png';

	if (! is_array($tabs) || ! isset($tabs[$current_tab])) {
	if (class_exists('WP_InView_Debug')) {
		WP_InView_Debug::error('Admin view received invalid tabs/current_tab', [
			'current_tab' => $current_tab,
			'tabs_type'   => gettype($tabs),
		]);
	}
	$tabs        = is_array($tabs) ? $tabs : [];
	$current_tab = 'animation';
	}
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
          	$key_s  = sanitize_key((string) $key);
          	$label  = is_array($tab) ? (string) ($tab['label'] ?? '') : '';
          	$url    = admin_url('options-general.php?page=' . $menu_slug . '&tab=' . $key_s);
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
        			echo '<div class="notice notice-error"><p>Tab render failed.</p></div>';
        		}
        	} else {
        		if (class_exists('WP_InView_Debug')) {
        			WP_InView_Debug::warn('Tab renderer not available', [
        				'tab' => $current_tab,
        			]);
        		}
        		echo '<div class="notice notice-error"><p>Tab renderer not available.</p></div>';
        	}
        ?>

        <div class="wp-inview-admin__footer">
          <button type="submit" class="button button-primary wp-inview-admin__btn--save">
            <?php esc_html_e('Save changes'); ?>
          </button>
        </div>
      </div>
    </div>
  </form>
</div>