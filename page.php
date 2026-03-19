<?php

/**
 * Page template file.
 *
 * Renders single static pages and page-specific layout sections.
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
  <?php
    $hero_thumbnail_url = '';
    $page_id = get_queried_object_id();
    if ($page_id && has_post_thumbnail($page_id)) {
      $hero_thumbnail_url = get_the_post_thumbnail_url($page_id, 'full');
    }
    get_template_part('template-parts/content-page-hero', null, array(
      'thumbnail_url' => $hero_thumbnail_url,
      'title'         => get_the_title(),
    ));
  ?>
  <div class="container max-w-4xl mx-auto px-4 py-12">
    <div class="flex flex-col md:flex-row gap-8">
      <div class="flex-1">
        <?php
        while (have_posts()) :
          the_post();
        ?>
          <article
            id="post-<?php the_ID(); ?>"
            <?php post_class('mb-8'); ?>>

            <div class="entry-content prose max-w-none">
              <?php
              the_content();

              wp_link_pages(array(
                'before' => '<div class="page-links mt-6">' . __('Pages:', 'tailwind_wordpress_template'),
                'after'  => '</div>',
              ));
              ?>
            </div>
          </article>

          <?php
          if (tailwind_wordpress_template_should_show_comments()) {
            comments_template();
          }
          ?>

        <?php
        endwhile;
        ?>
      </div>

      <?php //get_sidebar(); ?>
    </div>
  </div>
</main>

<?php
get_footer();
?>
