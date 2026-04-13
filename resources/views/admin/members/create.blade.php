@extends('layouts.app')

@section('title', 'Add Member - Base0')

@section('content')
<div class="min-h-screen bg-gray-950 py-8">
    <div class="max-w-2xl mx-auto px-4">
        <h1 class="text-4xl font-bold text-white mb-8">Add New Member</h1>

        <form action="{{ route('admin.members.store') }}" method="POST" class="card space-y-6">
            @csrf
            
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Name *</label>
                <input type="text" name="name" required class="input" value="{{ old('name') }}">
                @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Role *</label>
                <input type="text" name="role" required class="input" placeholder="e.g. Full Stack Developer" value="{{ old('role') }}">
                @error('role')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Tagline *</label>
                <input type="text" name="tagline" required class="input" placeholder="Short description" value="{{ old('tagline') }}">
                @error('tagline')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Bio *</label>
                <textarea name="bio" required rows="6" class="input" placeholder="Full biography...">{{ old('bio') }}</textarea>
                @error('bio')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Profile Image URL</label>
                <input type="url" name="profile_image" class="input" placeholder="https://i.pravatar.cc/150?u=..." value="{{ old('profile_image') }}">
                @error('profile_image')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" class="btn btn-primary">Create Member</button>
                <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
