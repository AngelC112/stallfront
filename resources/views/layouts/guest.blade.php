<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ \App\Models\Setting::get('store.name', config('app.name')) }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <x-pwa-head />
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="flex min-h-screen flex-col items-center bg-canvas px-4 py-6 sm:justify-center">
            <div class="w-full sm:max-w-md">
                @unless (request()->routeIs('setup.*'))
                    <a href="{{ route('home') }}" class="mb-2 inline-flex min-h-11 items-center text-sm font-semibold text-brand-600 hover:underline">← {{ __('Torna alla vetrina') }}</a>
                @endunless
                <div class="flex items-center justify-between gap-3">
                    <a href="{{ route('home') }}" class="min-w-0 break-words text-xl font-bold uppercase leading-tight text-brand-600 sm:text-2xl">{{ \App\Models\Setting::get('store.name', config('app.name')) }}</a>
                    <x-locale-switcher compact />
                </div>

                <div class="mt-4 overflow-hidden rounded-2xl border border-gray-200 bg-white px-6 py-6">
                    {{ $slot }}
                </div>
            </div>
        </div>
        <x-site-footer />
        <x-cookie-banner />
    </body>
</html>
