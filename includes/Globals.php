<?php
if (! defined('ABSPATH')) {
	exit;
}

final class SF_Anim_Globals {

	public static function get(): array {
		return SF_Anim_Settings::get();
	}
}