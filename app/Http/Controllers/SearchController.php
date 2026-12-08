<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('q'));
        $results = [
            'services' => collect(),
            'products' => collect(),
            'projects' => collect(),
            'posts' => collect(),
        ];

        if ($search !== '') {
            $results['services'] = Service::active()
                ->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%")
                        ->orWhere('full_description', 'like', "%{$search}%");
                })->take(10)->get();

            $results['products'] = Product::active()
                ->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%")
                        ->orWhere('full_description', 'like', "%{$search}%");
                })->take(10)->get();

            $results['projects'] = Project::active()->with('customer')
                ->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('technologies', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                })->take(10)->get();

            $results['posts'] = BlogPost::published()->with('category')
                ->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                })->take(10)->get();
        }

        $total = collect($results)->sum(fn ($items) => $items->count());

        return view('search.index', compact('search', 'results', 'total'));
    }
}
