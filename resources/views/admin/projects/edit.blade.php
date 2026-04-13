@extends('layouts.app')

@section('title', 'Edit Project - Base0')

@section('content')
<div class="min-h-screen bg-gray-950 py-8">
    <div class="max-w-2xl mx-auto px-4">
        <h1 class="text-4xl font-bold text-white mb-8">Edit Project</h1>

        <form action="{{ route('admin.projects.update', $project) }}" method="POST" class="card space-y-6">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Title *</label>
                <input type="text" name="title" required class="input" value="{{ old('title', $project->title) }}">
                @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Short Description *</label>
                <input type="text" name="short_description" required class="input" value="{{ old('short_description', $project->short_description) }}">
                @error('short_description')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Full Description *</label>
                <textarea name="full_description" required rows="6" class="input">{{ old('full_description', $project->full_description) }}</textarea>
                @error('full_description')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Tech Stack * (comma-separated)</label>
                <input type="text" name="tech_stack" required class="input" value="{{ old('tech_stack', implode(', ', $project->tech_stack)) }}">
                @error('tech_stack')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Assign to Member (optional)</label>
                <select name="member_id" class="input">
                    <option value="">-- No Member --</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}" {{ old('member_id', $project->member_id) == $member->id ? 'selected' : '' }}>
                            {{ $member->name }}
                        </option>
                    @endforeach
                </select>
                @error('member_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" class="btn btn-primary">Update Project</button>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
