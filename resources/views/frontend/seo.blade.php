{{-- Optional SEO partial – include from host layout or stack --}}
@if(!empty($page))
    @if(!empty($page->seo_title))
        <title>{{ $page->seo_title }}</title>
    @elseif(!empty($page->title))
        <title>{{ $page->title }}</title>
    @endif

    @if(!empty($page->seo_description))
        <meta name="description" content="{{ $page->seo_description }}">
    @endif

    @if(!empty($page->seo_keywords))
        <meta name="keywords" content="{{ $page->seo_keywords }}">
    @endif

    <meta property="og:title" content="{{ $page->seo_title ?: $page->title }}">
    @if(!empty($page->seo_description))
        <meta property="og:description" content="{{ $page->seo_description }}">
    @endif
    @if(!empty($page->featured_image))
        <meta property="og:image" content="{{ $page->featured_image }}">
    @endif
@endif
