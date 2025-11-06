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
                        <p class="text-gray-600 mt-2 text-lg">Executive oversight and strategic decisions with mNotify</p>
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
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
        
        <livewire:appraisal-dashboard />
        
        <!-- CEO-specific analytics -->
        <div class="mt-8 bg-white rounded-2xl shadow-lg border border-orange-100 p-8">
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 -m-8 mb-6 px-8 py-6 rounded-t-2xl">
                <h2 class="text-2xl font-bold text-white flex items-center">
                    <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Company Overview
                </h2>
                <p class="text-orange-100 mt-1">Real-time performance metrics and insights</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-2xl border border-blue-200 transform hover:scale-105 transition-all duration-300">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-blue-900 text-sm">Total Employees</h3>
                            <p class="text-3xl font-bold text-blue-600">{{ \App\Models\User::where('role', 'employee')->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-2xl border border-green-200 transform hover:scale-105 transition-all duration-300">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-green-900 text-sm">Completed Appraisals</h3>
                            <p class="text-3xl font-bold text-green-600">{{ \App\Models\Appraisal::where('status', 'completed')->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-2xl border border-purple-200 transform hover:scale-105 transition-all duration-300">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-purple-900 text-sm">Awaiting CEO Review</h3>
                            <p class="text-3xl font-bold text-purple-600">{{ \App\Models\Appraisal::where('status', 'ceo_review')->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 p-6 rounded-2xl border border-orange-200 transform hover:scale-105 transition-all duration-300">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-orange-500 rounded-xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-orange-900 text-sm">In Progress</h3>
                            <p class="text-3xl font-bold text-orange-600">{{ \App\Models\Appraisal::whereIn('status', ['submitted', 'ceo_review', 'ceo_final_review', 'hr_review'])->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Detailed Breakdown -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 p-6 rounded-2xl border border-gray-200">
                    <h4 class="font-bold text-gray-700 text-sm mb-2">Pending Manager Review</h4>
                    <p class="text-2xl font-bold text-gray-600">{{ \App\Models\Appraisal::where('status', 'submitted')->count() }}</p>
                </div>
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 p-6 rounded-2xl border border-gray-200">
                    <h4 class="font-bold text-gray-700 text-sm mb-2">Pending HR Review</h4>
                    <p class="text-2xl font-bold text-gray-600">{{ \App\Models\Appraisal::where('status', 'hr_review')->count() }}</p>
                </div>
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 p-6 rounded-2xl border border-gray-200">
                    <h4 class="font-bold text-gray-700 text-sm mb-2">Draft Appraisals</h4>
                    <p class="text-2xl font-bold text-gray-600">{{ \App\Models\Appraisal::where('status', 'draft')->count() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection