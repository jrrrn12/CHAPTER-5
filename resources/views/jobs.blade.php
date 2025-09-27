@extends('layouts.app')

@section('title', 'Job Listings')
@section('heading', 'Available Jobs')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Job Listings</h1>

    <div class="space-y-4">
        @foreach ($jobs as $job)
            <div class="p-4 border rounded-lg shadow">
                <h2 class="text-xl font-semibold">{{ $job->title }}</h2>
                <p class="text-gray-600">Employer: {{ $job->employer->name }}</p>
                <p class="text-gray-800">Salary: ₱{{ number_format($job->salary, 2) }}</p>

                <div class="mt-2">
                    @foreach ($job->tags as $tag)
                        <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-sm">{{ $tag->name }}</span>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $jobs->links() }}
    </div>
@endsection
