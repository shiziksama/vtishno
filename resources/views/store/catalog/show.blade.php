@php
    $translation = $product->translation();
    $collectionTranslation = $product->collection?->translation();
    $images = $product->images;
    $primary = $product->primaryImage();

    $breadcrumbs = [
        ['label' => __('store.shop'), 'url' => route(app()->getLocale().'.catalog.index')],
    ];

    if ($collectionTranslation) {
        $breadcrumbs[] = [
            'label' => $collectionTranslation->name,
            'url' => route(app()->getLocale().'.collections.show', $collectionTranslation->slug),
        ];
    }

    $breadcrumbs[] = [
        'label' => $translation->name,
        'url' => route(app()->getLocale().'.products.show', $translation->slug),
    ];
@endphp
<x-store.layout :title="$translation->seo_title ?: $translation->name" :description="$translation->seo_description ?: $translation->short_description" :image="$primary ? url(Storage::url($primary->path)) : null">
    <div class="shell product-detail" x-data="{ active: {{ $primary?->id ?: 'null' }} }">
        <div class="product-gallery" data-product-gallery @gallery-image-change="active = $event.detail.id">
            <x-store.breadcrumbs :items="$breadcrumbs" />
            <div class="product-gallery__main">
                @forelse($images as $image)
                    <a
                        class="product-gallery__zoom"
                        x-cloak
                        x-show="active === {{ $image->id }}"
                        href="{{ Storage::url($image->path) }}"
                        data-image-id="{{ $image->id }}"
                        target="_blank"
                        title="{{ __('store.zoom_image') }}"
                    >
                        <img
                            class="product-gallery__image"
                            src="{{ Storage::url($image->path) }}"
                            alt="{{ $image->alt() ?: $translation->name }}"
                        >
                        <span class="product-gallery__zoom-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><circle cx="10.5" cy="10.5" r="6.5" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5M10.5 7.5v6M7.5 10.5h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                        </span>
                    </a>
                @empty
                    <div class="product-gallery__placeholder">◡̈</div>
                @endforelse
            </div>
            @if($images->count() > 1)<div class="product-gallery__thumbs">
                @foreach($images as $image)
                    <button
                        class="product-gallery__thumb"
                        :class="{ 'product-gallery__thumb--active': active === {{ $image->id }} }"
                        :aria-pressed="active === {{ $image->id }}"
                        type="button"
                        aria-label="{{ __('store.show_image', ['number' => $loop->iteration]) }}"
                        @click="active = {{ $image->id }}"
                    ><img class="product-gallery__thumb-image" src="{{ Storage::url($image->path) }}" alt="" draggable="false"></button>
                @endforeach
            </div>@endif
        </div>
        <div class="product-detail__info">
            <h1 class="product-detail__title">{{ $translation->name }}</h1>
            <div class="product-detail__price"><x-store.price :amount="$product->price" /></div>
            @if($translation->short_description)<p class="product-detail__lead">{{ $translation->short_description }}</p>@endif
            <div class="product-detail__stock">{{ $product->in_stock ? __('store.in_stock') : __('store.out_of_stock') }}</div>
            <form class="purchase-form" method="post" action="{{ route(app()->getLocale().'.cart.add', $product) }}" data-ajax-form>
                @csrf
                <input class="purchase-form__quantity" name="quantity" type="number" min="1" max="{{ $product->stock_quantity }}" value="1" aria-label="{{ __('store.quantity') }}" @disabled(!$product->in_stock)>
                <button class="button purchase-form__button" type="submit" @disabled(!$product->in_stock)>{{ __('store.add_to_cart') }}</button>
            </form>
            @if($translation->description)<hr class="product-detail__divider"><h2 class="product-detail__description-title">{{ __('store.description') }}</h2><div class="rich-text">{!! $translation->description !!}</div>@endif
        </div>
    </div>
    @if($relatedProducts->isNotEmpty())<section class="section section--soft"><div class="shell"><div class="section__heading"><h2>{{ __('store.related_products') }}</h2></div><div class="product-grid">@foreach($relatedProducts as $related)<x-store.product-card :product="$related" />@endforeach</div></div></section>@endif
</x-store.layout>
