@php($translation = $product->translation())
@php($images = $product->images)
@php($primary = $product->primaryImage())
<x-store.layout :title="$translation->seo_title ?: $translation->name" :description="$translation->seo_description ?: $translation->short_description" :image="$primary ? url(Storage::url($primary->path)) : null">
    <div class="shell product-detail" x-data="{ active: {{ $primary?->id ?: 'null' }} }">
        <div>
            <div class="breadcrumbs"><a href="{{ route(app()->getLocale().'.catalog.index') }}">{{ __('store.shop') }}</a> / {{ $translation->name }}</div>
            <div class="gallery-main">
                @forelse($images as $image)
                    <img x-cloak x-show="active === {{ $image->id }}" src="{{ Storage::url($image->path) }}" alt="{{ $image->alt() ?: $translation->name }}">
                @empty
                    <div class="product-placeholder">◡̈</div>
                @endforelse
            </div>
            @if($images->count() > 1)<div class="gallery-thumbs">
                @foreach($images as $image)<button class="gallery-thumb" :class="{ active: active === {{ $image->id }} }" @click="active = {{ $image->id }}"><img src="{{ Storage::url($image->path) }}" alt=""></button>@endforeach
            </div>@endif
        </div>
        <div class="product-info">
            <div class="eyebrow">{{ $product->collection?->localized('name') ?: __('store.shop') }} · {{ $product->sku }}</div>
            <h1>{{ $translation->name }}</h1>
            <div class="detail-price">{{ App\Support\Money::format($product->price_usd_cents) }}</div>
            @if($translation->short_description)<p class="lead">{{ $translation->short_description }}</p>@endif
            <div class="stock-line">{{ $product->in_stock ? __('store.in_stock') : __('store.out_of_stock') }}</div>
            <form class="buy-form" method="post" action="{{ route(app()->getLocale().'.cart.add', $product) }}">
                @csrf
                <input class="qty-input" name="quantity" type="number" min="1" max="{{ $product->stock_quantity }}" value="1" aria-label="{{ __('store.quantity') }}" @disabled(!$product->in_stock)>
                <button class="button" type="submit" @disabled(!$product->in_stock)>{{ __('store.add_to_cart') }}</button>
            </form>
            @if($translation->description)<hr class="divider"><h2>{{ __('store.description') }}</h2><div class="prose">{!! $translation->description !!}</div>@endif
        </div>
    </div>
    @if($relatedProducts->isNotEmpty())<section class="section section-soft"><div class="shell"><div class="section-heading"><h2>{{ __('store.related_products') }}</h2></div><div class="product-grid">@foreach($relatedProducts as $related)<x-store.product-card :product="$related" />@endforeach</div></div></section>@endif
</x-store.layout>
