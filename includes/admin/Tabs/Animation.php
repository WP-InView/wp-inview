<?php
	// includes/admin/Tabs/Animation.php

	if (! defined('ABSPATH')) {
	exit;
	}

	final class WP_InView_Admin_Tab_Animation {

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
		$settings = WP_InView_Settings::get();

		$presets = $settings['animation']['presets'] ?? [];
		if (! is_array($presets)) {
			$presets = [];
		}

		$order = ['move', 'fade', 'zoom'];
		$keys  = array_values(array_unique(array_merge($order, array_keys($presets))));

		$ui = WP_InView_Schema::ui_schema();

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
		$ui_scaleFrom   = self::get_ui_num($anim_fields, 'scaleFrom');
		$ui_rubberMode  = is_array($anim_fields['rubberMode'] ?? null) ? $anim_fields['rubberMode'] : [];
		$ui_rubberAmp   = self::get_ui_num($anim_fields, 'rubberAmp');
		$ui_opacityFrom = self::get_ui_num($anim_fields, 'opacityFrom');
		$ui_threshold   = self::get_ui_num($anim_fields, 'threshold');
		$ui_rootMargin  = is_array($anim_fields['rootMargin'] ?? null) ? $anim_fields['rootMargin'] : [];

		?>
<div class="wp-inview-card-wrap">
  <div class="wp-inview-card__head">
    <div>
      <h2 class="wp-inview-card__title">Animation presets</h2>
      <p class="wp-inview-card__desc">Global defaults used when a block uses global settings.</p>
    </div>
  </div>

  <div class="wp-inview-row">
    <?php foreach ($keys as $preset_key): ?>
    <?php
    	$p = $presets[$preset_key] ?? [];
    			if (! is_array($p)) {
    				$p = [];
    			}

    			$once = array_key_exists('once', $p) ? (bool) $p['once'] : false;

    			$direction = isset($p['direction']) ? (string) $p['direction'] : 'up';
    			$distance  = isset($p['distance']) ? (int) $p['distance'] : (int) ($ui_distance['min'] ?? 24);

    			$zoomMode   = isset($p['zoomMode']) ? (string) $p['zoomMode'] : 'in';
    			$scaleFrom  = isset($p['scaleFrom']) ? (float) $p['scaleFrom'] : 0.85;
    			$rubberMode = isset($p['rubberMode']) ? (string) $p['rubberMode'] : 'off';
    			$rubberAmp  = isset($p['rubberAmp']) ? (float) $p['rubberAmp'] : 0.035;
    			$rubberBool = isset($p['rubber']) ? (bool) $p['rubber'] : false;

    			// Keep backward compatibility. Rubber bool is derived from rubberMode.
    			if ($preset_key === 'zoom') {
    				$rubberBool = ($rubberMode !== 'off');
    			}

    			$opacityFrom = isset($p['opacityFrom']) ? (string) $p['opacityFrom'] : '0';
    			$duration    = isset($p['duration']) ? (int) $p['duration'] : (int) ($ui_duration['min'] ?? 650);
    			$delay       = isset($p['delay']) ? (int) $p['delay'] : (int) ($ui_delay['min'] ?? 0);

    			$easing     = isset($p['easing']) ? (string) $p['easing'] : 'cubic-bezier(0.22, 1, 0.36, 1)';
    			$threshold  = isset($p['threshold']) ? (float) $p['threshold'] : (float) ($ui_threshold['min'] ?? 0.15);
    			$rootMargin = isset($p['rootMargin']) ? (string) $p['rootMargin'] : (string) ($ui_rootMargin['example'] ?? '0px 0px -10% 0px');

    			$title = ($preset_key === 'move') ? 'Move' : (($preset_key === 'fade') ? 'Fade' : (($preset_key === 'zoom') ? 'Zoom' : strtoupper((string) $preset_key)));
    		?>

    <div class="wp-inview-card" data-wp-inview-card="1" data-wp-inview-preset="<?php echo esc_attr($preset_key); ?>">
      <div class="wp-inview-card__head">
        <div>
          <h3 class="wp-inview-card__title"><?php echo esc_html($title); ?></h3>
          <p class="wp-inview-card__desc">
            Applies to blocks using preset <code><?php echo esc_html($preset_key); ?></code>.
          </p>
        </div>
      </div>

      <div class="wp-inview-row wp-inview-card__content">

        <div class="wp-inview-field">
          <div>
            <div class="wp-inview-field__label">Animate once</div>
            <p class="wp-inview-field__help">Run only on first view.</p>
          </div>
          <div>
            <label class="wp-inview-switch">
              <input type="hidden"
                name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][once]"); ?>" value="0" />
              <input type="checkbox"
                name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][once]"); ?>" value="1"
                <?php checked($once, true); ?> />
              <span class="wp-inview-switch__control" aria-hidden="true"></span>
              <span class="wp-inview-switch__text"><?php echo $once ? 'On' : 'Off'; ?></span>
            </label>
          </div>
        </div>

        <?php if ($preset_key === 'move'): ?>
        <div class="wp-inview-field">
          <div>
            <div class="wp-inview-field__label">Direction</div>
            <p class="wp-inview-field__help">Where the element comes from.</p>
          </div>
          <div>
            <select name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][direction]"); ?>">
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

        <div class="wp-inview-field">
          <div>
            <div class="wp-inview-field__label">Distance</div>
            <p class="wp-inview-field__help">How far the element moves (px).</p>
          </div>
          <div>
            <input type="number" <?php echo self::num_attrs($ui_distance); ?>
              name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][distance]"); ?>"
              value="<?php echo esc_attr((string) $distance); ?>" />
          </div>
        </div>
        <?php endif; ?>

        <?php if ($preset_key === 'zoom'): ?>
        <div class="wp-inview-field">
          <div>
            <div class="wp-inview-field__label">Zoom mode</div>
            <p class="wp-inview-field__help">In starts below 1, Out starts above 1. Always ends at 1.</p>
          </div>
          <div>
            <select data-wp-inview-zoom-mode="1"
              name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][zoomMode]"); ?>">
              <?php
              	$modes = ['in' => 'Zoom in', 'out' => 'Zoom out'];
              			foreach ($modes as $k => $label) {
              				printf(
              					'<option value="%s"%s>%s</option>',
              					esc_attr($k),
              					selected($zoomMode, $k, false),
              					esc_html($label)
              				);
              			}
              		?>
            </select>
          </div>
        </div>

        <div class="wp-inview-field">
          <div>
            <div class="wp-inview-field__label">Scale start</div>
            <p class="wp-inview-field__help">Shown as percent. Stored as scale. Example: 92% equals 0.92.</p>
          </div>
          <div class="wp-inview-inline" data-wp-inview-scale-wrap="1">
            <input type="hidden" data-wp-inview-scale-value="1"
              name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][scaleFrom]"); ?>"
              value="<?php echo esc_attr((string) $scaleFrom); ?>" />

            <input type="number" data-wp-inview-scale-percent="1"
              value="<?php echo esc_attr((string) round($scaleFrom * 100)); ?>" min="50" max="150" step="1" />
            <span class="wp-inview-suffix">%</span>
            <span class="wp-inview-field__help">Saved as <code
                data-wp-inview-scale-readout="1"><?php echo esc_html(number_format((float) $scaleFrom, 2, '.', '')); ?></code></span>
          </div>
        </div>

        <div class="wp-inview-field">
          <div>
            <div class="wp-inview-field__label">Rubber</div>
            <p class="wp-inview-field__help">Adds a small overshoot at the end. Custom unlocks amplitude.</p>
          </div>

          <div data-wp-inview-chip-group="rubber">
            <input type="hidden" data-wp-inview-value="1"
              name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][rubberMode]"); ?>"
              value="<?php echo esc_attr((string) $rubberMode); ?>" />

            <input type="hidden" data-wp-inview-rubber-amp="1"
              name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][rubberAmp]"); ?>"
              value="<?php echo esc_attr((string) $rubberAmp); ?>" />

            <input type="hidden" data-wp-inview-rubber-bool="1"
              name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][rubber]"); ?>"
              value="<?php echo esc_attr($rubberBool ? '1' : '0'); ?>" />

            <div class="wp-inview-chips">
              <?php
              	$rubberChips = is_array($ui_rubberMode['chips'] ?? null) ? $ui_rubberMode['chips'] : [];
              			foreach ($rubberChips as $chip) {
              				$val = (string) ($chip['value'] ?? '');
              				$lbl = (string) ($chip['label'] ?? '');
              				if ($val === '' || $lbl === '') {
              					continue;
              				}
              				printf(
              					'<div class="wp-inview-chip" data-key="%s"><span class="wp-inview-chip__dot" aria-hidden="true"></span><span>%s</span></div>',
              					esc_attr($val),
              					esc_html($lbl)
              				);
              			}
              		?>
            </div>

            <div class="wp-inview-inline" data-wp-inview-custom-wrap="1">
              <input type="number" data-wp-inview-rubber-amp-percent="1"
                value="<?php echo esc_attr((string) round($rubberAmp * 1000) / 10); ?>" min="0" max="10" step="0.5" />
              <span class="wp-inview-suffix">%</span>
              <span class="wp-inview-field__help">Example: 3.5% equals 0.035</span>
            </div>
          </div>
        </div>
        <?php endif; ?>

        <div class="wp-inview-field">
          <div>
            <div class="wp-inview-field__label">Opacity from</div>
            <p class="wp-inview-field__help">Pick a start transparency. Custom unlocks manual value.</p>
          </div>
          <div data-wp-inview-chip-group="opacity">
            <input type="hidden" data-wp-inview-value="1"
              name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][opacityFrom]"); ?>"
              value="<?php echo esc_attr((string) $opacityFrom); ?>" />

            <div class="wp-inview-chips">
              <?php foreach ($opacity_chips as $chip): ?>
              <div class="wp-inview-chip" data-value="<?php echo esc_attr((string) ($chip['value'] ?? '')); ?>">
                <span class="wp-inview-chip__dot" aria-hidden="true"></span>
                <span><?php echo esc_html((string) ($chip['label'] ?? '')); ?></span>
              </div>
              <?php endforeach; ?>
            </div>

            <div class="wp-inview-inline" data-wp-inview-custom-wrap="1">
              <input type="number" <?php echo self::num_attrs($ui_opacityFrom); ?> data-wp-inview-custom-input="1"
                value="<?php echo esc_attr((string) $opacityFrom); ?>" />
              <div class="wp-inview-field__help">Example: 0.35</div>
            </div>
          </div>
        </div>

        <div class="wp-inview-field">
          <div>
            <div class="wp-inview-field__label">Duration</div>
            <p class="wp-inview-field__help">Animation time (ms).</p>
          </div>
          <div class="wp-inview-inline">
            <input type="number" <?php echo self::num_attrs($ui_duration, true); ?> data-wp-inview-duration-input="1"
              name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][duration]"); ?>"
              value="<?php echo esc_attr((string) $duration); ?>" />
          </div>
        </div>

        <div class="wp-inview-field">
          <div>
            <div class="wp-inview-field__label">Delay</div>
            <p class="wp-inview-field__help">Wait before starting (ms).</p>
          </div>
          <div>
            <input type="number" <?php echo self::num_attrs($ui_delay); ?>
              name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][delay]"); ?>"
              value="<?php echo esc_attr((string) $delay); ?>" />
          </div>
        </div>

        <div class="wp-inview-field">
          <div>
            <div class="wp-inview-field__label">Easing</div>
            <p class="wp-inview-field__help">Pick a feel. Custom unlocks the curve input.</p>
          </div>
          <div data-wp-inview-chip-group="easing">
            <input type="hidden" data-wp-inview-value="1"
              name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][easing]"); ?>"
              value="<?php echo esc_attr((string) $easing); ?>" />

            <div class="wp-inview-chips">
              <?php foreach ($easing_rows as $row): ?>
              <?php
              	$type = is_string($row['type'] ?? null) ? (string) $row['type'] : 'preset';
              			if ($type === 'custom') {
              				continue;
              			}
              			$val = (string) ($row['value'] ?? '');
              			$lbl = (string) ($row['label'] ?? 'Preset');
              		?>
              <div class="wp-inview-chip" data-value="<?php echo esc_attr($val); ?>">
                <span class="wp-inview-chip__dot" aria-hidden="true"></span>
                <span><?php echo esc_html($lbl); ?></span>
              </div>
              <?php endforeach; ?>

              <div class="wp-inview-chip" data-value="custom">
                <span class="wp-inview-chip__dot" aria-hidden="true"></span>
                <span>Custom…</span>
              </div>
            </div>

            <div class="wp-inview-inline" data-wp-inview-custom-wrap="1">
              <input type="text" data-wp-inview-custom-input="1" value="<?php echo esc_attr((string) $easing); ?>"
                placeholder="cubic-bezier(0.22, 1, 0.36, 1)" <?php echo self::text_attrs(['maxLen' => 120]); ?> />
            </div>

            <p class="wp-inview-field__help wp-inview-field__help--spaced">
              Tip: if you don’t know what to pick, choose <strong>Smooth</strong>.
            </p>
          </div>
        </div>

        <div class="wp-inview-field">
          <div>
            <div class="wp-inview-field__label">Trigger</div>
            <p class="wp-inview-field__help">Choose when the animation starts. Custom unlocks manual values.</p>
          </div>

          <div data-wp-inview-chip-group="trigger">
            <div class="wp-inview-chips">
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
              <div class="wp-inview-chip" data-key="<?php echo esc_attr($key); ?>">
                <span class="wp-inview-chip__dot" aria-hidden="true"></span>
                <span><?php echo esc_html($lbl); ?></span>
              </div>
              <?php endforeach; ?>

              <div class="wp-inview-chip" data-key="custom">
                <span class="wp-inview-chip__dot" aria-hidden="true"></span>
                <span>Custom…</span>
              </div>
            </div>

            <div class="wp-inview-row" data-wp-inview-custom-wrap="1">
              <div class="wp-inview-field">
                <div>
                  <div class="wp-inview-field__label">Trigger threshold</div>
                  <p class="wp-inview-field__help">How much needs to be visible (0–1).</p>
                </div>
                <div>
                  <input type="number" <?php echo self::num_attrs($ui_threshold); ?>
                    data-wp-inview-trigger-threshold="1"
                    name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][threshold]"); ?>"
                    value="<?php echo esc_attr((string) $threshold); ?>" />
                </div>
              </div>

              <div class="wp-inview-field">
                <div>
                  <div class="wp-inview-field__label">Root margin</div>
                  <p class="wp-inview-field__help">Example:
                    <code><?php echo esc_html((string) ($ui_rootMargin['example'] ?? '0px 0px -10% 0px')); ?></code>.
                  </p>
                </div>
                <div>
                  <input type="text" <?php echo self::text_attrs($ui_rootMargin); ?>
                    data-wp-inview-trigger-rootMargin="1"
                    name="<?php echo esc_attr("wp_inview_settings[animation][presets][$preset_key][rootMargin]"); ?>"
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