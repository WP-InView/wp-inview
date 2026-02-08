<?php
	// includes/admin/Tabs/General.php

	if (! defined('ABSPATH')) {
	exit;
	}

	final class WP_InView_Admin_Tab_General {

	public static function key(): string {
		return 'general';
	}

	public static function label(): string {
		return 'General';
	}

	public static function render(): void {
		$settings = WP_InView_Settings::get();
		$ui       = WP_InView_Schema::ui_schema();

		$cascade    = is_array($settings['animation']['cascade'] ?? null) ? $settings['animation']['cascade'] : [];
		$cascade_ui = $ui['animation']['cascade']['fields'] ?? [];

		$selector = isset($cascade['selector']) ? (string) $cascade['selector'] : '> *';
		$limit    = isset($cascade['limit']) ? (int) $cascade['limit'] : 12;
		$mode     = isset($cascade['mode']) ? (string) $cascade['mode'] : 'useDelay';
		$step     = isset($cascade['step']) ? (int) $cascade['step'] : 120;

		$limit_min  = (int) ($cascade_ui['limit']['min'] ?? 1);
		$limit_max  = (int) ($cascade_ui['limit']['max'] ?? 200);
		$limit_step = (int) ($cascade_ui['limit']['step'] ?? 1);

		$step_min  = (int) ($cascade_ui['step']['min'] ?? 0);
		$step_max  = (int) ($cascade_ui['step']['max'] ?? 2000);
		$step_step = (int) ($cascade_ui['step']['step'] ?? 10);

		$selector_placeholder = (string) (($cascade_ui['selector']['example'] ?? null) ?: '> *');
		?>
<div class="wp-inview-card-wrap">
  <div class="wp-inview-card">


    <div>
      <h2 class="wp-inview-card__title">Cascade</h2>
      <p class="wp-inview-card__desc">
        Cascade staggers child animations. Enable Cascade per-block in the sidebar, global settings define which
        children are affected.
      </p>
    </div>
  </div>

  <div class="wp-inview-row">

    <div class="wp-inview-field">
      <div>
        <div class="wp-inview-field__label">Child selector</div>
        <p class="wp-inview-field__help">
          Choose which child elements should animate. <code>*</code> animates every child element. Example:
          <code>li</code> animates only list items.
        </p>
      </div>
      <div>
        <input name="wp_inview_settings[animation][cascade][selector]" type="text"
          value="<?php echo esc_attr($selector); ?>" placeholder="<?php echo esc_attr($selector_placeholder); ?>" />
      </div>
    </div>

    <div class="wp-inview-field">
      <div>
        <div class="wp-inview-field__label">Limit</div>
        <p class="wp-inview-field__help">Maximum number of children to animate.</p>
      </div>
      <div>
        <input name="wp_inview_settings[animation][cascade][limit]" type="number"
          min="<?php echo esc_attr((string) $limit_min); ?>" max="<?php echo esc_attr((string) $limit_max); ?>"
          step="<?php echo esc_attr((string) $limit_step); ?>" value="<?php echo esc_attr((string) $limit); ?>" />
      </div>
    </div>

    <div class="wp-inview-field">
      <div>
        <div class="wp-inview-field__label">Step mode</div>
        <p class="wp-inview-field__help">Use the block delay as step, or set a fixed step value.</p>
      </div>
      <div>
        <select name="wp_inview_settings[animation][cascade][mode]">
          <option value="useDelay" <?php selected($mode, 'useDelay'); ?>>Use block delay</option>
          <option value="fixed" <?php selected($mode, 'fixed'); ?>>Fixed step</option>
        </select>
      </div>
    </div>

    <div class="wp-inview-field">
      <div>
        <div class="wp-inview-field__label">Fixed step</div>
        <p class="wp-inview-field__help">Used only when Step mode is Fixed.</p>
      </div>
      <div>
        <input name="wp_inview_settings[animation][cascade][step]" type="number"
          min="<?php echo esc_attr((string) $step_min); ?>" max="<?php echo esc_attr((string) $step_max); ?>"
          step="<?php echo esc_attr((string) $step_step); ?>" value="<?php echo esc_attr((string) $step); ?>" />
      </div>
    </div>

  </div>
</div>
<?php
	$reset_url = wp_nonce_url(
			admin_url('admin-post.php?action=wp_inview_reset'),
			'wp_inview_reset',
			'_wpnonce_wp_inview_reset'
		);
		?>
<p><a href="<?php echo esc_url($reset_url); ?>">Reset settings to defaults</a></p>

<?php
}
}