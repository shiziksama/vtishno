@php($translation = $post->translation())
<x-store.layout :title="$translation->seo_title ?: $translation->title" :description="$translation->seo_description ?: $translation->excerpt" :image="$post->cover_path ? url(Storage::url($post->cover_path)) : null">
    <article class="article shell">
        <div class="eyebrow">{{ optional($post->published_at)->translatedFormat('F j, Y') }}</div>
        <h1>{{ $translation->title }}</h1>
        @if($post->cover_path)<img class="article-cover" src="{{ Storage::url($post->cover_path) }}" alt="{{ $translation->title }}">@endif
        <div class="prose">{!! $translation->content !!}</div>
    </article>
</x-store.layout>

