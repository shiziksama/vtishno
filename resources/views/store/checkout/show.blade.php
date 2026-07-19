@php($zoneData = $zones->map(fn($zone) => ['name' => $zone->name, 'rate' => $zone->rate_per_item_usd_cents, 'fallback' => $zone->is_fallback, 'countries' => $zone->countries->pluck('country_code')])->values())
<x-store.layout :title="__('store.checkout')">
    <form class="checkout" method="post" action="{{ route(app()->getLocale().'.checkout.store') }}"
          x-data="{ country: @js(old('country_code', 'UA')), zones: @js($zoneData), quantity: {{ $lines->sum('quantity') }}, subtotal: {{ $subtotal }}, currency: @js($currency->code), currencyRate: {{ (float) $currency->rate_from_usd }}, locale: @js(app()->getLocale()), get zone() { return this.zones.find(z => z.countries.includes(this.country)) || this.zones.find(z => z.fallback) }, get shipping() { return this.zone ? this.zone.rate * this.quantity : 0 }, money(cents) { return new Intl.NumberFormat(this.locale, { style: 'currency', currency: this.currency }).format((cents / 100) * this.currencyRate) } }">
        @csrf
        <div class="shell checkout__layout">
            <section class="checkout__details">
                <h1 class="page-title">{{ __('store.checkout') }}</h1>
                @if($errors->any())<div class="alert alert--error">{{ $errors->first('checkout') ?: $errors->first() }}</div>@endif
                <div class="checkout-section">
                    <h2 class="checkout-section__title">{{ __('store.contact_details') }}</h2>
                    <div class="form-grid">
                        <x-store.field name="first_name" :label="__('store.first_name')" />
                        <x-store.field name="last_name" :label="__('store.last_name')" />
                        <x-store.field name="email" type="email" :label="__('store.email')" />
                        <x-store.field name="phone" :label="__('store.phone')" />
                    </div>
                </div>
                <div class="checkout-section">
                    <h2 class="checkout-section__title">{{ __('store.delivery_details') }}</h2>
                    <div class="form-grid">
                        <div class="field field--full">
                            <label class="field__label" for="country_code">{{ __('store.country') }}</label>
                            <select class="field__control" id="country_code" name="country_code" x-model="country" required>
                                @foreach($countries as $code => $name)<option value="{{ $code }}">{{ $name }}</option>@endforeach
                            </select>
                        </div>
                        <x-store.field name="city" :label="__('store.city')" />
                        <template x-if="country === 'UA'">
                            <div class="field"><label class="field__label" for="nova_poshta_location">{{ __('store.nova_poshta') }}</label><input class="field__control" id="nova_poshta_location" name="nova_poshta_location" value="{{ old('nova_poshta_location') }}" :required="country === 'UA'"></div>
                        </template>
                        <template x-if="country !== 'UA'">
                            <div class="form-grid form-grid--full">
                                <x-store.field name="region" :label="__('store.region')" :required="false" />
                                <x-store.field name="postal_code" :label="__('store.postal_code')" />
                                <x-store.field name="address_line" :label="__('store.address')" class="field--full" />
                            </div>
                        </template>
                        <div class="field field--full"><label class="field__label" for="customer_comment">{{ __('store.comment') }}</label><textarea class="field__control" id="customer_comment" name="customer_comment" rows="4">{{ old('customer_comment') }}</textarea></div>
                    </div>
                </div>
            </section>
            <aside class="order-summary checkout__summary">
                @foreach($lines as $line)<div class="order-summary__row"><span>{{ $line->product->localized('name') }} × {{ $line->quantity }}</span><span><x-store.price :amount="$line->total_usd_cents" :currency="$currency" /></span></div>@endforeach
                <div class="order-summary__row"><span>{{ __('store.subtotal') }}</span><span x-text="money(subtotal)"></span></div>
                <div class="order-summary__row"><span>{{ __('store.shipping') }} <small x-text="zone ? '(' + zone.name + ')' : ''"></small></span><span x-text="money(shipping)"></span></div>
                <div class="order-summary__row order-summary__row--total"><span>{{ __('store.order_total') }}</span><span x-text="money(subtotal + shipping)"></span></div>
                <p class="order-summary__note">{{ __('store.payment_note') }}</p>
                <button class="button order-summary__action" type="submit">{{ __('store.place_order') }}</button>
            </aside>
        </div>
    </form>
</x-store.layout>
