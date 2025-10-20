@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Welcome Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-orange-600">mNotify Employee Dashboard</h1>
        <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}! Ready to excel in your performance review?</p>
        <p class="text-sm text-orange-600">{{ auth()->user()->department }} • {{ ucfirst(auth()->user()->role) }}</p>
    </div>

    <!-- Alert Banner -->
    <div class="mb-6">
        <livewire:alert-banner />
    </div>

    <!-- Start New Appraisal Hero Section -->
    <div class="mb-8">
        <livewire:appraisal-dashboard />
    </div>
    
    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column - Primary Actions -->
        <div class="lg:col-span-2 space-y-6">

            
            <!-- Performance Overview -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-xl font-semibold text-orange-600 mb-4">Performance Overview</h2>
                <livewire:performance-analytics />
            </div>
        </div>
        
        <!-- Right Column - Quick Actions & Summary -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-xl font-semibold text-orange-600 mb-4">Quick Actions</h2>
                <livewire:quick-actions />
            </div>
        </div>
    </div>
</div>
@endsection