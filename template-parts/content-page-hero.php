<?php
/**
 * Page hero template.
 *
 * Displays either a featured-image cover or a section title block
 * based on whether an image URL is provided, then renders tabs content.
 *
 * @package tailwind_wordpress_template
 * @since 1.0.0
 *
 * @param array $args {
 *   Optional arguments.
 *   @type string $thumbnail_url      Cover image URL.
 *   @type string $title              Hero title text.
 *   @type string $icon_name          Icon name for section-title mode.
 *   @type array  $cover_args         Extra args for featured image cover template.
 *   @type array  $section_title_args Extra args for section title template.
 * }
 */

if (!defined('ABSPATH')) {
  exit;
}

$thumbnail_url = isset($args['thumbnail_url']) ? $args['thumbnail_url'] : '';
$title = isset($args['title']) ? $args['title'] : '';
$icon_name = isset($args['icon_name']) ? $args['icon_name'] : 'icon-logo';

$has_image = !empty($thumbnail_url);

if ($has_image) :
  get_template_part('template-parts/content-featured-image-cover', null, array_merge(
    array(
      'title'       => $title,
      'thumbnail_url' => $thumbnail_url,
    ),
    isset($args['cover_args']) && is_array($args['cover_args']) ? $args['cover_args'] : array()
  ));

endif;

if (! $has_image) : ?>
  <div class="mt-10">
    <?php
    get_template_part('template-parts/content-section-title', null, array_merge(
      array(
        'icon_name' => $icon_name,
        'title'     => $title,
      ),
      isset($args['section_title_args']) && is_array($args['section_title_args']) ? $args['section_title_args'] : array()
    ));
    ?>
  </div>
<?php endif; ?>
