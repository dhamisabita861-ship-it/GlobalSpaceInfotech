<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeedbackRequest;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function index()
    {
        $feedback = Feedback::approved()->latest()->paginate(9);
        $averageRating = Feedback::approved()->avg('rating');

        return view('feedback.index', compact('feedback', 'averageRating'));
    }

    public function store(FeedbackRequest $request)
    {
        Feedback::create($request->validated() + ['status' => 'pending']);

        return back()->with('success', 'Thank you for your feedback! It will appear after review.');
    }
}
