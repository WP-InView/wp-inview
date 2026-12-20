<?php
/**
 * Test integracyjny zmian z 1.0.4 (część PHP).
 *
 * Uruchamiać przez WP-CLI w działającej instalacji z aktywną wtyczką:
 *
 *   wp eval-file wp-content/plugins/wp-inview/tests/integration/release-1-0-4.php
 *
 * Kod wyjścia 0 = wszystkie asercje przeszły, 1 = co najmniej jedna nie przeszła.
 * Ustawienia są podstawiane filtrami i cache per-request. Jedyny zapis (aktywacja
 * na „świeżej” instalacji) odbywa się w transakcji, która jest wycofywana. Plik
 * nie trafia do paczki (tools/make-zip.js nie dołącza katalogu tests/).
 * Testy runtime (kliknięcia, fokus, kotwice): tests/e2e/runtime-1-0-4.js.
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

	/** Settings as WP_InView_Settings::get() would return them (per-request cache). */
	public function use_settings(array $overlay): void {
		$s = WP_InView_Schema::normalize_settings(array_replace_recursive(WP_InView_Schema::defaults(), $overlay));
		$this->set_static('WP_InView_Settings', 'cache', $s);
	}

	public function reset_caches(): void {
		$this->set_static('WP_InView_Schema', 'cache_defaults', null);
		$this->set_static('WP_InView_Schema', 'cache_package', null);
		$this->set_static('WP_InView_Settings', 'cache', null);
	}
};

$t   = $wpinview_t;
$dir = WP_INVIEW_DIR;

$wpinview_anim = '{"wpInView":{"enabled":true,"preset":"move","useGlobal":true,"cascade":false}}';
$wpinview_casc = '{"wpInView":{"enabled":true,"preset":"move","useGlobal":true,"cascade":true}}';

WP_CLI::log('1. HTML z serwera: bez wp-inview--ready, kaskada');
$html = do_blocks('<!-- wp:paragraph ' . $wpinview_anim . ' --><p id="a">x</p><!-- /wp:paragraph -->');
$t->check('animowany blok ma klasę wp-inview', (bool) preg_match('/class="[^"]*\bwp-inview\b/', $html), $html);
$t->check('animowany blok nie ma wp-inview--ready', strpos($html, 'wp-inview--ready') === false, $html);
$t->check('animowany blok nie ma wp-inview--inview', strpos($html, 'wp-inview--inview') === false, $html);
$html = do_blocks('<!-- wp:paragraph ' . $wpinview_anim . ' --><p class="wp-inview--ready wp-inview--inview">x</p><!-- /wp:paragraph -->');
$t->check('--ready i --inview zapisane w treści są usuwane', strpos($html, 'wp-inview--ready') === false && strpos($html, 'wp-inview--inview') === false, $html);
$html = do_blocks('<!-- wp:group ' . $wpinview_casc . ' --><div class="wp-block-group"><!-- wp:paragraph --><p>a</p><!-- /wp:paragraph --></div><!-- /wp:group -->');
$t->check('korzeń kaskady: data-wp-inview-cascade="1"', strpos($html, 'data-wp-inview-cascade="1"') !== false, $html);
$t->check('korzeń kaskady: bez --ready i bez --cascade-root z serwera', strpos($html, 'wp-inview--ready') === false && strpos($html, 'wp-inview--cascade-root') === false, $html);

WP_CLI::log('2. Ustawienie animateOnLoad: wartości domyślne');
$t->reset_caches();
$wpinview_install = null; // null = opcja nie istnieje
$wpinview_filter  = static function () use (&$wpinview_install) {
	return $wpinview_install === null ? '' : $wpinview_install;
};
add_filter('pre_option_wp_inview_install_version', $wpinview_filter);

$t->check('istniejąca instalacja (brak wp_inview_install_version): domyślnie true', WP_InView_Schema::default_animate_on_load() === true);
$t->check('defaults() → animation.settings.animateOnLoad = true', (WP_InView_Schema::defaults()['animation']['settings']['animateOnLoad'] ?? null) === true);
$wpinview_install = '1.0.4';
$t->reset_caches();
$t->check('nowa instalacja 1.0.4: domyślnie false', WP_InView_Schema::default_animate_on_load() === false);
$t->check('defaults() nowej instalacji → false', (WP_InView_Schema::defaults()['animation']['settings']['animateOnLoad'] ?? null) === false);
$wpinview_install = '1.1.0';
$t->check('nowa instalacja 1.1.0: domyślnie false', WP_InView_Schema::default_animate_on_load() === false);
$wpinview_install = '1.0.3';
$t->check('znacznik starszej wersji: domyślnie true', WP_InView_Schema::default_animate_on_load() === true);

WP_CLI::log('3. Migracja zapisanych ustawień (z 1.0.3, bez klucza)');
$wpinview_install = null;
$t->reset_caches();
$saved_103 = ['animation' => ['settings' => ['enabled' => true]], 'pageTransition' => ['enabled' => true]];
$n         = WP_InView_Schema::normalize_settings(array_replace_recursive(WP_InView_Schema::defaults(), $saved_103));
$t->check('ustawienia z 1.0.3 → animateOnLoad = true (wygląd bez zmian)', ($n['animation']['settings']['animateOnLoad'] ?? null) === true);
$t->check('pozostałe ustawienia bez zmian (enabled, pageTransition)', $n['animation']['settings']['enabled'] === true && $n['pageTransition']['enabled'] === true);
foreach ([['0', false], ['1', true], [false, false], [true, true]] as [$in, $exp]) {
	$n = WP_InView_Schema::normalize_settings(['animation' => ['settings' => ['animateOnLoad' => $in]]]);
	$t->check('normalize animateOnLoad ' . var_export($in, true) . ' → ' . var_export($exp, true), ($n['animation']['settings']['animateOnLoad'] ?? null) === $exp);
}
add_filter('pre_option_wp_inview_settings', static function () use ($saved_103) {
	return $saved_103;
});
add_filter('pre_transient_' . 'wp_inview_settings_cache_v' . WP_InView_Schema::SCHEMA_VERSION . '_' . WP_INVIEW_VERSION, '__return_false');
$t->set_static('WP_InView_Settings', 'cache', null);
$got = WP_InView_Settings::get(true);
$t->check('Settings::get() dla zapisu z 1.0.3 → animateOnLoad = true', ($got['animation']['settings']['animateOnLoad'] ?? null) === true);
remove_all_filters('pre_option_wp_inview_settings');

WP_CLI::log('4. Aktywacja: znacznik tylko na świeżej instalacji');
global $wpdb;
remove_filter('pre_option_wp_inview_install_version', $wpinview_filter);
$t->check('w tej bazie nie ma znacznika (istniejąca instalacja)', get_option('wp_inview_install_version', null) === null);
// Istniejąca instalacja (są ustawienia): aktywacja nic nie zapisuje.
add_filter('pre_option_wp_inview_settings', static function () {
	return ['general' => []];
});
$wpdb->query('START TRANSACTION'); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
wpinview_activate();
wp_cache_delete('alloptions', 'options');
wp_cache_delete('notoptions', 'options');
wp_cache_delete('wp_inview_install_version', 'options');
$t->check('aktywacja z istniejącymi ustawieniami: bez znacznika', get_option('wp_inview_install_version', null) === null);
remove_all_filters('pre_option_wp_inview_settings');
// Świeża instalacja: brak ustawień.
add_filter('pre_option_wp_inview_settings', '__return_null');
wpinview_activate();
remove_all_filters('pre_option_wp_inview_settings');
wp_cache_delete('wp_inview_install_version', 'options');
$t->check('aktywacja świeżej instalacji: znacznik = WP_INVIEW_VERSION', get_option('wp_inview_install_version', null) === WP_INVIEW_VERSION);
$t->reset_caches();
$t->check('świeża instalacja: animateOnLoad domyślnie false', WP_InView_Schema::defaults()['animation']['settings']['animateOnLoad'] === false);
$wpdb->query('ROLLBACK'); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
wp_cache_delete('alloptions', 'options');
wp_cache_delete('notoptions', 'options');
wp_cache_delete('wp_inview_install_version', 'options');
$t->check('transakcja wycofana: znacznika nie ma', get_option('wp_inview_install_version', null) === null);
$t->reset_caches();
$t->check('uninstall.php usuwa znacznik', strpos((string) file_get_contents($dir . 'uninstall.php'), "delete_option('wp_inview_install_version')") !== false);

WP_CLI::log('5. Skrypt i styl w <head>');
$t->check('output_animation_prehide podpięte do wp_head (1)', has_action('wp_head', ['WP_InView_Assets', 'output_animation_prehide']) === 1);
$t->use_settings(['animation' => ['settings' => ['enabled' => true, 'animateOnLoad' => true]]]);
$out = $t->capture(['WP_InView_Assets', 'output_animation_prehide']);
$t->check('animateOnLoad on: drukuje <style id="wp-inview-pre-css">', strpos($out, '<style id="wp-inview-pre-css">') === 0, $out);
$t->check('reguła ukrywa elementy, ale nie korzeń kaskady', strpos($out, 'html.wp-inview-pre .wp-inview[data-wp-inview-preset]:not([data-wp-inview-cascade]){opacity:0!important}') !== false);
$t->check('kaskada: ukrywana tylko zawartość korzenia', strpos($out, 'html.wp-inview-pre [data-wp-inview-cascade][data-wp-inview-preset]>*{opacity:0!important}') !== false);
$t->check('skrypt dodaje wp-inview-pre i ma zabezpieczenie DOMContentLoaded', strpos($out, 'id="wp-inview-pre"') !== false && strpos($out, 'classList.add("wp-inview-pre")') !== false && strpos($out, 'DOMContentLoaded') !== false);
$t->check('skrypt respektuje prefers-reduced-motion', strpos($out, 'prefers-reduced-motion: reduce') !== false);
$t->use_settings(['animation' => ['settings' => ['enabled' => true, 'animateOnLoad' => false]]]);
$out = $t->capture(['WP_InView_Assets', 'output_animation_prehide']);
$t->check('animateOnLoad off: nic nie drukuje', $out === '', $out);
$t->use_settings(['animation' => ['settings' => ['enabled' => false, 'animateOnLoad' => true]]]);
$out = $t->capture(['WP_InView_Assets', 'output_animation_prehide']);
$t->check('animacje wyłączone globalnie: nic nie drukuje', $out === '', $out);

WP_CLI::log('6. Build: style.css i runtime.js');
$style   = (string) file_get_contents($dir . 'build/style.css');
$runtime = (string) file_get_contents($dir . 'build/runtime.js');
$t->check('style.css: bez html.wp-inview-js wszystko w stanie końcowym', strpos($style, 'html:not(.wp-inview-js) .wp-inview{opacity:1 !important;transform:none !important;filter:none !important') !== false);
$t->check('style.css: .wp-inview--instant wyłącza transition i animation', strpos($style, '.wp-inview.wp-inview--instant{transition:none !important;animation:none !important}') !== false);
$t->check('runtime.js: klasa wp-inview-js i zdejmowanie wp-inview-pre', strpos($runtime, '"wp-inview-js"') !== false && strpos($runtime, '"wp-inview-pre"') !== false);
$t->check('runtime.js: focusin i hashchange', strpos($runtime, '"focusin"') !== false && strpos($runtime, '"hashchange"') !== false);
$t->check('runtime.js: kliknięcia na window w fazie bąbelkowania', (bool) preg_match('/window\.addEventListener\("click",\w+=>\{/', $runtime) && ! preg_match('/addEventListener\("click",[^;]*,!0\)/', $runtime));
$t->check('runtime.js: pomija rel=external i przycisk inny niż lewy', strpos($runtime, 'relList') !== false && strpos($runtime, '.button!==0') !== false);
$t->check('runtime.js: prefetch przy kliknięciu (speculationrules)', strpos($runtime, 'speculationrules') !== false);

WP_CLI::log('7. Przejścia stron: blokada na następnej stronie');
$t->use_settings(['pageTransition' => ['enabled' => true]]);
$boot = $t->capture(['WP_InView_Assets', 'output_page_transition_bootstrap']);
if ($boot === '') {
	WP_CLI::log('  (bootstrap już wydrukowany w tym żądaniu: sprawdzam pliki)');
}
$boot_js  = (string) file_get_contents($dir . 'assets/js/bootstrap/__page-transition-bootstrap.js');
$boot_css = (string) file_get_contents($dir . 'assets/css/bootstrap/__page-transition-bootstrap.css');
$assets   = (string) file_get_contents($dir . 'includes/Assets.php');
$t->check("limit blokady 1000 ms (PHP: 'fallbackMs' => 1000)", strpos($assets, "'fallbackMs' => 1000") !== false && ($boot === '' || strpos($boot, '"fallbackMs":1000') !== false));
$t->check('bootstrap JS: domyślny limit 1000 ms', strpos($boot_js, 'cfg.fallbackMs || 1000') !== false);
$t->check('bootstrap CSS: bez visibility:hidden na body (strona się maluje)', strpos($boot_css, 'visibility') === false);
$t->check('bootstrap CSS: osłona html::after', strpos($boot_css, 'html.wp-inview-pt-pre::after') !== false);

WP_CLI::log('8. Panel: przełącznik i tłumaczenia');
$ui = WP_InView_Schema::ui_schema()['animation']['info'] ?? [];
$t->check('UI schema: etykieta i opis animateOnLoad', ($ui['animateOnLoadLabel'] ?? '') !== '' && ($ui['animateOnLoadHelp'] ?? '') !== '');
$wpinview_view = $t->capture(function () use ($dir, $ui) {
	$settings = ['animation' => ['settings' => ['enabled' => true, 'animateOnLoad' => false]]];
	$ui_info  = $ui;
	include $dir . 'includes/Admin/Views/tabs/animation/partials/tab-header.php';
});
$t->check('zakładka Animacje: pole wp_inview_settings[animation][settings][animateOnLoad]', substr_count($wpinview_view, 'name="wp_inview_settings[animation][settings][animateOnLoad]"') === 2);
$t->check('zakładka Animacje: przełącznik odzwierciedla wartość (off)', ! preg_match('/name="wp_inview_settings\[animation\]\[settings\]\[animateOnLoad\]" value="1"\s+checked/', $wpinview_view));
$mo = new MO();
$mo->import_from_file($dir . 'languages/wp-inview-pl_PL.mo');
$t->check('pl_PL: etykieta animateOnLoad', isset($mo->entries['Animate elements visible on page load']) && $mo->entries['Animate elements visible on page load']->translations[0] !== '');
$help_en = (string) ($ui['animateOnLoadHelp'] ?? '');
$t->check('pl_PL: opis animateOnLoad', $help_en !== '' && isset($mo->entries[$help_en]) && $mo->entries[$help_en]->translations[0] !== '');

$t->reset_caches();

WP_CLI::log('');
WP_CLI::log(sprintf('Wynik: %d passed, %d failed', $t->passed, count($t->failed)));
if ($t->failed) {
	WP_CLI::error('Failed: ' . implode('; ', $t->failed), false);
	exit(1);
}
WP_CLI::success('Wszystkie asercje przeszły.');
