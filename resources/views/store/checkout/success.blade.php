<x-store.layout :title="__('store.order_complete')">
    <div class="empty-state">
        <div class="eyebrow">{{ __('store.order_number') }}: {{ $order->number }}</div>
        <h1>{{ __('store.order_complete') }}</h1>
        <p>{{ __('store.order_followup') }}</p>
        <p><strong>${{ number_format($order->total_usd_cents / 100, 2) }} USD</strong></p>
        <a class="button" href="{{ route(app()->getLocale().'.catalog.index') }}">{{ __('store.continue_shopping') }}</a>
    </div>
</x-store.layout>

