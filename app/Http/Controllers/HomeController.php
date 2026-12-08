<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Customer;
use App\Models\Feedback;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::active()->latest()->take(6)->get();
        $products = Product::active()->latest()->take(6)->get();
        $projects = Project::active()->with('customer')->latest()->take(6)->get();
        $customers = Customer::active()->take(8)->get();
        $testimonials = Feedback::approved()->latest()->take(3)->get();
        $posts = BlogPost::published()->with('category')->latest('published_at')->take(3)->get();
        $team = TeamMember::active()->take(4)->get();

        $stats = [
            'projects' => Project::active()->count(),
            'clients' => Customer::active()->count(),
            'services' => Service::active()->count(),
            'team' => TeamMember::active()->count(),
        ];

        return view('home', compact(
            'services', 'products', 'projects', 'customers', 'testimonials', 'posts', 'team', 'stats'
        ));
    }
}
