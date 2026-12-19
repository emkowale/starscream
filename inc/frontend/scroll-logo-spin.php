<?php
if (!defined('ABSPATH')) exit;

/**
 * Site-specific scroll logo spin.
 *
 * This module has no output and loads no assets until a site enables it in
 * Starscream Options. It is intentionally selector-driven so each affiliate
 * can choose its own hero mark and wrapper.
 */
function starscream_scroll_logo_spin_enabled() {
  return is_front_page() && (bool) get_theme_mod('starscream_scroll_logo_spin_enabled', false);
}

add_action('wp_enqueue_scripts', function () {
  if (!starscream_scroll_logo_spin_enabled()) return;

  $selector = trim((string) get_theme_mod('starscream_scroll_logo_spin_target', ''));
  if ($selector === '') return;

  $style = starscream_locate('assets/css/scroll-logo-spin.css');
  $script = starscream_locate('assets/js/scroll-logo-spin.js');
  if (!is_file($style) || !is_file($script)) return;

  wp_enqueue_style(
    'starscream-scroll-logo-spin',
    starscream_asset_uri('assets/css/scroll-logo-spin.css'),
    [],
    filemtime($style)
  );

  wp_enqueue_script(
    'starscream-scroll-logo-spin',
    starscream_asset_uri('assets/js/scroll-logo-spin.js'),
    [],
    filemtime($script),
    true
  );

  wp_localize_script('starscream-scroll-logo-spin', 'StarscreamScrollLogoSpin', [
    'target'   => $selector,
    'wrapper'  => trim((string) get_theme_mod('starscream_scroll_logo_spin_wrapper', '')),
    'distance' => max(240, min(1200, absint(get_theme_mod('starscream_scroll_logo_spin_distance', 480)))),
  ]);
}, 90);
