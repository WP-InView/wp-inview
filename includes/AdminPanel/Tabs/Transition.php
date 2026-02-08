<?php
	if (! defined('ABSPATH')) {
	exit;
	}

	final class WP_InView_Admin_Tab_Transition {

	public static function render(): void {
		?>
<section class="wp-inview__section" id="wp-inview-transition">
  <div class="wp-inview__section-head">
    <div>
      <h2 class="wp-inview__h2">Page transition</h2>
      <p class="wp-inview__hint">This module will be implemented later. UI placeholder only.</p>
    </div>
  </div>

  <div class="wp-inview-empty">
    <div class="wp-inview-empty__title">Coming soon</div>
    <p class="wp-inview-empty__text">We will add page transition settings here after the animation module is finalized.
    </p>
  </div>
</section>
<?php
}
}