<x-mail::message>
# {{ __('store.thank_you') }}

{{ __('store.order_received', ['number' => $order->number]) }}

<x-mail::table>
| {{ __('store.product') }} | {{ __('store.quantity') }} | {{ __('store.total') }} |
| :-- | --: | --: |
@foreach ($order->items as $item)
| {{ $item->name }} | {{ $item->quantity }} | ${{ number_format($item->line_total_usd_cents / 100, 2) }} |
@endforeach
</x-mail::table>

{{ __('store.shipping') }}: ${{ number_format($order->shipping_usd_cents / 100, 2) }}  
**{{ __('store.total') }}: ${{ number_format($order->total_usd_cents / 100, 2) }} USD**

{{ __('store.we_will_contact') }}

{{ config('app.name') }}
</x-mail::message>

