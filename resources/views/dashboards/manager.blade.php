@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-br from-gray-50 to-orange-50/30 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Professional Header with mNotify Branding -->
        <div class="mb-8">
            <div class="bg-white rounded-2xl shadow-lg border border-orange-100 p-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-4xl font-bold bg-gradient-to-r from-gray-900 to-orange-600 bg-clip-text text-transparent">
                            Welcome back, {{ auth()->user()->name }}
                        </h1>
                        <p class="text-gray-600 mt-2 text-lg">Manage your team's performance with mNotify</p>
                        <div class="flex items-center mt-3 text-sm text-gray-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span id="ghana-time">{{ now()->setTimezone('Africa/Accra')->format('l, F j, Y • g:i A') }} (Ghana Time)</span>
                        </div>
                    </div>
                    <div class="hidden md:block">
                        <div class="w-20 h-20 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert Banner -->
        <div class="mb-6">
            <livewire:alert-banner />
        </div>
        
        <!-- Manager-specific Dashboard -->
        <livewire:manager-dashboard />
    </div>
</div>
@endsection