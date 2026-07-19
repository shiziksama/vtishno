@php
    $translation = $product->translation();
    $collectionTranslation = $product->collection?->translation();
    $images = $product->images;
    $primary = $product->primaryImage();

    $breadcrumbItems = [
        [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => __('store.shop'),
            'item' => route(app()->getLocale().'.catalog.index'),
        ],
    ];

    if ($collectionTranslation) {
        $breadcrumbItems[] = [
            '@type' => 'ListItem',
            'position' => count($breadcrumbItems) + 1,
            'name' => $collectionTranslation->name,
            'item' => route(app()->getLocale().'.collections.show', $collectionTranslation->slug),
        ];
    }

    $breadcrumbItems[] = [
        '@type' => 'ListItem',
        'position' => count($breadcrumbItems) + 1,
        'name' => $translation->name,
        'item' => route(app()->getLocale().'.products.show', $translation->slug),
    ];

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $breadcrumbItems,
    ];
@endphp
<x-store.layout :title="$translation->seo_title ?: $translation->name" :description="$translation->seo_description ?: $translation->short_description" :image="$primary ? url(Storage::url($primary->path)) : null">
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    <div class="shell product-detail" x-data="{ active: {{ $primary?->id ?: 'null' }} }">
        <div class="product-gallery">
            <div class="breadcrumbs">
                <a class="breadcrumbs__link" href="{{ route(app()->getLocale().'.catalog.index') }}">{{ __('store.shop') }}</a>
                @if($collectionTranslation)
                    / <a class="breadcrumbs__link" href="{{ route(app()->getLocale().'.collections.show', $collectionTranslation->slug) }}">{{ $collectionTranslation->name }}</a>
                @endif
                / {{ $translation->name }}
            </div>
            <div class="product-gallery__main">
                @forelse($images as $image)
                    <img class="product-gallery__image" x-cloak x-show="active === {{ $image->id }}" src="{{ Storage::url($image->path) }}" alt="{{ $image->alt() ?: $translation->name }}">
                @empty
                    <div class="product-gallery__placeholder">◡̈</div>
                @endforelse
            </div>
            @if($images->count() > 1)<div class="product-gallery__thumbs">
                @foreach($images as $image)<button class="product-gallery__thumb" :class="{ 'product-gallery__thumb--active': active === {{ $image->id }} }" @click="active = {{ $image->id }}"><img class="product-gallery__thumb-image" src="{{ Storage::url($image->path) }}" alt=""></button>@endforeach
            </div>@endif
        </div>
        <div class="product-detail__info">
            <h1 class="product-detail__title">{{ $translation->name }}</h1>
            <div class="product-detail__price">{{ App\Support\Money::format($product->price) }}</div>
            @if($translation->short_description)<p class="product-detail__lead">{{ $translation->short_description }}</p>@endif
            <div class="product-detail__stock">{{ $product->in_stock ? __('store.in_stock') : __('store.out_of_stock') }}</div>
            <form class="purchase-form" method="post" action="{{ route(app()->getLocale().'.cart.add', $product) }}">
                @csrf
                <input class="purchase-form__quantity" name="quantity" type="number" min="1" max="{{ $product->stock_quantity }}" value="1" aria-label="{{ __('store.quantity') }}" @disabled(!$product->in_stock)>
                <button class="button purchase-form__button" type="submit" @disabled(!$product->in_stock)>{{ __('store.add_to_cart') }}</button>
            </form>
            @if($translation->description)<hr class="product-detail__divider"><h2 class="product-detail__description-title">{{ __('store.description') }}</h2><div class="rich-text">{!! $translation->description !!}</div>@endif
        </div>
    </div>
    @if($relatedProducts->isNotEmpty())<section class="section section--soft"><div class="shell"><div class="section__heading"><h2>{{ __('store.related_products') }}</h2></div><div class="product-grid">@foreach($relatedProducts as $related)<x-store.product-card :product="$related" />@endforeach</div></div></section>@endif
</x-store.layout>
