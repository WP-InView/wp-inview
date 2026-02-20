<?php
	// includes/Admin/Tabs/Settings.php

	declare (strict_types = 1);

	if (! defined('ABSPATH')) {
	exit;
	}

	final class WP_InView_Admin_Tab_Settings {

	private const TAB_KEY    = 'settings';
	private const PAGE_SLUG  = 'wp-inview';
	private const OPTION_KEY = 'wp_inview_settings';

	private const ACTION_RESET       = 'wp_inview_reset_settings';
	private const NONCE_ACTION_RESET = 'wp_inview_reset_settings';

	public static function key(): string {
		return self::TAB_KEY;
	}

	public static function label(): string {
		return __('Settings', 'wp-inview');
	}

	public static function register(): void {
		add_action('admin_post_' . self::ACTION_RESET, [self::class, 'handle_reset']);
	}

	public static function render(): void {
		$settings = get_option(self::OPTION_KEY, []);
		$lang     = is_array($settings) ? ($settings['ui']['language'] ?? 'auto') : 'auto';

		?>
<div class="sf-anim-admin__panel">
  <h2><?php echo esc_html__('Settings', 'wp-inview'); ?></h2>

  <table class="form-table" role="presentation">
    <tr>
      <th scope="row"><?php echo esc_html__('UI language', 'wp-inview'); ?></th>
      <td>
        <select name="<?php echo esc_attr(self::OPTION_KEY . '[ui][language]'); ?>" disabled>
          <option value="auto" <?php selected($lang, 'auto'); ?>>
            <?php echo esc_html__('Auto (WordPress)', 'wp-inview'); ?>
          </option>
          <option value="en" <?php selected($lang, 'en'); ?>>English</option>
          <option value="pl" <?php selected($lang, 'pl'); ?>>Polski</option>
        </select>

        <p class="description">
          <?php echo esc_html__('Placeholder. Language switching will be added later.', 'wp-inview'); ?>
        </p>
      </td>
    </tr>

    <tr>
      <th scope="row"><?php echo esc_html__('Reset settings', 'wp-inview'); ?></th>
      <td>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
          <?php wp_nonce_field(self::NONCE_ACTION_RESET); ?>
          <input type="hidden" name="action" value="<?php echo esc_attr(self::ACTION_RESET); ?>">

          <button type="submit" class="button button-secondary">
            <?php echo esc_html__('Restore default settings', 'wp-inview'); ?>
          </button>

          <p class="description">
            <?php echo esc_html__('Resets plugin settings to defaults. This cannot be undone.', 'wp-inview'); ?>
          </p>
        </form>
      </td>
    </tr>
  </table>
</div>
<?php
	}

	public static function handle_reset(): void {
		if (! current_user_can('manage_options')) {
			wp_die(esc_html__('Forbidden', 'wp-inview'));
		}

		check_admin_referer(self::NONCE_ACTION_RESET);

		$defaults = self::defaults_payload();
		update_option(self::OPTION_KEY, $defaults);

		$url = add_query_arg(
			[
				'page'  => self::PAGE_SLUG,
				'tab'   => self::TAB_KEY,
				'reset' => '1',
			],
			admin_url('options-general.php')
		);

		wp_safe_redirect($url);
		exit;
	}

	private static function defaults_payload(): array {
		// Docelowo podepniesz tu swoje realne Defaults lub Normalize.
		return [
			'ui' => [
				'language' => 'auto',
			],
		];
	}
}