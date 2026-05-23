<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? config('app.name') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900">
        <div class="min-h-screen flex">
            @include('layouts.partials.sidebar')

            <div class="flex-1 flex flex-col min-w-0">
                <header class="bg-white border-b border-gray-200 px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="min-w-0">
                        <h1 class="text-lg font-semibold text-gray-900 truncate">{{ $title ?? '' }}</h1>
                        @if (filled($subtitle))
                            <p class="mt-0.5 text-sm text-gray-500">{{ $subtitle }}</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-4 shrink-0 text-sm">
                        <span class="text-gray-600 truncate max-w-[12rem] sm:max-w-xs" title="{{ Auth::user()->name }}">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-gray-700 shadow-sm hover:bg-gray-50">
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    </div>
                </header>

                <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-x-auto">
                    {{ $slot }}
                </main>
            </div>
        </div>
        @stack('scripts')
        @livewireScripts
    </body>
</html>
