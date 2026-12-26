<?php
if (!defined('ABSPATH')) exit;

// Coupon links accept an existing WooCommerce code; all normal coupon rules apply.
function starscream_apply_link_coupon() {
    if (!function_exists('WC') || !WC()->session || !WC()->cart || WC()->cart->is_empty()) return;
    $code = WC()->session->get('starscream_link_coupon');
    if (!$code) return;
    WC()->session->__unset('starscream_link_coupon');
    if (!WC()->cart->has_discount($code)) WC()->cart->apply_coupon($code);
}
add_action('woocommerce_add_to_cart', 'starscream_apply_link_coupon', 99);
add_action('wp_loaded', function () {
    $raw = $_GET['coupon_code'] ?? $_GET['btx_employee_coupon'] ?? null;
    if (!is_string($raw) || !function_exists('WC') || !WC()->session || !WC()->cart) return;
    $code = wc_format_coupon_code(wc_clean(wp_unslash($raw)));
    if (!$code || !wc_get_coupon_id_by_code($code)) return;
    WC()->session->set_customer_session_cookie(true);
    WC()->session->set('starscream_link_coupon', $code);
    starscream_apply_link_coupon();
    nocache_headers();
    wp_safe_redirect(WC()->cart->is_empty() ? wc_get_page_permalink('shop') : wc_get_cart_url());
    exit;
}, 30);
