<?php

namespace App\Http\Controllers;

use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::active()->orderBy('title')->paginate(9);

        return view('services.index', compact('services'));
    }

    public function show(Service $service)
    {
        abort_unless($service->status, 404);

        $related = Service::active()
            ->where('id', '!=', $service->id)
            ->orderBy('title')
            ->take(3)
            ->get();

        return view('services.show', compact('service', 'related'));
    }
}
