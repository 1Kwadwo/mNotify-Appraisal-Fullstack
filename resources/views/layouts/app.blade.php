<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'mNotify Performance Appraisal')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @livewireStyles
    
    <style>
        /* Profile Sidebar Animations */
        .profile-sidebar {
            transition: transform 0.3s ease-in-out;
        }
        
        /* Ensure proper z-index layering */
        .profile-toggle-btn {
            z-index: 51;
        }
        
        /* Smooth overlay transition with backdrop blur */
        .profile-overlay {
            transition: all 0.3s ease-in-out;
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }
        
        /* Ensure backdrop-blur works across browsers */
        @supports (backdrop-filter: blur(4px)) {
            .backdrop-blur-sm {
                backdrop-filter: blur(4px);
                -webkit-backdrop-filter: blur(4px);
            }
        }
        
        /* Fallback for browsers that don't support backdrop-filter */
        @supports not (backdrop-filter: blur(4px)) {
            .backdrop-blur-sm {
                background-color: rgba(0, 0, 0, 0.3);
            }
        }
    </style>
    
    <script>
        // Live Ghana Time Clock
        function updateGhanaTime() {
            const now = new Date();
            const ghanaTime = new Date(now.toLocaleString("en-US", {timeZone: "Africa/Accra"}));
            
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: 'numeric',
                minute: '2-digit',
                hour12: true,
                timeZone: 'Africa/Accra'
            };
            
            const formattedTime = ghanaTime.toLocaleDateString('en-US', options).replace(',', ' •') + ' (Ghana Time)';
            
            const timeElement = document.getElementById('ghana-time');
            if (timeElement) {
                timeElement.textContent = formattedTime;
            }
        }
        
        // Update time immediately and then every minute
        document.addEventListener('DOMContentLoaded', function() {
            updateGhanaTime();
            setInterval(updateGhanaTime, 60000); // Update every minute
        });
    </script>
    
    <style>
        /* Custom scrollbar for sidebar */
        .profile-sidebar::-webkit-scrollbar {
            width: 4px;
        }
        
        .profile-sidebar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        .profile-sidebar::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 2px;
        }
        
        .profile-sidebar::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans text-gray-900">
    <header>
        @include('layouts.navigation')
    </header>

    <main class="p-6">
        @yield('content')
    </main>

    <!-- Profile Sidebar -->
    @auth
        <livewire:profile-sidebar />
    @endauth

    <footer class="text-center p-4 text-gray-500">
        &copy; 2025 mNotify Company Limited. All rights reserved.
    </footer>
    
    @livewireScripts
</body>
</html>