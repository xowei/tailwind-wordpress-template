<?php
/**
 * Tabs data helper utilities.
 *
 * Provides helper functions to build and normalize tab configuration/data.
 *
 * @package tailwind_wordpress_template
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
  exit;
}

/**
 * Normalize tabs config with resolved links and optional excerpts.
 *
 * @param array    $tabs_config Tabs configuration array.
 * @param int|null $post_id     Source post ID for meta lookups. Uses front page when null.
 * @return array Tabs array with computed `link` and optional `excerpt` fields.
 *
 * @example
 * $tabs_config = [
 *   'post' => [
 *     'icon' => 'icon-logo',
 *     'type' => 'category',
 *     'field_name' => 'post_category',
 *   ],
 * ];
 * $tabs = tailwind_wordpress_template_process_tabs_data($tabs_config, get_option('page_on_front'));
 */
function tailwind_wordpress_template_process_tabs_data($tabs_config, $post_id = null)
{
  if ($post_id === null) {
    $post_id = get_option('page_on_front');
  }

  $tabs = $tabs_config;

  foreach ($tabs as $key => &$item) {
    if ($item['type'] === 'category') {
      // ============================================
      // ============================================

      $category_value = get_post_meta($post_id, $item['field_name'], true);

      $item['link'] = '';

      if ($category_value) {
        $first_term_id = null;

        if (is_array($category_value)) {
          foreach ($category_value as $term) {
            if (is_object($term) && isset($term->term_id)) {
              $first_term_id = $term->term_id;
              break;
            } elseif (is_numeric($term)) {
              $first_term_id = $term;
              break;
            }
          }
        } elseif (is_object($category_value) && isset($category_value->term_id)) {
          $first_term_id = $category_value->term_id;
        } elseif (is_numeric($category_value)) {
          $first_term_id = $category_value;
        }

        if ($first_term_id !== null) {
          $link = get_term_link($first_term_id, 'category');
          if (!is_wp_error($link)) {
            $item['link'] = $link;
          }
        }
      }

    } elseif ($item['type'] === 'page') {
      // ============================================
      // ============================================

      $page_value = get_post_meta($post_id, $item['field_name'], true);

      $item['link'] = '';
      $item['excerpt'] = '';
      $page_id = null;

      if ($page_value) {
        if (is_string($page_value)) {
          $item['link'] = $page_value;
          $page_id = url_to_postid($page_value);
        } elseif (is_object($page_value) && isset($page_value->ID)) {
          $page_id = $page_value->ID;
          $item['link'] = get_permalink($page_id);
        } elseif (is_numeric($page_value)) {
          $page_id = $page_value;
          $item['link'] = get_permalink($page_id);
        }

        if ($page_id) {
          $excerpt = get_the_excerpt($page_id);
          if ($excerpt) {
            $item['excerpt'] = $excerpt;
          }
        }
      }
    }
  }

  unset($item);

  return $tabs;
}

/**
 * Return default tabs configuration for the front page.
 *
 * @return array Default tabs configuration.
 */
function tailwind_wordpress_template_get_default_tabs_config()
{
  return [
    'post' => [
      'title' => __('Latest News', 'tailwind_wordpress_template'),
      'icon' => 'icon-logo',
      'type' => 'category',
      'field_name' => 'post_category',
      'posts_per_page' => 5,
      'anchor' => 'post',
    ],
    'about' => [
      'title' => __('About Us', 'tailwind_wordpress_template'),
      'icon' => 'logo',
      'type' => 'page',
      'field_name' => 'index_about_page',
      'anchor' => 'about',
    ],
    'donate' => [
      'title' => __('Support Evangelization', 'tailwind_wordpress_template'),
      'icon' => 'icon-donate',
      'type' => 'page',
      'field_name' => 'index_donate_page',
      'anchor' => 'donate',
    ],
  ];
}

/**
 * Get processed tabs data for the front page.
 *
 * @param int|null $post_id Source post ID. Uses front page when null.
 * @return array Processed tabs data.
 *
 * @example
 * $tabs = tailwind_wordpress_template_get_front_page_tabs();
 */
function tailwind_wordpress_template_get_front_page_tabs($post_id = null)
{
  $tabs_config = tailwind_wordpress_template_get_default_tabs_config();

  return tailwind_wordpress_template_process_tabs_data($tabs_config, $post_id);
}

/**
 * Extract minimal tab fields for display components.
 *
 * @param array $tabs Processed tabs data.
 * @return array Display-friendly tabs data with `title`, `icon`, and `link`.
 *
 * @example
 * $tabs = tailwind_wordpress_template_process_tabs_data($tabs_config);
 * $tabs_display = tailwind_wordpress_template_extract_tabs_display_data($tabs);
 */
function tailwind_wordpress_template_extract_tabs_display_data($tabs)
{
  $tabs_display = array();

  foreach ($tabs as $key => $item) {
    $tabs_display[$key] = array(
      'title' => isset($item['title']) ? $item['title'] : '',
      'icon' => isset($item['icon']) ? $item['icon'] : '',
      'link' => isset($item['link']) ? $item['link'] : '',
    );
  }

  return $tabs_display;
}

