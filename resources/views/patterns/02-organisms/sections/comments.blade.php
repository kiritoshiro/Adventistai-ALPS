@php
if (post_password_required()) {
  return;
}

$walker = new \App\CommentWalker();

ob_start();
comments_template( '', true);
ob_end_clean();

$customCommentTemplate = apply_filters('comments_template', 'alps.php');
if ($customCommentTemplate !== 'alps.php') {
    if (file_exists($customCommentTemplate)) {
        require $customCommentTemplate;
    }
}

@endphp

@if ($customCommentTemplate === 'alps.php')
<section class="c-comments u-spacing--double">
  @if (have_comments())
    <ul class="c-comment__list u-spacing">
      <div class="c-block__heading u-theme--border-color--darker">
        <h3 class="c-block__heading-title u-theme--color--darker">{{ get_comments_number() }} comments</h3>
      </div>
      {!! wp_list_comments(['style' => 'ol', 'short_ping' => true, 'walker' => $walker]) !!}
    </ul>
  @endif
  @php
    comment_form([
      'title_reply_before' => '<h3 class="u-font--secondary--m comment-reply-title u-theme--color--darker">',
      'title_reply_after' => '</h3>',
      'logged_in_as' => '',
      'title_reply' => __("Leave a Comment", "alps"),
      'label_submit' => __('Submit', "sage"),
      'class_form' => 'u-spacing'
    ]);
  @endphp
</section>
@endif
