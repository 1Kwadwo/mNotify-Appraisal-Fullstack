@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-orange-600">mNotify HR Dashboard</h1>
        <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}! Empowering our people for success.</p>
    </div>

    <!-- Alert Banner -->
    <div class="mb-6">
        <livewire:alert-banner />
    </div>
    
    <livewire:h-r-dashboard :tab="$tab ?? 'analytics'" />
</div>
@endsection