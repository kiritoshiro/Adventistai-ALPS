@php
  global $post;
  $cf_ = '_';

  // Only reserve sidebar columns when the sidebar actually has widgets in it.
  $has_sidebar = is_active_sidebar('sidebar-posts');

  if (get_post_meta($post->ID , $cf_.'hide_sidebar', true) == true ) {
    $has_sidebar = false;
  }
  // Widget images under the post and in the side column are sized for it.
  \App\SidebarImages::single($has_sidebar);

  $section_offset = 'u-shift--left--1-col--at-large';

  if ($has_sidebar) {
    // 3-col (42.86vw) + sidebar 2-col (28.57vw) = 71.43vw = the shifted wrap.
    $article_cols   = 'l-grid-item--l--3-col';
    $article_offset = '';
  } else {
    // No sidebar: the article uses the full content width instead of
    // leaving two empty columns on the right.
    $article_cols   = 'l-grid-item--l--5-col';
    $article_offset = '';
  }

  $is_sermon = (get_post_type() === 'wpfc_sermon');
  $sermon_audio = get_post_meta(get_the_ID(), 'sermon_audio', true);
  $sermon_duration = get_post_meta(get_the_ID(), '_wpfc_sermon_duration', true);
  $sermon_video_embed = get_post_meta(get_the_ID(), 'sermon_video', true);
  $sermon_bible_passage = get_post_meta(get_the_ID(), 'bible_passage', true);
@endphp

<section id="top" class="l-main__content l-grid l-grid--7-col {{ $section_offset }} l-grid-wrap--6-of-7 u-spacing--double--until-large">
  <div class="c-article l-grid-item {{ $article_cols }} {{ $article_offset }}">
    <article @php post_class('text c-article__body u-spacing') @endphp>

      @if ($is_sermon)
        @if (!empty($sermon_bible_passage))
          <div class="sermon-bible-passage">
            <p>{{ esc_html($sermon_bible_passage) }}</p>
          </div>
        @endif

        @if (!empty($sermon_video_embed))
          <div class="sermon-video">
            {!! wp_kses($sermon_video_embed, array('iframe'=>array('src'=>true,'width'=>true,'height'=>true,'frameborder'=>true,'allow'=>true,'allowfullscreen'=>true,'title'=>true,'loading'=>true,'referrerpolicy'=>true,'class'=>true,'style'=>true),'video'=>array('src'=>true,'controls'=>true,'width'=>true,'height'=>true,'poster'=>true,'preload'=>true,'class'=>true),'source'=>array('src'=>true,'type'=>true))) !!}
          </div>
        @endif

        @if (!empty($sermon_audio))
          <div class="sermon-audio">
            <audio controls>
              <source src="{{ esc_url($sermon_audio) }}" type="audio/mpeg">
            </audio>
            @if (!empty($sermon_duration))
              <p>Duration: {{ esc_html($sermon_duration) }}</p>
            @endif
          </div>
        @endif
      @endif

      @php the_content() @endphp
      @include('patterns.02-organisms.sections.article-footer')
    </article>

    @include('patterns.02-organisms.sections.comments')
  </div>

  @if ($has_sidebar)
    @php \App\SidebarPosition::markShown() @endphp
    <div class="c-sidebar l-grid-item l-grid-item--l--2-col l-grid-item--xl--2-col u-padding--zero--sides">
      <div class="u-spacing--double">
        @php dynamic_sidebar('sidebar-posts') @endphp
      </div>
    </div>
  @endif
</section>
