<?php

/**
 * SVG icon helper utilities.
 *
 * Provides helper functions to read, format, and render SVG icons.
 *
 * @package tailwind_wordpress_template
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
  exit;
}

/**
 * Get SVG icon markup by icon name.
 *
 * @param string $icon_name Icon file name without `.svg`.
 * @param int    $size      Icon width/height in pixels.
 * @param string $class     CSS classes applied to the `<svg>` element.
 * @param string $style     Inline style string applied to the `<svg>` element.
 * @return string|false SVG markup on success, or false when icon cannot be loaded.
 *
 * @example
 * tailwind_wordpress_template_get_icon('icon-close');
 *
 * tailwind_wordpress_template_get_icon('icon-close', 32, 'w-8 h-8', 'fill: currentColor; opacity: 0.8;');
 */
function tailwind_wordpress_template_get_icon($icon_name, $size = 24, $class = 'w-6 h-6', $style = 'fill: currentColor;')
{
  $icon_path = get_template_directory() . '/assets/images/icons/' . $icon_name . '.svg';

  if (!file_exists($icon_path)) {
    return false;
  }

  $svg_content = file_get_contents($icon_path);

  if ($svg_content === false) {
    return false;
  }

  $svg_content = str_replace('width="100%"', 'width="' . esc_attr($size) . '"', $svg_content);
  $svg_content = str_replace('height="100%"', 'height="' . esc_attr($size) . '"', $svg_content);

  $svg_content = preg_replace(
    '/<svg\s/',
    '<svg class="' . esc_attr($class) . '" style="' . esc_attr($style) . '" ',
    $svg_content,
    1
  );

  return $svg_content;
}

/**
 * Echo SVG icon markup directly.
 *
 * @param string $icon_name Icon file name without `.svg`.
 * @param int    $size      Icon width/height in pixels.
 * @param string $class     CSS classes applied to the `<svg>` element.
 * @param string $style     Inline style string applied to the `<svg>` element.
 *
 * @example
 * render_icon('icon-close');
 */
function render_icon($icon_name, $size = 24, $class = 'w-6 h-6', $style = 'fill: currentColor;')
{
  $icon = tailwind_wordpress_template_get_icon($icon_name, $size, $class, $style);
  if ($icon !== false) {
    echo $icon;
  }
}

