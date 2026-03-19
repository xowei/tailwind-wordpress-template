<?php
/**
 * Read-more button template.
 *
 * Renders a reusable call-to-action button with text, icon, and alignment options.
 *
 * @package tailwind_wordpress_template
 * @since 1.0.0
 *
 * @param array $args {
 *   Optional arguments.
 *   @type string $link            Target URL.
 *   @type string $text            Button label.
 *   @type string $icon_name       Icon name.
 *   @type int    $icon_size       Icon size in pixels.
 *   @type string $icon_class      Additional icon classes.
 *   @type string $button_class    Additional button classes.
 *   @type string $container_class Additional wrapper classes.
 *   @type string $align           Alignment: left, center, or right.
 * }
 */

if (!defined('ABSPATH')) {
  exit;
}

$link = isset($args['link']) ? esc_url($args['link']) : '';
$text = isset($args['text']) ? esc_html($args['text']) : esc_html__('More Info', 'tailwind_wordpress_template');
$icon_name = isset($args['icon_name']) ? esc_attr($args['icon_name']) : 'icon-right';
$icon_size = isset($args['icon_size']) ? intval($args['icon_size']) : 24;
$icon_class = isset($args['icon_class']) ? esc_attr($args['icon_class']) : 'w-6 h-6';
$button_class = isset($args['button_class']) ? esc_attr($args['button_class']) : '';
$container_class = isset($args['container_class']) ? esc_attr($args['container_class']) : '';
$align = isset($args['align']) ? esc_attr($args['align']) : 'left';

if (empty($link)) {
  return;
}

$align_class = 'justify-start';
if ($align === 'center') {
  $align_class = 'justify-center';
} elseif ($align === 'right') {
  $align_class = 'justify-end';
}

$default_button_class = 'bg-primary-700 !text-white px-4 py-1 hover:bg-primary-800 text-sm flex gap-2 items-center transition-colors duration-300';

$final_button_class = !empty($button_class) ? $default_button_class . ' ' . $button_class : $default_button_class;

$final_container_class = 'flex ' . $align_class;
if (!empty($container_class)) {
  $final_container_class .= ' ' . $container_class;
}
?>

<div class="<?php echo $final_container_class; ?>">
  <a href="<?php echo $link; ?>" class="<?php echo $final_button_class; ?>">
    <?php echo $text; ?>
    <?php render_icon($icon_name, $icon_size, $icon_class); ?>
  </a>
</div>

