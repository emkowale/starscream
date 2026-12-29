<?php
if (!defined('ABSPATH')) exit;

/**
 * Allow only the initial successful-order receipt from the affiliate site.
 * Rumble remains responsible for later fulfillment emails.
 */
add_filter('woocommerce_email_classes', function ($emails) {
  foreach ($emails as $id => $email) {
    if ($id === 'WC_Email_Customer_Processing_Order') continue;
    if (is_object($email) && method_exists($email, 'is_customer_email') && $email->is_customer_email()) {
      unset($emails[$id]);
    }
  }
  return $emails;
}, 20);

function starscream_order_email_is_popup(): bool {
  return (bool) get_theme_mod('popup_store_enabled', false);
}

function starscream_order_email_popup_close_label(): string {
  if (function_exists('starscream_get_popup_store_close_time')) {
    $close = starscream_get_popup_store_close_time();
    if ($close instanceof DateTimeImmutable) {
      return wp_date(get_option('date_format', 'F j, Y'), $close->getTimestamp(), wp_timezone());
    }
  }
  return (string) get_theme_mod('popup_store_closing_date', '');
}

add_filter('woocommerce_email_subject_customer_processing_order', function ($subject, $order) {
  if (!$order instanceof WC_Order) return $subject;
  return sprintf('We’ve received your order — Order #%s', $order->get_order_number());
}, 20, 2);

add_filter('woocommerce_email_heading_customer_processing_order', function ($heading, $order) {
  if (!$order instanceof WC_Order) return $heading;
  return 'We’ve received your order';
}, 20, 2);

add_filter('woocommerce_email_additional_content_customer_processing_order', function ($content, $order, $email) {
  if (!$order instanceof WC_Order || !starscream_order_email_is_popup()) return $content;
  $close = starscream_order_email_popup_close_label();
  $store = get_bloginfo('name');
  $message = sprintf(
    "Thank you for your order from %1\$s. We’ve received your payment successfully.\n\nThis is a pop-up store. We’ll begin processing the garments after the store closes.\n\nStore closes: %2\$s\n\nYour order receipt, including the items ordered, quantities, discounts, shipping or pickup method, taxes, and total paid, appears below.",
    $store,
    $close !== '' ? $close : 'the posted closing date'
  );
  return $message . "\n\n" . (string) $content;
}, 20, 3);
