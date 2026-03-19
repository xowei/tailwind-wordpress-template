<?php

/**
 * Sidebar template file.
 *
 * Renders the primary widget sidebar when active.
 *
 * @package tailwind_wordpress_template
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
  exit;
}

if (!is_active_sidebar('sidebar-1')) {
  return;
}
?>

<aside
  id="sidebar"
  class="widget-area">
  <?php dynamic_sidebar('sidebar-1'); ?>
</aside><!-- #sidebar -->
