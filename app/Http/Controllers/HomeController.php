<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Project;

class HomeController extends Controller
{
    public function index()
    {
        $members = Member::all();
        $projects = Project::all();

        return view('home', [
            'members' => $members,
            'projects' => $projects,
        ]);
    }
}
