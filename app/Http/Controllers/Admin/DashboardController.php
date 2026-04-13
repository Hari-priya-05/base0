<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Member;
use App\Models\Project;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_members' => Member::count(),
            'total_projects' => Project::count(),
            'total_messages' => Contact::count(),
        ];

        $messages = Contact::latest()->take(5)->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'messages' => $messages,
        ]);
    }
}
