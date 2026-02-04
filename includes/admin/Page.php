<?php
	if (! defined('ABSPATH')) {
	exit;
	}

	final class SF_Anim_Admin_Page {

	public static function render(string $slug): void {
		$tab = self::current_tab();
		?>
<div class="wrap sf-anim-admin" data-sf-anim-admin="1">
  <div class="sf-anim__header">
    <div class="sf-anim__brand">
      <div class="sf-anim__logo">SF</div>
      <div class="sf-anim__title">
        <h1 class="sf-anim__h1">SF Animation</h1>
        <div class="sf-anim__subtitle">Global presets and editor sidebar overrides.</div>
      </div>
    </div>
    <div class="sf-anim__meta">
      <span class="sf-anim__pill">Version <?php echo esc_html(SF_ANIM_VERSION); ?></span>
    </div>
  </div>

  <nav class="nav-tab-wrapper">
    <a class="nav-tab <?php echo $tab === 'animation' ? 'nav-tab-active' : ''; ?>"
      href="<?php echo esc_url(self::tab_url($slug, 'animation')); ?>">Animation</a>
    <a class="nav-tab <?php echo $tab === 'general' ? 'nav-tab-active' : ''; ?>"
      href="<?php echo esc_url(self::tab_url($slug, 'general')); ?>">General</a>
    <a class="nav-tab <?php echo $tab === 'transition' ? 'nav-tab-active' : ''; ?>"
      href="<?php echo esc_url(self::tab_url($slug, 'transition')); ?>">Page transition</a>
  </nav>

  <form method="post" action="options.php">
    <?php settings_fields('sf_anim'); ?>

    <?php
    	if ($tab === 'transition') {
    				SF_Anim_Admin_Tab_Transition::render();
    			} elseif ($tab === 'general') {
    				SF_Anim_Admin_Tab_General::render();
    			} else {
    				SF_Anim_Admin_Tab_Animation::render();
    			}
    		?>

    <div class="sf-anim__savebar">
      <?php submit_button('Save changes', 'primary sf-anim__btn', 'submit', false); ?>
      <div class="sf-anim__savehelp">Saves global defaults for runtime and editor sidebar.</div>
    </div>
  </form>
</div>
<?php
	}

	private static function current_tab(): string {
		$tab = isset($_GET['tab']) ? sanitize_key($_GET['tab']) : 'animation';
		return in_array($tab, ['animation', 'general', 'transition'], true) ? $tab : 'animation';
	}

	private static function tab_url(string $slug, string $tab): string {
		return admin_url('options-general.php?page=' . $slug . '&tab=' . $tab);
	}
}