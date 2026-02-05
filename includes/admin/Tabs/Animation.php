<?php
	// includes/admin/Tabs/Animation.php

	if (! defined('ABSPATH')) {
	exit;
	}

	final class SF_Anim_Admin_Tab_Animation {

	private static function get_ui_num(array $ui_fields, string $key): array {
		$field = $ui_fields[$key] ?? [];
		return is_array($field) ? $field : [];
	}

	private static function num_attrs(array $field, bool $extended = false): string {
		$min  = isset($field['min']) ? (float) $field['min'] : null;
		$max  = null;
		$step = isset($field['step']) ? (float) $field['step'] : null;

		if ($extended && isset($field['extendedMax'])) {
			$max = (float) $field['extendedMax'];
		} elseif (isset($field['max'])) {
			$max = (float) $field['max'];
		}

		$out = '';
		if ($min !== null) {
			$out .= ' min="' . esc_attr((string) $min) . '"';
		}
		if ($max !== null) {
			$out .= ' max="' . esc_attr((string) $max) . '"';
		}
		if ($step !== null) {
			$out .= ' step="' . esc_attr((string) $step) . '"';
		}
		return $out;
	}

	private static function text_attrs(array $field): string {
		$maxLen = isset($field['maxLen']) ? (int) $field['maxLen'] : 0;
		return $maxLen > 0 ? ' maxlength="' . esc_attr((string) $maxLen) . '"' : '';
	}

	public static function render(): void {
		$settings = SF_Anim_Settings::get();

		$presets = $settings['animation']['presets'] ?? [];
		if (! is_array($presets)) {
			$presets = [];
		}

		$order = ['move', 'fade'];
		$keys  = array_values(array_unique(array_merge($order, array_keys($presets))));

		$ui = SF_Anim_Schema::ui_schema();

		$anim_ui       = $ui['animation'] ?? [];
		$anim_fields   = is_array($anim_ui['fields'] ?? null) ? $anim_ui['fields'] : [];
		$easing_rows   = is_array($anim_ui['easing'] ?? null) ? $anim_ui['easing'] : [];
		$trigger_rows  = is_array($anim_ui['triggers'] ?? null) ? $anim_ui['triggers'] : [];
		$opacity_chips = $anim_fields['opacityFrom']['chips'] ?? [];
		if (! is_array($opacity_chips)) {
			$opacity_chips = [];
		}

		// Numeric field configs from schema (single source of truth).
		$ui_duration    = self::get_ui_num($anim_fields, 'duration');
		$ui_delay       = self::get_ui_num($anim_fields, 'delay');
		$ui_distance    = self::get_ui_num($anim_fields, 'distance');
		$ui_opacityFrom = self::get_ui_num($anim_fields, 'opacityFrom');
		$ui_threshold   = self::get_ui_num($anim_fields, 'threshold');
		$ui_rootMargin  = is_array($anim_fields['rootMargin'] ?? null) ? $anim_fields['rootMargin'] : [];

		?>
<div class="sf-anim-card-wrap">
  <div class="sf-anim-card__head">
    <div>
      <h2 class="sf-anim-card__title">Animation presets</h2>
      <p class="sf-anim-card__desc">Global defaults used when a block uses global settings.</p>
    </div>
  </div>

  <div class="sf-anim-row">
    <?php foreach ($keys as $preset_key): ?>
    <?php
    	$p = $presets[$preset_key] ?? [];
    			if (! is_array($p)) {
    				$p = [];
    			}

    			$once = array_key_exists('once', $p) ? (bool) $p['once'] : false;

    			$direction = isset($p['direction']) ? (string) $p['direction'] : 'up';
    			$distance  = isset($p['distance']) ? (int) $p['distance'] : (int) ($ui_distance['min'] ?? 24);

    			$opacityFrom = isset($p['opacityFrom']) ? (string) $p['opacityFrom'] : '0';
    			$duration    = isset($p['duration']) ? (int) $p['duration'] : (int) ($ui_duration['min'] ?? 650);
    			$delay       = isset($p['delay']) ? (int) $p['delay'] : (int) ($ui_delay['min'] ?? 0);

    			$easing     = isset($p['easing']) ? (string) $p['easing'] : 'cubic-bezier(0.22, 1, 0.36, 1)';
    			$threshold  = isset($p['threshold']) ? (float) $p['threshold'] : (float) ($ui_threshold['min'] ?? 0.15);
    			$rootMargin = isset($p['rootMargin']) ? (string) $p['rootMargin'] : (string) ($ui_rootMargin['example'] ?? '0px 0px -10% 0px');

    			$title = ($preset_key === 'move') ? 'Move' : (($preset_key === 'fade') ? 'Fade' : strtoupper((string) $preset_key));
    		?>

    <div class="sf-anim-card" data-sf-anim-card="1" data-sf-preset="<?php echo esc_attr($preset_key); ?>">
      <div class="sf-anim-card__head">
        <div>
          <h3 class="sf-anim-card__title"><?php echo esc_html($title); ?></h3>
          <p class="sf-anim-card__desc">
            Applies to blocks using preset <code><?php echo esc_html($preset_key); ?></code>.
          </p>
        </div>
      </div>

      <div class="sf-anim-row">

        <div class="sf-anim-field">
          <div>
            <div class="sf-anim-field__label">Animate once</div>
            <p class="sf-anim-field__help">Run only on first view.</p>
          </div>
          <div>
            <label class="sf-anim-switch">
              <input type="hidden"
                name="<?php echo esc_attr("sf_anim_settings[animation][presets][$preset_key][once]"); ?>" value="0" />
              <input type="checkbox"
                name="<?php echo esc_attr("sf_anim_settings[animation][presets][$preset_key][once]"); ?>" value="1"
                <?php checked($once, true); ?> />
              <span class="sf-anim-switch__control" aria-hidden="true"></span>
              <span class="sf-anim-switch__text"><?php echo $once ? 'On' : 'Off'; ?></span>
            </label>
          </div>
        </div>

        <?php if ($preset_key === 'move'): ?>
        <div class="sf-anim-field">
          <div>
            <div class="sf-anim-field__label">Direction</div>
            <p class="sf-anim-field__help">Where the element comes from.</p>
          </div>
          <div>
            <select name="<?php echo esc_attr("sf_anim_settings[animation][presets][$preset_key][direction]"); ?>">
              <?php
              	$dirs = ['up' => 'Up', 'down' => 'Down', 'left' => 'Left', 'right' => 'Right'];
              			foreach ($dirs as $k => $label) {
              				printf(
              					'<option value="%s"%s>%s</option>',
              					esc_attr($k),
              					selected($direction, $k, false),
              					esc_html($label)
              				);
              			}
              		?>
            </select>
          </div>
        </div>

        <div class="sf-anim-field">
          <div>
            <div class="sf-anim-field__label">Distance</div>
            <p class="sf-anim-field__help">How far the element moves (px).</p>
          </div>
          <div>
            <input type="number" <?php echo self::num_attrs($ui_distance); ?>
              name="<?php echo esc_attr("sf_anim_settings[animation][presets][$preset_key][distance]"); ?>"
              value="<?php echo esc_attr((string) $distance); ?>" />
          </div>
        </div>
        <?php endif; ?>

        <div class="sf-anim-field">
          <div>
            <div class="sf-anim-field__label">Opacity from</div>
            <p class="sf-anim-field__help">Pick a start transparency. Custom unlocks manual value.</p>
          </div>
          <div data-sf-chip-group="opacity">
            <input type="hidden" data-sf-value="1"
              name="<?php echo esc_attr("sf_anim_settings[animation][presets][$preset_key][opacityFrom]"); ?>"
              value="<?php echo esc_attr((string) $opacityFrom); ?>" />

            <div class="sf-anim-chips">
              <?php foreach ($opacity_chips as $chip): ?>
              <div class="sf-anim-chip" data-value="<?php echo esc_attr((string) ($chip['value'] ?? '')); ?>">
                <span class="sf-anim-chip__dot" aria-hidden="true"></span>
                <span><?php echo esc_html((string) ($chip['label'] ?? '')); ?></span>
              </div>
              <?php endforeach; ?>
            </div>

            <div class="sf-anim-inline" data-sf-custom-wrap="1">
              <input type="number" <?php echo self::num_attrs($ui_opacityFrom); ?> data-sf-custom-input="1"
                value="<?php echo esc_attr((string) $opacityFrom); ?>" />
              <div class="sf-anim-field__help">Example: 0.35</div>
            </div>
          </div>
        </div>

        <div class="sf-anim-field">
          <div>
            <div class="sf-anim-field__label">Duration</div>
            <p class="sf-anim-field__help">Animation time (ms).</p>
          </div>
          <div class="sf-anim-inline">
            <input type="number" <?php echo self::num_attrs($ui_duration, true); ?> data-sf-duration-input="1"
              name="<?php echo esc_attr("sf_anim_settings[animation][presets][$preset_key][duration]"); ?>"
              value="<?php echo esc_attr((string) $duration); ?>" />
          </div>
        </div>

        <div class="sf-anim-field">
          <div>
            <div class="sf-anim-field__label">Delay</div>
            <p class="sf-anim-field__help">Wait before starting (ms).</p>
          </div>
          <div>
            <input type="number" <?php echo self::num_attrs($ui_delay); ?>
              name="<?php echo esc_attr("sf_anim_settings[animation][presets][$preset_key][delay]"); ?>"
              value="<?php echo esc_attr((string) $delay); ?>" />
          </div>
        </div>

        <div class="sf-anim-field">
          <div>
            <div class="sf-anim-field__label">Easing</div>
            <p class="sf-anim-field__help">Pick a feel. Custom unlocks the curve input.</p>
          </div>
          <div data-sf-chip-group="easing">
            <input type="hidden" data-sf-value="1"
              name="<?php echo esc_attr("sf_anim_settings[animation][presets][$preset_key][easing]"); ?>"
              value="<?php echo esc_attr((string) $easing); ?>" />

            <div class="sf-anim-chips">
              <?php foreach ($easing_rows as $row): ?>
              <?php
              	$type = is_string($row['type'] ?? null) ? (string) $row['type'] : 'preset';
              			if ($type === 'custom') {
              				continue;
              			}
              			$val = (string) ($row['value'] ?? '');
              			$lbl = (string) ($row['label'] ?? 'Preset');
              		?>
              <div class="sf-anim-chip" data-value="<?php echo esc_attr($val); ?>">
                <span class="sf-anim-chip__dot" aria-hidden="true"></span>
                <span><?php echo esc_html($lbl); ?></span>
              </div>
              <?php endforeach; ?>

              <div class="sf-anim-chip" data-value="custom">
                <span class="sf-anim-chip__dot" aria-hidden="true"></span>
                <span>Custom…</span>
              </div>
            </div>

            <div class="sf-anim-inline" data-sf-custom-wrap="1">
              <input type="text" data-sf-custom-input="1" value="<?php echo esc_attr((string) $easing); ?>"
                placeholder="cubic-bezier(0.22, 1, 0.36, 1)" <?php echo self::text_attrs(['maxLen' => 120]); ?> />
            </div>

            <p class="sf-anim-field__help sf-anim-field__help--spaced">
              Tip: if you don’t know what to pick, choose <strong>Smooth</strong>.
            </p>
          </div>
        </div>

        <div class="sf-anim-field">
          <div>
            <div class="sf-anim-field__label">Trigger</div>
            <p class="sf-anim-field__help">Choose when the animation starts. Custom unlocks manual values.</p>
          </div>

          <div data-sf-chip-group="trigger">
            <div class="sf-anim-chips">
              <?php foreach ($trigger_rows as $row): ?>
              <?php
              	$type = is_string($row['type'] ?? null) ? (string) $row['type'] : 'preset';
              			if ($type !== 'preset') {
              				continue;
              			}

              			$key = is_string($row['key'] ?? null) ? (string) $row['key'] : '';
              			$lbl = is_string($row['label'] ?? null) ? (string) $row['label'] : 'Preset';
              			if (! $key) {
              				continue;
              			}
              		?>
              <div class="sf-anim-chip" data-key="<?php echo esc_attr($key); ?>">
                <span class="sf-anim-chip__dot" aria-hidden="true"></span>
                <span><?php echo esc_html($lbl); ?></span>
              </div>
              <?php endforeach; ?>

              <div class="sf-anim-chip" data-key="custom">
                <span class="sf-anim-chip__dot" aria-hidden="true"></span>
                <span>Custom…</span>
              </div>
            </div>

            <div class="sf-anim-row" data-sf-custom-wrap="1">
              <div class="sf-anim-field">
                <div>
                  <div class="sf-anim-field__label">Trigger threshold</div>
                  <p class="sf-anim-field__help">How much needs to be visible (0–1).</p>
                </div>
                <div>
                  <input type="number" <?php echo self::num_attrs($ui_threshold); ?> data-sf-trigger-threshold="1"
                    name="<?php echo esc_attr("sf_anim_settings[animation][presets][$preset_key][threshold]"); ?>"
                    value="<?php echo esc_attr((string) $threshold); ?>" />
                </div>
              </div>

              <div class="sf-anim-field">
                <div>
                  <div class="sf-anim-field__label">Root margin</div>
                  <p class="sf-anim-field__help">Example:
                    <code><?php echo esc_html((string) ($ui_rootMargin['example'] ?? '0px 0px -10% 0px')); ?></code>.
                  </p>
                </div>
                <div>
                  <input type="text" <?php echo self::text_attrs($ui_rootMargin); ?> data-sf-trigger-rootMargin="1"
                    name="<?php echo esc_attr("sf_anim_settings[animation][presets][$preset_key][rootMargin]"); ?>"
                    value="<?php echo esc_attr((string) $rootMargin); ?>"
                    placeholder="<?php echo esc_attr((string) ($ui_rootMargin['example'] ?? '0px 0px -10% 0px')); ?>" />
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php
}
}