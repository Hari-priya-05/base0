@extends('layouts.app')

@section('title', 'Manage Projects - Base0')

@section('content')
<div class="min-h-screen bg-gray-950 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-bold text-white">Manage Projects</h1>
            <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">+ New Project</a>
        </div>

        <div class="card overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-800">
                        <th class="text-left py-4 px-4 text-gray-400 font-medium">Title</th>
                        <th class="text-left py-4 px-4 text-gray-400 font-medium">Member</th>
                        <th class="text-left py-4 px-4 text-gray-400 font-medium">Tech Stack</th>
                        <th class="text-left py-4 px-4 text-gray-400 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($projects as $project)
                        <tr class="border-b border-gray-800 hover:bg-gray-800/50">
                            <td class="py-4 px-4 text-white">{{ $project->title }}</td>
                            <td class="py-4 px-4 text-gray-400">{{ $project->member->name ?? 'Unassigned' }}</td>
                            <td class="py-4 px-4 text-gray-400">{{ implode(', ', $project->tech_stack) }}</td>
                            <td class="py-4 px-4">
                                <a href="{{ route('admin.projects.edit', $project) }}" class="text-blue-400 hover:text-blue-300 mr-4">Edit</a>
                                <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" class="inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-8">
            <a href="{{ route('admin.dashboard') }}" class="text-blue-400 hover:text-blue-300">← Back to Dashboard</a>
        </div>
    </div>
</div>
@endsection
