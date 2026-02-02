<?php
namespace SF_Anim;

if (!defined('ABSPATH')) exit;

final class Settings {
  public static function register(): void {
    add_action('admin_init', [self::class, 'register_settings']);
    add_action('admin_menu', [self::class, 'register_menu']);
  }

  public static function register_settings(): void {
    register_setting(
      'sf_anim_settings_group',
      Defaults::OPTION_KEY,
      [
        'type' => 'array',
        'sanitize_callback' => [self::class, 'sanitize'],
        'default' => Defaults::schema(),
      ]
    );
  }

  public static function register_menu(): void {
    add_options_page(
      'SF Animation',
      'SF Animation',
      'manage_options',
      'sf-animation',
      [self::class, 'render_page']
    );
  }

  public static function render_page(): void {
    if (!current_user_can('manage_options')) return;

    $settings = Defaults::get();
    $move = $settings['presets']['move'] ?? Defaults::schema()['presets']['move'];

    ?>
<div class="wrap">
  <h1>SF Animation</h1>
  <p>Global defaults for preset based animations.</p>

  <form method="post" action="options.php">
    <?php settings_fields('sf_anim_settings_group'); ?>

    <h2>Preset, Move</h2>
    <table class="form-table" role="presentation">
      <tr>
        <th scope="row">Enabled</th>
        <td>
          <label>
            <input type="checkbox" name="<?php echo esc_attr(Defaults::OPTION_KEY); ?>[presets][move][enabled]"
              value="1" <?php checked(!empty($move['enabled'])); ?> />
            Enable move preset globally
          </label>
        </td>
      </tr>

      <tr>
        <th scope="row">Direction</th>
        <td>
          <select name="<?php echo esc_attr(Defaults::OPTION_KEY); ?>[presets][move][direction]">
            <?php foreach (['up','down','left','right'] as $dir): ?>
            <option value="<?php echo esc_attr($dir); ?>" <?php selected($move['direction'] ?? 'up', $dir); ?>>
              <?php echo esc_html($dir); ?>
            </option>
            <?php endforeach; ?>
          </select>
        </td>
      </tr>

      <tr>
        <th scope="row">Distance (px)</th>
        <td>
          <input type="number" min="0" max="160"
            name="<?php echo esc_attr(Defaults::OPTION_KEY); ?>[presets][move][distance]"
            value="<?php echo esc_attr((int)($move['distance'] ?? 24)); ?>" />
        </td>
      </tr>

      <tr>
        <th scope="row">Opacity from</th>
        <td>
          <input type="number" min="0" max="1" step="0.05"
            name="<?php echo esc_attr(Defaults::OPTION_KEY); ?>[presets][move][opacityFrom]"
            value="<?php echo esc_attr((float)($move['opacityFrom'] ?? 0)); ?>" />
        </td>
      </tr>

      <tr>
        <th scope="row">Duration (ms)</th>
        <td>
          <input type="number" min="100" max="2000" step="10"
            name="<?php echo esc_attr(Defaults::OPTION_KEY); ?>[presets][move][duration]"
            value="<?php echo esc_attr((int)($move['duration'] ?? 650)); ?>" />
        </td>
      </tr>

      <tr>
        <th scope="row">Delay (ms)</th>
        <td>
          <input type="number" min="0" max="2000" step="10"
            name="<?php echo esc_attr(Defaults::OPTION_KEY); ?>[presets][move][delay]"
            value="<?php echo esc_attr((int)($move['delay'] ?? 0)); ?>" />
        </td>
      </tr>

      <tr>
        <th scope="row">Easing</th>
        <td>
          <input type="text" class="regular-text"
            name="<?php echo esc_attr(Defaults::OPTION_KEY); ?>[presets][move][easing]"
            value="<?php echo esc_attr((string)($move['easing'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)')); ?>" />
          <p class="description">CSS timing function string.</p>
        </td>
      </tr>

      <tr>
        <th scope="row">Once</th>
        <td>
          <label>
            <input type="checkbox" name="<?php echo esc_attr(Defaults::OPTION_KEY); ?>[presets][move][once]" value="1"
              <?php checked(!empty($move['once'])); ?> />
            Animate once per page load
          </label>
        </td>
      </tr>

      <tr>
        <th scope="row">Observer threshold</th>
        <td>
          <input type="number" min="0" max="1" step="0.05"
            name="<?php echo esc_attr(Defaults::OPTION_KEY); ?>[presets][move][threshold]"
            value="<?php echo esc_attr((float)($move['threshold'] ?? 0.15)); ?>" />
        </td>
      </tr>

      <tr>
        <th scope="row">Observer rootMargin</th>
        <td>
          <input type="text" class="regular-text"
            name="<?php echo esc_attr(Defaults::OPTION_KEY); ?>[presets][move][rootMargin]"
            value="<?php echo esc_attr((string)($move['rootMargin'] ?? '0px 0px -10% 0px')); ?>" />
        </td>
      </tr>
    </table>

    <?php submit_button('Save settings'); ?>
  </form>
</div>
<?php
  }

  public static function sanitize($input): array {
    $defaults = Defaults::schema();

    if (!is_array($input)) return $defaults;

    $out = $defaults;

    $move = $input['presets']['move'] ?? [];
    if (!is_array($move)) $move = [];

    $out['presets']['move']['enabled'] = !empty($move['enabled']);

    $dir = isset($move['direction']) ? (string)$move['direction'] : $defaults['presets']['move']['direction'];
    $out['presets']['move']['direction'] = in_array($dir, ['up','down','left','right'], true) ? $dir : $defaults['presets']['move']['direction'];

    $out['presets']['move']['distance'] = self::clamp_int($move['distance'] ?? $defaults['presets']['move']['distance'], 0, 160);
    $out['presets']['move']['opacityFrom'] = self::clamp_float($move['opacityFrom'] ?? $defaults['presets']['move']['opacityFrom'], 0, 1);

    $out['presets']['move']['duration'] = self::clamp_int($move['duration'] ?? $defaults['presets']['move']['duration'], 100, 2000);
    $out['presets']['move']['delay'] = self::clamp_int($move['delay'] ?? $defaults['presets']['move']['delay'], 0, 2000);

    $easing = isset($move['easing']) ? trim((string)$move['easing']) : $defaults['presets']['move']['easing'];
    $out['presets']['move']['easing'] = $easing !== '' ? $easing : $defaults['presets']['move']['easing'];

    $out['presets']['move']['once'] = !empty($move['once']);

    $out['presets']['move']['threshold'] = self::clamp_float($move['threshold'] ?? $defaults['presets']['move']['threshold'], 0, 1);

    $rootMargin = isset($move['rootMargin']) ? trim((string)$move['rootMargin']) : $defaults['presets']['move']['rootMargin'];
    $out['presets']['move']['rootMargin'] = $rootMargin !== '' ? $rootMargin : $defaults['presets']['move']['rootMargin'];

    return $out;
  }

  private static function clamp_int($value, int $min, int $max): int {
    $n = (int)$value;
    if ($n < $min) return $min;
    if ($n > $max) return $max;
    return $n;
  }

  private static function clamp_float($value, float $min, float $max): float {
    $n = (float)$value;
    if ($n < $min) return $min;
    if ($n > $max) return $max;
    return $n;
  }
}