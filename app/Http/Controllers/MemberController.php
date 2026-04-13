<?php

namespace App\Http\Controllers;

use App\Models\Member;

class MemberController extends Controller
{
    public function show(Member $member)
    {
        $member->load('projects', 'internships', 'socialLink');

        return view('member-portfolio', ['member' => $member]);
    }
}
