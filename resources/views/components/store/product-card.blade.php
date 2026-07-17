@props(['product'])
@php($translation = $product->translation())
@php($image = $product->primaryImage())
<article class="product-card">
    <a class="product-card__link" href="{{ route(app()->getLocale().'.products.show', $translation->slug) }}">
        <div class="product-card__image">
            @if ($image)
                <img class="product-card__photo" src="{{ Storage::url($image->path) }}" alt="{{ $image->alt() ?: $translation->name }}" loading="lazy">
            @else
                <div class="product-card__placeholder" aria-hidden="true">◡̈</div>
            @endif
            @unless ($product->in_stock)<span class="product-card__badge">{{ __('store.out_of_stock') }}</span>@endunless
        </div>
        <h3 class="product-card__title">{{ $translation->name }}</h3>
        <div class="product-card__price">{{ App\Support\Money::format($product->price) }}</div>
    </a>
</article>
