<?php
	if (! defined('ABSPATH')) {
	exit;
	}

	final class SF_Anim_Admin_Tab_General {

	public static function render(): void {
		$settings = SF_Anim_Settings::get();
		$ui       = SF_Anim_Schema::ui_schema();

		$uiAnim    = is_array($ui['animation'] ?? null) ? $ui['animation'] : [];
		$uiCascade = is_array($uiAnim['cascade'] ?? null) ? $uiAnim['cascade'] : [];
		$fields    = is_array($uiCascade['fields'] ?? null) ? $uiCascade['fields'] : [];

		$cascade = is_array($settings['animation']['cascade'] ?? null) ? $settings['animation']['cascade'] : [];

		$mode     = (string) ($cascade['mode'] ?? 'useDelay');
		$step     = (int) ($cascade['step'] ?? 120);
		$limit    = (int) ($cascade['limit'] ?? 12);
		$selector = (string) ($cascade['selector'] ?? '> *');

		$stepMeta  = $fields['step'] ?? ['min' => 0, 'max' => 2000, 'step' => 10];
		$limitMeta = $fields['limit'] ?? ['min' => 1, 'max' => 200, 'step' => 1];
		$selMeta   = $fields['selector'] ?? ['maxLen' => 80, 'example' => '> *'];

		?>
<section class="sf-anim__section" id="sf-anim-module-general">
  <div class="sf-anim__section-head">
    <h2 class="sf-anim__h2">General settings</h2>
    <p class="sf-anim__hint">Applies globally. Editor sidebar can enable Cascade per block.</p>
  </div>

  <div class="sf-anim__cards">
    <article class="sf-anim-card" data-sf-anim-card="1" data-sf-general-cascade="1">
      <header class="sf-anim-card__head">
        <h3 class="sf-anim-card__title">Cascade</h3>
        <p class="sf-anim-card__desc">Children-only cascade. The parent acts as a trigger, children animate
          sequentially.</p>
      </header>

      <div class="sf-anim-card__body">
        <div class="sf-anim-row">
          <label class="sf-anim-label">Mode</label>
          <select class="sf-anim-select"
            name="<?php echo esc_attr(self::opt_name(['animation', 'cascade', 'mode'])); ?>" data-sf-cascade-mode="1">
            <option value="useDelay" <?php selected($mode, 'useDelay'); ?>>Use current delay</option>
            <option value="fixed" <?php selected($mode, 'fixed'); ?>>Fixed step</option>
          </select>
        </div>

        <div class="sf-anim-row" data-sf-cascade-step-wrap="1">
          <label class="sf-anim-label">Step (ms)</label>
          <input class="sf-anim-input" type="number" min="<?php echo esc_attr((string) ($stepMeta['min'] ?? 0)); ?>"
            max="<?php echo esc_attr((string) ($stepMeta['max'] ?? 2000)); ?>"
            step="<?php echo esc_attr((string) ($stepMeta['step'] ?? 10)); ?>"
            name="<?php echo esc_attr(self::opt_name(['animation', 'cascade', 'step'])); ?>"
            value="<?php echo esc_attr((string) $step); ?>" data-sf-cascade-step="1">
          <p class="sf-anim__help">Used only in <strong>Fixed step</strong>. In <strong>Use current delay</strong>, the
            cascade spacing is based on the block delay, with this value as fallback when delay is 0.</p>
        </div>

        <div class="sf-anim-row sf-anim-row--split">
          <div>
            <label class="sf-anim-label">Limit</label>
            <input class="sf-anim-input" type="number" min="<?php echo esc_attr((string) ($limitMeta['min'] ?? 1)); ?>"
              max="<?php echo esc_attr((string) ($limitMeta['max'] ?? 200)); ?>"
              step="<?php echo esc_attr((string) ($limitMeta['step'] ?? 1)); ?>"
              name="<?php echo esc_attr(self::opt_name(['animation', 'cascade', 'limit'])); ?>"
              value="<?php echo esc_attr((string) $limit); ?>">
          </div>
          <div>
            <label class="sf-anim-label">Child selector</label>
            <input class="sf-anim-input" type="text"
              maxlength="<?php echo esc_attr((string) ($selMeta['maxLen'] ?? 80)); ?>"
              placeholder="<?php echo esc_attr((string) ($selMeta['example'] ?? '> *')); ?>"
              name="<?php echo esc_attr(self::opt_name(['animation', 'cascade', 'selector'])); ?>"
              value="<?php echo esc_attr($selector); ?>">
          </div>
        </div>

        <div class="sf-anim-row">
          <label class="sf-anim-label">Quick presets</label>
          <div class="sf-anim-chips" data-sf-cascade-presets="1">
            <button class="button" type="button" data-sf-cascade-preset="useDelay">Use current delay</button>
            <button class="button" type="button" data-sf-cascade-preset="tight" data-step="60">Tight 60ms</button>
            <button class="button" type="button" data-sf-cascade-preset="regular" data-step="120">Regular 120ms</button>
            <button class="button" type="button" data-sf-cascade-preset="slow" data-step="180">Slow 180ms</button>
          </div>
          <p class="sf-anim__help">Presets only fill the fields above. They don’t change any per-block settings.</p>
        </div>
      </div>
    </article>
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