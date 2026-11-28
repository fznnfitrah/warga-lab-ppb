<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'WargaLab') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-bone text-ink">
        <div class="min-h-screen flex flex-col bg-bone">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-forest-800 text-white border-b-2 border-forest-950">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1 py-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            </main>

            <footer class="border-t-2 border-forest-950 bg-white py-4">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs font-semibold text-forest-950/80">
                    <span>{{ config('app.name', 'WargaLab') }} — Sistem Pendaftaran Asisten Laboratorium Informatika UTM</span>
                    <span class="uppercase tracking-wider text-forest-800">Neo-Brutalist UI</span>
                </div>
            </footer>
        </div>
    </body>
</html>