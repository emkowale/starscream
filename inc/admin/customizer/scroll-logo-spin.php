<?php
if (!defined('ABSPATH')) exit;

add_action('customize_register', function ($wp_customize) {
  $section = defined('STARSCREAM_CUSTOMIZER_SECTION') ? STARSCREAM_CUSTOMIZER_SECTION : 'beartraxs_colors';

  $wp_customize->add_setting('starscream_scroll_logo_spin_enabled', [
    'default'           => false,
    'sanitize_callback' => static function ($value) { return (bool) $value; },
  ]);
  $wp_customize->add_control('starscream_scroll_logo_spin_enabled', [
    'label'    => 'Enable homepage scroll logo spin',
    'section'  => $section,
    'type'     => 'checkbox',
    'priority' => 95,
  ]);

  $wp_customize->add_setting('starscream_scroll_logo_spin_target', [
    'default'           => '',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('starscream_scroll_logo_spin_target', [
    'label'       => 'Logo selector',
    'description' => 'Example: .bear-hero-art > img',
    'section'     => $section,
    'type'        => 'text',
    'priority'    => 96,
  ]);

  $wp_customize->add_setting('starscream_scroll_logo_spin_wrapper', [
    'default'           => '',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('starscream_scroll_logo_spin_wrapper', [
    'label'       => 'Hero wrapper selector',
    'description' => 'Example: .bear-hero',
    'section'     => $section,
    'type'        => 'text',
    'priority'    => 97,
  ]);

  $wp_customize->add_setting('starscream_scroll_logo_spin_distance', [
    'default'           => 480,
    'sanitize_callback' => 'absint',
  ]);
  $wp_customize->add_control('starscream_scroll_logo_spin_distance', [
    'label'       => 'Scroll distance for one rotation',
    'description' => 'Pixels. Recommended: 480.',
    'section'     => $section,
    'type'        => 'number',
    'input_attrs' => ['min' => 240, 'max' => 1200, 'step' => 10],
    'priority'    => 98,
  ]);
}, 30);
