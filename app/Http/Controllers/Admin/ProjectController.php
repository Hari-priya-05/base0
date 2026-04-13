<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::all();

        return view('admin.projects.index', ['projects' => $projects]);
    }

    public function create()
    {
        $members = Member::all();

        return view('admin.projects.create', ['members' => $members]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string|max:500',
            'full_description' => 'required|string',
            'tech_stack' => 'required|string',
            'member_id' => 'nullable|exists:members,id',
        ]);

        $validated['slug'] = str(strtolower($validated['title']))->slug();
        $validated['tech_stack'] = array_filter(array_map('trim', explode(',', $validated['tech_stack'])));

        Project::create($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully!');
    }

    public function edit(Project $project)
    {
        $members = Member::all();

        return view('admin.projects.edit', ['project' => $project, 'members' => $members]);
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string|max:500',
            'full_description' => 'required|string',
            'tech_stack' => 'required|string',
            'member_id' => 'nullable|exists:members,id',
        ]);

        $validated['slug'] = str(strtolower($validated['title']))->slug();
        $validated['tech_stack'] = array_filter(array_map('trim', explode(',', $validated['tech_stack'])));

        $project->update($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully!');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully!');
    }
}
