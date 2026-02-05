<?php
	// includes/admin/Page.php

	if (! defined('ABSPATH')) {
	exit;
	}

	final class WP_InView_Admin_Page {

	public static function render(string $menu_slug): void {
		$tabs = self::get_tabs();

		$current_tab = isset($_GET['tab']) ? sanitize_key((string) $_GET['tab']) : 'animation';
		if (! isset($tabs[$current_tab])) {
			$current_tab = 'animation';
		}
		?>
<div class="wrap">
  <form method="post" action="options.php">
    <?php
    	// register_setting() uses group: 'wp_inview'
    			// option key: 'wp_inview_settings'
    			settings_fields('wp_inview');
    			$logo = WP_INVIEW_URL . 'assets/img/inview_logo.png';
    		?>

    <div class="wp-inview-admin" data-wp-inview-admin="1">
      <div>

      </div>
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
<?php
	}

	private static function get_tabs(): array {
		return [
			'animation'  => [
				'label'  => 'Animation',
				'render' => (class_exists('WP_InView_Admin_Tab_Animation') && method_exists('WP_InView_Admin_Tab_Animation', 'render'))
					? [WP_InView_Admin_Tab_Animation::class, 'render']
					: null,
			],
			'general'    => [
				'label'  => 'General',
				'render' => (class_exists('WP_InView_Admin_Tab_General') && method_exists('WP_InView_Admin_Tab_General', 'render'))
					? [WP_InView_Admin_Tab_General::class, 'render']
					: null,
			],
			'transition' => [
				'label'  => 'Page transition',
				'render' => (class_exists('WP_InView_Admin_Tab_Transition') && method_exists('WP_InView_Admin_Tab_Transition', 'render'))
					? [WP_InView_Admin_Tab_Transition::class, 'render']
					: null,
			],
		];
	}
}