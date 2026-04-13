@extends('layouts.app')

@section('title', 'Edit Member - Base0')

@section('content')
<div class="min-h-screen bg-gray-950 py-8">
    <div class="max-w-2xl mx-auto px-4">
        <h1 class="text-4xl font-bold text-white mb-8">Edit Member</h1>

        <form action="{{ route('admin.members.update', $member) }}" method="POST" class="card space-y-6">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Name *</label>
                <input type="text" name="name" required class="input" value="{{ old('name', $member->name) }}">
                @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Role *</label>
                <input type="text" name="role" required class="input" value="{{ old('role', $member->role) }}">
                @error('role')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Tagline *</label>
                <input type="text" name="tagline" required class="input" value="{{ old('tagline', $member->tagline) }}">
                @error('tagline')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Bio *</label>
                <textarea name="bio" required rows="6" class="input">{{ old('bio', $member->bio) }}</textarea>
                @error('bio')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Profile Image URL</label>
                <input type="url" name="profile_image" class="input" value="{{ old('profile_image', $member->profile_image) }}">
                @error('profile_image')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" class="btn btn-primary">Update Member</button>
                <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
