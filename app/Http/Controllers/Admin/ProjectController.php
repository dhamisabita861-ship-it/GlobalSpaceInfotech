<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectRequest;
use App\Models\Customer;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request)
    {
        $search = trim((string) $request->get('q'));

        $projects = Project::with('customer')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('technologies', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.projects.index', compact('projects', 'search'));
    }

    public function create()
    {
        return view('admin.projects.form', [
            'project' => new Project(),
            'customers' => Customer::orderBy('company_name')->get(),
        ]);
    }

    public function store(ProjectRequest $request)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');
        $data['image'] = $this->storeImage($request, 'image', 'projects');

        Project::create($data);

        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        return view('admin.crud.show', [
            'title' => $project->name,
            'resource' => 'projects',
            'model' => $project,
            'image' => $project->image_url,
            'fields' => [
                'Slug' => $project->slug,
                'Category' => $project->category,
                'Customer' => optional($project->customer)->company_name,
                'Technologies' => implode(', ', $project->technologies_list),
                'Project URL' => $project->project_url,
                'Completion date' => optional($project->completion_date)->format('M j, Y'),
                'Status' => $project->status ? 'Active' : 'Inactive',
                'Description' => $project->description,
                'Created' => optional($project->created_at)->format('M j, Y H:i'),
                'Updated' => optional($project->updated_at)->format('M j, Y H:i'),
            ],
        ]);
    }

    public function edit(Project $project)
    {
        return view('admin.projects.form', [
            'project' => $project,
            'customers' => Customer::orderBy('company_name')->get(),
        ]);
    }

    public function update(ProjectRequest $request, Project $project)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');
        $data['image'] = $this->storeImage($request, 'image', 'projects', $project->image);

        $project->update($data);

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $this->deleteImage($project->image);
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted.');
    }
}
