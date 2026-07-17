<x-store.layout :title="__('store.shop')">
    <header class="page-hero"><div class="shell page-hero__inner"><h1 class="page-title">{{ __('store.shop') }}</h1></div></header>
    <section class="section"><div class="shell">
        <div class="product-grid">@foreach($products as $product)<x-store.product-card :product="$product" />@endforeach</div>
        <div class="pagination">{{ $products->links() }}</div>
    </div></section>
</x-store.layout>
