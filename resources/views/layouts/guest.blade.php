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

<body class="font-sans text-ink antialiased bg-bone">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4 bg-bone">
        <div class="mb-4">
            <a href="/" class="inline-flex items-center gap-3 px-4 py-2 bg-forest-800 text-white border-2 border-forest-950 shadow-brutal-sm">
                <x-application-logo class="w-8 h-8 fill-current text-limecard" />
                <span class="font-extrabold tracking-wide uppercase text-sm">{{ config('app.name', 'WargaLab') }}</span>
            </a>
        </div>

        <div class="w-full sm:max-w-md px-6 py-6 bg-white border-2 border-forest-950 shadow-brutal overflow-hidden">
            {{ $slot }}
        </div>
    </div>
</body>

</html>