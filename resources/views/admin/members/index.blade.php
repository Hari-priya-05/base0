@extends('layouts.app')

@section('title', 'Manage Members - Base0')

@section('content')
<div class="min-h-screen bg-gray-950 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-bold text-white">Manage Members</h1>
            <a href="{{ route('admin.members.create') }}" class="btn btn-primary">+ New Member</a>
        </div>

        <div class="card overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-800">
                        <th class="text-left py-4 px-4 text-gray-400 font-medium">Name</th>
                        <th class="text-left py-4 px-4 text-gray-400 font-medium">Role</th>
                        <th class="text-left py-4 px-4 text-gray-400 font-medium">Tagline</th>
                        <th class="text-left py-4 px-4 text-gray-400 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($members as $member)
                        <tr class="border-b border-gray-800 hover:bg-gray-800/50">
                            <td class="py-4 px-4 text-white">{{ $member->name }}</td>
                            <td class="py-4 px-4 text-gray-400">{{ $member->role }}</td>
                            <td class="py-4 px-4 text-gray-400">{{ Str::limit($member->tagline, 40) }}</td>
                            <td class="py-4 px-4">
                                <a href="{{ route('admin.members.edit', $member) }}" class="text-blue-400 hover:text-blue-300 mr-4">Edit</a>
                                <form method="POST" action="{{ route('admin.members.destroy', $member) }}" class="inline" onsubmit="return confirm('Are you sure?')">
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
