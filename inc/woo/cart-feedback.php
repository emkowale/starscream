<?php
if (!defined('ABSPATH')) exit;

// The cart animation supplies add-to-cart feedback without a separate notice.
add_filter('wc_add_to_cart_message_html', '__return_empty_string', 100);

// Remove older queued add-to-cart notices, retaining other WooCommerce notices.
add_action('wp', function () {
  if (!function_exists('is_cart') || !is_cart() || !function_exists('WC') || !WC()->session) return;
  $notices = WC()->session->get('wc_notices', []);
  if (empty($notices['success']) || !is_array($notices['success'])) return;
  $notices['success'] = array_values(array_filter($notices['success'], function ($notice) {
    $message = is_array($notice) ? ($notice['notice'] ?? '') : $notice;
    return !preg_match('/\b(?:has|have) been added to your cart\b/i', wp_strip_all_tags((string) $message));
  }));
  WC()->session->set('wc_notices', $notices);
}, 20);
