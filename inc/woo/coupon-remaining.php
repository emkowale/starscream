<?php
if (!defined('ABSPATH')) exit;

/**
 * Show the unused value of applied fixed-cart coupons on cart and checkout.
 * This is intentionally generic: it is not tied to a store, event, or code.
 */
if (!function_exists('starscream_render_coupon_balance')) {
    function starscream_render_coupon_balance() {
        if (!function_exists('WC') || !WC()->cart) return;

        foreach (WC()->cart->get_coupons() as $coupon) {
            if (!is_object($coupon) || !method_exists($coupon, 'get_discount_type')) continue;
            if ($coupon->get_discount_type() !== 'fixed_cart') continue;

            $coupon_value = (float) $coupon->get_amount();
            if ($coupon_value <= 0) continue;

            $used = (float) WC()->cart->get_coupon_discount_amount($coupon->get_code(), true);
            $remaining = max(0, $coupon_value - $used);
            $value_label = wp_strip_all_tags(wc_price($coupon_value));
            $remaining_label = wp_kses_post(wc_price($remaining));

            echo '<section class="starscream-coupon-balance" role="status" aria-live="polite">';
            echo '<strong class="starscream-coupon-balance__heading">Make the most of your coupon</strong>';
            if ($remaining > 0.00001) {
                echo '<p>You still have <strong>' . $remaining_label . '</strong> available from this ' . esc_html($value_label) . ' coupon. Add more to your order to use it.</p>';
            } else {
                echo '<p>You have used the full value of this coupon on this order.</p>';
            }
            echo '<p class="starscream-coupon-balance__note">Any unused coupon value applies only to this order.</p>';
            echo '</section>';
        }
    }
}

add_action('woocommerce_before_cart_totals', 'starscream_render_coupon_balance', 15);
add_action('woocommerce_review_order_before_payment', 'starscream_render_coupon_balance', 15);

add_action('wp_enqueue_scripts', function () {
    if (!function_exists('is_cart') || (!is_cart() && !is_checkout())) return;
    $path = get_template_directory() . '/assets/css/coupon-remaining.css';
    wp_enqueue_style('starscream-coupon-remaining', get_template_directory_uri() . '/assets/css/coupon-remaining.css', [], filemtime($path));
});
