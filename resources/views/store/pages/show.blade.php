@php($translation = $page->translation())
<x-store.layout :title="$translation->seo_title ?: $translation->title" :description="$translation->seo_description">
    <header class="page-hero"><div class="shell"><h1 class="page-title">{{ $translation->title }}</h1></div></header>
    <article class="article shell"><div class="prose">{!! $translation->content !!}</div></article>
</x-store.layout>

