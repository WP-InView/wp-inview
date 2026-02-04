<?php
	if (! defined('ABSPATH')) {
	exit;
	}

	final class SF_Anim_Admin_Tab_General {

	public static function render(): void {
		$settings  = SF_Anim_Settings::get();
		$ui        = SF_Anim_Schema::ui_schema();
		$uiAnim    = is_array($ui['animation'] ?? null) ? $ui['animation'] : [];
		$cascadeUi = is_array($uiAnim['cascade']['fields'] ?? null) ? $uiAnim['cascade']['fields'] : [];

		$cascade = is_array($settings['animation']['cascade'] ?? null) ? $settings['animation']['cascade'] : [];

		$step     = (int) ($cascade['step'] ?? 120);
		$limit    = (int) ($cascade['limit'] ?? 12);
		$selector = (string) ($cascade['selector'] ?? '> *');

		$stepMeta  = $cascadeUi['step'] ?? ['min' => 0, 'max' => 2000, 'step' => 25];
		$limitMeta = $cascadeUi['limit'] ?? ['min' => 1, 'max' => 200, 'step' => 1];
		$selMeta   = $cascadeUi['selector'] ?? ['maxLen' => 80, 'help' => 'CSS selector relative to the block root. Default is "> *".'];

		?>
<section class="sf-anim__section" id="sf-anim-module-general">
  <div class="sf-anim__section-head">
    <h2 class="sf-anim__h2">General settings</h2>
    <p class="sf-anim__hint">Shared options used by the editor sidebar and runtime.</p>
  </div>

  <div class="sf-anim__cards">
    <article class="sf-anim-card" data-sf-anim-general="cascade">
      <header class="sf-anim-card__head">
        <h3 class="sf-anim-card__title">Cascade</h3>
        <p class="sf-anim-card__desc">Stagger children animations for list-like content.</p>
      </header>
      <div class="sf-anim-card__body">

        <div class="sf-anim-row sf-anim-row--split">
          <div>
            <label class="sf-anim-label">Step delay</label>
            <input class="sf-anim-input" type="number" min="<?php echo esc_attr((string) ($stepMeta['min'] ?? 0)); ?>"
              max="<?php echo esc_attr((string) ($stepMeta['max'] ?? 2000)); ?>"
              step="<?php echo esc_attr((string) ($stepMeta['step'] ?? 25)); ?>"
              name="<?php echo esc_attr(self::opt_name(['animation', 'cascade', 'step'])); ?>"
              value="<?php echo esc_attr((string) $step); ?>">
            <p class="sf-anim__muted">Added per child. The block delay is still respected.</p>
          </div>
          <div>
            <label class="sf-anim-label">Limit</label>
            <input class="sf-anim-input" type="number" min="<?php echo esc_attr((string) ($limitMeta['min'] ?? 1)); ?>"
              max="<?php echo esc_attr((string) ($limitMeta['max'] ?? 200)); ?>"
              step="<?php echo esc_attr((string) ($limitMeta['step'] ?? 1)); ?>"
              name="<?php echo esc_attr(self::opt_name(['animation', 'cascade', 'limit'])); ?>"
              value="<?php echo esc_attr((string) $limit); ?>">
            <p class="sf-anim__muted">Max number of children that can be staggered.</p>
          </div>
        </div>

        <div class="sf-anim-row">
          <label class="sf-anim-label">Child selector</label>
          <input class="sf-anim-input" type="text"
            maxlength="<?php echo esc_attr((string) ($selMeta['maxLen'] ?? 80)); ?>"
            name="<?php echo esc_attr(self::opt_name(['animation', 'cascade', 'selector'])); ?>"
            value="<?php echo esc_attr($selector); ?>">
          <p class="sf-anim__muted"><?php echo esc_html((string) ($selMeta['help'] ?? '')); ?></p>
        </div>

      </div>
    </article>
  </div>
</section>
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