<x-store.layout :title="__('store.journal')" :description="__('store.journal_intro')">
    <header class="page-hero"><div class="shell page-hero__inner"><h1 class="page-title">{{ __('store.journal') }}</h1><p class="page-hero__text">{{ __('store.journal_intro') }}</p></div></header>
    <section class="section"><div class="shell">
        <div class="blog-grid">
            @foreach($posts as $post)
                @php($translation = $post->translation())
                <article class="post-card"><a class="post-card__link" href="{{ route(app()->getLocale().'.blog.show', $translation->slug) }}">
                    <div class="post-card__image">@if($post->cover_path)<img class="post-card__photo" src="{{ Storage::url($post->cover_path) }}" alt="{{ $translation->title }}">@endif</div>
                    <h2 class="post-card__title">{{ $translation->title }}</h2>
                    <p class="post-card__excerpt">{{ $translation->excerpt }}</p>
                    <span class="text-link post-card__action">{{ __('store.read_article') }}</span>
                </a></article>
            @endforeach
        </div>
        <div class="pagination">{{ $posts->links() }}</div>
    </div></section>
</x-store.layout>
