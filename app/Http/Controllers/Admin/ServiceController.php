<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request)
    {
        $search = trim((string) $request->get('q'));

        $services = Service::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($builder) use ($search) {
                    $builder->where('title', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.services.index', compact('services', 'search'));
    }

    public function create()
    {
        return view('admin.services.form', ['service' => new Service()]);
    }

    public function store(ServiceRequest $request)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');
        $data['image'] = $this->storeImage($request, 'image', 'services');

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    public function show(Service $service)
    {
        return view('admin.crud.show', [
            'title' => $service->title,
            'resource' => 'services',
            'model' => $service,
            'image' => $service->image_url,
            'fields' => [
                'Slug' => $service->slug,
                'Icon' => $service->icon,
                'Status' => $service->status ? 'Active' : 'Inactive',
                'Short description' => $service->short_description,
                'Full description' => $service->full_description,
                'Features' => implode(', ', $service->features_list),
                'Created' => optional($service->created_at)->format('M j, Y H:i'),
                'Updated' => optional($service->updated_at)->format('M j, Y H:i'),
            ],
        ]);
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(ServiceRequest $request, Service $service)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');
        $data['image'] = $this->storeImage($request, 'image', 'services', $service->image);

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        $this->deleteImage($service->image);
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service deleted.');
    }
}
