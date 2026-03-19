<?php

/**
 * Content helper utilities.
 *
 * Provides helper functions for extracting and shaping post content data.
 *
 * @package tailwind_wordpress_template
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
  exit;
}

/**
 * Extract custom subtitle and excerpt from post content.
 *
 * @param int|null $post_id        Target post ID. Uses current post when null.
 * @param int      $excerpt_length Maximum excerpt length in characters.
 * @return array{subtitle:string,excerpt:string} Extracted subtitle and excerpt.
 *
 * @example
 * $custom_excerpt = tailwind_wordpress_template_extract_custom_excerpt();
 *
 * $custom_excerpt = tailwind_wordpress_template_extract_custom_excerpt(123);
 *
 * $custom_excerpt = tailwind_wordpress_template_extract_custom_excerpt(null, 60);
 */
function tailwind_wordpress_template_extract_custom_excerpt($post_id = null, $excerpt_length = 150)
{
  $result = [
    'subtitle' => '',
    'excerpt' => '',
  ];

  if ($post_id === null) {
    $post_id = get_the_ID();
  }

  if (!$post_id) {
    return $result;
  }

  $post = get_post($post_id);
  if (!$post) {
    return $result;
  }

  $post_content = $post->post_content;

  if (empty($post_content)) {
    return $result;
  }

  $post_content = apply_filters('the_content', $post_content);

  libxml_use_internal_errors(true);
  $dom = new DOMDocument();

  @$dom->loadHTML('<?xml encoding="UTF-8">' . $post_content);

  $xpath = new DOMXPath($dom);

  $subtitle_elements = $xpath->query("//*[contains(@class, 'has-background')]");

  if ($subtitle_elements->length > 0) {
    $subtitle_text = $subtitle_elements->item(0)->textContent;
    $result['subtitle'] = trim(wp_strip_all_tags($subtitle_text));
  }

  // Find the helper section by matching its heading text.
  $helper_elements = $xpath->query("//*[contains(text(), '釋經小幫手')]");

  if ($helper_elements->length > 0) {
    $helper_element = $helper_elements->item(0);

    $next_p = null;
    $current = $helper_element->nextSibling;

    while ($current) {
      if ($current->nodeType === XML_ELEMENT_NODE && $current->nodeName === 'p') {
        $next_p = $current;
        break;
      }
      $current = $current->nextSibling;
    }

    if (!$next_p && $helper_element->parentNode) {
      $parent = $helper_element->parentNode->nextSibling;
      while ($parent) {
        if ($parent->nodeType === XML_ELEMENT_NODE) {
          $p_elements = $xpath->query(".//p", $parent);
          if ($p_elements->length > 0) {
            $next_p = $p_elements->item(0);
            break;
          }
        }
        $parent = $parent->nextSibling;
      }
    }

    if (!$next_p) {
      $all_p_elements = $xpath->query("//p");
      $helper_found = false;

      foreach ($all_p_elements as $p) {
        if ($helper_found) {
          $next_p = $p;
          break;
        }
        $p_text = $p->textContent;
        if (strpos($p_text, '釋經小幫手') !== false) {
          $helper_found = true;
        }
      }
    }

    if ($next_p) {
      $excerpt_text = $next_p->textContent;
      $excerpt_text = wp_strip_all_tags($excerpt_text);
      $excerpt_text = trim($excerpt_text);
      $result['excerpt'] = mb_substr($excerpt_text, 0, $excerpt_length);
    }
  }

  libxml_clear_errors();

  return $result;
}

