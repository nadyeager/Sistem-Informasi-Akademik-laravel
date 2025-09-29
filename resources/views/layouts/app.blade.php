<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-black text-gray-100">
        <div class="min-h-screen flex flex-col">
            
            {{-- Navigasi --}}
            @include('layouts.navigation')

            {{-- Header (opsional) --}}
            {{-- @if (isset($header))
                <header class="bg-gray-900 shadow border-b border-gray-800">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        <h1 class="text-2xl font-semibold text-white">
                            {{ $header }}
                        </h1>
                    </div>
                </header>
            @endif --}}

            {{-- Main content --}}
            <main class="flex-1">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-6">
                    {{ $slot }}
                </div>
            </main>

            {{-- Footer sederhana --}}
            <footer class="bg-gray-900 border-t border-gray-800 py-4 text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} SIAKAD. All rights reserved.
            </footer>
        </div>
    </body>
</html>
