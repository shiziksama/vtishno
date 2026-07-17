@props([
    'title' => null,
    'description' => null,
    'image' => null,
])
@php($availableCurrencies = Schema::hasTable('currencies') ? App\Models\Currency::enabled()->get() : collect())
@php($cartCount = App::make(App\Services\CartService::class)->count())
@php($footerPages = Schema::hasTable('pages') ? App\Models\Page::published()->with('translations')->get() : collect())
<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' · ' : '' }}{{ config('app.name') }}</title>
    <meta name="description" content="{{ $description ?: __('store.hero_text') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="en" href="{{ App\Support\LocalizedUrls::current('en') }}">
    <link rel="alternate" hreflang="uk" href="{{ App\Support\LocalizedUrls::current('uk') }}">
    <meta property="og:title" content="{{ $title ?: config('app.name') }}">
    <meta property="og:description" content="{{ $description ?: __('store.hero_text') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    @if ($image)<meta property="og:image" content="{{ $image }}">@endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ menuOpen: false }">
    <div class="announcement">{{ __('store.announcement') }}</div>
    <header class="site-header">
        <div class="shell header-row">
            <a class="brand" href="{{ route(app()->getLocale().'.home') }}" aria-label="Vtishno Shop">
                <span class="brand-word">Втішно<span class="brand-dot">˙</span></span>
                <span class="brand-by">by Myroslava</span>
            </a>
            <nav class="desktop-nav" aria-label="Main navigation">
                <a href="{{ route(app()->getLocale().'.catalog.index') }}">{{ __('store.shop') }}</a>
                <a href="{{ route(app()->getLocale().'.blog.index') }}">{{ __('store.blog') }}</a>
            </nav>
            <div class="header-tools">
                <a class="language-link" href="{{ App\Support\LocalizedUrls::current(app()->getLocale() === 'en' ? 'uk' : 'en') }}">{{ app()->getLocale() === 'en' ? 'Українська' : 'English' }}</a>
                @if ($availableCurrencies->isNotEmpty())
                    <form class="desktop-currency" method="post" action="{{ route('currency') }}">
                        @csrf
                        <select class="plain-select" name="currency" onchange="this.form.submit()" aria-label="Currency">
                            @foreach ($availableCurrencies as $currency)
                                <option value="{{ $currency->code }}" @selected(request()->cookie('currency', 'USD') === $currency->code)>{{ $currency->code }}</option>
                            @endforeach
                        </select>
                    </form>
                @endif
                <a class="cart-link" href="{{ route(app()->getLocale().'.cart.show') }}" aria-label="{{ __('store.cart') }}">
                    <svg width="24" height="27" viewBox="0 0 24 27" fill="none" aria-hidden="true"><path d="M5 8h14l1 16H4L5 8Z" stroke="currentColor" stroke-width="1.7"/><path d="M8 10V6a4 4 0 0 1 8 0v4" stroke="currentColor" stroke-width="1.7"/></svg>
                    @if ($cartCount)<span class="cart-count">{{ $cartCount }}</span>@endif
                </a>
                <button class="menu-button" type="button" @click="menuOpen = !menuOpen" aria-label="Menu">
                    <svg width="26" height="22" viewBox="0 0 26 22" fill="none"><path d="M1 2h24M1 11h24M1 20h24" stroke="currentColor" stroke-width="1.8"/></svg>
                </button>
            </div>
        </div>
        <nav class="mobile-menu" x-cloak x-show="menuOpen" @click.outside="menuOpen = false">
            <a href="{{ route(app()->getLocale().'.catalog.index') }}">{{ __('store.shop') }}</a>
            <a href="{{ route(app()->getLocale().'.blog.index') }}">{{ __('store.blog') }}</a>
        </nav>
    </header>
    @if (session('success'))<div class="alert">{{ session('success') }}</div>@endif
    <main>{{ $slot }}</main>
    <footer class="site-footer">
        <div class="shell footer-grid">
            <div>
                <a class="brand" href="{{ route(app()->getLocale().'.home') }}"><span class="brand-word">Втішно<span class="brand-dot">˙</span></span></a>
                <p class="footer-note">{{ __('store.hero_text') }}</p>
                <p class="footer-note">© {{ date('Y') }} Vtishno Shop</p>
            </div>
            <div>
                <h3>{{ __('store.shop') }}</h3>
                <a href="{{ route(app()->getLocale().'.catalog.index') }}">{{ __('store.shop') }}</a>
                <a href="{{ route(app()->getLocale().'.cart.show') }}">{{ __('store.cart') }}</a>
            </div>
            <div>
                <h3>{{ __('store.blog') }}</h3>
                <a href="{{ route(app()->getLocale().'.blog.index') }}">{{ __('store.journal') }}</a>
                @foreach($footerPages as $footerPage)<a href="{{ route(app()->getLocale().'.pages.show', $footerPage->localized('slug')) }}">{{ $footerPage->localized('title') }}</a>@endforeach
                <a href="mailto:{{ config('shop.admin_email') }}">{{ __('store.email') }}</a>
            </div>
        </div>
    </footer>
</body>
</html>
