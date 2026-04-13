<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::all();

        return view('admin.members.index', ['members' => $members]);
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'tagline' => 'required|string|max:255',
            'bio' => 'required|string',
            'profile_image' => 'nullable|url',
        ]);

        $validated['slug'] = str(strtolower($validated['name']))->slug();

        Member::create($validated);

        return redirect()->route('admin.members.index')->with('success', 'Member created successfully!');
    }

    public function edit(Member $member)
    {
        return view('admin.members.edit', ['member' => $member]);
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'tagline' => 'required|string|max:255',
            'bio' => 'required|string',
            'profile_image' => 'nullable|url',
        ]);

        $validated['slug'] = str(strtolower($validated['name']))->slug();

        $member->update($validated);

        return redirect()->route('admin.members.index')->with('success', 'Member updated successfully!');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('admin.members.index')->with('success', 'Member deleted successfully!');
    }
}
