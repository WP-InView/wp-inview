<?php
namespace SF_Anim;

if (! defined('ABSPATH')) {
	exit;
}

final class Plugin {
	private static ?Plugin $instance = null;

	public static function instance(): Plugin {
		if (self::$instance === null) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {}

	public function init(): void {
		add_action('init', [$this, 'register']);
	}

	public function register(): void {
		Assets::register();
		Settings::register();
		Block::register();
		Render::register();
	}
}