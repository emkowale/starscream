<?php
defined('ABSPATH') || exit;

// Replace WooCommerce's stock checkout coupon banner with a normal field in
// the billing form. The standard checkout AJAX handler still processes it.
add_action('wp', function () {
    if (!function_exists('is_checkout') || !is_checkout() || is_order_received_page()) return;
    remove_action('woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10);
    add_action('woocommerce_after_checkout_billing_form', function () {
        echo '<p class="form-row form-row-wide starscream-checkout-coupon">';
        echo '<label for="coupon_code">' . esc_html__('Coupon code', 'starscream') . '</label>';
        echo '<input type="text" class="input-text" name="coupon_code" id="coupon_code" value="" placeholder="Enter coupon code" autocomplete="off" />';
        echo '<button type="button" class="button starscream-checkout-coupon__apply">' . esc_html__('Apply coupon', 'starscream') . '</button>';
        echo '</p>';
        echo '<script>(function(){document.addEventListener("click",function(e){var b=e.target.closest(".starscream-checkout-coupon__apply");if(!b)return;var f=b.closest(".starscream-checkout-coupon"),i=f&&f.querySelector("[name=coupon_code]"),c=i&&i.value.trim();if(!c)return;b.disabled=true;var u=window.wc_checkout_params&&window.wc_checkout_params.wc_ajax_url;if(!u)return;fetch(u.replace("%%endpoint%%","apply_coupon"),{method:"POST",headers:{"Content-Type":"application/x-www-form-urlencoded; charset=UTF-8"},body:"security="+encodeURIComponent(window.wc_checkout_params.apply_coupon_nonce||"")+"&coupon_code="+encodeURIComponent(c)}).then(function(){jQuery(document.body).trigger("update_checkout");}).finally(function(){b.disabled=false;});});}());</script>';
    }, 20);
});
