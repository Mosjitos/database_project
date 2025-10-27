<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'KeyGame') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#112D4E] text-gray-900 min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">

    {{--  โลโก้ --}}
    <div>
        <a href="/" class="flex flex-col items-center">
            <span class="text-4xl font-bold text-white leading-tight">KeyGame</span>
            <span class="text-lg font-bold text-white leading-tight">SellingIllegalKey</span>
        </a>
    </div>

    {{--  กล่องฟอร์ม  --}}
    <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white border border-[#DBE2EF] shadow-lg sm:rounded-lg">
        {{ $slot }}
    </div>


</body>
</html>
