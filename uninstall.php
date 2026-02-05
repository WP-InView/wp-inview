<?php
if (! defined('WP_UNINSTALL_PLUGIN')) {
	exit;
}

// Na tym etapie brak danych do czyszczenia.
// Gdy dojdą opcje, czyścimy tylko nasze klucze, np. delete_option('wp_inview_settings');