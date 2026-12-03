<?php
if (!defined('ABSPATH')) exit;

if (!function_exists('starscream_get_popup_store_employee_coupon_code')) {
  function starscream_get_popup_store_employee_coupon_code() {
    $code = get_theme_mod('popup_store_employee_coupon_code', '');
    return strtoupper(trim(sanitize_text_field($code)));
  }
}

if (!function_exists('starscream_is_popup_store_employee_coupon')) {
  function starscream_is_popup_store_employee_coupon($coupon) {
    if (!$coupon || !is_object($coupon) || !method_exists($coupon, 'get_code')) return false;
    $event_code = starscream_get_popup_store_employee_coupon_code();
    if ($event_code === '') return false;

    $coupon_code = function_exists('wc_format_coupon_code')
      ? wc_format_coupon_code($coupon->get_code())
      : strtolower(trim(sanitize_text_field($coupon->get_code())));
    $event_code = function_exists('wc_format_coupon_code')
      ? wc_format_coupon_code($event_code)
      : strtolower($event_code);
    return $coupon_code === $event_code;
  }
}

// Keep the shared employee code within the popup store's existing schedule.
add_filter('woocommerce_coupon_is_valid', function ($valid, $coupon) {
  if (!$valid || !starscream_is_popup_store_employee_coupon($coupon)) return $valid;
  return starscream_is_popup_store_active();
}, 99, 2);

if (!function_exists('starscream_apply_popup_store_employee_coupon')) {
  function starscream_apply_popup_store_employee_coupon() {
    if (!function_exists('WC') || !WC()->cart || !WC()->session) return;
    $pending_code = WC()->session->get('starscream_popup_store_employee_coupon');
    if (!$pending_code) return;
    if (!starscream_is_popup_store_active()) {
      WC()->session->__unset('starscream_popup_store_employee_coupon');
      return;
    }

    $code = starscream_get_popup_store_employee_coupon_code();
    if ($code === '' || !starscream_is_popup_store_employee_coupon(new WC_Coupon($pending_code))) {
      WC()->session->__unset('starscream_popup_store_employee_coupon');
      return;
    }

    if (WC()->cart->get_cart_contents_count() === 0) return;
    if (!WC()->cart->has_discount($pending_code)) {
      WC()->cart->apply_coupon($pending_code);
    }
    WC()->session->__unset('starscream_popup_store_employee_coupon');
  }
}

// QR scans set a pending coupon before the shopper has built a cart. Apply it
// immediately when the first product is added, including AJAX add-to-cart.
add_action('woocommerce_add_to_cart', 'starscream_apply_popup_store_employee_coupon', 99);

add_action('wp_loaded', function () {
  // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public event QR link; only the configured coupon can be applied.
  if (empty($_GET['btx_employee_coupon']) || !is_string($_GET['btx_employee_coupon']) || !function_exists('WC') || !WC()->cart || !WC()->session) return;
  if (!starscream_is_popup_store_active()) return;

  $requested_code = wc_format_coupon_code(wc_clean(wp_unslash($_GET['btx_employee_coupon'])));
  $event_code = starscream_get_popup_store_employee_coupon_code();
  if ($event_code === '' || $requested_code !== wc_format_coupon_code($event_code)) return;

  if (WC()->cart->get_cart_contents_count() === 0) {
    WC()->session->set('starscream_popup_store_employee_coupon', $event_code);
    $target = wc_get_page_permalink('shop');
    if (!$target) $target = home_url('/');
  } else {
    if (!WC()->cart->has_discount($event_code)) {
      WC()->cart->apply_coupon($event_code);
    }
    $target = wc_get_cart_url();
  }

  wp_safe_redirect($target);
  exit;
}, 30);
