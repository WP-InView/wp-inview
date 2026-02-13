<?php

	if (! defined('ABSPATH')) {
	exit;
	}

	/** @var array<string,string> $ctx */

	$title = $ctx['title'] ?? 'Page Transition';
	$desc  = $ctx['desc'] ?? 'Under construction';
	$text  = $ctx['text'] ?? '';
?>

<div class="wp-inview-card-wrap">
  <div class="wp-inview-card">
    <div>
      <h1>In progress...</h1>
      <h2 class="wp-inview-card__title">
        <?php echo esc_html($title); ?>
      </h2>

      <?php if ($desc !== ''): ?>
      <p class="wp-inview-card__desc">
        <?php echo esc_html($desc); ?>
      </p>
      <?php endif; ?>
    </div>

    <div class="wp-inview-row">
      <div class="wp-inview-field">
        <em><?php echo esc_html($text); ?></em>
      </div>
    </div>
  </div>
</div>