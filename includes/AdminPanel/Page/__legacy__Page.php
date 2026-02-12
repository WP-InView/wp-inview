<?php
// includes/AdminPanel/Page/Page.php

declare (strict_types = 1);

if (! defined('ABSPATH')) {
	exit;
}

require_once WP_INVIEW_DIR . 'includes/Admin/PageController.php';

// Back-compat: keep old class name working.
if (! class_exists('WP_InView_Admin_Page') && class_exists('WP_InView_Admin_PageController')) {
	final class WP_InView_Admin_Page extends WP_InView_Admin_PageController {}
}