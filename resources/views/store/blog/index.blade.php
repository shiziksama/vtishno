<x-store.layout :title="__('store.journal')" :description="__('store.journal_intro')">
    <header class="page-hero"><div class="shell"><h1 class="page-title">{{ __('store.journal') }}</h1><p>{{ __('store.journal_intro') }}</p></div></header>
    <section class="section"><div class="shell">
        <div class="blog-grid">
            @foreach($posts as $post)
                @php($translation = $post->translation())
                <article class="post-card"><a href="{{ route(app()->getLocale().'.blog.show', $translation->slug) }}">
                    <div class="post-card-image">@if($post->cover_path)<img src="{{ Storage::url($post->cover_path) }}" alt="{{ $translation->title }}">@endif</div>
                    <h2>{{ $translation->title }}</h2>
                    <p>{{ $translation->excerpt }}</p>
                    <span class="text-link">{{ __('store.read_article') }}</span>
                </a></article>
            @endforeach
        </div>
        <div class="pagination">{{ $posts->links() }}</div>
    </div></section>
</x-store.layout>

