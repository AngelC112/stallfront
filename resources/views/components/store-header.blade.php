@props(['cartCount' => 0, 'search' => '', 'active' => null, 'showCart' => true])
@php($storeName = \App\Models\Setting::get('store.name', config('app.name')))
<x-skip-link />
{{-- Su telefono restano fuori solo nome e carrello: lingua, accesso e pagine stanno nel menu. --}}
<header class="border-b border-gray-200 bg-white" x-data="{ menuOpen: false }" @keydown.escape.window="menuOpen = false" @click.outside="menuOpen = false">
    <div class="mx-auto flex max-w-7xl items-center gap-2 px-4 py-3 sm:gap-4 sm:px-6 lg:gap-8">
        <a href="{{ route('home') }}" class="line-clamp-2 min-w-0 flex-1 break-words text-lg font-bold uppercase leading-tight text-brand-600 sm:text-2xl md:flex-none">{{ $storeName }}</a>

        <nav aria-label="{{ __('Menu principale') }}" class="hidden shrink-0 items-center gap-6 text-base lg:flex">
            <a href="{{ route('home') }}" @class(['font-bold text-brand-600' => $active === 'home', 'text-gray-800 hover:text-brand-600' => $active !== 'home'])>{{ __('Vetrina') }}</a>
            <a href="{{ route('where-we-are') }}" @class(['font-bold text-brand-600' => $active === 'where', 'text-gray-800 hover:text-brand-600' => $active !== 'where'])>{{ __('Dove siamo') }}</a>
            @auth
                <a href="{{ route('account.orders.index') }}" class="text-gray-800 hover:text-brand-600">{{ __('I miei ordini') }}</a>
            @endauth
        </nav>

        <form method="GET" action="{{ route('home') }}" role="search" class="hidden flex-1 md:block">
            <label for="header-search" class="sr-only">{{ __('Cerca un prodotto') }}</label>
            <input id="header-search" type="search" name="q" value="{{ $search }}" placeholder="{{ __('Cerca un prodotto') }}"
                   class="block min-h-11 w-full max-w-xl rounded-xl border border-gray-300 bg-white px-4 text-base">
        </form>

        <div class="flex shrink-0 items-center gap-2 md:ml-auto">
            <div class="hidden sm:block"><x-locale-switcher compact /></div>
            @if ($showCart)
                <a href="{{ route('cart.index') }}" class="chip hidden sm:inline-flex">{{ __('Carrello ·') }} {{ $cartCount }}</a>
                <a href="{{ route('cart.index') }}" class="relative inline-flex h-11 w-11 items-center justify-center rounded-full border border-brand-200 text-brand-700 sm:hidden" aria-label="{{ __('Carrello ·') }} {{ $cartCount }}">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                    @if ($cartCount > 0)
                        <span class="absolute -right-1 -top-1 inline-flex min-w-5 items-center justify-center rounded-full bg-apricot px-1 text-xs font-bold text-gray-900" aria-hidden="true">{{ $cartCount }}</span>
                    @endif
                </a>
            @endif
            @auth
                @if (auth()->user()->hasPermission(\App\Support\Permission::DASHBOARD_VIEW))
                    <a href="{{ route('admin.dashboard') }}" class="chip hidden sm:inline-flex">{{ __('Pannello') }}</a>
                @endif
                <a href="{{ route('account.edit') }}" class="chip hidden sm:inline-flex">{{ __('Il mio account') }}</a>
            @else
                <a href="{{ route('login') }}" class="chip hidden px-4 sm:inline-flex">{{ __('Accedi') }}</a>
                <a href="{{ route('register') }}" class="chip chip-active hidden px-4 sm:inline-flex">{{ __('Registrati') }}</a>
            @endauth
            <button type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-brand-200 text-brand-700 lg:hidden"
                    @click="menuOpen = ! menuOpen" :aria-expanded="menuOpen.toString()" aria-expanded="false" aria-controls="store-menu">
                <span class="sr-only">{{ __('Menu') }}</span>
                <svg x-show="! menuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                <svg x-show="menuOpen" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
    </div>

    <div id="store-menu" x-show="menuOpen" x-cloak class="border-t border-gray-200 lg:hidden">
        <div class="mx-auto max-w-7xl px-4 py-2 sm:px-6">
            <nav aria-label="{{ __('Menu') }}" class="flex flex-col text-base">
                <a href="{{ route('home') }}" @class(['flex min-h-12 items-center', 'font-bold text-brand-600' => $active === 'home', 'text-gray-800' => $active !== 'home']) @if ($active === 'home') aria-current="page" @endif>{{ __('Vetrina') }}</a>
                <a href="{{ route('where-we-are') }}" @class(['flex min-h-12 items-center', 'font-bold text-brand-600' => $active === 'where', 'text-gray-800' => $active !== 'where']) @if ($active === 'where') aria-current="page" @endif>{{ __('Dove siamo') }}</a>
                @auth
                    <a href="{{ route('account.orders.index') }}" class="flex min-h-12 items-center text-gray-800">{{ __('I miei ordini') }}</a>
                    <a href="{{ route('account.edit') }}" class="flex min-h-12 items-center text-gray-800 sm:hidden">{{ __('Il mio account') }}</a>
                    @if (auth()->user()->hasPermission(\App\Support\Permission::DASHBOARD_VIEW))
                        <a href="{{ route('admin.dashboard') }}" class="flex min-h-12 items-center text-gray-800 sm:hidden">{{ __('Pannello') }}</a>
                    @endif
                @endauth
            </nav>
            @guest
                <div class="mt-2 grid grid-cols-2 gap-2 border-t border-gray-200 pt-3 sm:hidden">
                    <a href="{{ route('login') }}" class="btn-secondary">{{ __('Accedi') }}</a>
                    <a href="{{ route('register') }}" class="btn-primary">{{ __('Registrati') }}</a>
                </div>
            @endguest
            <div class="mt-3 flex items-center justify-between gap-3 border-t border-gray-200 py-3 sm:hidden">
                <span class="text-base text-gray-800" aria-hidden="true">{{ __('Lingua') }}</span>
                <x-locale-switcher />
            </div>
        </div>
    </div>
</header>
