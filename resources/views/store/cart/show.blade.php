<x-store.layout :title="__('store.your_cart')">
    @if($lines->isEmpty())
        <div class="empty-state"><h1 class="empty-state__title">{{ __('store.empty_cart') }}</h1><a class="button empty-state__action" href="{{ route(app()->getLocale().'.catalog.index') }}">{{ __('store.continue_shopping') }}</a></div>
    @else
        <div class="shell cart-page">
            <section class="cart-page__items">
                <h1 class="page-title">{{ __('store.your_cart') }}</h1>
                @foreach($lines as $line)
                    @php($image = $line->product->primaryImage())
                    <article class="cart-line">
                        @if($image)<img class="cart-line__image" src="{{ Storage::url($image->path) }}" alt="{{ $line->product->localized('name') }}">@else<div class="cart-line__placeholder"></div>@endif
                        <div class="cart-line__details">
                            <h3 class="cart-line__title">{{ $line->product->localized('name') }}</h3>
                            <div class="cart-line__price">{{ App\Support\Money::format($line->product->price) }}</div>
                            <form class="cart-line__remove-form" method="post" action="{{ route(app()->getLocale().'.cart.remove', $line->product) }}">@csrf @method('delete')<button class="text-link cart-line__remove" type="submit">{{ __('store.remove') }}</button></form>
                        </div>
                        <form class="cart-line__quantity-form" method="post" action="{{ route(app()->getLocale().'.cart.update', $line->product) }}">
                            @csrf @method('patch')
                            <input class="cart-line__quantity" type="number" name="quantity" min="0" max="{{ $line->product->stock_quantity }}" value="{{ $line->quantity }}" onchange="this.form.submit()">
                        </form>
                        <strong class="cart-line__total">{{ App\Support\Money::format($line->total_usd_cents) }}</strong>
                    </article>
                @endforeach
            </section>
            <aside class="order-summary">
                <div class="order-summary__row"><span>{{ __('store.subtotal') }}</span><strong>{{ App\Support\Money::format($subtotal) }}</strong></div>
                <p class="order-summary__note">{{ __('store.payment_note') }}</p>
                <a class="button order-summary__action" href="{{ route(app()->getLocale().'.checkout.show') }}">{{ __('store.checkout') }}</a>
            </aside>
        </div>
    @endif
</x-store.layout>
