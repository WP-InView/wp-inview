<?php
namespace SF_Anim;

if (!defined('ABSPATH')) exit;

final class Block {
  public static function register(): void {
    $block_dir = Helpers::path('blocks/animation');

    if (!file_exists($block_dir . '/block.json')) return;

    register_block_type($block_dir);
  }
}