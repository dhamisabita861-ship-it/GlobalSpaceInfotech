<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterSubscriberController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('q'));

        $subscribers = NewsletterSubscriber::query()
            ->when($search, fn ($query) => $query->where('email', 'like', "%{$search}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.newsletter.index', compact('subscribers', 'search'));
    }

    public function show(NewsletterSubscriber $subscriber)
    {
        return view('admin.crud.show', [
            'title' => $subscriber->email,
            'resource' => 'newsletter',
            'model' => $subscriber,
            'image' => null,
            'fields' => [
                'Email' => $subscriber->email,
                'Status' => $subscriber->status ? 'Subscribed' : 'Unsubscribed',
                'Subscribed at' => optional($subscriber->created_at)->format('M j, Y H:i'),
                'Updated' => optional($subscriber->updated_at)->format('M j, Y H:i'),
            ],
            'show_edit' => false,
        ]);
    }

    public function toggle(NewsletterSubscriber $subscriber)
    {
        $subscriber->update(['status' => ! $subscriber->status]);

        return back()->with('success', 'Subscriber status updated.');
    }

    public function destroy(NewsletterSubscriber $subscriber)
    {
        $subscriber->delete();

        return redirect()->route('admin.newsletter.index')->with('success', 'Subscriber removed.');
    }
}
