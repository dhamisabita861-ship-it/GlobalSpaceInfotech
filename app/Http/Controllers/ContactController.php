<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }

    public function store(ContactRequest $request)
    {
        ContactMessage::create($request->validated() + ['status' => 'new']);

        return back()->with('success', 'Thank you! Your message has been received. We will reply shortly.');
    }
}
