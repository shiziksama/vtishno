<x-store.layout>
    @php($heroProduct = $featuredProducts->first())
    @php($heroPath = $collections->first()?->image_path ?: $heroProduct?->primaryImage()?->path)
    <section class="hero" @if($heroPath) style="--hero-image:url('{{ Storage::url($heroPath) }}')" @endif>
        <div class="hero__content">
            <div class="hero__copy">
                <h1 class="hero__title">{{ __('store.hero_title') }}</h1>
                <p class="hero__text">{{ __('store.hero_text') }}</p>
                <a class="button" href="{{ route(app()->getLocale().'.catalog.index') }}">{{ __('store.discover') }}</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="shell">
            <div class="section__heading">
                <h2>{{ $collections->first()?->localized('name') ?: __('store.featured_collection') }}</h2>
                <a class="button" href="{{ $collections->first() ? route(app()->getLocale().'.collections.show', $collections->first()->localized('slug')) : route(app()->getLocale().'.catalog.index') }}">{{ __('store.view_all') }}</a>
            </div>
            <div class="product-grid">
                @forelse ($featuredProducts as $product)
                    <x-store.product-card :product="$product" />
                @empty
                    <p>{{ __('store.empty_cart') }}</p>
                @endforelse
            </div>
        </div>
    </section>

    @if ($featuredPost)
        <section class="section section--flush-top">
            <div class="shell article-promo">
                <div class="article-promo__image">
                    @if ($featuredPost->cover_path)<img class="article-promo__photo" src="{{ Storage::url($featuredPost->cover_path) }}" alt="{{ $featuredPost->localized('title') }}">@endif
                </div>
                <div class="article-promo__copy">
                    <h2 class="article-promo__title">{{ $featuredPost->localized('title') }}</h2>
                    <a class="text-link" href="{{ route(app()->getLocale().'.blog.show', $featuredPost->localized('slug')) }}">{{ __('store.read_article') }}</a>
                </div>
            </div>
        </section>
    @endif

    <section class="section">
        <div class="shell">
            <div class="section__heading">
                <h2>{{ __('store.available_now') }}</h2>
                <a class="button" href="{{ route(app()->getLocale().'.catalog.index') }}">{{ __('store.view_all') }}</a>
            </div>
            <div class="product-grid product-grid--five">
                @foreach ($availableProducts as $product)<x-store.product-card :product="$product" />@endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="shell">
            <div class="newsletter">
                <h2 class="newsletter__title">{{ __('store.newsletter_title') }}</h2>
                <p class="newsletter__text">{{ __('store.newsletter_text') }}</p>
                <form class="newsletter__form" method="post" action="{{ route(app()->getLocale().'.newsletter') }}">
                    @csrf
                    <input class="newsletter__input" type="email" name="email" required placeholder="{{ __('store.email_placeholder') }}" aria-label="{{ __('store.email') }}">
                    <button class="button newsletter__button" type="submit">{{ __('store.subscribe') }}</button>
                </form>
            </div>
            <div class="values">
                <div class="values__item"><span class="values__icon">♧</span><span>{{ __('store.original') }}</span></div>
                <div class="values__item"><span class="values__icon">♙</span><span>{{ __('store.handmade') }}</span></div>
                <div class="values__item"><span class="values__icon">♡</span><span>{{ __('store.worldwide') }}</span></div>
            </div>
        </div>
    </section>
</x-store.layout>
