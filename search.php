<?php

/**
 * Search results template file.
 *
 * Displays post results returned by WordPress search queries.
 *
 * @package tailwind_wordpress_template
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
  exit;
}

get_header();
?>

<main
  id="main"
  class="site-main">
  <div class="container mx-auto px-4 py-12">
    <div class="flex flex-col md:flex-row gap-8">
      <div class="flex-1">
        <header class="page-header mb-8">
          <?php
            global $wp_query;
            get_template_part('template-parts/content-section-title', null, array(
              'icon_name' => 'icon-search',
              'html_tag' => 'h1',
              'title' => esc_html__('Search Results:', 'tailwind_wordpress_template') . ' ' . '<span class="text-primary-600 font-bold">' . esc_html(get_search_query()) . '</span>',
              'content' => '<p class="text-gray-600 text-center text-sm">' . sprintf(
                esc_html(_n('Found %d result', 'Found %d results', (int) $wp_query->found_posts, 'tailwind_wordpress_template')),
                (int) $wp_query->found_posts
              ) . '</p>',
            ));
          ?>
        </header>

        <?php
        if (have_posts()) :
        ?>
        <div class="archive-content grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">
          <?php
            while (have_posts()) :
              the_post();

              get_template_part('content', get_post_format());
            endwhile;
          ?>
        </div>

        <?php
          get_template_part('template-parts/pagination');
        ?>
        <?php
        else :
          ?>
          <div class="no-posts-found text-center">
            <p class="text-xl text-gray-400"><?php esc_html_e('No content found.', 'tailwind_wordpress_template'); ?></p>
          </div>
        <?php
        endif;
        ?>
      </div>

      <?php //get_sidebar(); ?>
    </div>
  </div>
</main>

<?php
get_footer();
?>
