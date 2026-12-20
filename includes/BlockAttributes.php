<?php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Rejestracja atrybutu `wpInView` po stronie serwera.
 *
 * Edytor dopisuje atrybut w JS (filters.js, filtr blocks.registerBlockType), ale endpoint
 * /wp/v2/block-renderer (ServerSideRender) sprawdza atrybuty ze schematem zarejestrowanym
 * w PHP i odrzuca nieznane ("Invalid parameter(s): attributes"). Dlatego ten sam atrybut
 * dopisujemy też przy rejestracji każdego bloku w PHP.
 *
 * Filtr musi być podpięty przed rejestracją bloków (rdzeń i inne wtyczki robią ją na init),
 * dlatego register() wywołuje WP_InView_Plugin::init() przy wczytaniu wtyczki.
 */
final class WP_InView_BlockAttributes {

	/**
	 * Bloki, które nie dostają atrybutu. Musi być zgodne z isEligibleBlock() w
	 * src/editor/features/animation/extension/filters.js.
	 *
	 * @var array<int,string>
	 */
	private const EXCLUDED_BLOCKS = ['core/block'];

	public static function register(): void {
		add_filter('register_block_type_args', [self::class, 'add_attribute'], 10, 2);
	}

	/**
	 * Filtr register_block_type_args.
	 *
	 * Bez deklaracji typów parametrów: wartości przychodzą z rdzenia i innych wtyczek,
	 * a nieoczekiwany typ ma przejść dalej bez zmian, nie skończyć się TypeError.
	 *
	 * @param mixed $args       Argumenty rejestracji bloku.
	 * @param mixed $block_type Nazwa bloku, np. "core/paragraph".
	 * @return mixed
	 */
	public static function add_attribute($args, $block_type) {
		if (! is_array($args) || ! self::is_eligible($block_type)) {
			return $args;
		}

		$attributes = $args['attributes'] ?? null;

		if ($attributes === null || $attributes === '' || $attributes === []) {
			$attributes = [];
		} elseif (! is_array($attributes)) {
			// Nieprawidłowa definicja atrybutów: nie ruszamy jej.
			return $args;
		}

		// Blok sam definiuje atrybut o tej nazwie: zostawiamy jego definicję.
		if (array_key_exists(WP_InView_Schema::BLOCK_ATTRIBUTE_NAME, $attributes)) {
			return $args;
		}

		$attributes[WP_InView_Schema::BLOCK_ATTRIBUTE_NAME] = WP_InView_Schema::BLOCK_ATTRIBUTE;
		$args['attributes']                                 = $attributes;

		return $args;
	}

	/**
	 * @param mixed $block_type
	 */
	public static function is_eligible($block_type): bool {
		return is_string($block_type)
			&& $block_type !== ''
			&& ! in_array($block_type, self::EXCLUDED_BLOCKS, true);
	}
}
