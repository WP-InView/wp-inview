<?php
	if (! defined('ABSPATH')) {
	exit;
	}

	final class SF_Anim_Admin {

	public static function register(): void {
		add_action('admin_menu', [self::class, 'add_menu']);
	}

	public static function add_menu(): void {
		add_options_page(
			'SF Animation',
			'SF Animation',
			'manage_options',
			'sf-animation',
			[self::class, 'render_page']
		);
	}

	public static function render_page(): void {
		if (! current_user_can('manage_options')) {
			return;
		}

		$settings = SF_Anim_Settings::get();
		$defaults = SF_Anim_Defaults::schema();

		$anim = is_array($settings['animation'] ?? null) ? $settings['animation'] : $defaults['animation'];
		$move = is_array($anim['presets']['move'] ?? null) ? $anim['presets']['move'] : $defaults['animation']['presets']['move'];

		$pt = is_array($settings['pageTransition'] ?? null) ? $settings['pageTransition'] : $defaults['pageTransition'];

		$option_key = SF_Anim_Settings::OPTION_KEY;
		?>
<div class="wrap">
  <h1>SF Animation</h1>
  <p>Global defaults for presets. These values are used when blocks use global settings.</p>

  <form method="post" action="options.php">
    <?php settings_fields(SF_Anim_Settings::GROUP_KEY); ?>

    <h2>Animation preset, Move</h2>
    <table class="form-table" role="presentation">

      <tr>
        <th scope="row">Enabled</th>
        <td>
          <input type="hidden" name="<?php echo esc_attr($option_key); ?>[animation][presets][move][enabled]"
            value="0" />
          <label>
            <input type="checkbox" name="<?php echo esc_attr($option_key); ?>[animation][presets][move][enabled]"
              value="1" <?php checked(! empty($move['enabled'])); ?> />
            Enable preset
          </label>
        </td>
      </tr>

      <tr>
        <th scope="row">Direction</th>
        <td>
          <select name="<?php echo esc_attr($option_key); ?>[animation][presets][move][direction]">
            <?php foreach (['up', 'down', 'left', 'right'] as $dir): ?>
            <option value="<?php echo esc_attr($dir); ?>" <?php selected(($move['direction'] ?? 'up'), $dir); ?>>
              <?php echo esc_html($dir); ?>
            </option>
            <?php endforeach; ?>
          </select>
        </td>
      </tr>

      <tr>
        <th scope="row">Distance (px)</th>
        <td>
          <input type="number" min="0" max="200" step="1"
            name="<?php echo esc_attr($option_key); ?>[animation][presets][move][distance]"
            value="<?php echo esc_attr((int) ($move['distance'] ?? 24)); ?>" />
        </td>
      </tr>

      <tr>
        <th scope="row">Opacity from</th>
        <td>
          <input type="number" min="0" max="1" step="0.05"
            name="<?php echo esc_attr($option_key); ?>[animation][presets][move][opacityFrom]"
            value="<?php echo esc_attr((float) ($move['opacityFrom'] ?? 0)); ?>" />
        </td>
      </tr>

      <tr>
        <th scope="row">Duration (ms)</th>
        <td>
          <input type="number" min="100" max="5000" step="10"
            name="<?php echo esc_attr($option_key); ?>[animation][presets][move][duration]"
            value="<?php echo esc_attr((int) ($move['duration'] ?? 650)); ?>" />
        </td>
      </tr>

      <tr>
        <th scope="row">Delay (ms)</th>
        <td>
          <input type="number" min="0" max="5000" step="10"
            name="<?php echo esc_attr($option_key); ?>[animation][presets][move][delay]"
            value="<?php echo esc_attr((int) ($move['delay'] ?? 0)); ?>" />
        </td>
      </tr>

      <tr>
        <th scope="row">Easing</th>
        <td>
          <input type="text" class="regular-text"
            name="<?php echo esc_attr($option_key); ?>[animation][presets][move][easing]"
            value="<?php echo esc_attr((string) ($move['easing'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)')); ?>" />
          <p class="description">Any valid CSS timing function string.</p>
        </td>
      </tr>

      <tr>
        <th scope="row">Once</th>
        <td>
          <input type="hidden" name="<?php echo esc_attr($option_key); ?>[animation][presets][move][once]" value="0" />
          <label>
            <input type="checkbox" name="<?php echo esc_attr($option_key); ?>[animation][presets][move][once]" value="1"
              <?php checked(! empty($move['once'])); ?> />
            Animate once per page load
          </label>
        </td>
      </tr>

      <tr>
        <th scope="row">Observer threshold</th>
        <td>
          <input type="number" min="0" max="1" step="0.05"
            name="<?php echo esc_attr($option_key); ?>[animation][presets][move][threshold]"
            value="<?php echo esc_attr((float) ($move['threshold'] ?? 0.15)); ?>" />
        </td>
      </tr>

      <tr>
        <th scope="row">Observer rootMargin</th>
        <td>
          <input type="text" class="regular-text"
            name="<?php echo esc_attr($option_key); ?>[animation][presets][move][rootMargin]"
            value="<?php echo esc_attr((string) ($move['rootMargin'] ?? '0px 0px -10% 0px')); ?>" />
        </td>
      </tr>
    </table>

    <hr />

    <h2>Page transition</h2>
    <p>Reserved for future major feature. Saved now, not active yet.</p>
    <table class="form-table" role="presentation">
      <tr>
        <th scope="row">Enabled</th>
        <td>
          <input type="hidden" name="<?php echo esc_attr($option_key); ?>[pageTransition][enabled]" value="0" />
          <label>
            <input type="checkbox" name="<?php echo esc_attr($option_key); ?>[pageTransition][enabled]" value="1"
              <?php checked(! empty($pt['enabled'])); ?> />
            Enable page transition
          </label>
        </td>
      </tr>

      <tr>
        <th scope="row">Variant</th>
        <td>
          <select name="<?php echo esc_attr($option_key); ?>[pageTransition][variant]">
            <?php foreach (['fade', 'fade-up', 'fade-down'] as $v): ?>
            <option value="<?php echo esc_attr($v); ?>" <?php selected(($pt['variant'] ?? 'fade'), $v); ?>>
              <?php echo esc_html($v); ?>
            </option>
            <?php endforeach; ?>
          </select>
        </td>
      </tr>

      <tr>
        <th scope="row">Duration (ms)</th>
        <td>
          <input type="number" min="100" max="5000" step="10"
            name="<?php echo esc_attr($option_key); ?>[pageTransition][duration]"
            value="<?php echo esc_attr((int) ($pt['duration'] ?? 450)); ?>" />
        </td>
      </tr>

      <tr>
        <th scope="row">Easing</th>
        <td>
          <input type="text" class="regular-text" name="<?php echo esc_attr($option_key); ?>[pageTransition][easing]"
            value="<?php echo esc_attr((string) ($pt['easing'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)')); ?>" />
        </td>
      </tr>
    </table>

    <?php submit_button('Save settings'); ?>
  </form>
</div>
<?php
}
}