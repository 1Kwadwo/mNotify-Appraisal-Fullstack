@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-orange-600">mNotify Manager Dashboard</h1>
        <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}! Lead your team to excellence.</p>
        <p class="text-sm text-orange-600">✨ Enhanced with Managerial Skills Assessment</p>
    </div>

    <!-- Alert Banner -->
    <div class="mb-6">
        <livewire:alert-banner />
    </div>
    
    <!-- Appraisal and Goal Access -->
    <div class="mb-8">
        <livewire:appraisal-dashboard />
    </div>
    
    <!-- Manager-specific Dashboard -->
    <livewire:manager-dashboard />
</div>
@endsection