@props(['items'])

@php
    $items = array_values($items);
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => array_map(
            fn (array $item, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['label'],
                'item' => $item['url'],
            ],
            $items,
            array_keys($items),
        ),
    ];
@endphp

<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
<nav class="breadcrumbs" aria-label="{{ __('store.breadcrumbs') }}">
    @foreach($items as $item)
        @if(! $loop->first)<span aria-hidden="true">/</span>@endif

        @if($loop->last)
            <span aria-current="page">{{ $item['label'] }}</span>
        @else
            <a class="breadcrumbs__link" href="{{ $item['url'] }}">{{ $item['label'] }}</a>
        @endif
    @endforeach
</nav>
