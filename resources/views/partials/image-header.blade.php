@php
  // Shared by the regular banner and the older featured-image layout choices.
  $imageHeaderTone = \App\HeaderTone::forAttachment($imageHeader['id']);
  $imageHeaderClass = 'alps-hero alps-hero--' . $imageHeader['fit']['mode'] . (!empty($imageHeader['tall']) ? ' alps-hero--tall' : '') . (\App\Fields\Store::option('header_image_fade') ? ' alps-hero--fade' : '');
  $imageHeaderFull = esc_url_raw((string) wp_get_attachment_image_url($imageHeader['id'], 'full'));
  $imageHeaderAlt = trim((string) get_post_meta($imageHeader['id'], '_wp_attachment_image_alt', true)) ?: wp_strip_all_tags((string) $imageHeader['title']);
  $imageHeaderStyle = '--alps-hero-ratio:' . $imageHeader['fit']['ratio'] . ';--alps-hero-ink:' . $imageHeaderTone['ink'] . ';--alps-hero-scrim:' . $imageHeaderTone['scrim'];
@endphp
{!! \App\HeaderTone::stylesheet() !!}
<style type="text/css">{!! \App\ImageDelivery::backgroundCss('.alps-hero__media,.alps-hero__blur', $imageHeader['id']) !!}</style>
<header class="c-page-header c-page-header__long u-theme--background-color--dark u-space--zero--top {{ $imageHeaderClass }}" style="{{ $imageHeaderStyle }}">
  <div class="alps-hero__blur" aria-hidden="true"></div>
  <div class="alps-hero__row">
    @if ($imageHeaderFull)
      {{-- Opens the whole image: in a dialog (page-hero-zoom.js), or as a plain link without JavaScript. --}}
      <a class="alps-hero__media alps-hero__zoom" href="{{ $imageHeaderFull }}" data-alps-hero-zoom data-alt="{{ $imageHeaderAlt }}" aria-label="Padidinti paveikslėlį">
        <span class="alps-hero__zoom-icon" aria-hidden="true"></span>
      </a>
    @else
      <div class="alps-hero__media" aria-hidden="true"></div>
    @endif
    <div class="alps-hero__text">
      @if (!empty($imageHeader['kicker']))
        <span class="o-kicker">{{ $imageHeader['kicker'] }}</span>
      @endif
      <h1 class="u-font--primary--xl u-font-weight--bold">{!! wp_kses_post($imageHeader['title']) !!}</h1>
      @include('partials.post-header-category')
      @if (!empty($imageHeader['subtitle']))
        <span class="o-kicker">{{ $imageHeader['subtitle'] }}</span>
      @endif
      @if (!empty($imageHeader['description']))
        <p class="alps-hero__description">{{ $imageHeader['description'] }}</p>
      @endif
      @if (!empty($imageHeader['date']))
        <span class="alps-hero__date">{{ $imageHeader['date'] }}</span>
      @endif
    </div>
  </div>
  @if (!empty($imageHeader['caption']))
    <div class="alps-hero__caption">{{ $imageHeader['caption'] }}</div>
  @endif
</header>
@if ($imageHeaderFull)
  @php
    // Embedded once after the header, like the sabbath timer: the minified copy
    // (scripts/minify-assets.mjs), or the readable file under SCRIPT_DEBUG.
    $imageHeaderZoom = get_template_directory() . '/assets/js/page-hero-zoom.min.js';
    if ((defined('SCRIPT_DEBUG') && SCRIPT_DEBUG) || !is_readable($imageHeaderZoom)) {
      $imageHeaderZoom = get_template_directory() . '/assets/js/page-hero-zoom.js';
    }
  @endphp
  @if (is_readable($imageHeaderZoom))
    <script>{!! file_get_contents($imageHeaderZoom) !!}</script>
  @endif
@endif
