@extends('layouts.app')

@section('title', $member->name . ' - Base0')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-gray-950 via-blue-950 to-gray-950 py-20 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <a href="{{ route('home') }}" class="text-blue-400 hover:text-blue-300 mb-8 inline-block">← Back</a>
        <img src="{{ $member->profile_image }}" alt="{{ $member->name }}" class="w-32 h-32 rounded-full mx-auto mb-6 border-4 border-blue-500">
        <h1 class="text-5xl font-bold text-white mb-2">{{ $member->name }}</h1>
        <p class="text-2xl text-blue-400 mb-2">{{ $member->role }}</p>
        <p class="text-gray-300 text-lg">{{ $member->tagline }}</p>
    </div>
</section>

<!-- About -->
<section class="bg-gray-950 py-16 px-4">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl font-bold text-white mb-6">About Me</h2>
        <p class="text-gray-300 leading-relaxed whitespace-pre-line">{{ $member->bio }}</p>
    </div>
</section>

<!-- Experience -->
@if($member->internships->count())
<section class="bg-gray-900 py-16 px-4">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl font-bold text-white mb-8">Experience</h2>
        <div class="space-y-6">
            @foreach($member->internships as $internship)
                <div class="card">
                    <h3 class="text-xl font-bold text-white mb-2">{{ $internship->role }}</h3>
                    <p class="text-blue-400 mb-2">{{ $internship->company }}</p>
                    <p class="text-gray-400 mb-3">{{ $internship->duration }}</p>
                    <p class="text-gray-300">{{ $internship->description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Projects -->
@if($member->projects->count())
<section class="bg-gray-950 py-16 px-4">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl font-bold text-white mb-8">Projects</h2>
        <div class="space-y-6">
            @foreach($member->projects as $project)
                <a href="{{ route('project.show', $project->slug) }}" class="card hover:border-blue-500 transition">
                    <h3 class="text-xl font-bold text-white mb-2 hover:text-blue-400 transition">{{ $project->title }}</h3>
                    <p class="text-gray-400 mb-3">{{ $project->short_description }}</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($project->tech_stack as $tech)
                            <span class="text-xs bg-blue-600/20 text-blue-300 px-2 py-1 rounded">{{ $tech }}</span>
                        @endforeach
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Social Links -->
@if($member->socialLink)
<section class="bg-gray-900 py-16 px-4">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl font-bold text-white mb-8">Connect With Me</h2>
        <div class="flex gap-6 justify-center">
            @if($member->socialLink->github)
                <a href="{{ $member->socialLink->github }}" target="_blank" class="btn btn-secondary">
                    GitHub
                </a>
            @endif
            @if($member->socialLink->linkedin)
                <a href="{{ $member->socialLink->linkedin }}" target="_blank" class="btn btn-secondary">
                    LinkedIn
                </a>
            @endif
            @if($member->socialLink->email)
                <a href="mailto:{{ $member->socialLink->email }}" class="btn btn-secondary">
                    Email
                </a>
            @endif
        </div>
    </div>
</section>
@endif
@endsection
