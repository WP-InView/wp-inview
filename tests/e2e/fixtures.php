<?php
/**
 * Fixture pages for tests/e2e/runtime-1-0-4.js (temporary, published pages).
 *
 *   wp eval-file wp-content/plugins/wp-inview/tests/e2e/fixtures.php create
 *   wp eval-file wp-content/plugins/wp-inview/tests/e2e/fixtures.php delete
 *   wp eval-file …/fixtures.php get-option | put-option (JSON on STDIN)
 *   wp eval-file …/fixtures.php set animateOnLoad|pageTransition 0|1|unset
 *
 * "create" prints JSON { hero, cascade, start } with page URLs. Pages are found
 * again by their title, so running "create" twice does not duplicate them.
 * The directory tests/ is not shipped in the plugin zip.
 */

if (! defined('ABSPATH') || ! class_exists('WP_CLI')) {
	fwrite(STDERR, "Run with: wp eval-file <path> create|delete\n");
	exit(1);
}

$wpinview_action = $args[0] ?? 'create';
$wpinview_titles = [
	'hero'    => 'WPIV e2e hero (temp)',
	'cascade' => 'WPIV e2e cascade (temp)',
	'start'   => 'WPIV e2e start (temp)',
];

$wpinview_find = static function (string $title): int {
	$q = new WP_Query([
		'post_type'      => 'page',
		'post_status'    => 'any',
		'title'          => $title,
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	]);
	return $q->posts ? (int) $q->posts[0] : 0;
};

// Settings helpers for the e2e run. They write the option directly (sanitize
// filter removed) so that the original value can be restored byte for byte.
if ($wpinview_action === 'get-option') {
	echo wp_json_encode(get_option('wp_inview_settings', null)), "\n";
	return;
}

if ($wpinview_action === 'put-option') {
	$wpinview_raw = json_decode((string) file_get_contents('php://stdin'), true);
	remove_all_filters('sanitize_option_wp_inview_settings');
	if ($wpinview_raw === null) {
		delete_option('wp_inview_settings');
	} else {
		update_option('wp_inview_settings', $wpinview_raw);
	}
	echo "ok\n";
	return;
}

// set <animateOnLoad|pageTransition> <0|1|unset>
if ($wpinview_action === 'set') {
	$wpinview_opt = get_option('wp_inview_settings', []);
	$wpinview_opt = is_array($wpinview_opt) ? $wpinview_opt : [];
	$wpinview_val = $args[2] ?? '1';
	if (($args[1] ?? '') === 'animateOnLoad') {
		if ($wpinview_val === 'unset') {
			unset($wpinview_opt['animation']['settings']['animateOnLoad']);
		} else {
			$wpinview_opt['animation']['settings']['animateOnLoad'] = $wpinview_val === '1';
		}
	} elseif (($args[1] ?? '') === 'pageTransition') {
		$wpinview_opt['pageTransition']['enabled'] = $wpinview_val === '1';
	}
	remove_all_filters('sanitize_option_wp_inview_settings');
	update_option('wp_inview_settings', $wpinview_opt);
	echo "ok\n";
	return;
}

if ($wpinview_action === 'delete') {
	foreach ($wpinview_titles as $wpinview_title) {
		$wpinview_id = $wpinview_find($wpinview_title);
		if ($wpinview_id) {
			wp_delete_post($wpinview_id, true);
		}
	}
	echo "deleted\n";
	return;
}

$wpinview_anim = '{"wpInView":{"enabled":true,"preset":"move","useGlobal":true,"cascade":false}}';
$wpinview_long = str_repeat('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. ', 6);

$wpinview_below = '';
for ($i = 1; $i <= 6; $i++) {
	$wpinview_below .= '<!-- wp:paragraph ' . $wpinview_anim . ' --><p id="t-below-' . $i . '">Below section ' . $i
		. ' <a id="t-below-link-' . $i . '" href="#t-below-' . $i . '">link ' . $i . '</a> ' . $wpinview_long . '</p><!-- /wp:paragraph -->';
}

$wpinview_hero = '<!-- wp:group ' . $wpinview_anim . ' --><div id="t-hero" class="wp-block-group">'
	. '<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Hero heading</h1><!-- /wp:heading -->'
	. '<!-- wp:paragraph --><p id="t-hero-p">' . $wpinview_long . '</p><!-- /wp:paragraph --></div><!-- /wp:group -->';

$wpinview_cascade = '<!-- wp:group {"wpInView":{"enabled":true,"preset":"move","useGlobal":true,"cascade":true},"style":{"color":{"background":"#eeeeee"}}} -->'
	. '<div id="t-casc" class="wp-block-group has-background" style="background-color:#eeeeee">'
	. '<!-- wp:paragraph --><p id="t-casc-1">Cascade item one</p><!-- /wp:paragraph -->'
	. '<!-- wp:paragraph --><p id="t-casc-2">Cascade item two</p><!-- /wp:paragraph -->'
	. '<!-- wp:paragraph --><p id="t-casc-3">Cascade item three</p><!-- /wp:paragraph --></div><!-- /wp:group -->';

$wpinview_upsert = static function (string $title, string $content) use ($wpinview_find): int {
	$id  = $wpinview_find($title);
	$arr = [
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_content' => wp_slash($content),
	];
	if ($id) {
		$arr['ID'] = $id;
		return (int) wp_update_post($arr);
	}
	return (int) wp_insert_post($arr);
};

$wpinview_ids            = [];
$wpinview_ids['hero']    = $wpinview_upsert($wpinview_titles['hero'], $wpinview_hero . $wpinview_below);
$wpinview_ids['cascade'] = $wpinview_upsert($wpinview_titles['cascade'], $wpinview_cascade . $wpinview_below);

$wpinview_hero_url = (string) get_permalink($wpinview_ids['hero']);
$wpinview_start    = '<!-- wp:paragraph --><p><a id="t-go" href="' . esc_url($wpinview_hero_url) . '">Go to hero</a></p><!-- /wp:paragraph -->'
	. '<!-- wp:paragraph --><p><a id="t-modal" href="' . esc_url($wpinview_hero_url) . '">Link handled by another script</a></p><!-- /wp:paragraph -->'
	. '<!-- wp:paragraph --><p><a id="t-ext" rel="external" href="' . esc_url($wpinview_hero_url) . '">rel external</a></p><!-- /wp:paragraph -->'
	. '<!-- wp:paragraph --><p><a id="t-hero-hash" href="' . esc_url($wpinview_hero_url . '#t-below-3') . '">hero section 3</a></p><!-- /wp:paragraph -->';

$wpinview_ids['start'] = $wpinview_upsert($wpinview_titles['start'], $wpinview_start);

echo wp_json_encode(array_map(static function ($id) {
	return (string) get_permalink($id);
}, $wpinview_ids)), "\n";
