<?php

/**
 * Main index template file.
 *
 * Default fallback template used when no more specific template matches.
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
  class="site-main"
>
  <div class="container mx-auto px-4 py-12 flex flex-col xl:flex-row gap-10">
    <div class="post-list flex-1">
      <?php
        if (have_posts()) :
          while (have_posts()) :
            the_post();

            get_template_part('content', get_post_format());
          endwhile;

          the_posts_navigation();

        else :
      ?>
      <div class="no-posts-found">
        <p class="text-lg"><?php esc_html_e('No content found.', 'tailwind_wordpress_template'); ?></p>
      </div>
      <?php endif; ?>
    </div>
    <div class="sidebar max-w-[300px]">
      <?php get_sidebar(); ?>
    </div>
  </div>
</main>

<?php
get_footer();
?>
