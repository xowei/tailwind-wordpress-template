<?php
/**
 * Pagination component template.
 *
 * Renders reusable pagination controls for loop/archive pages.
 *
 * @package tailwind_wordpress_template
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
  exit;
}

global $wp_query;
if ($wp_query->max_num_pages > 1) :
  $current_page = get_query_var('paged') ? (int) get_query_var('paged') : 1;
  $total_pages = $wp_query->max_num_pages;

  $has_prev = $current_page > 1;
  $has_next = $current_page < $total_pages;

  $prev_url = $has_prev ? get_previous_posts_page_link() : '';
  $next_url = $has_next ? get_next_posts_page_link() : '';

  $page_links = paginate_links(array(
    'type' => 'array',
    'prev_next' => false,
    'mid_size' => 2,
    'end_size' => 1,
  ));

  $button_classes = 'w-8 h-8 ' .
                    'bg-gray-100 hover:bg-gray-200 p-1 ' .
                    'transition-all duration-200 flex items-center justify-center ' .
                    'focus:outline-none focus:ring-2 focus:ring-primary-600';

  $page_base_classes = 'transition-all duration-200 block px-1';

  $current_page_classes = $page_base_classes . ' text-primary-600';

  $page_number_classes = $page_base_classes . ' text-gray-700';
  ?>
  <nav class="pagination-wrapper flex justify-center items-center gap-2 md:gap-4 mt-16 relative" aria-label="<?php esc_attr_e('Post Pagination', 'tailwind_wordpress_template'); ?>">
    <a href="<?php echo esc_url($prev_url); ?>"
        class="<?php classnames_echo($button_classes, $has_prev ? '' : 'cursor-not-allowed opacity-20'); ?>"
        aria-label="<?php esc_attr_e('Previous Page', 'tailwind_wordpress_template'); ?>">
      <svg class="w-full h-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 19l-7-7 7-7" />
      </svg>
    </a>

    <?php if ($page_links) : ?>
      <div class="pagination-numbers flex items-center">
        <?php
        $total_links = count($page_links);
        $current_index = 0;

        foreach ($page_links as $link) :
          $current_index++;

          $is_current = strpos($link, 'current') !== false;
          $is_dots = strpos($link, 'dots') !== false;

          if ($is_dots) {
            echo '<span class="px-2 text-gray-400">' . $link . '</span>';
          } elseif ($is_current) {
            $link = preg_replace('/class="([^"]*)"/', 'class="$1 ' . esc_attr($current_page_classes) . '"', $link);
            $link = str_replace('<span', '<div', $link);
            $link = str_replace('</span>', '</div>', $link);
            echo $link;
          } else {
            $link = preg_replace('/class="([^"]*)"/', 'class="$1 ' . esc_attr($page_number_classes) . '"', $link);
            echo $link;
          }

          if ($current_index < $total_links) {
            $next_link = $page_links[$current_index] ?? '';
            $next_is_dots = strpos($next_link, 'dots') !== false;

            if (!$next_is_dots && !$is_dots) {
              echo '<span class="text-gray-400 -mx-1">．</span>';
            }
          }
        endforeach; ?>
      </div>
    <?php endif; ?>

    <a href="<?php echo esc_url($next_url); ?>"
        class="<?php classnames_echo($button_classes, $has_next ? '' : 'cursor-not-allowed opacity-20'); ?>"
        aria-label="<?php esc_attr_e('Next Page', 'tailwind_wordpress_template'); ?>">
      <svg class="w-full h-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5l7 7-7 7" />
      </svg>
    </a>
  </nav>
<?php endif; ?>

