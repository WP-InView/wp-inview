<?php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Plugin {

	public static function init(): void {
		// Atrybut bloku wpInView po stronie serwera (dla /wp/v2/block-renderer).
		// Podpinane teraz, przy wczytaniu wtyczki, a nie na init: bloki rdzenia
		// i innych wtyczek rejestrują się na init i filtr musi już wtedy istnieć.
		if (class_exists('WP_InView_BlockAttributes')) {
			WP_InView_BlockAttributes::register();
		}

		// WP 6.7+: tłumaczenia wolno ładować najwcześniej na hooku init.
		// load_plugin_textdomain() odracza faktyczne ładowanie do just-in-time
		// loadera, a każde __() wykonane przed init kończy się notice'em
		// _doing_it_wrong ("Translation loading for the wp-inview domain was
		// triggered too early"). Dlatego zarówno load_textdomain, jak i cała
		// rejestracja komponentów (register_setting z defaults zawierającymi __())
		// wiszą na init: textdomain na prio 1, rejestracja na prio 5.
		add_action('init', [self::class, 'load_textdomain'], 1);

		add_action('init', [self::class, 'register_components'], 5);
		add_action('init', [self::class, 'on_init'], 20);
	}

	/**
	 * Ładuje tłumaczenia pluginu z obsługą locale override z ustawień UI.
	 *
	 * Tryby:
	 *  'auto' → load_plugin_textdomain() — WP dobiera locale automatycznie.
	 *  'pl'   → wymusza wp-inview-pl_PL.mo niezależnie od locale WP.
	 *  'en'   → wymusza angielski (język bazowy kodu) przez unload istniejącego tłumaczenia.
	 *
	 * Używamy get_option() bezpośrednio — Settings::register() jeszcze się nie wykonało.
	 */
	public static function load_textdomain(): void {
		$raw  = get_option(WP_InView_Constants::OPTION_KEY, []);
		$lang = is_array($raw) ? (string) ($raw['ui']['language'] ?? 'auto') : 'auto';

		if ($lang === 'auto' || $lang === '') {
			load_plugin_textdomain(
				'wp-inview',
				false,
				dirname(plugin_basename(WP_INVIEW_FILE)) . '/languages'
			);
			return;
		}

		$locale_map = [
			'en' => 'en_US',
			'pl' => 'pl_PL',
		];

		$locale = $locale_map[$lang] ?? null;

		if ($locale === null) {
			load_plugin_textdomain(
				'wp-inview',
				false,
				dirname(plugin_basename(WP_INVIEW_FILE)) . '/languages'
			);
			return;
		}

		// Angielski = język bazowy — brak pliku .mo = oryginalne stringi z kodu.
		// Jeśli WP ma inny locale i załadował już tłumaczenia, wyładowujemy je.
		if ($locale === 'en_US') {
			if (is_textdomain_loaded('wp-inview')) {
				unload_textdomain('wp-inview');
			}
			return;
		}

		$mofile = WP_INVIEW_DIR . 'languages/wp-inview-' . $locale . '.mo';

		if (file_exists($mofile)) {
			if (is_textdomain_loaded('wp-inview')) {
				unload_textdomain('wp-inview');
			}
			load_textdomain('wp-inview', $mofile);
		} else {
			if (class_exists('WP_InView_Debug')) {
				WP_InView_Debug::warn('Missing .mo file for selected UI language', [
					'lang'   => $lang,
					'locale' => $locale,
					'path'   => $mofile,
				]);
			}
			load_plugin_textdomain(
				'wp-inview',
				false,
				dirname(plugin_basename(WP_INVIEW_FILE)) . '/languages'
			);
		}
	}

	/**
	 * Rejestracja komponentów pluginu.
	 * Hook: init prio 5 — po load_textdomain (prio 1), więc wszystkie __()
	 * w Schema::defaults()/ui_schema() mają już dostępne tłumaczenia.
	 */
	public static function register_components(): void {
		if (class_exists('WP_InView_Settings')) {
			WP_InView_Settings::register();
		}

		if (class_exists('WP_InView_Assets')) {
			WP_InView_Assets::register();
		}

		if (is_admin() && class_exists('WP_InView_Admin')) {
			WP_InView_Admin::register();
		}
	}

	public static function on_init(): void {
		if (class_exists('WP_InView_ViewHelpers')) {
			WP_InView_ViewHelpers::register();
		}
	}
}