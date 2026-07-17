@php($translation = $collection->translation())
<x-store.layout :title="$translation->seo_title ?: $translation->name" :description="$translation->seo_description ?: $translation->description">
    <header class="page-hero"><div class="shell page-hero__inner"><h1 class="page-title">{{ $translation->name }}</h1>@if($translation->description)<p class="page-hero__text">{{ $translation->description }}</p>@endif</div></header>
    <section class="section"><div class="shell">
        <div class="product-grid">@foreach($products as $product)<x-store.product-card :product="$product" />@endforeach</div>
        <div class="pagination">{{ $products->links() }}</div>
    </div></section>
</x-store.layout>
