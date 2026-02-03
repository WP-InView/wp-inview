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

		$registry = SF_Anim_Schema::presets_registry();
		$presets  = is_array($settings['animation']['presets'] ?? null) ? $settings['animation']['presets'] : [];

		?>
<section class="sf-anim__section" id="sf-anim-module-presets">
  <div class="sf-anim__section-head">
    <h2 class="sf-anim__h2">Animation presets</h2>
    <p class="sf-anim__hint">Global defaults used when a block uses global settings.</p>
  </div>

  <div class="sf-anim__cards">
    <?php foreach ($registry as $presetKey => $presetDef): ?>
    <?php
    	$presetKey = (string) $presetKey;
    			$current   = is_array($presets[$presetKey] ?? null) ? $presets[$presetKey] : [];
    			self::render_card($presetKey, $presetDef, $current, $fields, $uiAnim);
    		?>
    <?php endforeach; ?>
  </div>
</section>
<?php
	}

	private static function render_card(string $presetKey, array $presetDef, array $current, array $fields, array $uiAnim): void {
		$isMove = $presetKey === 'move';

		$f = is_array($presetDef['fields'] ?? null) ? $presetDef['fields'] : [];

		$durationMeta = $fields['duration'] ?? ['min' => 100, 'max' => 1200, 'extendedMax' => 5000, 'step' => 50];
		$delayMeta    = $fields['delay'] ?? ['min' => 0, 'max' => 5000, 'step' => 50];
		$distMeta     = $fields['distance'] ?? ['min' => 0, 'max' => 200, 'step' => 1];
		$opMeta       = $fields['opacityFrom'] ?? ['min' => 0, 'max' => 1, 'step' => 0.05];
		$thrMeta      = $fields['threshold'] ?? ['min' => 0, 'max' => 1, 'step' => 0.05];

		$once             = (bool) ($current['once'] ?? ($f['once']['default'] ?? true));
		$direction        = (string) ($current['direction'] ?? ($f['direction']['default'] ?? 'up'));
		$distance         = (int) ($current['distance'] ?? ($f['distance']['default'] ?? 24));
		$opacityFrom      = (float) ($current['opacityFrom'] ?? ($f['opacityFrom']['default'] ?? 0));
		$duration         = (int) ($current['duration'] ?? ($f['duration']['default'] ?? 650));
		$delay            = (int) ($current['delay'] ?? ($f['delay']['default'] ?? 0));
		$easing           = (string) ($current['easing'] ?? ($f['easing']['default'] ?? 'cubic-bezier(0.22, 1, 0.36, 1)'));
		$threshold        = (float) ($current['threshold'] ?? ($f['threshold']['default'] ?? 0.15));
		$rootMargin       = (string) ($current['rootMargin'] ?? ($f['rootMargin']['default'] ?? '0px 0px -10% 0px'));
		$extendedDuration = (bool) ($current['extendedDuration'] ?? false);

		$maxDefault  = (int) ($durationMeta['max'] ?? 1200);
		$maxExtended = (int) ($durationMeta['extendedMax'] ?? 5000);

		$title = $presetKey === 'fade' ? 'Fade' : 'Move';
		$desc  = $presetKey === 'fade' ? 'Opacity only.' : 'Translate with optional fade.';

		?>
<article class="sf-anim-card" data-sf-anim-card="1" data-sf-preset="<?php echo esc_attr($presetKey); ?>">
  <header class="sf-anim-card__head">
    <h3 class="sf-anim-card__title"><?php echo esc_html($title); ?></h3>
    <p class="sf-anim-card__desc"><?php echo esc_html($desc); ?></p>
  </header>

  <div class="sf-anim-card__body">

    <div class="sf-anim-row">
      <label class="sf-anim-label">Animate once</label>
      <div class="sf-anim-toggle">
        <input type="hidden" name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'once'])); ?>"
          value="0">
        <input class="sf-anim-toggle__input" type="checkbox"
          name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'once'])); ?>" value="1"
          <?php checked($once); ?>>
        <span class="sf-anim-toggle__text">Run only on first view</span>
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
        <label class="sf-anim-label">Distance</label>
        <input class="sf-anim-input" type="number" min="<?php echo esc_attr((string) ($distMeta['min'] ?? 0)); ?>"
          max="<?php echo esc_attr((string) ($distMeta['max'] ?? 200)); ?>"
          step="<?php echo esc_attr((string) ($distMeta['step'] ?? 1)); ?>"
          name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'distance'])); ?>"
          value="<?php echo esc_attr((string) $distance); ?>">
      </div>
    </div>
    <?php endif; ?>

    <div class="sf-anim-row">
      <label class="sf-anim-label">Opacity from</label>
      <input class="sf-anim-input" type="number" min="<?php echo esc_attr((string) ($opMeta['min'] ?? 0)); ?>"
        max="<?php echo esc_attr((string) ($opMeta['max'] ?? 1)); ?>"
        step="<?php echo esc_attr((string) ($opMeta['step'] ?? 0.05)); ?>"
        name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'opacityFrom'])); ?>"
        value="<?php echo esc_attr((string) $opacityFrom); ?>">
    </div>

    <div class="sf-anim-row sf-anim-row--split">
      <div>
        <label class="sf-anim-label">Duration</label>
        <input class="sf-anim-input" type="number" data-sf-duration-input="1"
          min="<?php echo esc_attr((string) ($durationMeta['min'] ?? 100)); ?>"
          max="<?php echo esc_attr((string) ($extendedDuration ? $maxExtended : $maxDefault)); ?>"
          step="<?php echo esc_attr((string) ($durationMeta['step'] ?? 50)); ?>"
          name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'duration'])); ?>"
          value="<?php echo esc_attr((string) $duration); ?>">
      </div>
      <div>
        <label class="sf-anim-label">Delay</label>
        <input class="sf-anim-input" type="number" min="<?php echo esc_attr((string) ($delayMeta['min'] ?? 0)); ?>"
          max="<?php echo esc_attr((string) ($delayMeta['max'] ?? 5000)); ?>"
          step="<?php echo esc_attr((string) ($delayMeta['step'] ?? 50)); ?>"
          name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'delay'])); ?>"
          value="<?php echo esc_attr((string) $delay); ?>">
      </div>
    </div>

    <div class="sf-anim-row">
      <label class="sf-anim-label">Extended duration range</label>
      <div class="sf-anim-toggle">
        <input type="hidden"
          name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'extendedDuration'])); ?>"
          value="0">
        <input class="sf-anim-toggle__input" type="checkbox" data-sf-extended-duration="1"
          data-max-default="<?php echo esc_attr((string) $maxDefault); ?>"
          data-max-extended="<?php echo esc_attr((string) $maxExtended); ?>"
          name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'extendedDuration'])); ?>"
          value="1" <?php checked($extendedDuration); ?>>
        <span class="sf-anim-toggle__text">Allow up to <?php echo esc_html((string) $maxExtended); ?>ms</span>
      </div>
    </div>

    <div class="sf-anim-row sf-anim-row--split">
      <div>
        <label class="sf-anim-label">Easing</label>
        <select class="sf-anim-select" data-sf-easing-select="1">
          <option value="__custom__">Custom…</option>
          <?php foreach (($uiAnim['easing'] ?? []) as $row): ?>
          <?php if (! is_array($row) || ($row['type'] ?? '') !== 'preset') {
          				continue;
          			}
          		?>
          <option value="<?php echo esc_attr((string) $row['value']); ?>">
            <?php echo esc_html((string) $row['label']); ?></option>
          <?php endforeach; ?>
        </select>

        <div class="sf-anim-inline" data-sf-easing-custom-wrap="1">
          <input class="sf-anim-input" type="text" data-sf-easing-input="1"
            name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'easing'])); ?>"
            value="<?php echo esc_attr($easing); ?>">
        </div>
      </div>

      <div>
        <label class="sf-anim-label">Trigger</label>
        <select class="sf-anim-select" data-sf-trigger-select="1">
          <option value="__custom__">Custom…</option>
          <?php foreach (($uiAnim['triggers'] ?? []) as $row): ?>
          <?php if (! is_array($row) || ($row['type'] ?? '') !== 'preset') {
          				continue;
          			}
          		?>
          <option value="<?php echo esc_attr((string) $row['key']); ?>"><?php echo esc_html((string) $row['label']); ?>
          </option>
          <?php endforeach; ?>
        </select>

        <div class="sf-anim-inline" data-sf-trigger-custom-wrap="1">
          <div class="sf-anim-row sf-anim-row--split">
            <div>
              <label class="sf-anim-label">Threshold</label>
              <input class="sf-anim-input" type="number" data-sf-trigger-threshold="1"
                min="<?php echo esc_attr((string) ($thrMeta['min'] ?? 0)); ?>"
                max="<?php echo esc_attr((string) ($thrMeta['max'] ?? 1)); ?>"
                step="<?php echo esc_attr((string) ($thrMeta['step'] ?? 0.05)); ?>"
                name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'threshold'])); ?>"
                value="<?php echo esc_attr((string) $threshold); ?>">
            </div>
            <div>
              <label class="sf-anim-label">Root margin</label>
              <input class="sf-anim-input" type="text" data-sf-trigger-rootMargin="1"
                maxlength="<?php echo esc_attr((string) (($fields['rootMargin']['maxLen'] ?? 60))); ?>"
                name="<?php echo esc_attr(self::opt_name(['animation', 'presets', $presetKey, 'rootMargin'])); ?>"
                value="<?php echo esc_attr($rootMargin); ?>">
            </div>
          </div>
          <p class="sf-anim__muted"><?php echo esc_html((string) ($fields['rootMargin']['help'] ?? '')); ?></p>
        </div>
      </div>
    </div>

    <div class="sf-anim-preview" data-sf-preview="1">
      <div class="sf-anim-preview__box">
        <div class="sf-anim-preview__item sf-anim--preview-in">Preview</div>
      </div>
      <button class="sf-anim-btn" type="button" data-sf-preview-replay="1">Replay</button>
    </div>

  </div>
</article>
<?php
	}

	private static function opt_name(array $path): string {
		$key  = SF_Anim_Settings::OPTION_KEY;
		$name = $key;
		foreach ($path as $seg) {
			$name .= '[' . $seg . ']';
		}

		return $name;
	}
}