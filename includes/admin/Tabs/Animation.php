<?php
	if (! defined('ABSPATH')) {
	exit;
	}

	final class SF_Anim_Admin_Tab_Animation {

	public static function render(): void {
		$settings = SF_Anim_Settings::get();
		$ui       = SF_Anim_Schema::ui_schema();

		$uiAnim   = is_array($ui['animation'] ?? null) ? $ui['animation'] : [];
		$fields   = is_array($uiAnim['fields'] ?? null) ? $uiAnim['fields'] : [];
		$easing   = is_array($uiAnim['easing'] ?? null) ? $uiAnim['easing'] : [];
		$triggers = is_array($uiAnim['triggers'] ?? null) ? $uiAnim['triggers'] : [];

		$presets  = is_array($settings['animation']['presets'] ?? null) ? $settings['animation']['presets'] : [];
		$defaults = SF_Anim_Schema::defaults();

		?>
<section class="sf-anim__section" id="sf-anim-module-animation">
  <div class="sf-anim__section-head">
    <h2 class="sf-anim__h2">Animation presets</h2>
    <p class="sf-anim__hint">Global defaults used when a block uses global settings.</p>
  </div>

  <div class="sf-anim__cards">
    <?php foreach (SF_Anim_Schema::presets_registry() as $presetKey => $presetDef): ?>
    <?php
    	$isMove = $presetKey === 'move';

    			$preset         = is_array($presets[$presetKey] ?? null) ? $presets[$presetKey] : [];
    			$defaultsPreset = is_array($defaults['defaults']['animation']['presets'][$presetKey] ?? null)
    				? $defaults['defaults']['animation']['presets'][$presetKey]
    				: [];

    			$once = (bool) ($preset['once'] ?? $defaultsPreset['once'] ?? true);

    			$direction = (string) ($preset['direction'] ?? $defaultsPreset['direction'] ?? 'up');
    			$distance  = (int) ($preset['distance'] ?? $defaultsPreset['distance'] ?? 24);

    			$opacityFrom = (float) ($preset['opacityFrom'] ?? $defaultsPreset['opacityFrom'] ?? 0);
    			$duration    = (int) ($preset['duration'] ?? $defaultsPreset['duration'] ?? 650);
    			$delay       = (int) ($preset['delay'] ?? $defaultsPreset['delay'] ?? 0);
    			$easingValue = (string) ($preset['easing'] ?? $defaultsPreset['easing'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)');
    			$threshold   = (float) ($preset['threshold'] ?? $defaultsPreset['threshold'] ?? 0.15);
    			$rootMargin  = (string) ($preset['rootMargin'] ?? $defaultsPreset['rootMargin'] ?? '0px 0px -10% 0px');

    			$extendedDuration = (bool) ($preset['extendedDuration'] ?? false);

    			$durationMeta   = is_array($fields['duration'] ?? null) ? $fields['duration'] : ['min' => 100, 'max' => 1200, 'extendedMax' => 5000, 'step' => 50];
    			$delayMeta      = is_array($fields['delay'] ?? null) ? $fields['delay'] : ['min' => 0, 'max' => 5000, 'step' => 50];
    			$distanceMeta   = is_array($fields['distance'] ?? null) ? $fields['distance'] : ['min' => 0, 'max' => 200, 'step' => 1];
    			$opacityMeta    = is_array($fields['opacityFrom'] ?? null) ? $fields['opacityFrom'] : ['min' => 0, 'max' => 1, 'step' => 0.05];
    			$thresholdMeta  = is_array($fields['threshold'] ?? null) ? $fields['threshold'] : ['min' => 0, 'max' => 1, 'step' => 0.05];
    			$rootMarginHelp = (string) ($fields['rootMargin']['help'] ?? 'IntersectionObserver rootMargin. Example: "0px 0px -10% 0px".');
    		?>
    <article class="sf-anim-card" data-sf-anim-card="1" data-sf-preset="<?php echo esc_attr($presetKey); ?>">
      <header class="sf-anim-card__head">
        <h3 class="sf-anim-card__title"><?php echo esc_html(ucfirst($presetKey)); ?></h3>
        <p class="sf-anim-card__desc"><?php echo esc_html((string) ($presetDef['description'] ?? '')); ?></p>
      </header>

      <div class="sf-anim-card__body">

        <div class="sf-anim-row">
          <label class="sf-anim-label">Animate once</label>
          <div class="sf-anim-toggle">
            <input type="hidden"
              name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'once'])); ?>" value="0">
            <input class="sf-anim-toggle__input" type="checkbox"
              name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'once'])); ?>" value="1"
              <?php checked($once); ?>>
            <span class="sf-anim-toggle__text">Animate once</span>
            <p class="sf-anim__help">When enabled, the animation runs once per page load. If disabled, it can replay
              when the element re-enters the viewport.</p>
          </div>
        </div>

        <?php if ($isMove): ?>
        <div class="sf-anim-row sf-anim-row--split">
          <div>
            <label class="sf-anim-label">Direction</label>
            <select class="sf-anim-select"
              name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'direction'])); ?>">
              <option value="up" <?php selected($direction, 'up'); ?>>Up</option>
              <option value="down" <?php selected($direction, 'down'); ?>>Down</option>
              <option value="left" <?php selected($direction, 'left'); ?>>Left</option>
              <option value="right" <?php selected($direction, 'right'); ?>>Right</option>
            </select>
          </div>

          <div>
            <label class="sf-anim-label">Distance (px)</label>
            <input class="sf-anim-input" type="number"
              min="<?php echo esc_attr((string) ($distanceMeta['min'] ?? 0)); ?>"
              max="<?php echo esc_attr((string) ($distanceMeta['max'] ?? 200)); ?>"
              step="<?php echo esc_attr((string) ($distanceMeta['step'] ?? 1)); ?>"
              name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'distance'])); ?>"
              value="<?php echo esc_attr((string) $distance); ?>">
          </div>
        </div>
        <?php endif; ?>

        <div class="sf-anim-row sf-anim-row--split">
          <div>
            <label class="sf-anim-label">Opacity from</label>
            <input class="sf-anim-input" type="number"
              min="<?php echo esc_attr((string) ($opacityMeta['min'] ?? 0)); ?>"
              max="<?php echo esc_attr((string) ($opacityMeta['max'] ?? 1)); ?>"
              step="<?php echo esc_attr((string) ($opacityMeta['step'] ?? 0.05)); ?>"
              name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'opacityFrom'])); ?>"
              value="<?php echo esc_attr((string) $opacityFrom); ?>">
          </div>

          <div>
            <label class="sf-anim-label">Duration (ms)</label>
            <input class="sf-anim-input" type="number" data-sf-duration-input="1"
              min="<?php echo esc_attr((string) ($durationMeta['min'] ?? 100)); ?>"
              max="<?php echo esc_attr((string) ($durationMeta['max'] ?? 1200)); ?>"
              step="<?php echo esc_attr((string) ($durationMeta['step'] ?? 50)); ?>"
              name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'duration'])); ?>"
              value="<?php echo esc_attr((string) $duration); ?>">
          </div>
        </div>

        <div class="sf-anim-row">
          <label class="sf-anim-label">Extended duration</label>
          <div class="sf-anim-toggle">
            <input type="hidden"
              name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'extendedDuration'])); ?>"
              value="0">
            <input class="sf-anim-toggle__input" type="checkbox" data-sf-extended-duration="1"
              data-max-default="<?php echo esc_attr((string) ($durationMeta['max'] ?? 1200)); ?>"
              data-max-extended="<?php echo esc_attr((string) ($durationMeta['extendedMax'] ?? 5000)); ?>"
              name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'extendedDuration'])); ?>"
              value="1" <?php checked($extendedDuration); ?>>
            <span class="sf-anim-toggle__text">Allow up to
              <?php echo esc_html((string) ($durationMeta['extendedMax'] ?? 5000)); ?>ms</span>
          </div>
        </div>

        <div class="sf-anim-row">
          <label class="sf-anim-label">Delay (ms)</label>
          <input class="sf-anim-input" type="number" min="<?php echo esc_attr((string) ($delayMeta['min'] ?? 0)); ?>"
            max="<?php echo esc_attr((string) ($delayMeta['max'] ?? 5000)); ?>"
            step="<?php echo esc_attr((string) ($delayMeta['step'] ?? 50)); ?>"
            name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'delay'])); ?>"
            value="<?php echo esc_attr((string) $delay); ?>">
        </div>

        <div class="sf-anim-row">
          <label class="sf-anim-label">Easing</label>
          <select class="sf-anim-select" data-sf-easing-select="1">
            <?php foreach ($easing as $row): ?>
            <?php if (($row['type'] ?? '') !== 'preset') {
            				continue;
            			}
            		?>
            <option value="<?php echo esc_attr((string) ($row['value'] ?? '')); ?>">
              <?php echo esc_html((string) ($row['label'] ?? '')); ?></option>
            <?php endforeach; ?>
            <option value="__custom__">Custom…</option>
          </select>

          <div data-sf-easing-custom-wrap="1" style="display:none; margin-top:8px;">
            <input class="sf-anim-input" data-sf-easing-input="1" type="text"
              name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'easing'])); ?>"
              value="<?php echo esc_attr($easingValue); ?>">
            <p class="sf-anim__help">Example: cubic-bezier(0.2, 0.9, 0.2, 1)</p>
          </div>

          <input type="hidden"
            name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'easing'])); ?>"
            value="<?php echo esc_attr($easingValue); ?>" data-sf-easing-input="1">
        </div>

        <div class="sf-anim-row">
          <label class="sf-anim-label">Trigger</label>
          <select class="sf-anim-select" data-sf-trigger-select="1">
            <?php foreach ($triggers as $row): ?>
            <?php if (($row['type'] ?? '') !== 'preset') {
            				continue;
            			}
            		?>
            <option value="<?php echo esc_attr((string) ($row['key'] ?? '')); ?>">
              <?php echo esc_html((string) ($row['label'] ?? '')); ?></option>
            <?php endforeach; ?>
            <option value="__custom__">Custom…</option>
          </select>

          <div data-sf-trigger-custom-wrap="1" style="display:none; margin-top:8px;">
            <div class="sf-anim-row sf-anim-row--split" style="margin:0;">
              <div>
                <label class="sf-anim-label">Threshold</label>
                <input class="sf-anim-input" data-sf-trigger-threshold="1" type="number"
                  min="<?php echo esc_attr((string) ($thresholdMeta['min'] ?? 0)); ?>"
                  max="<?php echo esc_attr((string) ($thresholdMeta['max'] ?? 1)); ?>"
                  step="<?php echo esc_attr((string) ($thresholdMeta['step'] ?? 0.05)); ?>"
                  name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'threshold'])); ?>"
                  value="<?php echo esc_attr((string) $threshold); ?>">
              </div>
              <div>
                <label class="sf-anim-label">Root margin</label>
                <input class="sf-anim-input" data-sf-trigger-rootMargin="1" type="text"
                  name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'rootMargin'])); ?>"
                  value="<?php echo esc_attr($rootMargin); ?>">
              </div>
            </div>
            <p class="sf-anim__help"><?php echo esc_html($rootMarginHelp); ?></p>
          </div>

          <input type="hidden"
            name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'threshold'])); ?>"
            value="<?php echo esc_attr((string) $threshold); ?>" data-sf-trigger-threshold="1">
          <input type="hidden"
            name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'rootMargin'])); ?>"
            value="<?php echo esc_attr($rootMargin); ?>" data-sf-trigger-rootMargin="1">
        </div>

        <div class="sf-anim-row">
          <label class="sf-anim-label">Preview</label>
          <div class="sf-anim-preview" data-sf-preview="1">
            <div class="sf-anim-preview__stage">
              <div class="sf-anim-preview__item">Preview</div>
            </div>
            <button type="button" class="button" data-sf-preview-replay="1">Replay</button>
          </div>
        </div>

      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>
<?php
	}

	private static function opt_name(array $path): string {
		$out = SF_Anim_Settings::OPTION_KEY;
		foreach ($path as $p) {
			$out .= '[' . (string) $p . ']';
		}
		return $out;
	}
}