<x-mail::message>
# {{ __('store.thank_you') }}

{{ __('store.order_received', ['number' => $order->number]) }}

<x-mail::table>
| {{ __('store.product') }} | {{ __('store.quantity') }} | {{ __('store.total') }} |
| :-- | --: | --: |
@foreach ($order->items as $item)
| {{ $item->name }} | {{ $item->quantity }} | <x-store.price :amount="$item->line_total_usd_cents" :currency="$order->display_currency" :locale="$order->locale" /> |
@endforeach
</x-mail::table>

{{ __('store.shipping') }}: <x-store.price :amount="$order->shipping_usd_cents" :currency="$order->display_currency" :locale="$order->locale" />

**{{ __('store.total') }}: <x-store.price :amount="$order->total_usd_cents" :currency="$order->display_currency" :locale="$order->locale" />**

{{ __('store.we_will_contact') }}

{{ config('app.name') }}
</x-mail::message>
