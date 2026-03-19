<?php
/**
 * Post card template.
 *
 * Renders a single post card used in archives and sliders,
 * including thumbnail fallback, title, date, excerpt, and CTA link.
 *
 * @package tailwind_wordpress_template
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
  exit;
}

$card_class = isset($args['card_class']) ? esc_attr($args['card_class']) : 'post-card';
?>

<div class="<?php echo $card_class; ?> mb-6 bg-white shadow">
  <?php
  $has_thumbnail = has_post_thumbnail();

  $default_image_id = '';
  if (!$has_thumbnail) {
    $default_image_id = get_option('tailwind_wordpress_template_default_image', '');
  }

  if ($has_thumbnail || $default_image_id) : ?>
    <div class="mb-4">
      <a href="<?php echo esc_url(get_permalink()); ?>">
        <?php
        if ($has_thumbnail) {
          the_post_thumbnail('large', array('class' => 'w-full h-auto'));
        } elseif ($default_image_id) {
          echo wp_get_attachment_image($default_image_id, 'large', false, array('class' => 'w-full h-auto'));
        }
        ?>
      </a>
    </div>
  <?php endif; ?>

  <h3 class="text-xl mb-2">
    <a href="<?php echo esc_url(get_permalink()); ?>" class="text-blue-600 hover:text-blue-800">
      <?php echo esc_html(get_the_title()); ?>
    </a>
  </h3>

  <p class="text-gray-600 mb-2"><?php echo esc_html(get_the_date('Y-m-d')); ?></p>

  <p class="text-gray-700 mb-4"><?php echo esc_html(get_the_excerpt()); ?></p>

  <a href="<?php echo esc_url(get_permalink()); ?>" class="text-blue-600 hover:underline">
    閱讀全文 →
  </a>
</div>

