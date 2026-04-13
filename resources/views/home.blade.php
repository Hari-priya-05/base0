@extends('layouts.app')

@section('title', 'Base0 - Team Engineering Platform')

@section('content')
<!-- Hero Section -->
<section class="min-h-screen bg-gradient-to-br from-gray-950 via-blue-950 to-gray-950 flex items-center justify-center relative overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-20 left-20 w-72 h-72 bg-blue-600 rounded-full mix-blend-multiply filter blur-3xl"></div>
        <div class="absolute top-40 right-20 w-72 h-72 bg-purple-600 rounded-full mix-blend-multiply filter blur-3xl"></div>
    </div>
    <div class="relative z-10 max-w-4xl mx-auto px-4 text-center">
        <h1 class="text-6xl md:text-7xl font-bold text-white mb-6">We Are Base0</h1>
        <p class="text-xl md:text-2xl text-gray-300 mb-8">Building scalable solutions with Laravel</p>
        <p class="text-gray-400 max-w-2xl mx-auto mb-8">
            A team of talented engineers delivering cutting-edge web applications and enterprise solutions.
        </p>
        <a href="#projects" class="btn btn-primary inline-block">Explore Our Work</a>
    </div>
</section>

<!-- About Section -->
<section class="py-20 px-4 bg-gray-950">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-4xl font-bold text-white mb-8 text-center">About Base0</h2>
        <div class="grid md:grid-cols-2 gap-12">
            <div class="card">
                <h3 class="text-2xl font-bold text-white mb-4">Our Vision</h3>
                <p class="text-gray-300">
                    We envision a world where technology empowers businesses to achieve their full potential through innovative solutions and professional expertise.
                </p>
            </div>
            <div class="card">
                <h3 class="text-2xl font-bold text-white mb-4">Our Mission</h3>
                <p class="text-gray-300">
                    To deliver high-quality, scalable web applications that solve real-world problems and drive business growth for our clients.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section id="projects" class="py-20 px-4 bg-gray-900">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-4xl font-bold text-white mb-12 text-center">Our Projects</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
                <a href="{{ route('project.show', $project->slug) }}" class="card hover:border-blue-500 transition group">
                    <h3 class="text-xl font-bold text-white mb-3 group-hover:text-blue-400 transition">{{ $project->title }}</h3>
                    <p class="text-gray-400 mb-4">{{ Str::limit($project->short_description, 100) }}</p>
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

<!-- Members Section -->
<section id="members" class="py-20 px-4 bg-gray-950">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-4xl font-bold text-white mb-12 text-center">Our Team</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($members as $member)
                <a href="{{ route('member.show', $member->slug) }}" class="text-center group">
                    <div class="card p-0 overflow-hidden hover:border-blue-500 transition mb-4">
                        <img src="{{ $member->profile_image }}" alt="{{ $member->name }}" class="w-full h-48 object-cover group-hover:scale-110 transition duration-300">
                    </div>
                    <h3 class="text-xl font-bold text-white group-hover:text-blue-400 transition">{{ $member->name }}</h3>
                    <p class="text-blue-400 text-sm mb-2">{{ $member->role }}</p>
                    <p class="text-gray-400 text-sm">{{ $member->tagline }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-20 px-4 bg-gray-900">
    <div class="max-w-2xl mx-auto">
        <h2 class="text-4xl font-bold text-white mb-8 text-center">Get In Touch</h2>
        <form action="{{ route('contact.store') }}" method="POST" class="card space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Name</label>
                <input type="text" name="name" required class="input" placeholder="Your name">
                @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                <input type="email" name="email" required class="input" placeholder="your@email.com">
                @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Message</label>
                <textarea name="message" required rows="5" class="input" placeholder="Your message..."></textarea>
                @error('message')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn btn-primary w-full">Send Message</button>
        </form>
    </div>
</section>
@endsection
