<?php
/**
 * Test integracyjny: serwerowa rejestracja atrybutu bloku `wpInView` (1.0.2).
 *
 * Uruchamiać przez WP-CLI w działającej instalacji z aktywną wtyczką:
 *
 *   wp eval-file wp-content/plugins/wp-inview/tests/integration/block-attribute.php
 *
 * Kod wyjścia 0 = wszystkie asercje przeszły, 1 = co najmniej jedna nie przeszła.
 * Test nie zapisuje nic w bazie: blok testowy rejestruje i wyrejestrowuje w pamięci.
 * Plik nie trafia do paczki (tools/make-zip.js nie dołącza katalogu tests/).
 */

if (! defined('ABSPATH') || ! class_exists('WP_CLI')) {
	fwrite(STDERR, "Run with: wp eval-file <path>\n");
	exit(1);
}

$wp_inview_test = new class() {
	/** @var int */
	public $passed = 0;
	/** @var string[] */
	public $failed = [];

	/**
	 * @param mixed $condition
	 */
	public function check(string $label, $condition, string $details = ''): void {
		if ($condition) {
			$this->passed++;
			WP_CLI::log("  PASS  {$label}");
			return;
		}
		$this->failed[] = $label;
		WP_CLI::log("  FAIL  {$label}" . ($details !== '' ? " — {$details}" : ''));
	}
};

$t = $wp_inview_test;

/**
 * Wartość domyślna atrybutu w 1.0.1 (literał z filters.js), jako JSON z zachowaną kolejnością
 * kluczy. Gutenberg pomija w treści bloku wartość, której JSON.stringify jest równy domyślnej,
 * więc zmiana kolejności albo wartości zmieniłaby serializację zapisanych bloków.
 */
$expected_default_json = '{"enabled":false,"preset":"move","useGlobal":true,"cascade":false}';
$expected_attribute    = ['type' => 'object', 'default' => json_decode($expected_default_json, true)];

WP_CLI::log('1) Definicja atrybutu (jedno źródło prawdy)');
$t->check('WP_InView_Schema::BLOCK_ATTRIBUTE_NAME === "wpInView"', WP_InView_Schema::BLOCK_ATTRIBUTE_NAME === 'wpInView');
$t->check(
	'default ma wartości i kolejność kluczy z 1.0.1',
	wp_json_encode(WP_InView_Schema::BLOCK_ATTRIBUTE['default']) === $expected_default_json,
	(string) wp_json_encode(WP_InView_Schema::BLOCK_ATTRIBUTE['default'])
);
$t->check('type === "object"', WP_InView_Schema::BLOCK_ATTRIBUTE['type'] === 'object');

WP_CLI::log('2) Filtr podpięty przed rejestracją bloków');
$t->check(
	'register_block_type_args ma WP_InView_BlockAttributes::add_attribute (prio 10)',
	has_filter('register_block_type_args', [WP_InView_BlockAttributes::class, 'add_attribute']) === 10
);

WP_CLI::log('3) Bloki zarejestrowane na init (rdzeń i inne wtyczki)');
$registry = WP_Block_Type_Registry::get_instance();
$missing  = [];
$checked  = 0;
foreach ($registry->get_all_registered() as $name => $type) {
	if ($name === 'core/block') {
		continue;
	}
	$checked++;
	$attrs = $type->get_attributes();
	if (! isset($attrs['wpInView'])) {
		$missing[] = $name;
	}
}
$t->check("wszystkie bloki oprócz core/block mają wpInView ({$checked} bloków)", $missing === [], implode(', ', $missing));
$t->check(
	'core/paragraph: wpInView === definicja z 1.0.1',
	($registry->get_registered('core/paragraph')->get_attributes()['wpInView'] ?? null) === $expected_attribute
);
$t->check(
	'core/archives (dynamiczny): wpInView === definicja z 1.0.1',
	($registry->get_registered('core/archives')->get_attributes()['wpInView'] ?? null) === $expected_attribute
);
$t->check('core/block nie ma wpInView', ! isset($registry->get_registered('core/block')->get_attributes()['wpInView']));

WP_CLI::log('4) Filtr: przypadki brzegowe');
$own = ['attributes' => ['wpInView' => ['type' => 'string', 'default' => 'own']]];
$t->check('nie nadpisuje wpInView zdefiniowanego przez blok', WP_InView_BlockAttributes::add_attribute($own, 'acme/own') === $own);
$t->check(
	'attributes === null → dopisuje',
	(WP_InView_BlockAttributes::add_attribute(['attributes' => null], 'acme/a')['attributes'] ?? null) === ['wpInView' => $expected_attribute]
);
$t->check(
	'attributes === [] → dopisuje',
	(WP_InView_BlockAttributes::add_attribute(['attributes' => []], 'acme/a')['attributes'] ?? null) === ['wpInView' => $expected_attribute]
);
$t->check(
	'brak klucza attributes → dopisuje',
	(WP_InView_BlockAttributes::add_attribute(['title' => 'X'], 'acme/a')['attributes'] ?? null) === ['wpInView' => $expected_attribute]
);
$with_other = WP_InView_BlockAttributes::add_attribute(['attributes' => ['foo' => ['type' => 'string']]], 'acme/a');
$t->check('zachowuje istniejące atrybuty', isset($with_other['attributes']['foo'], $with_other['attributes']['wpInView']));
$t->check('core/block → bez zmian', WP_InView_BlockAttributes::add_attribute(['attributes' => []], 'core/block') === ['attributes' => []]);
$t->check('args nie-tablica → bez zmian', WP_InView_BlockAttributes::add_attribute('x', 'acme/a') === 'x');
$t->check('nazwa nie-string → bez zmian', WP_InView_BlockAttributes::add_attribute(['attributes' => []], null) === ['attributes' => []]);

WP_CLI::log('5) /wp/v2/block-renderer z atrybutem wpInView (jak ServerSideRender w edytorze)');
$admins = get_users(['role' => 'administrator', 'number' => 1, 'fields' => 'ID']);
wp_set_current_user((int) ($admins[0] ?? 0));
$t->check('zalogowany jako administrator', current_user_can('edit_posts'));

// Blok dynamiczny "innej wtyczki", zarejestrowany po załadowaniu WP InView.
$test_block = 'wp-inview-test/dynamic';
register_block_type($test_block, [
	'attributes'      => ['label' => ['type' => 'string', 'default' => 'x']],
	'render_callback' => static function (array $attributes): string {
		return '<p class="wp-inview-test">' . esc_html((string) $attributes['label']) . '</p>';
	},
]);
$t->check('blok testowy zarejestrowany po wtyczce dostał wpInView', isset($registry->get_registered($test_block)->get_attributes()['wpInView']));

$blocks_to_render = ['core/archives', 'core/calendar', 'core/latest-comments', 'core/tag-cloud', $test_block];
foreach (['kadence/posts'] as $optional) {
	if ($registry->is_registered($optional)) {
		$blocks_to_render[] = $optional;
	}
}

foreach ($blocks_to_render as $block_name) {
	$request = new WP_REST_Request('GET', '/wp/v2/block-renderer/' . $block_name);
	$request->set_query_params([
		'context'    => 'edit',
		// Wartości jako stringi — tak przychodzą z query stringa edytora.
		'attributes' => ['wpInView' => ['enabled' => 'false', 'preset' => 'move', 'useGlobal' => 'true', 'cascade' => 'false']],
	]);
	$response = rest_do_request($request);
	$data     = $response->get_data();
	$t->check(
		"GET block-renderer/{$block_name} → 200",
		$response->get_status() === 200 && isset($data['rendered']),
		'status ' . $response->get_status() . ' ' . (is_array($data) ? (string) ($data['message'] ?? '') : '')
	);
	$t->check(
		"  podgląd {$block_name} bez znaczników animacji",
		isset($data['rendered']) && strpos((string) $data['rendered'], 'data-wp-inview-') === false
	);
}

// Podgląd bloku z włączoną animacją: też bez znaczników (edytor nie ma runtime'u InView).
$request = new WP_REST_Request('GET', '/wp/v2/block-renderer/core/archives');
$request->set_query_params(['context' => 'edit', 'attributes' => ['wpInView' => ['enabled' => 'true', 'preset' => 'fade']]]);
$data = rest_do_request($request)->get_data();
$t->check(
	'block-renderer z enabled=true → 200, bez znaczników animacji',
	isset($data['rendered']) && strpos((string) $data['rendered'], 'data-wp-inview-') === false
);

WP_CLI::log('6) Front (render_block → inject_animation) bez zmian, także po żądaniach REST');
$front = do_blocks('<!-- wp:paragraph {"wpInView":{"enabled":true,"preset":"fade","useGlobal":true,"cascade":false}} --><p>x</p><!-- /wp:paragraph -->');
$t->check('włączona animacja → data-wp-inview-preset="fade"', strpos($front, 'data-wp-inview-preset="fade"') !== false, $front);
$front_dyn = do_blocks('<!-- wp:archives {"wpInView":{"enabled":true,"preset":"move","useGlobal":true,"cascade":false}} /-->');
$t->check('blok dynamiczny z animacją → data-wp-inview-preset="move"', strpos($front_dyn, 'data-wp-inview-preset="move"') !== false);
$front_off = do_blocks('<!-- wp:paragraph --><p>x</p><!-- /wp:paragraph -->');
$t->check('blok bez atrybutu (wartość domyślna) → bez znaczników', strpos($front_off, 'data-wp-inview-') === false);

unregister_block_type($test_block);

WP_CLI::log('7) Definicja przekazana do edytora (WP_INVIEW_GLOBALS.blockAttribute)');
WP_InView_Assets::enqueue_editor();
$before  = wp_scripts()->get_data('wp-inview-editor', 'before');
$globals = null;
foreach ((array) $before as $chunk) {
	if (is_string($chunk) && strpos($chunk, 'window.WP_INVIEW_GLOBALS=') === 0) {
		$globals = json_decode(rtrim(substr($chunk, strlen('window.WP_INVIEW_GLOBALS=')), ';'), true);
	}
}
$t->check('WP_INVIEW_GLOBALS jest w skrypcie edytora', is_array($globals));
$t->check('blockAttribute === definicja z 1.0.1', is_array($globals) && ($globals['blockAttribute'] ?? null) === $expected_attribute);
$editor_bundle = (string) file_get_contents(WP_INVIEW_DIR . 'build/index.js');
$t->check('build/index.js czyta WP_INVIEW_GLOBALS.blockAttribute (bundle przebudowany)', strpos($editor_bundle, 'blockAttribute') !== false);

WP_CLI::log('');
if ($t->failed !== []) {
	WP_CLI::error(sprintf('%d passed, %d failed: %s', $t->passed, count($t->failed), implode('; ', $t->failed)));
}
WP_CLI::success(sprintf('%d passed, 0 failed', $t->passed));
