<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/mesllogo.jpeg') }}">
    <title>@yield('title', 'Staff') - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <nav class="bg-white border-b border-gray-200 shadow-sm">
            <div class="max-w-full mx-auto px-4">
                <div class="flex justify-between h-16">
                    <div class="flex items-center space-x-6">
                        <img src="{{ asset('images/mesllogo.jpeg') }}" alt="MESL" class="h-10 w-10 rounded object-cover">
                        <a href="{{ route('staff.dashboard') }}" class="font-bold text-lg text-gray-800">SAMS</a>
                        <a href="{{ route('staff.dashboard') }}" class="text-sm {{ request()->routeIs('staff.dashboard') ? 'text-blue-700 font-medium border-b-2 border-blue-700' : 'text-gray-500 hover:text-gray-700' }} pb-1">Dashboard</a>
                        <a href="{{ route('staff.requests.index') }}" class="text-sm {{ request()->routeIs('staff.requests.*') ? 'text-blue-700 font-medium border-b-2 border-blue-700' : 'text-gray-500 hover:text-gray-700' }} pb-1">My Requests</a>
                        <a href="{{ route('staff.complaints.index') }}" class="text-sm {{ request()->routeIs('staff.complaints.*') ? 'text-blue-700 font-medium border-b-2 border-blue-700' : 'text-gray-500 hover:text-gray-700' }} pb-1">My Complaints</a>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('profile.edit') }}" class="text-sm text-gray-500 hover:text-gray-700">Profile</a>
                        <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm text-gray-500 hover:text-gray-700">Log Out</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
        <main class="p-6">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
