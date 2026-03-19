<?php
/**
 * Section title template.
 *
 * Renders a reusable heading block with icon, title text, and optional content.
 *
 * @package tailwind_wordpress_template
 * @since 1.0.0
 *
 * @param array $args {
 *   Optional arguments.
 *   @type string $icon_name   Icon name.
 *   @type string $title       Section title text.
 *   @type int    $icon_size   Icon size in pixels.
 *   @type string $icon_class  Additional icon classes.
 *   @type string $title_class Additional title classes.
 * }
 */

if (!defined('ABSPATH')) {
  exit;
}

$html_tag = isset($args['html_tag']) ? esc_attr($args['html_tag']) : 'h2';
$content = isset($args['content']) ? wp_kses_post($args['content']) : '';
$icon_name = isset($args['icon_name']) ? esc_attr($args['icon_name']) : 'icon-logo';
$title = isset($args['title']) ? wp_kses_post($args['title']) : '';
$title_class = isset($args['title_class']) ? esc_attr($args['title_class']) : 'border-primary-700';
$icon_size = isset($args['icon_size']) ? intval($args['icon_size']) : 24;
$icon_block_class = isset($args['icon_block_class']) ? esc_attr($args['icon_block_class']) : 'text-secondary-400';
$icon_class = isset($args['icon_class']) ? esc_attr($args['icon_class']) : 'w-16 h-16 lg:w-12 lg:h-12';

if (empty($title)) {
  return;
}
?>

<<?php echo $html_tag; ?> class="container max-w-4xl mx-auto section-title flex flex-col lg:flex-row justify-center items-center gap-2 lg:gap-4 text-3xl border-b-4 pb-2 <?php echo $content ? 'mb-4' : ''; ?> <?php echo $title_class; ?>">
  <span class="section-title-icon <?php echo $icon_block_class; ?>">
    <?php render_icon($icon_name, $icon_size, $icon_class); ?>
  </span>
  <span class="section-title-text tracking-widest font-light"><?php echo $title; ?></span>
</<?php echo $html_tag; ?>>

<?php if ($content) : ?>
  <div class="section-title-content mb-10">
    <?php echo $content; ?>
  </div>
<?php endif; ?>
