@php
    $translation = $post->translation();
    $locale = app()->getLocale();
    $breadcrumbs = [
        ['label' => __('store.home'), 'url' => route($locale.'.home')],
        ['label' => __('store.blog'), 'url' => route($locale.'.blog.index')],
        ['label' => $translation->title, 'url' => route($locale.'.blog.show', $translation->slug)],
    ];
@endphp
<x-store.layout :title="$translation->seo_title ?: $translation->title" :description="$translation->seo_description ?: $translation->excerpt" :image="$post->cover_path ? url(Storage::url($post->cover_path)) : null">
    <article class="article-page shell">
        <x-store.breadcrumbs :items="$breadcrumbs" />
        <div class="article-page__eyebrow">{{ optional($post->published_at)->translatedFormat('F j, Y') }}</div>
        <h1 class="article-page__title">{{ $translation->title }}</h1>
        @if($post->cover_path)<img class="article-page__cover" src="{{ Storage::url($post->cover_path) }}" alt="{{ $translation->title }}">@endif
        <div class="rich-text article-page__content">{{ \App\Support\RichContent::render($translation->content) }}</div>
    </article>
</x-store.layout>
