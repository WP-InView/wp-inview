<?php
namespace SF_Anim;

if (!defined('ABSPATH')) exit;

final class Helpers {
  public static function path(string $rel): string {
    return SF_ANIM_DIR . ltrim($rel, '/');
  }

  public static function url(string $rel): string {
    return SF_ANIM_URL . ltrim($rel, '/');
  }

  public static function file_exists(string $rel): bool {
    return file_exists(self::path($rel));
  }
}