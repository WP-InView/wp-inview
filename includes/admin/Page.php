<?php
	// includes/admin/Page.php

	if (! defined('ABSPATH')) {
	exit;
	}

	final class SF_Anim_Admin_Page {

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
    	// register_setting() uses group: 'sf_anim'
    			// option key: 'sf_anim_settings'
    			settings_fields('sf_anim');
    			$logo = SF_ANIM_URL . 'assets/img/inview_logo.png';
    		?>

    <div class="sf-anim-admin" data-sf-anim-admin="1">
      <div class="sf-anim-admin__header">
        <h1 class="sf-anim-admin__title">SF Animation</h1> <img src="<?php echo esc_url($logo); ?>"
          alt="SF Animation logo" class="sf-anim-admin__logo" />
      </div>

      <nav class="sf-anim-admin__tabs">
        <?php foreach ($tabs as $key => $tab): ?>
        <?php
        	$url    = admin_url('options-general.php?page=' . $menu_slug . '&tab=' . $key);
        			$active = ($key === $current_tab) ? ' is-active' : '';
        		?>
        <a class="sf-anim-admin__tab<?php echo esc_attr($active); ?>" href="<?php echo esc_url($url); ?>">
          <?php echo esc_html($tab['label']); ?>
        </a>
        <?php endforeach; ?>
      </nav>

      <div class="sf-anim-admin__content">
        <?php
        	$render = $tabs[$current_tab]['render'];

        			if (is_callable($render)) {
        				call_user_func($render);
        			} else {
        				echo '<div class="notice notice-error"><p>Tab renderer not available.</p></div>';
        			}
        		?>

        <div class="sf-anim-admin__footer">
          <?php submit_button(__('Save changes'), 'sf-anim-admin__btn--save primary'); ?>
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
				'render' => (class_exists('SF_Anim_Admin_Tab_Animation') && method_exists('SF_Anim_Admin_Tab_Animation', 'render'))
					? [SF_Anim_Admin_Tab_Animation::class, 'render']
					: null,
			],
			'general'    => [
				'label'  => 'General',
				'render' => (class_exists('SF_Anim_Admin_Tab_General') && method_exists('SF_Anim_Admin_Tab_General', 'render'))
					? [SF_Anim_Admin_Tab_General::class, 'render']
					: null,
			],
			'transition' => [
				'label'  => 'Page transition',
				'render' => (class_exists('SF_Anim_Admin_Tab_Transition') && method_exists('SF_Anim_Admin_Tab_Transition', 'render'))
					? [SF_Anim_Admin_Tab_Transition::class, 'render']
					: null,
			],
		];
	}
}