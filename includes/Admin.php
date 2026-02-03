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

	private static function k(string $scope, string $key): string {
		return $scope . '.' . $key;
	}

	private static function presets_registry(): array {
		return [
			'move' => [
				'label'       => 'Move',
				'description' => 'Translate with optional fade.',
				'fields'      => [
					'direction'        => [
						'default' => 'up',
						'options' => [
							'up'    => 'Up',
							'down'  => 'Down',
							'left'  => 'Left',
							'right' => 'Right',
						],
					],
					'distance'         => ['default' => 24],
					'opacityFrom'      => ['default' => 0],
					'duration'         => ['default' => 650],
					'delay'            => ['default' => 0],
					'easing'           => ['default' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
					'threshold'        => ['default' => 0.15],
					'rootMargin'       => ['default' => '0px 0px -10% 0px'],
					'extendedDuration' => ['default' => false],
				],
			],
			'fade' => [
				'label'       => 'Fade',
				'description' => 'Opacity only, no movement.',
				'fields'      => [
					'opacityFrom'      => ['default' => 0],
					'duration'         => ['default' => 650],
					'delay'            => ['default' => 0],
					'easing'           => ['default' => 'cubic-bezier(0.22, 1, 0.36, 1)'],
					'threshold'        => ['default' => 0.15],
					'rootMargin'       => ['default' => '0px 0px -10% 0px'],
					'extendedDuration' => ['default' => false],
				],
			],
		];
	}

	private static function easing_options(): array {
		return [
			'normal' => [
				'label' => 'Smooth (recommended)',
				'value' => 'cubic-bezier(0.22, 1, 0.36, 1)',
			],
			'snappy' => [
				'label' => 'Snappy',
				'value' => 'cubic-bezier(0.2, 0.9, 0.2, 1)',
			],
			'ease'   => [
				'label' => 'Ease',
				'value' => 'ease',
			],
			'linear' => [
				'label' => 'Linear',
				'value' => 'linear',
			],
			'custom' => [
				'label' => 'Custom…',
				'value' => '',
			],
		];
	}

	private static function trigger_presets(): array {
		return [
			'balanced' => [
				'label'      => 'Balanced (recommended)',
				'threshold'  => 0.15,
				'rootMargin' => '0px 0px -10% 0px',
			],
			'early'    => [
				'label'      => 'Early',
				'threshold'  => 0.05,
				'rootMargin' => '0px 0px 0px 0px',
			],
			'late'     => [
				'label'      => 'Late',
				'threshold'  => 0.35,
				'rootMargin' => '0px 0px -20% 0px',
			],
			'custom'   => [
				'label'      => 'Custom…',
				'threshold'  => 0.15,
				'rootMargin' => '0px 0px -10% 0px',
			],
		];
	}

	private static function guess_easing_key(array $map, string $current): string {
		foreach ($map as $k => $val) {
			if ($val === $current) {
				return $k;
			}
		}
		return 'custom';
	}

	private static function guess_trigger_key(array $presets, float $threshold, string $rootMargin): string {
		foreach ($presets as $k => $row) {
			if ((float) $row['threshold'] === (float) $threshold && (string) $row['rootMargin'] === (string) $rootMargin) {
				return $k;
			}
		}
		return 'custom';
	}

	public static function render_page(): void {
		if (! current_user_can('manage_options')) {
			return;
		}

		$settings = class_exists('SF_Anim_Settings') ? SF_Anim_Settings::get() : [];
		$registry = self::presets_registry();

		$easingOptions  = self::easing_options();
		$triggerPresets = self::trigger_presets();

		$easingMap = [];
		foreach ($easingOptions as $k => $row) {
			if ($k === 'custom') {
				continue;
			}

			$easingMap[$k] = $row['value'];
		}

		$triggerMap = [];
		foreach ($triggerPresets as $k => $row) {
			if ($k === 'custom') {
				continue;
			}

			$triggerMap[$k] = [
				'threshold'  => $row['threshold'],
				'rootMargin' => $row['rootMargin'],
			];
		}
		?>
<div class="wrap sf-anim">
  <div class="sf-anim__top">
    <div class="sf-anim__brand">
      <div class="sf-anim__mark" aria-hidden="true"></div>
      <div>
        <h1 class="sf-anim__title">SF Animation</h1>
        <p class="sf-anim__sub">Global defaults for animations. Editor sidebar can override per block.</p>
      </div>
    </div>
    <div class="sf-anim__meta">
      <span class="sf-anim__pill">Version <?php echo esc_html(SF_ANIM_VERSION); ?></span>
    </div>
  </div>

  <form method="post" action="options.php">
    <?php settings_fields('sf_anim'); ?>

    <div data-sf-anim-admin="1">
      <section class="sf-anim__section" id="sf-anim-module-presets">
        <div class="sf-anim__section-head">
          <h2 class="sf-anim__h2">Animation presets</h2>
          <p class="sf-anim__hint">Use quick picks first. Open advanced only for edge cases.</p>
        </div>

        <div class="sf-anim__cards">
          <?php foreach ($registry as $presetKey => $presetDef): ?>
          <?php self::render_preset_card($presetKey, $presetDef, $settings, $easingOptions, $easingMap, $triggerPresets, $triggerMap); ?>
          <?php endforeach; ?>
        </div>
      </section>

      <div class="sf-anim__savebar">
        <?php submit_button('Save changes', 'primary sf-anim__btn', 'submit', false); ?>
        <div class="sf-anim__savehelp">Saves global defaults for runtime and editor sidebar.</div>
      </div>
    </div>
  </form>
</div>
<?php
	}

	private static function render_preset_card(
		string $presetKey,
		array $presetDef,
		array $settings,
		array $easingOptions,
		array $easingMap,
		array $triggerPresets,
		array $triggerMap
	): void {
		$scope = $presetKey;

		$optBase = SF_Anim_Settings::OPTION_KEY . '[animation][presets][' . $presetKey . ']';
		$values  = $settings['animation']['presets'][$presetKey] ?? [];
		$fields  = $presetDef['fields'] ?? [];

		$label = $presetDef['label'] ?? $presetKey;
		$desc  = $presetDef['description'] ?? '';

		$onceVal = $values['once'] ?? true;
		$onceVal = is_bool($onceVal) ? $onceVal : true;

		$duration    = intval($values['duration'] ?? ($fields['duration']['default'] ?? 650));
		$delay       = intval($values['delay'] ?? ($fields['delay']['default'] ?? 0));
		$opacityFrom = is_numeric($values['opacityFrom'] ?? null) ? (float) $values['opacityFrom'] : (float) ($fields['opacityFrom']['default'] ?? 0);

		$extendedDuration = $values['extendedDuration'] ?? ($fields['extendedDuration']['default'] ?? false);
		$extendedDuration = is_bool($extendedDuration) ? $extendedDuration : (string) $extendedDuration === '1';

		$durationMax = $extendedDuration ? 5000 : 1200;

		$easing      = (string) ($values['easing'] ?? ($fields['easing']['default'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)'));
		$easingUiKey = self::guess_easing_key($easingMap, $easing);

		$threshold    = is_numeric($values['threshold'] ?? null) ? (float) $values['threshold'] : (float) ($fields['threshold']['default'] ?? 0.15);
		$rootMargin   = (string) ($values['rootMargin'] ?? ($fields['rootMargin']['default'] ?? '0px 0px -10% 0px'));
		$triggerUiKey = self::guess_trigger_key($triggerPresets, $threshold, $rootMargin);

		$isMove = $presetKey === 'move';

		$direction = 'up';
		$distance  = 0;

		if ($isMove) {
			$direction = (string) ($values['direction'] ?? ($fields['direction']['default'] ?? 'up'));
			$distance  = intval($values['distance'] ?? ($fields['distance']['default'] ?? 24));
		}

		?>
<article class="sf-anim__card" data-sf-anim-scope="<?php echo esc_attr($scope); ?>">
  <header class="sf-anim__card-head">
    <div>
      <div class="sf-anim__card-title"><?php echo esc_html($label); ?></div>
      <?php if ($desc): ?>
      <div class="sf-anim__card-desc"><?php echo esc_html($desc); ?></div>
      <?php endif; ?>
    </div>

    <label class="sf-anim__toggle">
      <input type="hidden" name="<?php echo esc_attr($optBase . '[once]'); ?>" value="0">
      <input type="checkbox" name="<?php echo esc_attr($optBase . '[once]'); ?>" value="1"
        <?php echo checked($onceVal, true, false); ?>>
      <span>Animate once</span>
    </label>
  </header>

  <div class="sf-anim__grid2">
    <div class="sf-anim__block">
      <div class="sf-anim__label">Trigger</div>

      <select class="sf-anim__select" data-sf-anim-trigger-ui="1"
        data-sf-anim-trigger-map="<?php echo esc_attr(wp_json_encode($triggerMap)); ?>"
        data-sf-anim-scope="<?php echo esc_attr($scope); ?>">
        <?php foreach ($triggerPresets as $k => $row): ?>
        <option value="<?php echo esc_attr($k); ?>" <?php echo selected($triggerUiKey, $k, false); ?>>
          <?php echo esc_html($row['label']); ?>
        </option>
        <?php endforeach; ?>
      </select>

      <input type="hidden" name="<?php echo esc_attr($optBase . '[threshold]'); ?>"
        value="<?php echo esc_attr((string) $threshold); ?>"
        data-sf-anim-target="<?php echo esc_attr(self::k($scope, 'threshold')); ?>">
      <input type="hidden" name="<?php echo esc_attr($optBase . '[rootMargin]'); ?>"
        value="<?php echo esc_attr($rootMargin); ?>"
        data-sf-anim-target="<?php echo esc_attr(self::k($scope, 'rootMargin')); ?>">

      <div class="sf-anim__muted">Trigger presets sync threshold and root margin.</div>
    </div>

    <div class="sf-anim__block">
      <div class="sf-anim__label">Timing</div>

      <div class="sf-anim__chips">
        <button type="button" class="sf-anim__chipbtn"
          data-sf-anim-quick="<?php echo esc_attr(self::k($scope, 'duration')); ?>" data-value="450">Fast</button>
        <button type="button" class="sf-anim__chipbtn"
          data-sf-anim-quick="<?php echo esc_attr(self::k($scope, 'duration')); ?>" data-value="650">Normal</button>
        <button type="button" class="sf-anim__chipbtn"
          data-sf-anim-quick="<?php echo esc_attr(self::k($scope, 'duration')); ?>" data-value="900">Slow</button>
      </div>

      <div class="sf-anim__chips">
        <button type="button" class="sf-anim__chipbtn"
          data-sf-anim-quick="<?php echo esc_attr(self::k($scope, 'delay')); ?>" data-value="0">No delay</button>
        <button type="button" class="sf-anim__chipbtn"
          data-sf-anim-quick="<?php echo esc_attr(self::k($scope, 'delay')); ?>" data-value="100">100ms</button>
        <button type="button" class="sf-anim__chipbtn"
          data-sf-anim-quick="<?php echo esc_attr(self::k($scope, 'delay')); ?>" data-value="150">150ms</button>
      </div>

      <label class="sf-anim__toggle sf-anim__toggle--lite">
        <input type="checkbox" name="<?php echo esc_attr($optBase . '[extendedDuration]'); ?>" value="1"
          <?php echo checked($extendedDuration, true, false); ?>
          data-sf-anim-extend-range="<?php echo esc_attr(self::k($scope, 'duration')); ?>">
        <span>Extended duration range</span>
      </label>

      <div class="sf-anim__inline">
        <input class="sf-anim__range" type="range"
          data-sf-anim-sync="<?php echo esc_attr(self::k($scope, 'duration')); ?>" min="100"
          max="<?php echo esc_attr((string) $durationMax); ?>" step="50"
          value="<?php echo esc_attr((string) $duration); ?>">
        <input class="sf-anim__num" type="number"
          data-sf-anim-sync="<?php echo esc_attr(self::k($scope, 'duration')); ?>" min="100"
          max="<?php echo esc_attr((string) $durationMax); ?>" step="50"
          value="<?php echo esc_attr((string) $duration); ?>">
        <input type="hidden" name="<?php echo esc_attr($optBase . '[duration]'); ?>"
          value="<?php echo esc_attr((string) $duration); ?>"
          data-sf-anim-target="<?php echo esc_attr(self::k($scope, 'duration')); ?>">
      </div>

      <div class="sf-anim__inline">
        <input class="sf-anim__range" type="range" data-sf-anim-sync="<?php echo esc_attr(self::k($scope, 'delay')); ?>"
          min="0" max="5000" step="50" value="<?php echo esc_attr((string) $delay); ?>">
        <input class="sf-anim__num" type="number" data-sf-anim-sync="<?php echo esc_attr(self::k($scope, 'delay')); ?>"
          min="0" max="5000" step="50" value="<?php echo esc_attr((string) $delay); ?>">
        <input type="hidden" name="<?php echo esc_attr($optBase . '[delay]'); ?>"
          value="<?php echo esc_attr((string) $delay); ?>"
          data-sf-anim-target="<?php echo esc_attr(self::k($scope, 'delay')); ?>">
      </div>
    </div>

    <div class="sf-anim__block">
      <div class="sf-anim__label">Easing</div>

      <select class="sf-anim__select" data-sf-anim-easing-ui="1"
        data-sf-anim-easing-map="<?php echo esc_attr(wp_json_encode($easingMap)); ?>"
        data-sf-anim-scope="<?php echo esc_attr($scope); ?>">
        <?php foreach ($easingOptions as $k => $row): ?>
        <option value="<?php echo esc_attr($k); ?>" <?php echo selected($easingUiKey, $k, false); ?>>
          <?php echo esc_html($row['label']); ?>
        </option>
        <?php endforeach; ?>

      </select>

      <input type="hidden" name="<?php echo esc_attr($optBase . '[easing]'); ?>"
        value="<?php echo esc_attr($easing); ?>"
        data-sf-anim-target="<?php echo esc_attr(self::k($scope, 'easing')); ?>">

      <div data-sf-anim-easing-custom-wrap="1" style="display:<?php echo $easingUiKey === 'custom' ? '' : 'none'; ?>">
        <input class="sf-anim__input" type="text" value="<?php echo esc_attr($easing); ?>"
          data-sf-anim-easing-custom="1" data-sf-anim-scope="<?php echo esc_attr($scope); ?>">
        <div class="sf-anim__muted">Custom easing, only when required.</div>
      </div>
    </div>

    <div class="sf-anim__block">
      <div class="sf-anim__label">Appearance</div>

      <div class="sf-anim__chips">
        <button type="button" class="sf-anim__chipbtn"
          data-sf-anim-quick="<?php echo esc_attr(self::k($scope, 'opacityFrom')); ?>" data-value="0">Fade from
          0</button>
        <button type="button" class="sf-anim__chipbtn"
          data-sf-anim-quick="<?php echo esc_attr(self::k($scope, 'opacityFrom')); ?>" data-value="0.2">Fade from
          0.2</button>
        <button type="button" class="sf-anim__chipbtn"
          data-sf-anim-quick="<?php echo esc_attr(self::k($scope, 'opacityFrom')); ?>" data-value="1">No fade</button>
      </div>

      <div class="sf-anim__inline">
        <input class="sf-anim__range" type="range"
          data-sf-anim-sync="<?php echo esc_attr(self::k($scope, 'opacityFrom')); ?>" min="0" max="1" step="0.05"
          value="<?php echo esc_attr((string) $opacityFrom); ?>">
        <input class="sf-anim__num" type="number"
          data-sf-anim-sync="<?php echo esc_attr(self::k($scope, 'opacityFrom')); ?>" min="0" max="1" step="0.05"
          value="<?php echo esc_attr((string) $opacityFrom); ?>">
        <input type="hidden" name="<?php echo esc_attr($optBase . '[opacityFrom]'); ?>"
          value="<?php echo esc_attr((string) $opacityFrom); ?>"
          data-sf-anim-target="<?php echo esc_attr(self::k($scope, 'opacityFrom')); ?>">
      </div>

      <?php if ($isMove): ?>
      <div class="sf-anim__label sf-anim__label--mt">Movement</div>

      <select class="sf-anim__select" name="<?php echo esc_attr($optBase . '[direction]'); ?>"
        data-sf-anim-move-direction="1">
        <?php foreach (($fields['direction']['options'] ?? []) as $k => $lbl): ?>
        <option value="<?php echo esc_attr($k); ?>" <?php echo selected($direction, $k, false); ?>>
          <?php echo esc_html($lbl); ?>
        </option>
        <?php endforeach; ?>
      </select>

      <div class="sf-anim__chips">
        <button type="button" class="sf-anim__chipbtn"
          data-sf-anim-quick="<?php echo esc_attr(self::k($scope, 'distance')); ?>" data-value="12">Subtle</button>
        <button type="button" class="sf-anim__chipbtn"
          data-sf-anim-quick="<?php echo esc_attr(self::k($scope, 'distance')); ?>" data-value="24">Medium</button>
        <button type="button" class="sf-anim__chipbtn"
          data-sf-anim-quick="<?php echo esc_attr(self::k($scope, 'distance')); ?>" data-value="40">Strong</button>
      </div>

      <div class="sf-anim__inline">
        <input class="sf-anim__range" type="range"
          data-sf-anim-sync="<?php echo esc_attr(self::k($scope, 'distance')); ?>" min="0" max="200" step="1"
          value="<?php echo esc_attr((string) $distance); ?>">
        <input class="sf-anim__num" type="number"
          data-sf-anim-sync="<?php echo esc_attr(self::k($scope, 'distance')); ?>" min="0" max="200" step="1"
          value="<?php echo esc_attr((string) $distance); ?>">
        <input type="hidden" name="<?php echo esc_attr($optBase . '[distance]'); ?>"
          value="<?php echo esc_attr((string) $distance); ?>"
          data-sf-anim-target="<?php echo esc_attr(self::k($scope, 'distance')); ?>">
      </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="sf-anim__footer">
    <label class="sf-anim__toggle sf-anim__toggle--lite">
      <input type="checkbox" data-sf-anim-advanced-toggle="<?php echo esc_attr($scope); ?>">
      <span>Advanced</span>
    </label>

    <div class="sf-anim__preview" data-sf-anim-preview="1" data-sf-anim-scope="<?php echo esc_attr($scope); ?>">
      <button type="button" class="button sf-anim__btn-lite" data-sf-anim-preview-replay="1">Replay preview</button>
      <div class="sf-anim__stage">
        <div class="sf-anim__box" data-sf-anim-preview-box="1">Preview</div>
      </div>
    </div>
  </div>

  <div class="sf-anim__advanced" data-sf-anim-advanced="<?php echo esc_attr($scope); ?>" style="display:none;">
    <div class="sf-anim__advgrid">
      <div class="sf-anim__adv">
        <div class="sf-anim__label">Threshold</div>
        <div class="sf-anim__inline">
          <input class="sf-anim__range" type="range"
            data-sf-anim-sync="<?php echo esc_attr(self::k($scope, 'threshold')); ?>" min="0" max="1" step="0.05"
            value="<?php echo esc_attr((string) $threshold); ?>">
          <input class="sf-anim__num" type="number"
            data-sf-anim-sync="<?php echo esc_attr(self::k($scope, 'threshold')); ?>" min="0" max="1" step="0.05"
            value="<?php echo esc_attr((string) $threshold); ?>">
          <input type="hidden" name="<?php echo esc_attr($optBase . '[threshold]'); ?>"
            value="<?php echo esc_attr((string) $threshold); ?>"
            data-sf-anim-target="<?php echo esc_attr(self::k($scope, 'threshold')); ?>">
        </div>
      </div>

      <div class="sf-anim__adv">
        <div class="sf-anim__label">Root margin</div>
        <input class="sf-anim__input" type="text" value="<?php echo esc_attr($rootMargin); ?>"
          data-sf-anim-sync="<?php echo esc_attr(self::k($scope, 'rootMargin')); ?>">
        <input type="hidden" name="<?php echo esc_attr($optBase . '[rootMargin]'); ?>"
          value="<?php echo esc_attr($rootMargin); ?>"
          data-sf-anim-target="<?php echo esc_attr(self::k($scope, 'rootMargin')); ?>">
        <div class="sf-anim__muted">Custom root margin is for edge cases.</div>
      </div>
    </div>
  </div>
</article>
<?php
}
}