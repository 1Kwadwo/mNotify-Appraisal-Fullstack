@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">My Appraisals</h1>

    @if($appraisals->isEmpty())
        <p class="text-gray-500">You have no appraisals at the moment.</p>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($appraisals as $appraisal)
                <div class="bg-white shadow-md rounded-lg p-4 border border-gray-200">
                    <h2 class="text-lg font-semibold mb-2">Appraisal ID: {{ $appraisal->id }}</h2>
                    <p><strong>Status:</strong> 
                        <span class="px-2 py-1 rounded 
                            @if($appraisal->status === 'draft') bg-yellow-100 text-yellow-800 
                            @elseif($appraisal->status === 'submitted') bg-blue-100 text-blue-800 
                            @elseif($appraisal->status === 'manager_review') bg-purple-100 text-purple-800 
                            @elseif($appraisal->status === 'hr_review') bg-indigo-100 text-indigo-800 
                            @elseif($appraisal->status === 'completed') bg-green-100 text-green-800 
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($appraisal->status) }}
                        </span>
                    </p>
                    <p class="mt-2"><strong>Created:</strong> {{ $appraisal->created_at->format('M d, Y') }}</p>

                    <div class="mt-4 flex space-x-2">
                        <a href="{{ route('appraisals.show', $appraisal->id) }}" 
                           class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">View</a>

                        @if(auth()->user()->role === 'employee' && $appraisal->status === 'draft')
                            <form action="{{ route('appraisals.submit', $appraisal->id) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                    class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">
                                    Submit
                                </button>
                            </form>
                        @endif

                        @if(auth()->user()->role === 'manager' && $appraisal->status === 'submitted')
                            <form method="POST" action="{{ route('appraisals.managerApprove', $appraisal->id) }}">
                                @csrf
                                <button type="submit" 
                                    class="bg-purple-500 hover:bg-purple-600 text-white px-3 py-1 rounded">
                                    Approve
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection