<?php
/**
 * Gospel card template.
 *
 * Renders a single gospel-style post card for slider/list usage,
 * including image fallback handling, date, title, and excerpt.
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
?>

<a href="<?php echo esc_url(get_permalink()); ?>" class="<?php echo $card_class; ?> block flex flex-col h-full pt-40 lg:pt-0 lg:h-[450px]" style="<?php echo $background_style; ?>">
  <div class="card-placeholder flex-1"></div>
  <div class="card-content flex flex-col gap-1 lg:gap-3 justify-center px-8 pt-4 pb-8 lg:pb-12 bg-black/30 text-white">
    <p class="text-sm drop-shadow-xl"><?php echo esc_html(get_the_date('Y-m-d')); ?></p>

    <h3 class="text-xl font-medium drop-shadow-xl line-clamp-1">
      <?php echo esc_html(get_the_title()); ?>
    </h3>

    <p class="drop-shadow-xl line-clamp-2"><?php echo esc_html(get_the_excerpt()); ?></p>
  </div>
</a>

