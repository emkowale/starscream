<?php
if (!defined('ABSPATH')) exit;

if (!function_exists('starscream_render_popup_store_employee_coupon_balance')) {
  function starscream_render_popup_store_employee_coupon_balance() {
    if (!function_exists('WC') || !WC()->cart || !starscream_is_popup_store_active()) return;

    $code = starscream_get_popup_store_employee_coupon_code();
    if ($code === '') return;

    $applied_coupon = null;
    foreach (WC()->cart->get_coupons() as $coupon) {
      if (starscream_is_popup_store_employee_coupon($coupon)) {
        $applied_coupon = $coupon;
        break;
      }
    }
    if (!$applied_coupon) return;

    $allowance = 300.00;
    $used = (float) WC()->cart->get_coupon_discount_amount($applied_coupon->get_code(), true);
    $remaining = max(0, $allowance - $used);
    $money = static function ($amount) {
      return wp_kses_post(wc_price($amount));
    };

    echo '<section class="btx-popup-store-credit" role="status" aria-live="polite">';
    echo '<div class="btx-popup-store-credit__heading">Employee event discount</div>';
    if ($remaining > 0) {
      echo '<p>You have <strong>' . $money($remaining) . '</strong> of the <strong>' . $money($allowance) . '</strong> discount available on this order.</p>';
    } else {
      echo '<p>You have used the full <strong>' . $money($allowance) . '</strong> discount on this order.</p>';
    }
    echo '<p class="btx-popup-store-credit__note">Any unused amount expires with this order. The shared code may be used again on a separate order while the popup store is open.</p>';
    echo '</section>';
  }
}

add_action('woocommerce_before_cart', 'starscream_render_popup_store_employee_coupon_balance', 15);
add_action('woocommerce_before_checkout_form', 'starscream_render_popup_store_employee_coupon_balance', 15);
