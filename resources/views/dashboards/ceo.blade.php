@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-orange-600">mNotify Executive Dashboard</h1>
        <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}! Strategic oversight of organizational performance.</p>
    </div>

    <!-- Alert Banner -->
    <div class="mb-6">
        <livewire:alert-banner />
    </div>
    
    <livewire:appraisal-dashboard />
    
    <!-- CEO-specific analytics -->
    <div class="mt-8 bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold text-orange-600 mb-4">Company Overview</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-blue-50 p-4 rounded-lg">
                <h3 class="font-semibold text-blue-900">Total Employees</h3>
                <p class="text-2xl font-bold text-blue-600">{{ \App\Models\User::where('role', 'employee')->count() }}</p>
            </div>
            <div class="bg-green-50 p-4 rounded-lg">
                <h3 class="font-semibold text-green-900">Completed Appraisals</h3>
                <p class="text-2xl font-bold text-green-600">{{ \App\Models\Appraisal::where('status', 'completed')->count() }}</p>
            </div>
            <div class="bg-purple-50 p-4 rounded-lg">
                <h3 class="font-semibold text-purple-900">Awaiting CEO Approval</h3>
                <p class="text-2xl font-bold text-purple-600">{{ \App\Models\Appraisal::where('status', 'hr_review')->count() }}</p>
            </div>
            <div class="bg-orange-50 p-4 rounded-lg">
                <h3 class="font-semibold text-orange-900">In Progress</h3>
                <p class="text-2xl font-bold text-orange-600">{{ \App\Models\Appraisal::whereIn('status', ['submitted', 'manager_review'])->count() }}</p>
            </div>
        </div>
        
        <!-- Detailed Breakdown -->
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-gray-50 p-3 rounded-lg">
                <h4 class="font-medium text-gray-700">Pending Manager Review</h4>
                <p class="text-lg font-bold text-gray-600">{{ \App\Models\Appraisal::where('status', 'submitted')->count() }}</p>
            </div>
            <div class="bg-gray-50 p-3 rounded-lg">
                <h4 class="font-medium text-gray-700">Pending HR Review</h4>
                <p class="text-lg font-bold text-gray-600">{{ \App\Models\Appraisal::where('status', 'manager_review')->count() }}</p>
            </div>
            <div class="bg-gray-50 p-3 rounded-lg">
                <h4 class="font-medium text-gray-700">Draft Appraisals</h4>
                <p class="text-lg font-bold text-gray-600">{{ \App\Models\Appraisal::where('status', 'draft')->count() }}</p>
            </div>
        </div>
    </div>
</div>
@endsection