<?php
	// includes/admin/Tabs/General.php

	declare (strict_types = 1);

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

	private static function ui_anim(): array {
		$ui = WP_InView_Schema::ui_schema();
		return is_array($ui['animation'] ?? null) ? $ui['animation'] : [];
	}

	private static function cascade_ui_fields(): array {
		$anim    = self::ui_anim();
		$cascade = is_array($anim['cascade'] ?? null) ? $anim['cascade'] : [];
		$fields  = $cascade['fields'] ?? [];
		return is_array($fields) ? $fields : [];
	}

	private static function cascade_val(array $cascade, string $key, $fallback) {
		if (array_key_exists($key, $cascade)) {
			return $cascade[$key];
		}
		return $fallback;
	}

	private static function ui_field(array $fields, string $key): array {
		$f = $fields[$key] ?? [];
		return is_array($f) ? $f : [];
	}

	private static function num_attr(array $ui, string $k, $fallback): string {
		if (! isset($ui[$k])) {
			return esc_attr((string) $fallback);
		}
		return esc_attr((string) $ui[$k]);
	}

	public static function render(): void {
		$settings = WP_InView_Settings::get();

		$cascade   = is_array($settings['animation']['cascade'] ?? null) ? $settings['animation']['cascade'] : [];
		$ui_fields = self::cascade_ui_fields();

		$selector = (string) self::cascade_val($cascade, 'selector', '> *');
		$limit    = (int) self::cascade_val($cascade, 'limit', 12);
		$mode     = (string) self::cascade_val($cascade, 'mode', 'useDelay');
		$step     = (int) self::cascade_val($cascade, 'step', 120);

		$ui_selector = self::ui_field($ui_fields, 'selector');
		$ui_limit    = self::ui_field($ui_fields, 'limit');
		$ui_mode     = self::ui_field($ui_fields, 'mode');
		$ui_step     = self::ui_field($ui_fields, 'step');

		$selector_placeholder = (string) (($ui_selector['example'] ?? null) ?: '> *');

		// allowed modes from schema if present, otherwise fallback
		$modes = $ui_mode['allowed'] ?? null;
		if (! is_array($modes) || ! $modes) {
			$modes = ['useDelay', 'fixed'];
		}
		$mode_labels = [
			'useDelay' => 'Use block delay',
			'fixed'    => 'Fixed step',
		];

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
          min="<?php echo self::num_attr($ui_limit, 'min', 1); ?>"
          max="<?php echo self::num_attr($ui_limit, 'max', 200); ?>"
          step="<?php echo self::num_attr($ui_limit, 'step', 1); ?>" value="<?php echo esc_attr((string) $limit); ?>" />
      </div>
    </div>

    <div class="wp-inview-field">
      <div>
        <div class="wp-inview-field__label">Step mode</div>
        <p class="wp-inview-field__help">Use the block delay as step, or set a fixed step value.</p>
      </div>
      <div>
        <select name="wp_inview_settings[animation][cascade][mode]">
          <?php foreach ($modes as $m): ?>
          <?php
          	$m     = (string) $m;
          			$label = $mode_labels[$m] ?? $m;
          		?>
          <option value="<?php echo esc_attr($m); ?>" <?php selected($mode, $m); ?>>
            <?php echo esc_html($label); ?>
          </option>
          <?php endforeach; ?>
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
          min="<?php echo self::num_attr($ui_step, 'min', 0); ?>"
          max="<?php echo self::num_attr($ui_step, 'max', 2000); ?>"
          step="<?php echo self::num_attr($ui_step, 'step', 10); ?>" value="<?php echo esc_attr((string) $step); ?>" />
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