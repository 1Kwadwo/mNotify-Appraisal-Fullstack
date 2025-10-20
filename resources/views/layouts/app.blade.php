<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'mNotify Performance Appraisal')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @livewireStyles
</head>
<body class="bg-gray-100 font-sans text-gray-900">
    <header>
        @include('layouts.navigation')
    </header>

    <main class="p-6">
        @yield('content')
    </main>

    <footer class="text-center p-4 text-gray-500">
        &copy; 2025 mNotify Company Limited. All rights reserved.
    </footer>
    
    @livewireScripts
</body>
</html>