<?php
	if (! defined('ABSPATH')) {
	exit;
	}

	/** @var array  $tabs */
	/** @var string $current_tab */
	/** @var string $menu_slug */
?>
<div class="wrap">
  <form method="post" action="options.php">
    <?php
    	settings_fields('wp_inview');
    	$logo = WP_INVIEW_URL . 'assets/img/inview_logo.png';
    ?>

    <div class="wp-inview-admin" data-wp-inview-admin="1">
      <div></div>

      <div class="wp-inview-admin__header">
        <div class="wp-inview-admin__header__brand">
          <img src="<?php echo esc_url($logo); ?>" alt="WP InView logo" class="wp-inview-admin__logo" />
        </div>

        <nav class="wp-inview-admin__tabs">
          <?php foreach ($tabs as $key => $tab): ?>
          <?php
          	$url    = admin_url('options-general.php?page=' . $menu_slug . '&tab=' . $key);
          	$active = ($key === $current_tab) ? ' is-active' : '';
          ?>
          <a class="wp-inview-admin__tab<?php echo esc_attr($active); ?>" href="<?php echo esc_url($url); ?>">
            <?php echo esc_html($tab['label']); ?>
          </a>
          <?php endforeach; ?>
        </nav>
      </div>

      <h1 class="wp-inview-admin__main-title">WP InView</h1>

      <div class="wp-inview-admin__content">
        <?php
        	$render = $tabs[$current_tab]['render'];

        	if (is_callable($render)) {
        		call_user_func($render);
        	} else {
        		echo '<div class="notice notice-error"><p>Tab renderer not available.</p></div>';
        	}
        ?>

        <div class="wp-inview-admin__footer">
          <?php submit_button(__('Save changes'), 'wp-inview-admin__btn--save primary'); ?>
        </div>
      </div>
    </div>
  </form>
</div>