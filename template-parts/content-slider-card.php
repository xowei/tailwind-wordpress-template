<?php
/**
 * Slider card template.
 *
 * Renders a single slide card with image, date, title, excerpt,
 * and optional podcast-related metadata.
 *
 * @package tailwind_wordpress_template
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
  exit;
}

$card_class = isset($args['card_class']) ? esc_attr($args['card_class']) : 'slider-card';

$has_thumbnail = has_post_thumbnail();

$default_image_id = '';
if (!$has_thumbnail) {
  $default_image_id = get_option('tailwind_wordpress_template_default_image', '');
}

$thumbnail_url = '';
if ($has_thumbnail) {
  $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
} elseif ($default_image_id) {
  $thumbnail_url = wp_get_attachment_image_url($default_image_id, 'large');
}

$background_style = '';
if ($thumbnail_url) {
  $background_style = 'background-image: url(' . esc_url($thumbnail_url) . '); background-size: cover; background-position: center;';
}

$custom_excerpt = tailwind_wordpress_template_extract_custom_excerpt();

$post_permalink = esc_url(get_permalink());
?>

<div
  class="<?php echo $card_class; ?> block flex flex-col lg:flex-row lg:items-stretch h-full pt-40 lg:pt-0 lg:h-[450px]"
  style="<?php echo $background_style; ?>"
  onclick="window.location.href='<?php echo $post_permalink; ?>'"
  role="button"
  tabindex="0"
  aria-label="<?php echo esc_attr(get_the_title()); ?>"
  onkeydown="if(event.key === 'Enter' || event.key === ' ') { window.location.href='<?php echo $post_permalink; ?>'; }">
  <div class="card-placeholder flex-1"></div>
  <div class="card-content flex flex-col gap-1 lg:gap-3 justify-center lg:basis-2/5 px-8 pt-4 pb-8 lg:pl-8 lg:pt-8 lg:pr-12 bg-black/30 text-white">
    <p class="text-sm drop-shadow-xl"><?php echo esc_html(get_the_date('Y-m-d')); ?></p>

    <h3 class="text-xl font-medium drop-shadow-xl line-clamp-1">
      <?php echo esc_html(get_the_title()); ?>
    </h3>

    <?php
      if (!empty($custom_excerpt['subtitle']) && is_string($custom_excerpt['subtitle'])) :
      ?>
      <div class="post-subtitle text-sm">
        <span class="inline-block border border-secondary-50 text-secondary-50 px-2 py-1 font-bold"><?php echo esc_html($custom_excerpt['subtitle']); ?></span>
      </div>
    <?php endif; ?>

    <?php
    if (!empty($custom_excerpt['excerpt']) && is_string($custom_excerpt['excerpt'])) :
    ?>
      <div class="post-excerpt drop-shadow-xl line-clamp-2">
        <?php //echo esc_html(get_the_excerpt()); ?>
        <?php echo esc_html($custom_excerpt['excerpt']); ?>
      </div>
    <?php endif; ?>

    <?php

    $valid_podcasts = array();

    global $post;
    if ($post && $post->ID) {
      $post_date = '';
      if (isset($post->post_date)) {
        $post_date = date('Y-m-d', strtotime($post->post_date));
      } else {
        $post_date = get_the_date('Y-m-d', $post->ID);
      }

      $date_parts = explode('-', $post_date);
      $year = intval($date_parts[0]);
      $month = intval($date_parts[1]);
      $day = intval($date_parts[2]);

      $date_start = sprintf('%04d-%02d-%02d 00:00:00', $year, $month, $day);
      $date_end = sprintf('%04d-%02d-%02d 23:59:59', $year, $month, $day);

      $podcast_args = array(
        'post_type' => 'podcast',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'date_query' => array(
          array(
            'after'     => $date_start,
            'before'    => $date_end,
            'inclusive' => true,
            'column'    => 'post_date',
          ),
        ),
        'orderby' => 'date',
        'order' => 'ASC',
        'fields' => 'ids',
      );

      $podcast_query = new WP_Query($podcast_args);

      if ($podcast_query->have_posts()) {
        $podcast_ids = $podcast_query->get_posts();

        foreach ($podcast_ids as $podcast_id) {
          $podcast_link_raw = get_post_meta($podcast_id, 'podcast_link', true);

          $podcast_link = '';

          if (!empty($podcast_link_raw)) {
            if (is_array($podcast_link_raw)) {
              if (isset($podcast_link_raw['url'])) {
                $podcast_link = $podcast_link_raw['url'];
              } elseif (isset($podcast_link_raw[0])) {
                $podcast_link = $podcast_link_raw[0];
              }
            }
            elseif (is_string($podcast_link_raw)) {
              $podcast_link = trim($podcast_link_raw);

              if (!filter_var($podcast_link, FILTER_VALIDATE_URL)) {
                $podcast_link = esc_url_raw($podcast_link);
              }
            }
          }

          if (!empty($podcast_link) && filter_var($podcast_link, FILTER_VALIDATE_URL)) {
            $p_category_name = __('Listen to Podcast', 'tailwind_wordpress_template');
            $p_categories = get_the_terms($podcast_id, 'p-category');

            if ($p_categories && !is_wp_error($p_categories) && !empty($p_categories)) {
              $p_category_name = $p_categories[0]->name;
            }

            $valid_podcasts[] = array(
              'link' => $podcast_link,
              'category_name' => $p_category_name,
            );
          }
        }
      }

      wp_reset_postdata();
    }

    if (!empty($valid_podcasts)) {
      ?>
      <div class="podcast-links flex items-center gap-1 text-sm text-secondary-50 font-bold">
        <span><?php echo esc_html__('Listen online:', 'tailwind_wordpress_template'); ?></span>
        <?php
        foreach ($valid_podcasts as $podcast_data) {
          ?>
          <a
            href="<?php echo esc_url($podcast_data['link']); ?>"
            target="_blank"
            rel="noopener noreferrer"
            onclick="event.stopPropagation();"
            class="hover:opacity-80 transition-opacity text-xs flex items-center"
            title="<?php echo esc_attr(sprintf(__('Listen to "Blessed Moments" %s edition', 'tailwind_wordpress_template'), $podcast_data['category_name'])); ?>"
            aria-label="<?php echo esc_attr(sprintf(__('Listen to "Blessed Moments" %s edition', 'tailwind_wordpress_template'), $podcast_data['category_name'])); ?>">
            <?php render_icon('icon-firstory', 24, 'w-6 h-6'); ?>
            <?php echo esc_attr($podcast_data['category_name']); ?>
          </a>
          <?php
        }
        ?>
      </div>
      <?php
    }
    ?>
  </div>
</div>

