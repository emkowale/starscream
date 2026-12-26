<?php
if (!defined('ABSPATH')) exit;

function starscream_payment_failure_message($message) {
  if (!function_exists('is_checkout') || !is_checkout() || is_order_received_page()) return $message;
  $text = strtolower(wp_strip_all_tags((string) $message));
  if (!preg_match('/payment|card|declin|gateway|authoriz|transaction|billing|security code|cvv|avs/', $text)) return $message;
  if (preg_match('/avs|address|zip|postal|billing.*match|match.*billing/', $text)) return 'Payment was not completed because the billing address or ZIP code did not match the card issuer’s records. Please use the billing address connected to the card, or try another card. No order will be produced until payment is completed.';
  if (preg_match('/cvv|cvc|card code|security code/', $text)) return 'Payment was not completed because the card security code did not match. Please verify the 3- or 4-digit code on the card or try another card.';
  if (preg_match('/declin|do not honor|card.*denied|issuer.*denied/', $text)) return 'Your card was declined and payment was not completed. Please verify the card information or try another card.';
  if (preg_match('/no response|not submitted|could not be submitted|before.*processor|no transaction/', $text)) return 'Payment could not be submitted to the payment processor. No charge was completed. Please wait a moment and try again. If the problem continues, contact us before placing the order again.';
  return 'Payment was not completed. Please verify your payment information or try another card. Do not submit the order repeatedly if the problem continues.';
}
add_filter('woocommerce_add_error', 'starscream_payment_failure_message', 20);

function starscream_is_authorize_net_order($order) {
  if (!is_object($order) || !method_exists($order, 'get_payment_method')) return false;
  $method = strtolower((string) $order->get_payment_method());
  $title = method_exists($order, 'get_payment_method_title') ? strtolower((string) $order->get_payment_method_title()) : '';
  return (bool) preg_match('/auth(?:orize)?[\s_-]*(?:\.net|net)|authnet/', $method . ' ' . $title);
}

function starscream_order_needs_gateway_warning($order) {
  if (!is_object($order) || !method_exists($order, 'has_status') || !$order->has_status(['failed', 'pending'])) return false;
  if (!starscream_is_authorize_net_order($order) || !method_exists($order, 'get_transaction_id')) return false;
  return !$order->get_transaction_id();
}

function starscream_gateway_warning_badge() {
  return '<span class="starscream-gateway-warning" style="display:inline-block;background:#fff3cd;color:#7a4b00;border:1px solid #e0a800;border-radius:3px;padding:3px 6px;font-weight:600;">' . esc_html('Payment gateway not reached — no Authorize.net transaction ID recorded.') . '</span>';
}

function starscream_render_order_gateway_warning($order) {
  if (starscream_order_needs_gateway_warning($order)) echo '<div class="notice notice-warning inline"><p><strong>' . esc_html('Payment gateway not reached — no Authorize.net transaction ID recorded.') . '</strong></p></div>';
}
add_action('woocommerce_admin_order_data_after_order_details', 'starscream_render_order_gateway_warning');

function starscream_add_order_warning_column($columns) {
  $columns['starscream_gateway_warning'] = 'Payment gateway';
  return $columns;
}
add_filter('manage_edit-shop_order_columns', 'starscream_add_order_warning_column', 20);
add_filter('manage_woocommerce_page_wc-orders_columns', 'starscream_add_order_warning_column', 20);

function starscream_render_order_warning_column($column, $order_or_id) {
  if ($column !== 'starscream_gateway_warning') return;
  $order = is_object($order_or_id) ? $order_or_id : wc_get_order($order_or_id);
  if ($order && starscream_order_needs_gateway_warning($order)) echo starscream_gateway_warning_badge();
}
add_action('manage_shop_order_posts_custom_column', 'starscream_render_order_warning_column', 20, 2);
add_action('manage_woocommerce_page_wc-orders_custom_column', 'starscream_render_order_warning_column', 20, 2);

function starscream_checkout_payment_button_script() {
  if (!function_exists('is_checkout') || !is_checkout() || is_order_received_page()) return;
  wp_add_inline_script('wc-checkout', "jQuery(function($){var form=$('form.checkout'),button=$('#place_order');form.on('checkout_place_order',function(){if(button.prop('disabled'))return false;button.prop('disabled',true).text('Processing payment…');return true;});$(document.body).on('checkout_error',function(){button.prop('disabled',false).text('Place order');});});");
}
add_action('wp_enqueue_scripts', 'starscream_checkout_payment_button_script', 30);
