<?php
/**
 * Featured image cover template.
 *
 * Renders a full-width cover section using a provided image URL
 * or the current post's featured image, with an optional title overlay.
 *
 * @package tailwind_wordpress_template
 * @since 1.0.0
 *
 * @param array $args {
 *   Optional arguments.
 *   @type string $title             Cover title text.
 *   @type string $cover_image_class CSS classes for the outer cover section.
 *   @type string $thumbnail_url     Background image URL. Falls back to featured image.
 *   @type string $wrapper_class     CSS classes for the inner wrapper.
 * }
 */

if (!defined('ABSPATH')) {
  exit;
}

$thumbnail_url = isset($args['thumbnail_url']) ? $args['thumbnail_url'] : '';
if (empty($thumbnail_url) && has_post_thumbnail()) {
  $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
}

$cover_image_class = 'cover-image' . ' ' . (isset($args['cover_image_class']) ? esc_attr($args['cover_image_class']) : 'mb-4 lg:-mb-8');
$wrapper_class = 'cover-image-wrapper' . ' ' . (isset($args['wrapper_class']) ? esc_attr($args['wrapper_class']) : 'w-full h-60 lg:h-[400px] lg:pb-10 bg-center bg-cover bg-no-repeat relative flex justify-center items-center items-center overflow-hidden');

if (empty($thumbnail_url)) {
  return;
}
?>

<div class="<?php echo $cover_image_class; ?>">
  <div class="<?php echo $wrapper_class; ?>">
    <img src="<?php echo esc_url($thumbnail_url); ?>" class="cover-image-image absolute inset-0 w-full h-full object-cover">
    <?php if (isset($args['title'])) : ?>
      <h1 class="relative z-10 text-4xl font-bold text-white text-center tracking-widest text-shadow-lg"><?php echo wp_kses_post($args['title']); ?></h1>
    <?php endif; ?>
  </div>
</div>
