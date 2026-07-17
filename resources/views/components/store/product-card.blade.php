@props(['product'])
@php($translation = $product->translation())
@php($image = $product->primaryImage())
<article class="product-card">
    <a href="{{ route(app()->getLocale().'.products.show', $translation->slug) }}">
        <div class="product-image">
            @if ($image)
                <img src="{{ Storage::url($image->path) }}" alt="{{ $image->alt() ?: $translation->name }}" loading="lazy">
            @else
                <div class="product-placeholder" aria-hidden="true">◡̈</div>
            @endif
            @unless ($product->in_stock)<span class="stock-badge">{{ __('store.out_of_stock') }}</span>@endunless
        </div>
        <h3>{{ $translation->name }}</h3>
        <div class="product-price">{{ App\Support\Money::format($product->price_usd_cents) }}</div>
    </a>
</article>
