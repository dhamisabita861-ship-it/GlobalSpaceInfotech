<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::active()->with('customer')->latest()->get();
        $categories = Project::active()->whereNotNull('category')->distinct()->pluck('category')->sort()->values();

        return view('projects.index', compact('projects', 'categories'));
    }

    public function show(Project $project)
    {
        abort_unless($project->status, 404);

        $related = Project::active()
            ->where('id', '!=', $project->id)
            ->when($project->category, fn ($query) => $query->where('category', $project->category))
            ->take(3)
            ->get();

        return view('projects.show', compact('project', 'related'));
    }
}
