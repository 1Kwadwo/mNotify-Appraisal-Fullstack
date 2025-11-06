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
                        <p class="text-gray-600 mt-2 text-lg">Track your performance and achieve your goals with mNotify</p>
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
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

        <!-- Main Action Section -->
        <div class="mb-8">
            <livewire:appraisal-dashboard />
        </div>
        
        <!-- Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-3 space-y-8">
                <!-- Performance Overview -->
                <div class="bg-white rounded-2xl shadow-lg border border-orange-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-8 py-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-2xl font-bold text-white">Performance Overview</h2>
                                    <p class="text-orange-100">Your analytics and insights</p>
                                </div>
                            </div>
                            <div class="hidden md:flex items-center bg-white/20 px-4 py-2 rounded-xl">
                                <svg class="w-5 h-5 text-white mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                                <span class="text-white font-medium">Analytics</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-8">
                        <livewire:performance-analytics />
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="space-y-8">
                <!-- Quick Actions -->
                <div class="bg-white rounded-2xl shadow-lg border border-orange-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-gray-700 to-gray-800 px-6 py-4">
                        <h3 class="text-lg font-bold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            Quick Actions
                        </h3>
                    </div>
                    <div class="p-6">
                        <livewire:quick-actions />
                    </div>
                </div>

                <!-- Progress Summary -->
                <div class="bg-white rounded-2xl shadow-lg border border-orange-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-orange-400 to-orange-500 px-6 py-4">
                        <h3 class="text-lg font-bold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                            </svg>
                            Your Progress
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-orange-50 rounded-xl">
                                <span class="text-sm font-medium text-gray-700">Current Quarter</span>
                                <span class="text-sm font-bold text-orange-600 bg-white px-3 py-1 rounded-lg">
                                    Q{{ ceil(now()->setTimezone('Africa/Accra')->month / 3) }} {{ now()->setTimezone('Africa/Accra')->year }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-green-50 rounded-xl">
                                <span class="text-sm font-medium text-gray-700">Goals Completed</span>
                                <span class="text-sm font-bold text-green-600 bg-white px-3 py-1 rounded-lg">8/10</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-blue-50 rounded-xl">
                                <span class="text-sm font-medium text-gray-700">Reviews Pending</span>
                                <span class="text-sm font-bold text-blue-600 bg-white px-3 py-1 rounded-lg">1</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection