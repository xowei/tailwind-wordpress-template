<?php

/**
 * Classnames utility helpers.
 *
 * Provides helper functions for safely composing CSS class strings.
 *
 * @package tailwind_wordpress_template
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
  exit;
}

/**
 * Compose CSS class names from mixed input values.
 *
 * Supports strings, arrays, nested arrays, and conditional class maps.
 * Empty values are ignored and duplicate classes are removed.
 *
 * - null
 * - false
 *
 * @param mixed ...$args Class input values.
 * @return string Normalized class string.
 *
 * @example
 * tailwind_wordpress_template_classnames('btn', 'btn-primary', 'btn-lg');
 *
 * @example
 * tailwind_wordpress_template_classnames('btn', [
 *   'btn-primary' => true,
 *   'btn-disabled' => false,
 *   'btn-lg' => $isLarge,
 * ]);
 *
 * @example
 * tailwind_wordpress_template_classnames('site-header', 'sticky', [
 *   'top-[32px] max-[782px]:top-[46px]' => is_admin_bar_showing(),
 *   'top-0' => !is_admin_bar_showing(),
 * ]);
 */
function tailwind_wordpress_template_classnames(...$args)
{
  $classes = array();

  foreach ($args as $arg) {
    if ($arg === null || $arg === false) {
      continue;
    }

    if (is_string($arg)) {
      $trimmed = trim($arg);
      if (!empty($trimmed)) {
        $parts = preg_split('/\s+/', $trimmed);
        foreach ($parts as $part) {
          $part = trim($part);
          if (!empty($part)) {
            $classes[] = $part;
          }
        }
      }
      continue;
    }

    if (is_array($arg)) {
      if (array_keys($arg) !== range(0, count($arg) - 1)) {
        foreach ($arg as $class_name => $condition) {
          if ($condition === true) {
            if (is_string($class_name) && !empty(trim($class_name))) {
              $trimmed = trim($class_name);
              $parts = preg_split('/\s+/', $trimmed);
              foreach ($parts as $part) {
                $part = trim($part);
                if (!empty($part)) {
                  $classes[] = $part;
                }
              }
            }
          }
        }
      } else {
        foreach ($arg as $item) {
          $result = tailwind_wordpress_template_classnames($item);
          if (!empty($result)) {
            $parts = preg_split('/\s+/', trim($result));
            foreach ($parts as $part) {
              $part = trim($part);
              if (!empty($part)) {
                $classes[] = $part;
              }
            }
          }
        }
      }
      continue;
    }
  }

  $classes = array_unique($classes);

  $classes = array_filter($classes, function ($class) {
    return !empty(trim($class));
  });

  return implode(' ', $classes);
}

/**
 * Echo a normalized class string (escaped).
 *
 * @param mixed ...$args Class input values.
 *
 * @example
 * <div class="<?php tailwind_wordpress_template_classnames_echo('btn', 'btn-primary'); ?>">
 */
function tailwind_wordpress_template_classnames_echo(...$args)
{
  echo esc_attr(tailwind_wordpress_template_classnames(...$args));
}

/**
 * Short alias for `tailwind_wordpress_template_classnames()`.
 *
 * @param mixed ...$args Class input values.
 * @return string Normalized class string.
 *
 * @example
 * classnames('btn', 'btn-primary');
 */
function classnames(...$args)
{
  return tailwind_wordpress_template_classnames(...$args);
}

/**
 * Short alias for `tailwind_wordpress_template_classnames_echo()`.
 *
 * @param mixed ...$args Class input values.
 *
 * @example
 * <div class="<?php classnames_echo('btn', 'btn-primary'); ?>">
 */
function classnames_echo(...$args)
{
  tailwind_wordpress_template_classnames_echo(...$args);
}

