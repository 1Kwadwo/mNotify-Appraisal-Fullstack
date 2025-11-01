@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <livewire:employee-goal-form :template-id="$templateId" />
</div>
@endsection