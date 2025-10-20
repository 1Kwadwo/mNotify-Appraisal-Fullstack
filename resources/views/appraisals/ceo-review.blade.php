@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4">
    <livewire:c-e-o-review-form :appraisal-id="$id" />
</div>
@endsection