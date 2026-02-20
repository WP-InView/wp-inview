<?php
// includes/Schema/Defaults.php
// COPY TO: includes/Schema/Defaults.php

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

		foreach (self::presets_registry() as $presetKey => $presetDef) {
			$fields                                  = is_array($presetDef['fields'] ?? null) ? $presetDef['fields'] : [];
			$out['animation']['presets'][$presetKey] = [];

			foreach ($fields as $fieldKey => $fieldDef) {
				$out['animation']['presets'][$presetKey][$fieldKey] = $fieldDef['default'] ?? null;
			}
		}

		// Initialize pageTransition variants
		foreach (self::page_transition_registry() as $variantKey => $variantDef) {
			$fields = is_array($variantDef['fields'] ?? null) ? $variantDef['fields'] : [];

			$out['pageTransition']['variants'][$variantKey] = [
				// v1: only fade is enabled by default, others are placeholders
				'enabled' => ($variantKey === 'fade'),
			];

			foreach ($fields as $fieldKey => $fieldDef) {
				$out['pageTransition']['variants'][$variantKey][$fieldKey] = $fieldDef['default'] ?? null;
			}
		}

		self::$cache_defaults = $out;
		return self::$cache_defaults;
	}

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