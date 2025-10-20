@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 bg-white shadow-md rounded">
    <h2 class="text-2xl font-bold mb-4">Create New Appraisal</h2>

    {{-- Mount the Livewire component --}}
    @livewire('employee-appraisal-form')
</div>
@endsection