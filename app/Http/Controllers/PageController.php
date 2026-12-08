<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Feedback;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;

class PageController extends Controller
{
    public function about()
    {
        $team = TeamMember::active()->take(6)->get();
        $testimonials = Feedback::approved()->latest()->take(3)->get();

        $stats = [
            'projects' => Project::active()->count(),
            'clients' => Customer::active()->count(),
            'services' => Service::active()->count(),
            'team' => TeamMember::active()->count(),
        ];

        return view('about', compact('team', 'testimonials', 'stats'));
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function terms()
    {
        return view('pages.terms');
    }
}
