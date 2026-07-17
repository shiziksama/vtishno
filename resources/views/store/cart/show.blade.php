<x-store.layout :title="__('store.your_cart')">
    @if($lines->isEmpty())
        <div class="empty-state"><h1>{{ __('store.empty_cart') }}</h1><a class="button" href="{{ route(app()->getLocale().'.catalog.index') }}">{{ __('store.continue_shopping') }}</a></div>
    @else
        <div class="shell cart-layout">
            <section>
                <h1 class="page-title">{{ __('store.your_cart') }}</h1>
                @foreach($lines as $line)
                    @php($image = $line->product->primaryImage())
                    <article class="cart-line">
                        @if($image)<img src="{{ Storage::url($image->path) }}" alt="{{ $line->product->localized('name') }}">@else<div class="cart-mini-image"></div>@endif
                        <div>
                            <h3>{{ $line->product->localized('name') }}</h3>
                            <div class="product-price">{{ App\Support\Money::format($line->product->price_usd_cents) }}</div>
                            <form method="post" action="{{ route(app()->getLocale().'.cart.remove', $line->product) }}">@csrf @method('delete')<button class="text-link" type="submit">{{ __('store.remove') }}</button></form>
                        </div>
                        <form method="post" action="{{ route(app()->getLocale().'.cart.update', $line->product) }}">
                            @csrf @method('patch')
                            <input class="qty-input" type="number" name="quantity" min="0" max="{{ $line->product->stock_quantity }}" value="{{ $line->quantity }}" onchange="this.form.submit()">
                        </form>
                        <strong>{{ App\Support\Money::format($line->total_usd_cents) }}</strong>
                    </article>
                @endforeach
            </section>
            <aside class="summary-card">
                <div class="summary-row"><span>{{ __('store.subtotal') }}</span><strong>{{ App\Support\Money::format($subtotal) }}</strong></div>
                <p class="footer-note">{{ __('store.payment_note') }}</p>
                <a class="button" href="{{ route(app()->getLocale().'.checkout.show') }}">{{ __('store.checkout') }}</a>
            </aside>
        </div>
    @endif
</x-store.layout>
