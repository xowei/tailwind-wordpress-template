<?php
/**
 * Content slider template.
 *
 * Renders a configurable multi-post slider with arrows, dots,
 * autoplay, and responsive behavior.
 *
 * @package tailwind_wordpress_template
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
  exit;
}


$queries = isset($args['queries']) ? $args['queries'] : array();
$autoplay_interval = isset($args['autoplay_interval']) ? intval($args['autoplay_interval']) : 5000;
$transition_speed = isset($args['transition_speed']) ? intval($args['transition_speed']) : 500;
$slider_id = isset($args['slider_id']) ? esc_attr($args['slider_id']) : 'content-slider';
$slides_per_view = isset($args['slides_per_view']) ? max(1, intval($args['slides_per_view'])) : 1;
$slides_per_group = isset($args['slides_per_group']) ? max(1, intval($args['slides_per_group'])) : 1;
$loop = isset($args['loop']) ? (bool) $args['loop'] : false;
$debug = isset($args['debug']) ? (bool) $args['debug'] : false;

$responsive = array();
if (isset($args['responsive']) && is_array($args['responsive'])) {
  foreach ($args['responsive'] as $breakpoint => $settings) {
    $breakpoint_int = intval($breakpoint);
    if ($breakpoint_int > 0 && is_array($settings)) {
      $responsive[$breakpoint_int] = array(
        'slides_per_view' => isset($settings['slides_per_view']) ? max(1, intval($settings['slides_per_view'])) : $slides_per_view,
        'slides_per_group' => isset($settings['slides_per_group']) ? max(1, intval($settings['slides_per_group'])) : $slides_per_group
      );
    }
  }
  krsort($responsive);
}
if (!empty($responsive)) {
  $responsive[99999] = array(
    'slides_per_view' => $slides_per_view,
    'slides_per_group' => $slides_per_group
  );
  krsort($responsive);
}

$arrow_prev_class = isset($args['arrow_prev_class']) ? esc_attr($args['arrow_prev_class']) : '';
$arrow_next_class = isset($args['arrow_next_class']) ? esc_attr($args['arrow_next_class']) : '';
$dots_class = isset($args['dots_class']) ? esc_attr($args['dots_class']) : '';
$dot_class = isset($args['dot_class']) ? esc_attr($args['dot_class']) : '';
$dot_active_class = isset($args['dot_active_class']) ? esc_attr($args['dot_active_class']) : '';
$slide_template = isset($args['slide_template']) ? esc_attr($args['slide_template']) : 'template-parts/content-post-card';
$slide_class = isset($args['slide_class']) ? esc_attr($args['slide_class']) : '';
$slide_args = isset($args['slide_args']) && is_array($args['slide_args']) ? $args['slide_args'] : array();

$all_posts = array();

foreach ($queries as $query_key => $query) {
  if ($query && $query->have_posts()) {
    $query->rewind_posts();

    while ($query->have_posts()) {
      $query->the_post();
      $all_posts[] = array(
        'post' => get_post(),
        'source' => $query_key
      );
    }

    wp_reset_postdata();
  }
}

if (empty($all_posts)) {
  return;
}

$total_posts = count($all_posts);

$total_dots = 0;
if ($total_posts > $slides_per_view) {
  $max_index = $total_posts - $slides_per_view;
  $calculated_positions = array();
  $position = 0;
  while ($position <= $max_index) {
    $calculated_positions[] = $position;
    $position += $slides_per_group;
  }
  if (!empty($calculated_positions) && end($calculated_positions) < $max_index) {
    $calculated_positions[] = $max_index;
  }
  $total_dots = count($calculated_positions);
} else {
  $total_dots = 1;
}
?>

<div id="<?php echo $slider_id; ?>" class="content-slider relative mx-auto"
     data-autoplay-interval="<?php echo $autoplay_interval; ?>"
     data-transition-speed="<?php echo $transition_speed; ?>"
     data-slides-per-view="<?php echo $slides_per_view; ?>"
     data-slides-per-group="<?php echo $slides_per_group; ?>"
     data-loop="<?php echo $loop ? 'true' : 'false'; ?>"
     data-debug="<?php echo $debug ? 'true' : 'false'; ?>"
     data-responsive="<?php echo !empty($responsive) ? esc_attr(json_encode($responsive)) : ''; ?>"
     data-dot-class="<?php echo esc_attr($dot_class); ?>"
     data-dot-active-class="<?php echo esc_attr($dot_active_class); ?>">

  <div class="slider-container relative overflow-hidden">
    <div class="slider-track flex transition-transform ease-in-out" style="transition-duration: <?php echo $transition_speed; ?>ms;">
      <?php foreach ($all_posts as $index => $post_data) :
        global $post;
        $post = $post_data['post'];
        setup_postdata($post);
      ?>
        <?php
        $slide_width = 100 / $slides_per_view;

        $slide_classes = 'slider-slide flex-shrink-0';
        if (!empty($slide_class)) {
          $slide_classes .= ' ' . $slide_class;
        }
        ?>
        <div class="<?php echo $slide_classes; ?>"
             data-slide-index="<?php echo $index; ?>"
             style="width: <?php echo $slide_width; ?>%;">
          <?php
          $template_args = $slide_args;

          if ($slide_template === 'template-parts/content-post-card') {
            if (!isset($template_args['card_class']) || empty($template_args['card_class'])) {
              $card_class = $post_data['source'] . '-post';
              $template_args['card_class'] = $card_class;
            }
          }

          $template_path = locate_template($slide_template . '.php');
          if ($template_path) {
            get_template_part($slide_template, null, $template_args);
          } else {
            $card_class = isset($template_args['card_class']) ? $template_args['card_class'] : ($post_data['source'] . '-post');
            get_template_part('template-parts/content-post-card', null, array(
              'card_class' => $card_class
            ));
          }
          ?>
        </div>
      <?php
        wp_reset_postdata();
      endforeach; ?>
    </div>

    <?php
    $arrow_prev_classes = 'slider-arrow slider-arrow-prev';

    if (!empty($arrow_prev_class)) {
      $arrow_prev_classes .= ' ' . $arrow_prev_class;
    } else {
      $arrow_prev_classes .= ' absolute left-2 md:left-4 top-1/2 -translate-y-1/2 z-10 ' .
                           'w-10 h-10 md:w-12 md:h-12 ' .
                           'bg-white/90 hover:bg-white p-2 md:p-3 shadow-lg ' .
                           'transition-all duration-200 flex items-center justify-center ' .
                           'focus:outline-none focus:ring-2 focus:ring-primary-600 ' .
                           'disabled:opacity-50 disabled:cursor-not-allowed';
    }

    $arrow_next_classes = 'slider-arrow slider-arrow-next';

    if (!empty($arrow_next_class)) {
      $arrow_next_classes .= ' ' . $arrow_next_class;
    } else {
      $arrow_next_classes .= ' absolute right-2 md:right-4 top-1/2 -translate-y-1/2 z-10 ' .
                           'w-10 h-10 md:w-12 md:h-12 ' .
                           'bg-white/90 hover:bg-white p-2 md:p-3 shadow-lg ' .
                           'transition-all duration-200 flex items-center justify-center ' .
                           'focus:outline-none focus:ring-2 focus:ring-primary-600 ' .
                           'disabled:opacity-50 disabled:cursor-not-allowed';
    }
    ?>
    <button class="<?php echo $arrow_prev_classes; ?>" aria-label="<?php echo esc_attr__('Previous slide', 'tailwind_wordpress_template'); ?>">
      <svg class="w-full h-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
      </svg>
    </button>

    <button class="<?php echo $arrow_next_classes; ?>" aria-label="<?php echo esc_attr__('Next slide', 'tailwind_wordpress_template'); ?>">
      <svg class="w-full h-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
      </svg>
    </button>
  </div>

  <?php
  $dots_container_classes = 'slider-dots flex justify-center items-center gap-2 mt-4';
  if (!empty($dots_class)) {
    $dots_container_classes .= ' ' . $dots_class;
  }
  ?>
  <div class="<?php echo $dots_container_classes; ?>" role="tablist" aria-label="<?php echo esc_attr__('Slider indicators', 'tailwind_wordpress_template'); ?>">
    <?php for ($i = 0; $i < $total_dots; $i++) :
      $dot_classes = 'slider-dot';

      if ($i === 0) {
        $dot_classes .= ' active';
      }

      if (!empty($dot_class)) {
        $dot_classes .= ' ' . $dot_class;
      }
      if ($i === 0 && !empty($dot_active_class)) {
        $dot_classes .= ' ' . $dot_active_class;
      }
    ?>
      <button class="<?php echo $dot_classes; ?>"
              data-dot-index="<?php echo $i; ?>"
              role="tab"
              aria-label="<?php echo esc_attr(sprintf(__('Go to slide %d', 'tailwind_wordpress_template'), $i + 1)); ?>"
              aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>">
        <span class="sr-only"><?php echo esc_html(sprintf(__('Slide %d', 'tailwind_wordpress_template'), $i + 1)); ?></span>
      </button>
    <?php endfor; ?>
  </div>
</div>

