<?php
	// includes/Admin.php

	if (! defined('ABSPATH')) {
	exit;
	}

	final class SF_Anim_Admin {

	private const SLUG = 'sf-animation';

	public static function register(): void {
		add_action('admin_menu', [self::class, 'add_menu']);
		add_action('admin_enqueue_scripts', [self::class, 'enqueue_assets']);
	}

	public static function add_menu(): void {
		add_options_page(
			'SF Animation',
			'SF Animation',
			'manage_options',
			self::SLUG,
			[self::class, 'render_page']
		);
	}

	public static function enqueue_assets(string $hook): void {
		if ($hook !== 'settings_page_' . self::SLUG) {
			return;
		}

		$css_rel = 'assets/css/admin/panel.css';
		if (! SF_Anim_Helpers::file_exists($css_rel)) {
			return;
		}

		wp_enqueue_style(
			'sf-anim-admin',
			SF_Anim_Helpers::url($css_rel),
			[],
			filemtime(SF_Anim_Helpers::path($css_rel))
		);
	}

	private static function current_tab(): string {
		$tab = isset($_GET['tab']) ? sanitize_key($_GET['tab']) : 'animation';
		return in_array($tab, ['animation', 'page-transition'], true) ? $tab : 'animation';
	}

	private static function tab_url(string $tab): string {
		return admin_url('options-general.php?page=' . self::SLUG . '&tab=' . $tab);
	}

	public static function render_page(): void {
		if (! current_user_can('manage_options')) {
			return;
		}

		$tab      = self::current_tab();
		$settings = SF_Anim_Settings::get();
		$defaults = SF_Anim_Defaults::schema();

		$option_key = SF_Anim_Settings::OPTION_KEY;

		$animation = is_array($settings['animation'] ?? null) ? $settings['animation'] : $defaults['animation'];

		$move = is_array($animation['presets']['move'] ?? null) ? $animation['presets']['move'] : $defaults['animation']['presets']['move'];
		$fade = is_array($animation['presets']['fade'] ?? null) ? $animation['presets']['fade'] : $defaults['animation']['presets']['fade'];

		$pt = is_array($settings['pageTransition'] ?? null) ? $settings['pageTransition'] : $defaults['pageTransition'];
		?>
<div class="wrap sf-anim-admin">
  <div class="sf-anim-admin__header">
    <h1 class="sf-anim-admin__title">SF Animation</h1>
    <p class="sf-anim-admin__subtitle">Global defaults and system settings.</p>
  </div>

  <nav class="nav-tab-wrapper sf-anim-admin__tabs" aria-label="SF Animation settings tabs">
    <a class="nav-tab <?php echo $tab === 'animation' ? 'nav-tab-active' : ''; ?>"
      href="<?php echo esc_url(self::tab_url('animation')); ?>">Animations</a>
    <a class="nav-tab <?php echo $tab === 'page-transition' ? 'nav-tab-active' : ''; ?>"
      href="<?php echo esc_url(self::tab_url('page-transition')); ?>">Page transition</a>
  </nav>

  <form method="post" action="options.php" class="sf-anim-admin__form">
    <?php settings_fields(SF_Anim_Settings::GROUP_KEY); ?>

    <?php if ($tab === 'animation'): ?>
    <div class="sf-anim-admin__grid">

      <section class="sf-anim-card">
        <div class="sf-anim-card__head">
          <h2 class="sf-anim-card__title">Preset, Move</h2>
          <p class="sf-anim-card__desc">Defaults used when blocks choose global settings.</p>
        </div>

        <div class="sf-anim-card__body">

          <div class="sf-anim-field sf-anim-field--toggle">
            <div class="sf-anim-field__label">
              <strong>Enabled</strong>
              <span class="sf-anim-field__help">Turn the preset on or off globally.</span>
            </div>
            <div class="sf-anim-field__control">
              <input type="hidden" name="<?php echo esc_attr($option_key); ?>[animation][presets][move][enabled]"
                value="0" />
              <label class="sf-anim-switch">
                <input type="checkbox" name="<?php echo esc_attr($option_key); ?>[animation][presets][move][enabled]"
                  value="1" <?php checked(! empty($move['enabled'])); ?> />
                <span class="sf-anim-switch__track" aria-hidden="true"></span>
                <span class="sf-anim-switch__thumb" aria-hidden="true"></span>
              </label>
            </div>
          </div>

          <div class="sf-anim-row">
            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-move-direction">
                Direction
                <span class="sf-anim-field__help">Where the element comes from.</span>
              </label>
              <select class="sf-anim-input" id="sf-anim-move-direction"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][move][direction]">
                <?php foreach (['up', 'down', 'left', 'right'] as $dir): ?>
                <option value="<?php echo esc_attr($dir); ?>" <?php selected(($move['direction'] ?? 'up'), $dir); ?>>
                  <?php echo esc_html($dir); ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-move-distance">
                Distance
                <span class="sf-anim-field__help">How far the element moves, in pixels.</span>
              </label>
              <input class="sf-anim-input" id="sf-anim-move-distance" type="number" min="0" max="200" step="1"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][move][distance]"
                value="<?php echo esc_attr((int) ($move['distance'] ?? 24)); ?>" />
            </div>
          </div>

          <div class="sf-anim-row">
            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-move-duration">
                Duration
                <span class="sf-anim-field__help">In milliseconds, typical range 200 to 1200.</span>
              </label>
              <input class="sf-anim-input" id="sf-anim-move-duration" type="number" min="50" max="5000" step="10"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][move][duration]"
                value="<?php echo esc_attr((int) ($move['duration'] ?? 650)); ?>" />
            </div>

            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-move-delay">
                Delay
                <span class="sf-anim-field__help">In milliseconds, typical range 0 to 400.</span>
              </label>
              <input class="sf-anim-input" id="sf-anim-move-delay" type="number" min="0" max="5000" step="10"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][move][delay]"
                value="<?php echo esc_attr((int) ($move['delay'] ?? 0)); ?>" />
            </div>
          </div>

          <div class="sf-anim-row">
            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-move-opacity">
                Opacity from
                <span class="sf-anim-field__help">Start opacity, from 0 to 1.</span>
              </label>
              <input class="sf-anim-input" id="sf-anim-move-opacity" type="number" min="0" max="1" step="0.05"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][move][opacityFrom]"
                value="<?php echo esc_attr((float) ($move['opacityFrom'] ?? 0)); ?>" />
            </div>

            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-move-easing">
                Easing
                <span class="sf-anim-field__help">CSS timing function.</span>
              </label>
              <input class="sf-anim-input" id="sf-anim-move-easing" type="text"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][move][easing]"
                value="<?php echo esc_attr((string) ($move['easing'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)')); ?>" />
            </div>
          </div>

          <div class="sf-anim-field sf-anim-field--toggle">
            <div class="sf-anim-field__label">
              <strong>Animate once</strong>
              <span class="sf-anim-field__help">If enabled, animation will not repeat when re-entering viewport.</span>
            </div>
            <div class="sf-anim-field__control">
              <input type="hidden" name="<?php echo esc_attr($option_key); ?>[animation][presets][move][once]"
                value="0" />
              <label class="sf-anim-switch">
                <input type="checkbox" name="<?php echo esc_attr($option_key); ?>[animation][presets][move][once]"
                  value="1" <?php checked(! empty($move['once'])); ?> />
                <span class="sf-anim-switch__track" aria-hidden="true"></span>
                <span class="sf-anim-switch__thumb" aria-hidden="true"></span>
              </label>
            </div>
          </div>

          <div class="sf-anim-row">
            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-move-threshold">
                Trigger sensitivity
                <span class="sf-anim-field__help">Lower triggers earlier, higher triggers later.</span>
              </label>
              <input class="sf-anim-input" id="sf-anim-move-threshold" type="number" min="0" max="1" step="0.05"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][move][threshold]"
                value="<?php echo esc_attr((float) ($move['threshold'] ?? 0.15)); ?>" />
            </div>

            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-move-rootmargin">
                Trigger offset
                <span class="sf-anim-field__help">Use negative bottom to trigger slightly before reaching viewport
                  bottom.</span>
              </label>
              <input class="sf-anim-input" id="sf-anim-move-rootmargin" type="text"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][move][rootMargin]"
                value="<?php echo esc_attr((string) ($move['rootMargin'] ?? '0px 0px -10% 0px')); ?>" />
            </div>
          </div>

        </div>
      </section>

      <section class="sf-anim-card">
        <div class="sf-anim-card__head">
          <h2 class="sf-anim-card__title">Preset, Fade</h2>
          <p class="sf-anim-card__desc">Simple fade-in defaults when blocks choose global settings.</p>
        </div>

        <div class="sf-anim-card__body">

          <div class="sf-anim-field sf-anim-field--toggle">
            <div class="sf-anim-field__label">
              <strong>Enabled</strong>
              <span class="sf-anim-field__help">Turn the preset on or off globally.</span>
            </div>
            <div class="sf-anim-field__control">
              <input type="hidden" name="<?php echo esc_attr($option_key); ?>[animation][presets][fade][enabled]"
                value="0" />
              <label class="sf-anim-switch">
                <input type="checkbox" name="<?php echo esc_attr($option_key); ?>[animation][presets][fade][enabled]"
                  value="1" <?php checked(! empty($fade['enabled'])); ?> />
                <span class="sf-anim-switch__track" aria-hidden="true"></span>
                <span class="sf-anim-switch__thumb" aria-hidden="true"></span>
              </label>
            </div>
          </div>

          <div class="sf-anim-row">
            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-fade-opacity">
                Opacity from
                <span class="sf-anim-field__help">Start opacity, from 0 to 1.</span>
              </label>
              <input class="sf-anim-input" id="sf-anim-fade-opacity" type="number" min="0" max="1" step="0.05"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][fade][opacityFrom]"
                value="<?php echo esc_attr((float) ($fade['opacityFrom'] ?? 0)); ?>" />
            </div>

            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-fade-easing">
                Easing
                <span class="sf-anim-field__help">CSS timing function.</span>
              </label>
              <input class="sf-anim-input" id="sf-anim-fade-easing" type="text"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][fade][easing]"
                value="<?php echo esc_attr((string) ($fade['easing'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)')); ?>" />
            </div>
          </div>

          <div class="sf-anim-row">
            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-fade-duration">
                Duration
                <span class="sf-anim-field__help">In milliseconds, typical range 200 to 1200.</span>
              </label>
              <input class="sf-anim-input" id="sf-anim-fade-duration" type="number" min="50" max="5000" step="10"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][fade][duration]"
                value="<?php echo esc_attr((int) ($fade['duration'] ?? 650)); ?>" />
            </div>

            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-fade-delay">
                Delay
                <span class="sf-anim-field__help">In milliseconds, typical range 0 to 400.</span>
              </label>
              <input class="sf-anim-input" id="sf-anim-fade-delay" type="number" min="0" max="5000" step="10"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][fade][delay]"
                value="<?php echo esc_attr((int) ($fade['delay'] ?? 0)); ?>" />
            </div>
          </div>

          <div class="sf-anim-field sf-anim-field--toggle">
            <div class="sf-anim-field__label">
              <strong>Animate once</strong>
              <span class="sf-anim-field__help">If enabled, animation will not repeat when re-entering viewport.</span>
            </div>
            <div class="sf-anim-field__control">
              <input type="hidden" name="<?php echo esc_attr($option_key); ?>[animation][presets][fade][once]"
                value="0" />
              <label class="sf-anim-switch">
                <input type="checkbox" name="<?php echo esc_attr($option_key); ?>[animation][presets][fade][once]"
                  value="1" <?php checked(! empty($fade['once'])); ?> />
                <span class="sf-anim-switch__track" aria-hidden="true"></span>
                <span class="sf-anim-switch__thumb" aria-hidden="true"></span>
              </label>
            </div>
          </div>

          <div class="sf-anim-row">
            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-fade-threshold">
                Trigger sensitivity
                <span class="sf-anim-field__help">Lower triggers earlier, higher triggers later.</span>
              </label>
              <input class="sf-anim-input" id="sf-anim-fade-threshold" type="number" min="0" max="1" step="0.05"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][fade][threshold]"
                value="<?php echo esc_attr((float) ($fade['threshold'] ?? 0.15)); ?>" />
            </div>

            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-fade-rootmargin">
                Trigger offset
                <span class="sf-anim-field__help">Use negative bottom to trigger slightly before reaching viewport
                  bottom.</span>
              </label>
              <input class="sf-anim-input" id="sf-anim-fade-rootmargin" type="text"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][fade][rootMargin]"
                value="<?php echo esc_attr((string) ($fade['rootMargin'] ?? '0px 0px -10% 0px')); ?>" />
            </div>
          </div>

        </div>
      </section>

    </div>

    <?php else: ?>

    <section class="sf-anim-card">
      <div class="sf-anim-card__head">
        <h2 class="sf-anim-card__title">Page transition</h2>
        <p class="sf-anim-card__desc">Reserved for future major feature. Stored now, not active yet.</p>
      </div>

      <div class="sf-anim-card__body">
        <div class="sf-anim-field sf-anim-field--toggle">
          <div class="sf-anim-field__label">
            <strong>Enabled</strong>
            <span class="sf-anim-field__help">This does not affect frontend yet.</span>
          </div>
          <div class="sf-anim-field__control">
            <input type="hidden" name="<?php echo esc_attr($option_key); ?>[pageTransition][enabled]" value="0" />
            <label class="sf-anim-switch">
              <input type="checkbox" name="<?php echo esc_attr($option_key); ?>[pageTransition][enabled]" value="1"
                <?php checked(! empty($pt['enabled'])); ?> />
              <span class="sf-anim-switch__track" aria-hidden="true"></span>
              <span class="sf-anim-switch__thumb" aria-hidden="true"></span>
            </label>
          </div>
        </div>

        <div class="sf-anim-row">
          <div class="sf-anim-field">
            <label class="sf-anim-field__label" for="sf-anim-pt-variant">Variant</label>
            <select class="sf-anim-input" id="sf-anim-pt-variant"
              name="<?php echo esc_attr($option_key); ?>[pageTransition][variant]">
              <?php foreach (['fade', 'fade-up', 'fade-down'] as $v): ?>
              <option value="<?php echo esc_attr($v); ?>" <?php selected(($pt['variant'] ?? 'fade'), $v); ?>>
                <?php echo esc_html($v); ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="sf-anim-field">
            <label class="sf-anim-field__label" for="sf-anim-pt-duration">Duration (ms)</label>
            <input class="sf-anim-input" id="sf-anim-pt-duration" type="number" min="100" max="5000" step="10"
              name="<?php echo esc_attr($option_key); ?>[pageTransition][duration]"
              value="<?php echo esc_attr((int) ($pt['duration'] ?? 450)); ?>" />
          </div>
        </div>

        <div class="sf-anim-field">
          <label class="sf-anim-field__label" for="sf-anim-pt-easing">Easing</label>
          <input class="sf-anim-input" id="sf-anim-pt-easing" type="text"
            name="<?php echo esc_attr($option_key); ?>[pageTransition][easing]"
            value="<?php echo esc_attr((string) ($pt['easing'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)')); ?>" />
        </div>
      </div>
    </section>

    <?php endif; ?>

    <div class="sf-anim-admin__actions">
      <?php submit_button('Save settings', 'primary', 'submit', false); ?>
    </div>

  </form>
</div>
<?php
}
}