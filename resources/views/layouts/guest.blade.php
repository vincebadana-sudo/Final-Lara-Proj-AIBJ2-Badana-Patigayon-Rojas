<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8"
             style="background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('{{ asset('images/background.jpg') }}') center / cover no-repeat;">
            <div>
                <a href="/">
                    <img src="{{ asset('images/logo.svg') }}" alt="Daily Grind" class="h-20 w-auto">
                </a>
            </div>

            <div class="w-full max-w-md mt-6 px-6 py-8 sm:px-8 bg-cafe-cream shadow-xl overflow-hidden rounded-2xl">
                {{ $slot }}
            </div>
            <a href="{{ route('home') }}" class="mt-6 text-sm text-white underline hover:text-cafe-cream">
                &larr; Back to Home
            </a>
        </div>
    </body>
</html>
