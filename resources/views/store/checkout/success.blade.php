<x-store.layout :title="__('store.order_complete')">
    <div class="empty-state">
        <div class="empty-state__eyebrow">{{ __('store.order_number') }}: {{ $order->number }}</div>
        <h1 class="empty-state__title">{{ __('store.order_complete') }}</h1>
        <p class="empty-state__text">{{ __('store.order_followup') }}</p>
        <p class="empty-state__text"><strong><x-store.price :amount="$order->total_usd_cents" :currency="$order->display_currency" :locale="$order->locale" /></strong></p>
        <a class="button empty-state__action" href="{{ route(app()->getLocale().'.catalog.index') }}">{{ __('store.continue_shopping') }}</a>
    </div>
</x-store.layout>
