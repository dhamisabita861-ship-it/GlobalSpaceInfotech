<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsletterRequest;
use App\Models\NewsletterSubscriber;

class NewsletterController extends Controller
{
    public function store(NewsletterRequest $request)
    {
        NewsletterSubscriber::create([
            'email' => $request->validated('email'),
            'status' => true,
        ]);

        return back()->with('success', 'You are subscribed to the GlobalSpaceInfotech newsletter.');
    }
}
