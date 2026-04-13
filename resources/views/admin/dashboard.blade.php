@extends('layouts.app')

@section('title', 'Admin Dashboard - Base0')

@section('content')
<div class="min-h-screen bg-gray-950 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-bold text-white">Admin Dashboard</h1>
            <a href="{{ route('logout') }}" class="btn btn-secondary" onclick="document.getElementById('logout-form').submit(); return false;">Logout</a>
            <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
        </div>

        <!-- Stats -->
        <div class="grid md:grid-cols-3 gap-6 mb-12">
            <div class="card">
                <h3 class="text-gray-400 text-sm font-medium mb-2">Total Members</h3>
                <p class="text-4xl font-bold text-blue-400">{{ $stats['total_members'] }}</p>
            </div>
            <div class="card">
                <h3 class="text-gray-400 text-sm font-medium mb-2">Total Projects</h3>
                <p class="text-4xl font-bold text-purple-400">{{ $stats['total_projects'] }}</p>
            </div>
            <div class="card">
                <h3 class="text-gray-400 text-sm font-medium mb-2">Contact Messages</h3>
                <p class="text-4xl font-bold text-green-400">{{ $stats['total_messages'] }}</p>
            </div>
        </div>

        <!-- Admin Links -->
        <div class="grid md:grid-cols-2 gap-6 mb-12">
            <a href="{{ route('admin.members.index') }}" class="card hover:border-blue-500 transition">
                <h3 class="text-xl font-bold text-white mb-2">Manage Members</h3>
                <p class="text-gray-400">Add, edit, or remove team members</p>
            </a>
            <a href="{{ route('admin.projects.index') }}" class="card hover:border-purple-500 transition">
                <h3 class="text-xl font-bold text-white mb-2">Manage Projects</h3>
                <p class="text-gray-400">Add, edit, or remove projects</p>
            </a>
        </div>

        <!-- Recent Messages -->
        <div class="card">
            <h2 class="text-2xl font-bold text-white mb-6">Recent Messages</h2>
            <div class="space-y-4">
                @forelse($messages as $message)
                    <div class="border border-gray-800 rounded-lg p-4">
                        <div class="flex justify-between mb-2">
                            <p class="font-bold text-white">{{ $message->name }}</p>
                            <p class="text-gray-400 text-sm">{{ $message->created_at->format('M d, Y') }}</p>
                        </div>
                        <p class="text-gray-400 text-sm mb-2">{{ $message->email }}</p>
                        <p class="text-gray-300">{{ Str::limit($message->message, 200) }}</p>
                    </div>
                @empty
                    <p class="text-gray-400">No messages yet</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
