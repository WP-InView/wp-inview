<?php
// includes/Debug.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

final class WP_InView_Debug {

	private const PREFIX = '[WP InView]';

	/**
	 * Debug is enabled when either WP_INVIEW_DEBUG or WP_DEBUG is true.
	 */
	public static function enabled(): bool {
		return (defined('WP_INVIEW_DEBUG') && WP_INVIEW_DEBUG)
			|| (defined('WP_DEBUG') && WP_DEBUG);
	}

	/**
	 * Log a message with optional context array.
	 *
	 * @param array<string,mixed> $context
	 */
	public static function log(string $message, array $context = []): void {
		if (! self::enabled()) {
			return;
		}

		error_log(self::format('LOG', $message, $context));
	}

	/**
	 * @param array<string,mixed> $context
	 */
	public static function warn(string $message, array $context = []): void {
		if (! self::enabled()) {
			return;
		}

		error_log(self::format('WARN', $message, $context));
	}

	/**
	 * @param array<string,mixed> $context
	 */
	public static function error(string $message, array $context = []): void {
		if (! self::enabled()) {
			return;
		}

		error_log(self::format('ERROR', $message, $context));
	}

	/**
	 * @param array<string,mixed> $context
	 */
	private static function format(string $level, string $message, array $context): string {
		$msg = trim($message);

		if ($context) {
			// JSON for predictable logs, no print_r noise.
			$json = wp_json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
			if (is_string($json) && $json !== '') {
				$msg .= ' | ' . $json;
			}
		}

		return self::PREFIX . ' ' . $level . ' ' . $msg;
	}
}