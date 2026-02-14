<?php
/**
 * SaraSion Kadence Child - functions
 */

add_action('wp_enqueue_scripts', function () {
  // Estilos del tema padre (Kadence)
  wp_enqueue_style('kadence-parent-style', get_template_directory_uri() . '/style.css');

  // Estilos del tema hijo
  wp_enqueue_style(
    'sarasion-child-style',
    get_stylesheet_uri(),
    array('kadence-parent-style'),
    wp_get_theme()->get('Version')
  );
});
