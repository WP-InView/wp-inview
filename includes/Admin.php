<?php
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

	private static function easing_presets(): array {
		// key => [label, bezier]
		return [
			'smooth'   => ['Smooth (recommended)', 'cubic-bezier(0.22, 1, 0.36, 1)'],
			'snappy'   => ['Snappy', 'cubic-bezier(0.2, 0.9, 0.2, 1)'],
			'linear'   => ['Linear', 'linear'],
			'ease'     => ['Ease', 'ease'],
			'ease-in'  => ['Ease in', 'ease-in'],
			'ease-out' => ['Ease out', 'ease-out'],
			'custom'   => ['Custom…', ''],
		];
	}

	private static function trigger_presets(): array {
		// key => [label, threshold, rootMargin]
		return [
			'standard' => ['Standard (recommended)', 0.15, '0px 0px -10% 0px'],
			'early'    => ['Start earlier', 0.01, '0px 0px 0px 0px'],
			'late'     => ['Start later', 0.35, '0px 0px -15% 0px'],
			'custom'   => ['Custom…', null, null],
		];
	}

	private static function infer_easing_key(string $value): string {
		$value = trim((string) $value);
		foreach (self::easing_presets() as $key => $pair) {
			$bezier = (string) ($pair[1] ?? '');
			if ($key !== 'custom' && $bezier !== '' && $bezier === $value) {
				return $key;
			}
		}
		// also allow built-ins by exact match
		foreach (['linear', 'ease', 'ease-in', 'ease-out'] as $builtin) {
			if ($value === $builtin) {
				return $builtin;
			}

		}
		return 'custom';
	}

	private static function infer_trigger_key($threshold, $rootMargin): string {
		$t  = is_numeric($threshold) ? (float) $threshold : null;
		$rm = is_string($rootMargin) ? trim($rootMargin) : null;

		foreach (self::trigger_presets() as $key => $cfg) {
			if ($key === 'custom') {
				continue;
			}

			$ct  = (float) $cfg[1];
			$crm = (string) $cfg[2];
			if ($t !== null && abs($t - $ct) < 0.00001 && $rm !== null && $rm === $crm) {
				return $key;
			}
		}
		return 'custom';
	}

	private static function clamp_int($v, int $min, int $max, int $fallback): int {
		if (! is_numeric($v)) {
			return $fallback;
		}

		$i = (int) $v;
		if ($i < $min) {
			return $min;
		}

		if ($i > $max) {
			return $max;
		}

		return $i;
	}

	private static function clamp_float($v, float $min, float $max, float $fallback): float {
		if (! is_numeric($v)) {
			return $fallback;
		}

		$f = (float) $v;
		if ($f < $min) {
			return $min;
		}

		if ($f > $max) {
			return $max;
		}

		return $f;
	}

	public static function render_page(): void {
		if (! current_user_can('manage_options')) {
			return;
		}

		$tab        = self::current_tab();
		$settings   = SF_Anim_Settings::get();
		$defaults   = SF_Anim_Defaults::schema();
		$option_key = SF_Anim_Settings::OPTION_KEY;

		$animation = is_array($settings['animation'] ?? null) ? $settings['animation'] : $defaults['animation'];
		$move      = is_array($animation['presets']['move'] ?? null) ? $animation['presets']['move'] : $defaults['animation']['presets']['move'];

		$pt = is_array($settings['pageTransition'] ?? null) ? $settings['pageTransition'] : $defaults['pageTransition'];

		// Normalize values (so UI never breaks)
		$move_enabled   = ! empty($move['enabled']);
		$move_once      = ! empty($move['once']);
		$move_dir       = in_array(($move['direction'] ?? 'up'), ['up', 'down', 'left', 'right'], true) ? $move['direction'] : 'up';
		$move_distance  = self::clamp_int($move['distance'] ?? 24, 0, 200, 24);
		$move_duration  = self::clamp_int($move['duration'] ?? 650, 50, 5000, 650);
		$move_delay     = self::clamp_int($move['delay'] ?? 0, 0, 5000, 0);
		$move_opacity   = self::clamp_float($move['opacityFrom'] ?? 0, 0, 1, 0);
		$move_easing    = (string) ($move['easing'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)');
		$move_threshold = self::clamp_float($move['threshold'] ?? 0.15, 0, 1, 0.15);
		$move_rootm     = (string) ($move['rootMargin'] ?? '0px 0px -10% 0px');

		$move_stagger     = ! empty($move['stagger']);
		$move_staggerStep = self::clamp_int($move['staggerStep'] ?? 120, 0, 2000, 120);

		$easing_key  = self::infer_easing_key($move_easing);
		$trigger_key = self::infer_trigger_key($move_threshold, $move_rootm);

		$easing_presets  = self::easing_presets();
		$trigger_presets = self::trigger_presets();

		?>
<div class="wrap sf-anim-admin">
  <div class="sf-anim-admin__header">
    <h1 class="sf-anim-admin__title">SF Animation</h1>
    <p class="sf-anim-admin__subtitle">Global defaults used by “Use global settings” in the editor.</p>
  </div>

  <nav class="nav-tab-wrapper sf-anim-admin__tabs" aria-label="SF Animation settings tabs">
    <a class="nav-tab <?php echo $tab === 'animation' ? 'nav-tab-active' : ''; ?>"
      href="<?php echo esc_url(self::tab_url('animation')); ?>">Animations</a>
    <a class="nav-tab <?php echo $tab === 'page-transition' ? 'nav-tab-active' : ''; ?>"
      href="<?php echo esc_url(self::tab_url('page-transition')); ?>">Page transition</a>
  </nav>

  <form method="post" action="options.php" class="sf-anim-admin__form" id="sf-anim-admin-form">
    <?php settings_fields(SF_Anim_Settings::GROUP_KEY); ?>

    <?php if ($tab === 'animation'): ?>
    <div class="sf-anim-admin__grid">

      <section class="sf-anim-card">
        <div class="sf-anim-card__head">
          <h2 class="sf-anim-card__title">Default preset, Move</h2>
          <p class="sf-anim-card__desc">This is what blocks get when they select “Use global settings”.</p>
        </div>

        <div class="sf-anim-card__body">

          <!-- Enabled -->
          <div class="sf-anim-field sf-anim-field--toggle">
            <div class="sf-anim-field__label">
              <strong>Animations enabled</strong>
              <span class="sf-anim-field__help">Turn the system on or off globally.</span>
            </div>
            <div class="sf-anim-field__control">
              <input type="hidden" name="<?php echo esc_attr($option_key); ?>[animation][presets][move][enabled]"
                value="0" />
              <label class="sf-anim-switch">
                <input type="checkbox" name="<?php echo esc_attr($option_key); ?>[animation][presets][move][enabled]"
                  value="1" <?php checked($move_enabled); ?> />
                <span class="sf-anim-switch__track" aria-hidden="true"></span>
                <span class="sf-anim-switch__thumb" aria-hidden="true"></span>
              </label>
            </div>
          </div>

          <!-- Direction + Distance -->
          <div class="sf-anim-row">
            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-move-direction">
                Direction
                <span class="sf-anim-field__help">Where the element comes from.</span>
              </label>
              <select class="sf-anim-input" id="sf-anim-move-direction"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][move][direction]">
                <?php foreach (['up', 'down', 'left', 'right'] as $dir): ?>
                <option value="<?php echo esc_attr($dir); ?>" <?php selected($move_dir, $dir); ?>>
                  <?php echo esc_html(ucfirst($dir)); ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-move-distance">
                Distance (px)
                <span class="sf-anim-field__help">Typical 16 to 32 for modern UI.</span>
              </label>
              <input class="sf-anim-input" id="sf-anim-move-distance" type="number" min="0" max="200" step="1"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][move][distance]"
                value="<?php echo esc_attr($move_distance); ?>" />
            </div>
          </div>

          <!-- Duration (friendly) -->
          <div class="sf-anim-row">
            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-move-duration">
                Speed
                <span class="sf-anim-field__help">Pick a feel, or set a custom value.</span>
              </label>

              <div class="sf-anim-row" style="align-items:center;">
                <select class="sf-anim-input" id="sf-anim-duration-preset" style="max-width: 260px;">
                  <option value="fast">Fast (300 ms)</option>
                  <option value="normal">Normal (650 ms)</option>
                  <option value="slow">Slow (900 ms)</option>
                  <option value="custom">Custom…</option>
                </select>

                <input class="sf-anim-input" id="sf-anim-move-duration" type="number" min="50" max="5000" step="10"
                  name="<?php echo esc_attr($option_key); ?>[animation][presets][move][duration]"
                  value="<?php echo esc_attr($move_duration); ?>" style="max-width: 140px;" />
                <span class="sf-anim-field__help" style="margin:0;">ms</span>
              </div>

              <div class="sf-anim-field__help">
                Most websites feel good between 250 and 900 ms. You can go up to 5 seconds if needed.
              </div>
            </div>

            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-move-delay">
                Delay
                <span class="sf-anim-field__help">Wait before the animation starts.</span>
              </label>

              <div class="sf-anim-row" style="align-items:center;">
                <select class="sf-anim-input" id="sf-anim-delay-preset" style="max-width: 260px;">
                  <option value="none">No delay (0 ms)</option>
                  <option value="subtle">Subtle (80 ms)</option>
                  <option value="medium">Medium (200 ms)</option>
                  <option value="custom">Custom…</option>
                </select>

                <input class="sf-anim-input" id="sf-anim-move-delay" type="number" min="0" max="5000" step="10"
                  name="<?php echo esc_attr($option_key); ?>[animation][presets][move][delay]"
                  value="<?php echo esc_attr($move_delay); ?>" style="max-width: 140px;" />
                <span class="sf-anim-field__help" style="margin:0;">ms</span>
              </div>

              <div class="sf-anim-field__help">
                Use delay sparingly. For lists, prefer “Cascade children” below.
              </div>
            </div>
          </div>

          <!-- Opacity + Easing (friendly) -->
          <div class="sf-anim-row">
            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-move-opacity">
                Fade in
                <span class="sf-anim-field__help">How transparent it starts.</span>
              </label>
              <input class="sf-anim-input" id="sf-anim-move-opacity" type="number" min="0" max="1" step="0.05"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][move][opacityFrom]"
                value="<?php echo esc_attr($move_opacity); ?>" />
            </div>

            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-easing-preset">
                Easing
                <span class="sf-anim-field__help">How motion accelerates and stops.</span>
              </label>

              <select class="sf-anim-input" id="sf-anim-easing-preset" style="max-width: 320px;">
                <?php foreach ($easing_presets as $key => $pair): ?>
                <option value="<?php echo esc_attr($key); ?>" <?php selected($easing_key, $key); ?>>
                  <?php echo esc_html($pair[0]); ?>
                </option>
                <?php endforeach; ?>
              </select>

              <div id="sf-anim-easing-custom-wrap"
                style="margin-top: 10px; <?php echo $easing_key === 'custom' ? '' : 'display:none;'; ?>">
                <label class="sf-anim-field__label" for="sf-anim-move-easing" style="margin-top:0;">
                  Custom easing
                  <span class="sf-anim-field__help">Advanced. Accepts CSS timing function.</span>
                </label>
                <input class="sf-anim-input" id="sf-anim-move-easing" type="text"
                  name="<?php echo esc_attr($option_key); ?>[animation][presets][move][easing]"
                  value="<?php echo esc_attr($move_easing); ?>" />
              </div>

              <!-- Always submit easing string: if not custom, JS will overwrite this input before submit -->
              <input type="hidden" id="sf-anim-easing-hidden"
                name="<?php echo esc_attr($option_key); ?>[animation][presets][move][easing]"
                value="<?php echo esc_attr($move_easing); ?>" />
            </div>
          </div>

          <!-- Animate once -->
          <div class="sf-anim-field sf-anim-field--toggle">
            <div class="sf-anim-field__label">
              <strong>Animate once</strong>
              <span class="sf-anim-field__help">If enabled, it won’t replay when you scroll away and back.</span>
            </div>
            <div class="sf-anim-field__control">
              <input type="hidden" name="<?php echo esc_attr($option_key); ?>[animation][presets][move][once]"
                value="0" />
              <label class="sf-anim-switch">
                <input type="checkbox" name="<?php echo esc_attr($option_key); ?>[animation][presets][move][once]"
                  value="1" <?php checked($move_once); ?> />
                <span class="sf-anim-switch__track" aria-hidden="true"></span>
                <span class="sf-anim-switch__thumb" aria-hidden="true"></span>
              </label>
            </div>
          </div>

          <!-- Cascade -->
          <div class="sf-anim-field sf-anim-field--toggle">
            <div class="sf-anim-field__label">
              <strong>Cascade children</strong>
              <span class="sf-anim-field__help">Great for lists. Each child starts a bit later than the previous
                one.</span>
            </div>
            <div class="sf-anim-field__control">
              <input type="hidden" name="<?php echo esc_attr($option_key); ?>[animation][presets][move][stagger]"
                value="0" />
              <label class="sf-anim-switch">
                <input type="checkbox" id="sf-anim-move-stagger"
                  name="<?php echo esc_attr($option_key); ?>[animation][presets][move][stagger]" value="1"
                  <?php checked($move_stagger); ?> />
                <span class="sf-anim-switch__track" aria-hidden="true"></span>
                <span class="sf-anim-switch__thumb" aria-hidden="true"></span>
              </label>
            </div>
          </div>

          <div class="sf-anim-row" id="sf-anim-stagger-step-row"
            style="<?php echo $move_stagger ? '' : 'display:none;'; ?>">
            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-move-stagger-step">
                Cascade step
                <span class="sf-anim-field__help">Added delay per child element.</span>
              </label>
              <div class="sf-anim-row" style="align-items:center;">
                <input class="sf-anim-input" id="sf-anim-move-stagger-step" type="number" min="0" max="2000" step="10"
                  name="<?php echo esc_attr($option_key); ?>[animation][presets][move][staggerStep]"
                  value="<?php echo esc_attr($move_staggerStep); ?>" style="max-width: 160px;" />
                <span class="sf-anim-field__help" style="margin:0;">ms per child</span>
              </div>
            </div>
            <div class="sf-anim-field">
              <label class="sf-anim-field__label">
                Example
                <span class="sf-anim-field__help">With 120 ms step: item 1 starts at 0, item 2 at 120, item 3 at
                  240…</span>
              </label>
              <div class="sf-anim-field__help" style="margin-top: 12px;">
                Best range is 60 to 160 ms.
              </div>
            </div>
          </div>

          <!-- Trigger (friendly) -->
          <div class="sf-anim-row">
            <div class="sf-anim-field">
              <label class="sf-anim-field__label" for="sf-anim-trigger-preset">
                When to trigger
                <span class="sf-anim-field__help">Controls how early the animation starts while scrolling.</span>
              </label>
              <select class="sf-anim-input" id="sf-anim-trigger-preset" style="max-width: 320px;">
                <?php foreach ($trigger_presets as $key => $cfg): ?>
                <option value="<?php echo esc_attr($key); ?>" <?php selected($trigger_key, $key); ?>>
                  <?php echo esc_html($cfg[0]); ?>
                </option>
                <?php endforeach; ?>
              </select>

              <div class="sf-anim-field__help" style="margin-top:10px;">
                Standard works for most pages. Use “Start earlier” for hero sections, and “Start later” for subtle
                reveals.
              </div>
            </div>

            <div class="sf-anim-field" id="sf-anim-trigger-custom-wrap"
              style="<?php echo $trigger_key === 'custom' ? '' : 'display:none;'; ?>">
              <label class="sf-anim-field__label">
                Custom trigger
                <span class="sf-anim-field__help">Advanced. Only touch this if you know why.</span>
              </label>

              <div class="sf-anim-row">
                <div class="sf-anim-field">
                  <label class="sf-anim-field__label" for="sf-anim-move-threshold">
                    Observer threshold
                    <span class="sf-anim-field__help">0 to 1, higher means later.</span>
                  </label>
                  <input class="sf-anim-input" id="sf-anim-move-threshold" type="number" min="0" max="1" step="0.05"
                    name="<?php echo esc_attr($option_key); ?>[animation][presets][move][threshold]"
                    value="<?php echo esc_attr($move_threshold); ?>" />
                </div>

                <div class="sf-anim-field">
                  <label class="sf-anim-field__label" for="sf-anim-move-rootmargin">
                    Observer rootMargin
                    <span class="sf-anim-field__help">CSS-like margin string.</span>
                  </label>
                  <input class="sf-anim-input" id="sf-anim-move-rootmargin" type="text"
                    name="<?php echo esc_attr($option_key); ?>[animation][presets][move][rootMargin]"
                    value="<?php echo esc_attr($move_rootm); ?>" />
                </div>
              </div>
            </div>

            <!-- Always submit values; if trigger preset not custom, JS will overwrite these before submit -->
            <input type="hidden" id="sf-anim-threshold-hidden"
              name="<?php echo esc_attr($option_key); ?>[animation][presets][move][threshold]"
              value="<?php echo esc_attr($move_threshold); ?>" />
            <input type="hidden" id="sf-anim-rootmargin-hidden"
              name="<?php echo esc_attr($option_key); ?>[animation][presets][move][rootMargin]"
              value="<?php echo esc_attr($move_rootm); ?>" />
          </div>

        </div>
      </section>

      <aside class="sf-anim-card sf-anim-card--side">
        <div class="sf-anim-card__head">
          <h2 class="sf-anim-card__title">Guidance</h2>
          <p class="sf-anim-card__desc">Defaults that look good almost everywhere.</p>
        </div>

        <div class="sf-anim-card__body">
          <ul class="sf-anim-list">
            <li>Distance: 16–32 px, Duration: 250–900 ms.</li>
            <li>Use “Cascade children” for lists and grids instead of large delays.</li>
            <li>“Animate once” works best for landing pages.</li>
            <li>Keep easing on Smooth unless you’re aiming for a specific style.</li>
          </ul>

          <div class="sf-anim-field__help" style="margin-top: 14px;">
            Preview is planned but will be added at the end, once everything is stable.
          </div>
        </div>
      </aside>

    </div>

    <?php else: ?>

    <section class="sf-anim-card">
      <div class="sf-anim-card__head">
        <h2 class="sf-anim-card__title">Page transition</h2>
        <p class="sf-anim-card__desc">Reserved for the next major feature. Stored now, not active yet.</p>
      </div>

      <div class="sf-anim-card__body">
        <div class="sf-anim-field sf-anim-field--toggle">
          <div class="sf-anim-field__label">
            <strong>Enabled</strong>
            <span class="sf-anim-field__help">Does not affect frontend yet.</span>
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
            <input class="sf-anim-input" id="sf-anim-pt-duration" type="number" min="50" max="5000" step="10"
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

<script>
(function() {
  const easingPresets =
    <?php echo wp_json_encode(array_map(function ($p) {return $p[1];}, self::easing_presets())); ?>;
  const triggerPresets =
    <?php echo wp_json_encode(array_map(function ($p) {return ['threshold' => $p[1], 'rootMargin' => $p[2]];}, self::trigger_presets())); ?>;

  const $ = (sel) => document.querySelector(sel);

  // Duration preset select
  const durationPreset = $('#sf-anim-duration-preset');
  const durationInput = $('#sf-anim-move-duration');

  function syncDurationPresetFromValue() {
    const v = parseInt(durationInput.value || '0', 10);
    if (v === 300) durationPreset.value = 'fast';
    else if (v === 650) durationPreset.value = 'normal';
    else if (v === 900) durationPreset.value = 'slow';
    else durationPreset.value = 'custom';
  }

  if (durationPreset && durationInput) {
    syncDurationPresetFromValue();
    durationPreset.addEventListener('change', () => {
      const map = {
        fast: 300,
        normal: 650,
        slow: 900
      };
      if (map[durationPreset.value]) durationInput.value = String(map[durationPreset.value]);
    });
    durationInput.addEventListener('input', syncDurationPresetFromValue);
  }

  // Delay preset select
  const delayPreset = $('#sf-anim-delay-preset');
  const delayInput = $('#sf-anim-move-delay');

  function syncDelayPresetFromValue() {
    const v = parseInt(delayInput.value || '0', 10);
    if (v === 0) delayPreset.value = 'none';
    else if (v === 80) delayPreset.value = 'subtle';
    else if (v === 200) delayPreset.value = 'medium';
    else delayPreset.value = 'custom';
  }

  if (delayPreset && delayInput) {
    syncDelayPresetFromValue();
    delayPreset.addEventListener('change', () => {
      const map = {
        none: 0,
        subtle: 80,
        medium: 200
      };
      if (map[delayPreset.value] !== undefined) delayInput.value = String(map[delayPreset.value]);
    });
    delayInput.addEventListener('input', syncDelayPresetFromValue);
  }

  // Easing friendly select
  const easingSelect = $('#sf-anim-easing-preset');
  const easingCustomWrap = $('#sf-anim-easing-custom-wrap');
  const easingHidden = $('#sf-anim-easing-hidden');
  const easingCustomInput = $('#sf-anim-move-easing');

  function applyEasingFromSelect() {
    const key = easingSelect.value;
    const val = easingPresets[key] || '';
    const isCustom = key === 'custom';

    if (easingCustomWrap) easingCustomWrap.style.display = isCustom ? '' : 'none';

    if (!isCustom) {
      if (easingHidden) easingHidden.value = val;
    } else {
      if (easingHidden && easingCustomInput) easingHidden.value = easingCustomInput.value || '';
    }
  }

  if (easingSelect) {
    easingSelect.addEventListener('change', applyEasingFromSelect);
    if (easingCustomInput) easingCustomInput.addEventListener('input', applyEasingFromSelect);
    applyEasingFromSelect();
  }

  // Trigger friendly select
  const triggerSelect = $('#sf-anim-trigger-preset');
  const triggerCustomWrap = $('#sf-anim-trigger-custom-wrap');
  const thresholdHidden = $('#sf-anim-threshold-hidden');
  const rootMarginHidden = $('#sf-anim-rootmargin-hidden');
  const thresholdInput = $('#sf-anim-move-threshold');
  const rootMarginInput = $('#sf-anim-move-rootmargin');

  function applyTriggerFromSelect() {
    const key = triggerSelect.value;
    const cfg = triggerPresets[key] || {};
    const isCustom = key === 'custom';

    if (triggerCustomWrap) triggerCustomWrap.style.display = isCustom ? '' : 'none';

    if (!isCustom) {
      if (thresholdHidden && cfg.threshold !== null) thresholdHidden.value = String(cfg.threshold);
      if (rootMarginHidden && cfg.rootMargin !== null) rootMarginHidden.value = String(cfg.rootMargin);
    } else {
      if (thresholdHidden && thresholdInput) thresholdHidden.value = thresholdInput.value || '';
      if (rootMarginHidden && rootMarginInput) rootMarginHidden.value = rootMarginInput.value || '';
    }
  }

  if (triggerSelect) {
    triggerSelect.addEventListener('change', applyTriggerFromSelect);
    if (thresholdInput) thresholdInput.addEventListener('input', applyTriggerFromSelect);
    if (rootMarginInput) rootMarginInput.addEventListener('input', applyTriggerFromSelect);
    applyTriggerFromSelect();
  }

  // Cascade toggle show/hide step row
  const staggerToggle = $('#sf-anim-move-stagger');
  const staggerRow = $('#sf-anim-stagger-step-row');
  if (staggerToggle && staggerRow) {
    staggerToggle.addEventListener('change', () => {
      staggerRow.style.display = staggerToggle.checked ? '' : 'none';
    });
  }

  // On submit: ensure hidden fields reflect latest state
  const form = $('#sf-anim-admin-form');
  if (form) {
    form.addEventListener('submit', () => {
      applyEasingFromSelect();
      applyTriggerFromSelect();
    });
  }
})();
</script>
<?php
}
}