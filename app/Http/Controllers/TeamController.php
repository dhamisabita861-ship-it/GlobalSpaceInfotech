<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;

class TeamController extends Controller
{
    public function index()
    {
        $team = TeamMember::active()->orderBy('name')->paginate(12);

        return view('team.index', compact('team'));
    }
}
