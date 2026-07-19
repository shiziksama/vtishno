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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@400;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ menuOpen: false }">
    <div class="announcement-bar">{{ __('store.announcement') }}</div>
    <header class="site-header">
        <div class="shell site-header__row">
            <a class="brand" href="{{ route(app()->getLocale().'.home') }}" aria-label="Vtishno Shop">
                <span class="brand__word">Втішно<span class="brand__dot">˙</span></span>
                <span class="brand__byline">by Myroslava</span>
            </a>
            <nav class="site-nav" aria-label="Main navigation">
                <a class="site-nav__link" href="{{ route(app()->getLocale().'.catalog.index') }}">{{ __('store.shop') }}</a>
                <a class="site-nav__link" href="{{ route(app()->getLocale().'.blog.index') }}">{{ __('store.blog') }}</a>
            </nav>
            <div class="site-header__tools">
                <a class="site-header__language" href="{{ App\Support\LocalizedUrls::current(app()->getLocale() === 'en' ? 'uk' : 'en') }}">{{ app()->getLocale() === 'en' ? 'Українська' : 'English' }}</a>
                @if ($availableCurrencies->isNotEmpty())
                    <form class="currency-switcher currency-switcher--desktop" method="post" action="{{ route('currency') }}">
                        @csrf
                        <select class="currency-switcher__select" name="currency" onchange="this.form.submit()" aria-label="Currency">
                            @foreach ($availableCurrencies as $currency)
                                <option value="{{ $currency->code }}" @selected(request()->cookie('currency', 'USD') === $currency->code)>{{ $currency->code }}</option>
                            @endforeach
                        </select>
                    </form>
                @endif
                <a class="cart-link" href="{{ route(app()->getLocale().'.cart.show') }}" aria-label="{{ __('store.cart') }}" data-cart-link>
                    <svg width="24" height="27" viewBox="0 0 24 27" fill="none" aria-hidden="true"><path d="M5 8h14l1 16H4L5 8Z" stroke="currentColor" stroke-width="1.7"/><path d="M8 10V6a4 4 0 0 1 8 0v4" stroke="currentColor" stroke-width="1.7"/></svg>
                    <span class="cart-link__count" data-cart-count @if(!$cartCount) hidden @endif>{{ $cartCount }}</span>
                </a>
                <button class="site-header__menu-button" type="button" @click="menuOpen = !menuOpen" aria-label="Menu">
                    <svg width="26" height="22" viewBox="0 0 26 22" fill="none"><path d="M1 2h24M1 11h24M1 20h24" stroke="currentColor" stroke-width="1.8"/></svg>
                </button>
            </div>
        </div>
        <nav class="mobile-nav" x-cloak x-show="menuOpen" @click.outside="menuOpen = false">
            <a class="mobile-nav__link" href="{{ route(app()->getLocale().'.catalog.index') }}">{{ __('store.shop') }}</a>
            <a class="mobile-nav__link" href="{{ route(app()->getLocale().'.blog.index') }}">{{ __('store.blog') }}</a>
        </nav>
    </header>
    <div class="toast-region" data-toast-region data-error-message="{{ __('store.ajax_error') }}" aria-live="polite" aria-atomic="true"></div>
    <main>{{ $slot }}</main>
    <footer class="site-footer">
        <div class="shell site-footer__grid">
            <div class="site-footer__column">
                <a class="brand" href="{{ route(app()->getLocale().'.home') }}"><span class="brand__word">Втішно<span class="brand__dot">˙</span></span></a>
                <p class="site-footer__note">{{ __('store.hero_text') }}</p>
                <p class="site-footer__note">© {{ date('Y') }} Vtishno Shop</p>
            </div>
            <div class="site-footer__column">
                <h3 class="site-footer__heading">{{ __('store.shop') }}</h3>
                <a class="site-footer__link" href="{{ route(app()->getLocale().'.catalog.index') }}">{{ __('store.shop') }}</a>
                <a class="site-footer__link" href="{{ route(app()->getLocale().'.cart.show') }}">{{ __('store.cart') }}</a>
            </div>
            <div class="site-footer__column">
                <h3 class="site-footer__heading">{{ __('store.blog') }}</h3>
                <a class="site-footer__link" href="{{ route(app()->getLocale().'.blog.index') }}">{{ __('store.journal') }}</a>
                @foreach($footerPages as $footerPage)<a class="site-footer__link" href="{{ route(app()->getLocale().'.pages.show', $footerPage->localized('slug')) }}">{{ $footerPage->localized('title') }}</a>@endforeach
                <a class="site-footer__link" href="mailto:{{ config('shop.admin_email') }}">{{ __('store.email') }}</a>
            </div>
        </div>
    </footer>
</body>
</html>
