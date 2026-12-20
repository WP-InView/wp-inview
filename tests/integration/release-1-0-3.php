<?php
/**
 * Test integracyjny poprawek z 1.0.3.
 *
 * Uruchamiać przez WP-CLI w działającej instalacji z aktywną wtyczką:
 *
 *   wp eval-file wp-content/plugins/wp-inview/tests/integration/release-1-0-3.php
 *
 * Kod wyjścia 0 = wszystkie asercje przeszły, 1 = co najmniej jedna nie przeszła.
 * Test nie zapisuje nic w bazie. Plik nie trafia do paczki (tools/make-zip.js
 * nie dołącza katalogu tests/).
 */

if (! defined('ABSPATH') || ! class_exists('WP_CLI')) {
	fwrite(STDERR, "Run with: wp eval-file <path>\n");
	exit(1);
}

$wpinview_t = new class() {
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

	/**
	 * Calls a private static method or reads/writes a private static property.
	 *
	 * @return mixed
	 */
	public function call_private(string $class, string $method, array $args = []) {
		$m = new ReflectionMethod($class, $method);
		$m->setAccessible(true);
		return $m->invokeArgs(null, $args);
	}

	/**
	 * @param mixed $value
	 */
	public function set_static(string $class, string $prop, $value): void {
		$p = new ReflectionProperty($class, $prop);
		$p->setAccessible(true);
		$p->setValue(null, $value);
	}

	public function capture(callable $fn): string {
		ob_start();
		$fn();
		return (string) ob_get_clean();
	}
};

$t   = $wpinview_t;
$dir = WP_INVIEW_DIR;

WP_CLI::log('1. Prefiksy: brak funkcji z zarezerwowanym prefiksem wp_');
foreach (['wpinview_admin_notice_error', 'wpinview_deactivate_self', 'wpinview_should_log', 'wpinview_missing_core_files', 'wpinview_boot', 'wpinview_require_schema_files'] as $fn) {
	$t->check("function {$fn}() istnieje", function_exists($fn));
}
foreach (['wp_inview_admin_notice_error', 'wp_inview_deactivate_self', 'wp_inview_should_log'] as $fn) {
	$t->check("stara funkcja {$fn}() nie istnieje", ! function_exists($fn));
}
$t->check('wpinview_missing_core_files() == [] w pełnej instalacji', wpinview_missing_core_files() === []);
foreach (['cur_wp', 'core_files', 'missing_files', 'full_path', '__wp_inview_schema_files', '__file', 'opt_key'] as $var) {
	$t->check("brak zmiennej globalnej \${$var}", ! array_key_exists($var, $GLOBALS));
}

WP_CLI::log('2. Curtain "Center"');
$pt = WP_InView_Schema::normalize_settings([
	'pageTransition' => ['variants' => ['curtain' => ['direction' => 'center']]],
]);
$dir_saved = $pt['pageTransition']['variants']['curtain']['direction'] ?? null;
$t->check('Normalize zachowuje direction=center', $dir_saved === 'center', var_export($dir_saved, true));
$ui_dir = WP_InView_Schema::ui_schema()['pageTransition']['fields']['direction'] ?? [];
$t->check('UI schema: center w allowed', in_array('center', (array) ($ui_dir['allowed'] ?? []), true));
$runtime = (string) file_get_contents($dir . 'build/runtime.js');
$style   = (string) file_get_contents($dir . 'build/style.css');
$t->check('runtime.js zna klasę wp-inview-pt-from-center', strpos($runtime, 'wp-inview-pt-from-center') !== false);
$t->check('runtime.js: center w KNOWN_DIRECTIONS', (bool) preg_match('/"left","right","top","bottom","center"/', $runtime));
$t->check('style.css ma regułę .wp-inview-pt-from-center', strpos($style, '.wp-inview-pt-from-center') !== false);
$t->check('style.css: stan out i in dla center', strpos($style, '.wp-inview-pt-from-center.wp-inview-pt-out') !== false && strpos($style, '.wp-inview-pt-from-center.wp-inview-pt-in') !== false);
$t->check('style.css: center animuje clip-path', (bool) preg_match('/from-center\{[^}]*clip-path:polygon\(50% 0/', $style));

WP_CLI::log('3. <noscript> fallback');
$t->check('print_noscript_fallback podpięte do wp_footer', has_action('wp_footer', ['WP_InView_Assets', 'print_noscript_fallback']) === 1);
$t->set_static('WP_InView_Assets', 'frontend_needed', false);
$none = $t->capture(['WP_InView_Assets', 'print_noscript_fallback']);
$t->check('bez animowanych bloków nic nie drukuje', $none === '', $none);
$html = do_blocks('<!-- wp:paragraph {"wpInView":{"enabled":true,"preset":"move","useGlobal":true,"cascade":false}} --><p>x</p><!-- /wp:paragraph -->');
$t->check('blok z animacją dostaje klasę wp-inview', strpos($html, 'class="wp-inview') !== false);
$out = $t->capture(['WP_InView_Assets', 'print_noscript_fallback']);
$t->check('po animowanym bloku drukuje <noscript><style>', strpos($out, '<noscript><style id="wp-inview-noscript">.wp-inview{opacity:1!important;') === 0, $out);
$t->check('noscript resetuje transform/filter/clip-path/mask', strpos($out, 'transform:none!important') !== false && strpos($out, 'filter:none!important') !== false && strpos($out, 'clip-path:none!important') !== false && strpos($out, 'mask-image:none!important') !== false);

WP_CLI::log('4. Rubber: dopasowanie po kluczu, nie po tłumaczonej etykiecie');
$chips = WP_InView_Schema::ui_schema()['animation']['fields']['rubberAmp']['chips'] ?? [];
$map   = [];
foreach ((array) $chips as $c) {
	$map[(string) ($c['key'] ?? '')] = (string) ($c['value'] ?? '');
}
$t->check('rubberAmp.chips mają key soft/medium/hard', $map === ['soft' => '0.02', 'medium' => '0.035', 'hard' => '0.055'], wp_json_encode($map));
$t->check('runtime.js dopasowuje chip po c.key', strpos($runtime, '.key') !== false && (bool) preg_match('/typeof \w+\.key=="string"\?\w+\.key/', $runtime));

WP_CLI::log('5. Spójne domyślne wartości');
$t->check('Schema default ui.editorPanelMode = popup', (WP_InView_Schema::defaults()['ui']['editorPanelMode'] ?? null) === 'popup');
$blur_ui = WP_InView_Schema::ui_schema()['pageTransition']['fields']['blurAmount'] ?? [];
$t->check('UI blurAmount max = 100 (jak sanitizeBlurAmount w JS)', (int) ($blur_ui['max'] ?? 0) === 100);
$clamped = WP_InView_Schema::normalize_settings(['pageTransition' => ['variants' => ['blur' => ['blurAmount' => 300]]]]);
$t->check('Normalize przycina blurAmount 300 → 100', ($clamped['pageTransition']['variants']['blur']['blurAmount'] ?? null) === 100);

WP_CLI::log('6. Cache ustawień z wersją wtyczki');
$key = $t->call_private('WP_InView_Settings', 'cache_key');
$t->check('klucz cache zawiera WP_INVIEW_VERSION', $key === 'wp_inview_settings_cache_v' . WP_InView_Schema::SCHEMA_VERSION . '_' . WP_INVIEW_VERSION, $key);

WP_CLI::log('7. Escapowanie atrybutów w helperach widoków');
if (! class_exists('WP_InView_Admin_ViewHelpers')) {
	require_once $dir . 'includes/Admin/ViewHelpers.php'; // ładowany tylko w wp-admin
}
$num = $t->capture(function () {
	WP_InView_Admin_ViewHelpers::print_num_attrs(['min' => 0, 'max' => 40, 'step' => 1]);
});
$t->check('print_num_attrs', $num === ' min="0" max="40" step="1"', $num);
$num_ext = $t->capture(function () {
	WP_InView_Admin_ViewHelpers::print_num_attrs(['min' => 100, 'max' => 2000, 'extendedMax' => 5000, 'step' => 50], true);
});
$t->check('print_num_attrs z extendedMax', $num_ext === ' min="100" max="5000" step="50"', $num_ext);
$txt = $t->capture(function () {
	WP_InView_Admin_ViewHelpers::print_text_attrs(['maxLen' => 120]);
});
$t->check('print_text_attrs', $txt === ' maxlength="120"', $txt);
$t->check('stare metody zwracające HTML usunięte', ! method_exists('WP_InView_Admin_ViewHelpers', 'num_attrs') && ! method_exists('WP_InView_Admin_ViewHelpers', 'text_attrs'));

WP_CLI::log('8. Tłumaczenia');
$mo = new MO();
$t->check('.mo pl_PL się wczytuje', $mo->import_from_file($dir . 'languages/wp-inview-pl_PL.mo'));
$po_count = preg_match_all('/^msgid "(.+)"\nmsgstr "(.+)"$/m', (string) file_get_contents($dir . 'languages/wp-inview-pl_PL.po'));
$t->check('.mo ma tyle wpisów co .po', count($mo->entries) === $po_count, count($mo->entries) . ' vs ' . $po_count);
$t->check('"Example:" przetłumaczone', isset($mo->entries['Example:']) && $mo->entries['Example:']->translations[0] === 'Przykład:');
$t->check('stary opis "Animate once" usunięty', ! isset($mo->entries['Replay the animation when the block re-enters the viewport.']));
$json = json_decode((string) file_get_contents($dir . 'languages/wp-inview-pl_PL-index.json'), true);
$msgs = $json['locale_data']['messages'] ?? [];
$src  = '';
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir . 'src/editor')) as $f) {
	if ($f->isFile() && preg_match('/\.jsx?$/', $f->getFilename())) {
		$src .= file_get_contents($f->getPathname());
	}
}
preg_match_all('/__\(\s*"((?:[^"\\\\]|\\\\.)*)"\s*,\s*"wp-inview"/', $src, $m);
$missing = array_values(array_diff(array_unique($m[1]), array_keys($msgs)));
$t->check('JSON ma tłumaczenia wszystkich napisów edytora (' . count(array_unique($m[1])) . ')', $missing === [], implode(' | ', $missing));

WP_CLI::log('');
WP_CLI::log(sprintf('Wynik: %d passed, %d failed', $t->passed, count($t->failed)));
if ($t->failed) {
	WP_CLI::error('Failed: ' . implode('; ', $t->failed), false);
	exit(1);
}
WP_CLI::success('Wszystkie asercje przeszły.');
