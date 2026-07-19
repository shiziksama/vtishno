@php
    $translation = $post->translation();
    $locale = app()->getLocale();
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => __('store.home'),
                'item' => route($locale.'.home'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => __('store.blog'),
                'item' => route($locale.'.blog.index'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $translation->title,
                'item' => route($locale.'.blog.show', $translation->slug),
            ],
        ],
    ];
@endphp
<x-store.layout :title="$translation->seo_title ?: $translation->title" :description="$translation->seo_description ?: $translation->excerpt" :image="$post->cover_path ? url(Storage::url($post->cover_path)) : null">
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    <article class="article-page shell">
        <nav class="breadcrumbs" aria-label="{{ __('store.breadcrumbs') }}">
            <a class="breadcrumbs__link" href="{{ route($locale.'.home') }}">{{ __('store.home') }}</a>
            <span aria-hidden="true">/</span>
            <a class="breadcrumbs__link" href="{{ route($locale.'.blog.index') }}">{{ __('store.blog') }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $translation->title }}</span>
        </nav>
        <div class="article-page__eyebrow">{{ optional($post->published_at)->translatedFormat('F j, Y') }}</div>
        <h1 class="article-page__title">{{ $translation->title }}</h1>
        @if($post->cover_path)<img class="article-page__cover" src="{{ Storage::url($post->cover_path) }}" alt="{{ $translation->title }}">@endif
        <div class="rich-text article-page__content">{{ \App\Support\RichContent::render($translation->content) }}</div>
    </article>
</x-store.layout>
