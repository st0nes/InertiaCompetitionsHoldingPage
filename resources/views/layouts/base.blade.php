<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'WinItNow') }} — @yield('title', 'Win Amazing Prizes')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('scripts')
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
@include('layouts.sections.header')
<main class="flex-1">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @yield('preContent')
        @yield('content')
        @yield('postContent')
    </div>
</main>
@include('layouts.sections.footer')
</body>
</html>
