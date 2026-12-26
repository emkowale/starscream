<?php
if (!defined('ABSPATH')) exit;

add_action('wp_enqueue_scripts', function () {
  // Keep theme stylesheet (for header comment / child overrides if any)
  wp_enqueue_style('starscream-style', get_stylesheet_uri(), [], wp_get_theme()->get('Version'));

  // Enqueue modular CSS (child can override via same paths)
  $v = wp_get_theme()->get('Version');

  wp_enqueue_style('starscream-base',    starscream_asset_uri('assets/css/base.css'),    [], $v);
  wp_enqueue_style('starscream-hero',    starscream_asset_uri('assets/css/hero.css'),    ['starscream-base'], $v);
  wp_enqueue_style('starscream-cards',   starscream_asset_uri('assets/css/cards.css'),   ['starscream-base'], $v);
  // Wishlist CSS (only enqueue if the file actually exists)
  $wishlist_path = function_exists('starscream_locate') ? starscream_locate('assets/css/wishlist.css') : '';
  if ($wishlist_path && file_exists($wishlist_path)) {
    wp_enqueue_style(
      'starscream-wishlist',
      starscream_asset_uri('assets/css/wishlist.css'),
      ['starscream-cards'],
      filemtime($wishlist_path)
    );
  }
  wp_enqueue_style('starscream-woo-typ', starscream_asset_uri('assets/css/woocommerce-typography.css'), [], filemtime(starscream_locate('assets/css/woocommerce-typography.css')));
  wp_enqueue_style('starscream-buttons', starscream_asset_uri('assets/css/buttons.css'), [], $v);
  $forms_path = function_exists('starscream_locate') ? starscream_locate('assets/css/forms.css') : '';
  if ($forms_path && file_exists($forms_path)) {
    wp_enqueue_style(
      'starscream-forms',
      starscream_asset_uri('assets/css/forms.css'),
      ['starscream-buttons'],
      filemtime($forms_path)
    );
  }
  wp_enqueue_style('starscream-checkout',starscream_asset_uri('assets/css/checkout.css'),['starscream-buttons'], $v);
  wp_enqueue_style('starscream-mobile',  starscream_asset_uri('assets/css/mobile-shop.css'), [], $v);
  wp_enqueue_style('starscream-logo',    starscream_asset_uri('assets/css/logo.css'),    [], $v);
  wp_enqueue_style('starscream-header',  starscream_asset_uri('assets/css/header.css'), ['starscream-base'], wp_get_theme()->get('Version'));
  $header_slider_css = starscream_locate('assets/css/header-slider.css');
  if ($header_slider_css && file_exists($header_slider_css)) {
    wp_enqueue_style(
      'starscream-header-slider',
      starscream_asset_uri('assets/css/header-slider.css'),
      ['starscream-base', 'starscream-header'],
      filemtime($header_slider_css)
    );
  }
  $tbt_slider_css = starscream_locate('assets/css/tbt-slider.css');
  if ($tbt_slider_css && file_exists($tbt_slider_css)) {
    wp_enqueue_style(
      'starscream-tbt-slider',
      starscream_asset_uri('assets/css/tbt-slider.css'),
      ['starscream-base', 'starscream-header'],
      filemtime($tbt_slider_css)
    );
  }
  $tbt_google_reviews_css = starscream_locate('assets/css/tbt-googlereviews.css');
  if ($tbt_google_reviews_css && file_exists($tbt_google_reviews_css)) {
    wp_enqueue_style(
      'starscream-tbt-googlereviews',
      starscream_asset_uri('assets/css/tbt-googlereviews.css'),
      ['starscream-base', 'starscream-header'],
      filemtime($tbt_google_reviews_css)
    );
  }
  $announcement_css = starscream_locate('assets/css/announcement-bar.css');
  if ($announcement_css && file_exists($announcement_css)) {
    wp_enqueue_style(
      'starscream-announcement-bar',
      starscream_asset_uri('assets/css/announcement-bar.css'),
      ['starscream-base'],
      filemtime($announcement_css)
    );
  }
  $popup_store_css = starscream_locate('assets/css/popup-store.css');
  if ($popup_store_css && file_exists($popup_store_css)) {
    wp_enqueue_style(
      'starscream-popup-store',
      starscream_asset_uri('assets/css/popup-store.css'),
      ['starscream-base', 'starscream-header'],
      filemtime($popup_store_css)
    );
  }
  wp_enqueue_style('starscream-footer', starscream_asset_uri('assets/css/footer.css'), ['starscream-header'], wp_get_theme()->get('Version'));
  wp_enqueue_style('starscream-banners', starscream_asset_uri('assets/css/banners.css'), [], $v);
  $cart_css = starscream_locate('assets/css/cart.css');
  wp_enqueue_style('starscream-cart', starscream_asset_uri('assets/css/cart.css'), [], $cart_css && file_exists($cart_css) ? filemtime($cart_css) : $v);

  $cart_animation_js = starscream_locate('assets/js/cart-animation.js');
  if ($cart_animation_js && file_exists($cart_animation_js)) {
    wp_enqueue_script(
      'starscream-cart-animation',
      starscream_asset_uri('assets/js/cart-animation.js'),
      ['jquery', 'wc-add-to-cart'],
      filemtime($cart_animation_js),
      true
    );
  }

  $announcement_js = starscream_locate('assets/js/announcement-bar.js');
  if ($announcement_js && file_exists($announcement_js)) {
    wp_enqueue_script(
      'starscream-announcement-bar',
      starscream_asset_uri('assets/js/announcement-bar.js'),
      [],
      filemtime($announcement_js),
      true
    );
  }

  $popup_store_js = starscream_locate('assets/js/popup-store.js');
  if ($popup_store_js && file_exists($popup_store_js)) {
    wp_enqueue_script(
      'starscream-popup-store',
      starscream_asset_uri('assets/js/popup-store.js'),
      [],
      filemtime($popup_store_js),
      true
    );
  }

  $header_slider_js = starscream_locate('assets/js/header-slider.js');
  if ($header_slider_js && file_exists($header_slider_js)) {
    wp_enqueue_script(
      'starscream-header-slider',
      starscream_asset_uri('assets/js/header-slider.js'),
      [],
      filemtime($header_slider_js),
      true
    );
  }

  $tbt_google_reviews_js = starscream_locate('assets/js/tbt-googlereviews.js');
  if ($tbt_google_reviews_js && file_exists($tbt_google_reviews_js)) {
    wp_enqueue_script(
      'starscream-tbt-googlereviews',
      starscream_asset_uri('assets/js/tbt-googlereviews.js'),
      [],
      filemtime($tbt_google_reviews_js),
      true
    );
  }
}, 50);
