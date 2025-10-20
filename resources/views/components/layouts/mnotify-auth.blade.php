<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'mNotify Appraisal System') }} - Login</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="font-sans antialiased">
    <!-- Background with gradient and pattern -->
    <div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-orange-100 relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute inset-0" style="background-image: radial-gradient(circle at 1px 1px, rgba(249, 115, 22, 0.3) 1px, transparent 0); background-size: 20px 20px;"></div>
        </div>
        
        <!-- Floating Elements -->
        <div class="absolute top-10 left-10 w-20 h-20 bg-orange-200 rounded-full opacity-20 animate-pulse"></div>
        <div class="absolute top-32 right-20 w-16 h-16 bg-orange-300 rounded-full opacity-20 animate-pulse" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-20 left-20 w-24 h-24 bg-orange-200 rounded-full opacity-20 animate-pulse" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-32 right-10 w-12 h-12 bg-orange-100 rounded-full opacity-20 animate-pulse" style="animation-delay: 0.5s;"></div>

        <!-- Main Content -->
        <div class="relative z-10 flex items-center justify-center min-h-screen p-6">
            <div class="w-full max-w-md">
                {{ $slot }}
            </div>
        </div>
    </div>

    @livewireScripts
</body>
</html>