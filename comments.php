<?php

/**
 * Comments template file.
 *
 * Handles comment list rendering and the comment form UI for posts/pages.
 *
 * @package tailwind_wordpress_template
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
  exit;
}

$disable_comments = get_option('tailwind_wordpress_template_disable_comments', false);
if ($disable_comments) {
  return;
}

if (post_password_required()) {
  return;
}
?>

<div
  id="comments"
  class="comments-aream mt-20">

  <?php
  if (have_comments()) :
    $comments_number = get_comments_number();
  ?>
    <h2 class="comments-title text-2xl font-bold mb-6">
      <?php
      if ($comments_number === 1) {
        echo __('1 Comment', 'tailwind_wordpress_template');
      } else {
        printf(
          /* Translator: %s is the total comment count. */
          __('%s Comments', 'tailwind_wordpress_template'),
          number_format_i18n($comments_number)
        );
      }
      ?>
    </h2>

    <ol class="comment-list list-none space-y-6">
      <?php
      wp_list_comments(array(
        'style'       => 'ol',
        'short_ping'  => true,
        'avatar_size' => 64,
      ));
      ?>
    </ol>

    <?php
    $comment_pagination = paginate_comments_links(array(
      'echo'      => false,
      'prev_text' => __('← Previous Page', 'tailwind_wordpress_template'),
      'next_text' => __('Next Page →', 'tailwind_wordpress_template'),
    ));

    if ($comment_pagination) :
    ?>
      <nav class="comment-pagination mt-8 pt-6 border-t border-gray-200">
        <?php echo $comment_pagination; ?>
      </nav>
    <?php endif; ?>

  <?php
  elseif (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) :
  ?>
    <p class="no-comments text-gray-600">
      <?php echo __('Comments are closed.', 'tailwind_wordpress_template'); ?>
    </p>
  <?php endif; ?>

  <?php
  if (comments_open()) :
    $commenter = wp_get_current_commenter();
    $req = get_option('require_name_email');
    $aria_req = ($req ? " aria-required='true'" : '');

    $current_user = wp_get_current_user();
    $user_identity = $current_user->exists() ? $current_user->display_name : '';

    $comment_form_args = array(
      'title_reply'          => __('Post Comment', 'tailwind_wordpress_template'),
      'title_reply_to'       => __('Reply to %s', 'tailwind_wordpress_template'),
      'title_reply_before'   => '<h3 id="reply-title" class="comment-reply-title text-center text-3xl tracking-widest font-light mb-4 border-b-4 border-primary-700 pb-2 mb-12">',
      'title_reply_after'    => '</h3>',
      'cancel_reply_before'  => ' <small>',
      'cancel_reply_after'   => '</small>',
      'cancel_reply_link'    => __('Cancel Reply', 'tailwind_wordpress_template'),

      'comment_field'        => '<div class="comment-form-comment mb-4">
        <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">' .
        __('Comment', 'tailwind_wordpress_template') . ($req ? ' <span class="required text-red-500">*</span>' : '') .
        '</label>
        <textarea id="comment" name="comment" cols="45" rows="6" maxlength="65525" required class="w-full px-4 py-2 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-700 focus:border-transparent" placeholder="' . __('Please enter your comment...', 'tailwind_wordpress_template') . '"></textarea>
      </div>',

      'fields'               => array(
        'author' => '<div class="comment-form-author mb-4">
          <label for="author" class="block text-sm font-medium text-gray-700 mb-2">' .
          __('Name', 'tailwind_wordpress_template') . ($req ? ' <span class="required text-red-500">*</span>' : '') .
          '</label>
          <input id="author" name="author" type="text" value="' . esc_attr($commenter['comment_author']) . '" size="30" maxlength="245"' . $aria_req . ' class="w-full px-4 py-2 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-700 focus:border-transparent" placeholder="' . __('Please enter your name', 'tailwind_wordpress_template') . '" />
        </div>',

        'email'  => '<div class="comment-form-email mb-4">
          <label for="email" class="block text-sm font-medium text-gray-700 mb-2">' .
          __('Email', 'tailwind_wordpress_template') . ($req ? ' <span class="required text-red-500">*</span>' : '') .
          '</label>
          <input id="email" name="email" type="email" value="' . esc_attr($commenter['comment_author_email']) . '" size="30" maxlength="100" aria-describedby="email-notes"' . $aria_req . ' class="w-full px-4 py-2 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-700 focus:border-transparent" placeholder="' . __('Please enter your email', 'tailwind_wordpress_template') . '" />
        </div>',

        'url'    => '<div class="comment-form-url mb-4">
          <label for="url" class="block text-sm font-medium text-gray-700 mb-2">' .
          __('Website', 'tailwind_wordpress_template') .
          '</label>
          <input id="url" name="url" type="url" value="' . esc_attr($commenter['comment_author_url']) . '" size="30" maxlength="200" class="w-full px-4 py-2 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-700 focus:border-transparent" placeholder="' . __('Please enter your website URL (optional)', 'tailwind_wordpress_template') . '" />
        </div>',
      ),

      'submit_button'        => '<button name="submit" type="submit" id="submit" class="submit bg-primary-700 hover:bg-primary-800 text-white font-medium px-6 py-2 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-primary-700 focus:ring-offset-2">' . __('Post Comment', 'tailwind_wordpress_template') . '</button>',
      'submit_field'         => '<div class="form-submit mt-4 text-center">%1$s %2$s</div>',

      'class_form'           => 'comment-form mt-6',
      'class_submit'         => 'submit',
      'format'               => 'xhtml',

      'must_log_in'          => '<p class="must-log-in text-gray-600 mb-4">' .
        sprintf(
          /* Translator: %s is the login URL. */
          __('You must <a href="%s">log in</a> to post a comment.', 'tailwind_wordpress_template'),
          wp_login_url(apply_filters('the_permalink', get_permalink()))
        ) . '</p>',

      'logged_in_as'         => '<p class="text-center logged-in-as text-gray-600 mb-4">' .
        sprintf(
          /* Translator: 1: profile URL, 2: display name, 3: logout URL. */
          __('Logged in as <a href="%1$s">%2$s</a>. <a href="%3$s" title="Log out of this account">Log out?</a>', 'tailwind_wordpress_template'),
          admin_url('profile.php'),
          $user_identity,
          wp_logout_url(apply_filters('the_permalink', get_permalink()))
        ) . '</p>',
    );

    comment_form($comment_form_args);
  endif;
  ?>

</div><!-- #comments -->

