<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'KeyGame') }}</title>

    <!-- Logo -->
    <link rel="icon" href="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.85em' font-size='80'>🎮</text></svg>">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

</head>
<body class="font-sans antialiased bg-[#112D4E] text-[#F9F7F7] min-h-screen">

    {{-- Navbar --}}
    <div class="bg-[#3F72AF] shadow-md">
        @include('layouts.navigation', ['products' => $products ?? []])
    </div>

    {{-- Header --}}
    @isset($header)
        <header class="bg-[#3F72AF] shadow-md">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <h2 class="font-semibold text-xl text-[#F9F7F7] leading-tight">
                    {{ $header }}
                </h2>
            </div>
        </header>
    @endisset

    {{-- Main Content --}}
    <main class="py-2">
        <div class="max-w-8xl mx-auto px-3">
            {{ $slot }}
        </div>
    </main>
@stack('scripts')

</body>
</html>