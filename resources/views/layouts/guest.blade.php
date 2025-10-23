<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="">
        <div class="grid lg:grid-cols-2">
            <div class="hidden lg:flex bg-blue-600  lg:flex-col lg:justify-center lg:items-center ">
                <div class="text-white text-2xl font-semibold">HR1 Merchandising Recruitment</div>
                <p class="text-white text-lg">HR is looking for talented candidates to join our team. Join Us!</p>
            </div>
            <div>
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
