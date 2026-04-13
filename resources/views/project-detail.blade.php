@extends('layouts.app')

@section('title', $project->title . ' - Base0')

@section('content')
<section class="min-h-screen bg-gray-950 py-20 px-4">
    <div class="max-w-4xl mx-auto">
        <a href="{{ route('home') }}" class="text-blue-400 hover:text-blue-300 mb-8 inline-block">← Back</a>
        
        <h1 class="text-5xl font-bold text-white mb-4">{{ $project->title }}</h1>
        
        @if($project->member)
            <p class="text-gray-400 mb-8">
                By <a href="{{ route('member.show', $project->member->slug) }}" class="text-blue-400 hover:text-blue-300">{{ $project->member->name }}</a>
            </p>
        @endif

        <div class="card mb-12">
            <h2 class="text-2xl font-bold text-white mb-4">Overview</h2>
            <p class="text-gray-300 leading-relaxed">{{ $project->short_description }}</p>
        </div>

        <div class="card mb-12">
            <h2 class="text-2xl font-bold text-white mb-4">Full Description</h2>
            <p class="text-gray-300 leading-relaxed whitespace-pre-line">{{ $project->full_description }}</p>
        </div>

        <div class="card">
            <h2 class="text-2xl font-bold text-white mb-4">Tech Stack</h2>
            <div class="flex flex-wrap gap-3">
                @foreach($project->tech_stack as $tech)
                    <span class="bg-blue-600/20 text-blue-300 px-4 py-2 rounded-lg font-medium">{{ $tech }}</span>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
