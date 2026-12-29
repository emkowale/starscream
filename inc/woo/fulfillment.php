<?php
if (!defined('ABSPATH')) exit;

function starscream_fulfillment_methods(): array {
  $methods = [];
  foreach (['organizer_pickup', 'creative_center_pickup', 'customer_shipping'] as $method) {
    if (get_theme_mod('starscream_fulfillment_' . $method, $method === 'customer_shipping')) $methods[] = $method;
  }
  return $methods;
}

function starscream_fulfillment_labels(): array {
  return [
    'organizer_pickup'       => sprintf('Pickup at %s', get_bloginfo('name')),
    'creative_center_pickup' => 'Pickup at The Bear Traxs/Uplift Creative Center',
    'customer_shipping'      => 'Ship directly to customer',
  ];
}

add_filter('woocommerce_package_rates', function ($rates, $package) {
  if (!class_exists('WC_Shipping_Rate')) return $rates;
  $methods = starscream_fulfillment_methods();
  if (!$methods) return $rates;
  $labels = starscream_fulfillment_labels();
  $new_rates = [];
  foreach ($methods as $method) {
    $id = 'starscream_' . $method;
    $new_rates[$id] = new WC_Shipping_Rate($id, $labels[$method], 0, [], $id);
  }
  return $new_rates;
}, 30, 2);

function starscream_fulfillment_address(string $method): array {
  if ($method === 'organizer_pickup') {
    return [
      'company'   => get_bloginfo('name'),
      'address_1' => (string) get_theme_mod('starscream_organizer_address_1', ''),
      'address_2' => (string) get_theme_mod('starscream_organizer_address_2', ''),
      'city'      => (string) get_theme_mod('starscream_organizer_city', ''),
      'state'     => (string) get_theme_mod('starscream_organizer_state', ''),
      'postcode'  => (string) get_theme_mod('starscream_organizer_postcode', ''),
      'country'   => 'US',
    ];
  }
  if ($method === 'creative_center_pickup') {
    return [
      'company'   => 'The Bear Traxs/Uplift Creative Center',
      'address_1' => (string) get_option('woocommerce_store_address', ''),
      'address_2' => (string) get_option('woocommerce_store_address_2', ''),
      'city'      => (string) get_option('woocommerce_store_city', ''),
      'state'     => preg_replace('/^.*:/', '', (string) get_option('woocommerce_default_country', 'US:MI')),
      'postcode'  => (string) get_option('woocommerce_store_postcode', ''),
      'country'   => 'US',
    ];
  }
  return [];
}

add_action('woocommerce_checkout_create_order', function (WC_Order $order) {
  $methods = starscream_fulfillment_methods();
  $method = '';
  foreach ($order->get_shipping_methods() as $shipping_item) {
    $shipping_method_id = (string) $shipping_item->get_method_id();
    if (strpos($shipping_method_id, 'starscream_') === 0) {
      $method = substr($shipping_method_id, 10);
      break;
    }
  }
  if ($method === '' && count($methods) === 1) $method = $methods[0];
  if (!in_array($method, $methods, true)) return;
  $labels = starscream_fulfillment_labels();
  $order->update_meta_data('_starscream_fulfillment_method', $method);
  $order->update_meta_data('_starscream_fulfillment_label', $labels[$method]);
  $address = starscream_fulfillment_address($method);
  if ($address) $order->update_meta_data('_starscream_fulfillment_destination', wp_json_encode($address));
}, 20);
