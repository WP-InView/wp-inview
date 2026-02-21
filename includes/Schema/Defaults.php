<?php
// includes/Schema/Defaults.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

trait WP_InView_Schema_Defaults {

	public static function defaults(): array {
		if (is_array(self::$cache_defaults)) {
			return self::$cache_defaults;
		}

		$out = [
			'schemaVersion'  => (int) self::SCHEMA_VERSION,
			'ui'             => [
				'language'           => 'auto',    // 'auto' | 'en' | 'pl'
				'editorPanelMode'    => 'sidebar', // 'popup' | 'sidebar'
				'showListViewBadges' => true,      // show preset badge in List View sidebar
			],

			'general'        => [
				'removeDataOnUninstall' => false,
			],

			'animation'      => [
				'settings' => [
					'enabled' => true,
				],
				'presets'  => [],
				'cascade'  => [
					'mode'     => 'useDelay',
					'step'     => 120,
					'limit'    => 12,
					'selector' => '> *',
				],
			],

			'pageTransition' => [
				'enabled'       => false,
				'activeVariant' => 'fade',
				'variants'      => [],
			],
		];

		// Inicjalizuj domyślne wartości dla każdego presetu animacji
		// na podstawie pól zdefiniowanych w presets_registry().
		foreach (self::presets_registry() as $presetKey => $presetDef) {
			$fields                                  = is_array($presetDef['fields'] ?? null) ? $presetDef['fields'] : [];
			$out['animation']['presets'][$presetKey] = [];

			foreach ($fields as $fieldKey => $fieldDef) {
				$out['animation']['presets'][$presetKey][$fieldKey] = $fieldDef['default'] ?? null;
			}
		}

		// Inicjalizuj domyślne wartości dla każdego wariantu page transition
		// na podstawie pól zdefiniowanych w page_transition_registry().
		foreach (self::page_transition_registry() as $variantKey => $variantDef) {
			$fields = is_array($variantDef['fields'] ?? null) ? $variantDef['fields'] : [];

			$out['pageTransition']['variants'][$variantKey] = [
				// v1: tylko 'fade' jest domyślnie włączony, reszta to placeholdery.
				'enabled' => ($variantKey === 'fade'),
			];

			foreach ($fields as $fieldKey => $fieldDef) {
				$out['pageTransition']['variants'][$variantKey][$fieldKey] = $fieldDef['default'] ?? null;
			}
		}

		self::$cache_defaults = $out;
		return self::$cache_defaults;
	}

	/**
	 * Zwraca skompresowany pakiet { defaults, ui } używany przez admin JS
	 * (window.WP_INVIEW_GLOBALS) oraz edytor blokowy.
	 *
	 * Uwaga: NIE cachować statycznie — stringi w ui_schema() są opakowane
	 * w __() i muszą być ewaluowane po load_plugin_textdomain().
	 *
	 * @return array<string, mixed>
	 */
	public static function package(): array {
		if (is_array(self::$cache_package)) {
			return self::$cache_package;
		}

		self::$cache_package = [
			'defaults' => self::defaults(),
			'ui'       => self::ui_schema(),
		];

		return self::$cache_package;
	}
}