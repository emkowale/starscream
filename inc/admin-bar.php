<?php
/**
 * Hide the WordPress admin bar on the public-facing site for logged-in users.
 * wp-admin remains unchanged, so staff can continue working there in another tab.
 */
if (!defined('ABSPATH')) exit;

add_filter('show_admin_bar', function ($show) {
  return is_admin() ? $show : false;
});
