<?php

/**
 * Footer template file.
 *
 * Outputs the site footer content, footer menu, and closing markup.
 *
 * @package tailwind_wordpress_template
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
  exit;
}
?>

</div><!-- #content -->

<footer
  id="colophon"
  class="site-footer bg-gray-100 mt-auto bg-primary-700 text-white"
>
  <div class="container mx-auto p-4 lg:py-8">
    <div class="site-info">
      <div class="footer-container flex flex-col flex-wrap items-center flex-full gap-y-5">
        <?php
        $logo = tailwind_wordpress_template_get_custom_logo('max-h-12 w-auto min-w-32 max-w-40 pr-4');
        if (!empty($logo)) {
          echo '<div class="footer-logo">' . $logo . '</div>';
        }
        ?>

        <div class="footer-copyright px-4 lg:mb-1">
          <p class="text-sm text-center">
            &copy; <?php echo date('Y'); ?>
            <a class="pl-1" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?> <?php echo esc_html__('All rights reserved.', 'tailwind_wordpress_template'); ?></a>
          </p>
        </div>
      </div>
    </div>
  </div>
</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>

</html>
