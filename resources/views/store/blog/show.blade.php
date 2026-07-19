@php($translation = $post->translation())
<x-store.layout :title="$translation->seo_title ?: $translation->title" :description="$translation->seo_description ?: $translation->excerpt" :image="$post->cover_path ? url(Storage::url($post->cover_path)) : null">
    <article class="article-page shell">
        <div class="article-page__eyebrow">{{ optional($post->published_at)->translatedFormat('F j, Y') }}</div>
        <h1 class="article-page__title">{{ $translation->title }}</h1>
        @if($post->cover_path)<img class="article-page__cover" src="{{ Storage::url($post->cover_path) }}" alt="{{ $translation->title }}">@endif
        <div class="rich-text article-page__content">{{ \App\Support\RichContent::render($translation->content) }}</div>
    </article>
</x-store.layout>
