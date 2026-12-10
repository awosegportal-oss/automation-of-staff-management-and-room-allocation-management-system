<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" href="{{ asset('images/mesllogo.jpeg') }}">
        <title>{{ config('app.name', 'SAMS') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .auth-bg {
                background: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)), url('{{ asset('images/meslbackground.jpeg') }}');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            }
        </style>
    </head>
    <body class="font-sans antialiased auth-bg">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="mb-4">
                <img src="{{ asset('images/mesllogo.jpeg') }}" alt="MESL Logo" class="h-20 w-auto rounded-lg shadow-lg">
            </div>
            <div class="mb-2 text-center">
                <h1 class="text-white text-2xl font-bold">Mainstream Energy Solutions</h1>
                <p class="text-gray-300 text-sm">Staff Accommodation Management System</p>
            </div>
            <div class="w-full sm:max-w-md mt-4 px-6 py-6 bg-white/10 backdrop-blur-md border border-white/20 shadow-xl sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
