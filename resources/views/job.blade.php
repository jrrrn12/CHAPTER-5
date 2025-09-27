@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-sm">
        <p class="text-sm text-gray-500">{{ $job->employer->name ?? '—' }}</p>
        <h1 class="font-bold text-2xl mt-1">{{ $job->title }}</h1>

        <p class="mt-4 text-gray-700">{{ $job->description }}</p>

        <div class="mt-4">
            <p class="text-sm">Salary: <strong>{{ number_format($job->salary) }}</strong></p>
            <p class="text-sm text-gray-600">Location: {{ $job->location }}</p>
        </div>

        <div class="mt-4">
            <h4 class="font-semibold text-gray-700">Tags</h4>
            <div class="mt-2">
                @forelse($job->tags as $tag)
                    <span class="inline-block text-xs font-semibold mr-2 mb-1 px-2.5 py-0.5 rounded-full bg-gray-200">
                        {{ $tag->name }}
                    </span>
                @empty
                    <span class="text-xs text-gray-400">No tags</span>
                @endforelse
            </div>
        </div>
    </div>
@endsection
