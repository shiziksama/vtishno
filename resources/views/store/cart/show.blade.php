<x-store.layout :title="__('store.your_cart')">
    @include('store.cart.partials.content', compact('lines', 'subtotal'))
</x-store.layout>
