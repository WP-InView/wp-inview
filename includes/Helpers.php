<?php
if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Helpers {
	public static function path(string $rel): string {
		return WP_INVIEW_DIR . ltrim($rel, '/');
	}

	public static function url(string $rel): string {
		return WP_INVIEW_URL . ltrim($rel, '/');
	}

	public static function file_exists(string $rel): bool {
		return file_exists(self::path($rel));
	}
}