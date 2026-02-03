<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Plugin {

	private static ?SF_Anim_Plugin $instance = null;

	public static function instance(): SF_Anim_Plugin {
		if (self::$instance === null) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {}

	public function init(): void {
		$this->register();
	}

	public function register(): void {
		SF_Anim_Assets::register();
		SF_Anim_Settings::register();
		SF_Anim_Render::register();
		SF_Anim_Admin::register();
	}
}