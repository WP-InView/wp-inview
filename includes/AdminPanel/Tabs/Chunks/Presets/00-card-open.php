<div class="wp-inview-card" data-wp-inview-card="1" data-wp-inview-preset="<?php echo esc_attr($preset_key); ?>">
  <div class="wp-inview-card__head">
    <div>
      <h3 class="wp-inview-card__title"><?php echo esc_html($title); ?></h3>
      <p class="wp-inview-card__desc">
        <?php
        	$ui  = WP_InView_Schema::ui_schema();
        	$tpl = (string) (($ui['animation']['copy']['presetCardDescTpl'] ?? ''));

        	$tpl = $tpl !== '' ? $tpl : 'Applies to blocks using preset {preset}.';

        	if (isset($desc) && is_string($desc) && $desc !== '') {
        		echo esc_html($desc);
        	} else {
        		$out = str_replace('{preset}', (string) $preset_key, $tpl);
        		echo esc_html($out);
        	}
        ?>
        <code><?php echo esc_html($preset_key); ?></code>
      </p>

    </div>
  </div>

  <div class="wp-inview-row wp-inview-card__content">