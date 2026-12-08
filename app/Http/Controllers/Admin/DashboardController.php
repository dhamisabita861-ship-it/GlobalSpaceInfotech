<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\Feedback;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            ['label' => 'Total Users', 'value' => User::count(), 'icon' => 'bi-people', 'route' => route('admin.users.index')],
            ['label' => 'Services', 'value' => Service::count(), 'icon' => 'bi-gear', 'route' => route('admin.services.index')],
            ['label' => 'Products', 'value' => Product::count(), 'icon' => 'bi-box-seam', 'route' => route('admin.products.index')],
            ['label' => 'Projects', 'value' => Project::count(), 'icon' => 'bi-kanban', 'route' => route('admin.projects.index')],
            ['label' => 'Customers', 'value' => Customer::count(), 'icon' => 'bi-buildings', 'route' => route('admin.customers.index')],
            ['label' => 'Team Members', 'value' => TeamMember::count(), 'icon' => 'bi-person-badge', 'route' => route('admin.team.index')],
            ['label' => 'Blog Posts', 'value' => BlogPost::count(), 'icon' => 'bi-journal-text', 'route' => route('admin.blog-posts.index')],
            ['label' => 'Contact Messages', 'value' => ContactMessage::count(), 'icon' => 'bi-envelope', 'route' => route('admin.messages.index')],
            ['label' => 'Feedback', 'value' => Feedback::count(), 'icon' => 'bi-star', 'route' => route('admin.feedback.index')],
            ['label' => 'Subscribers', 'value' => NewsletterSubscriber::count(), 'icon' => 'bi-send', 'route' => route('admin.newsletter.index')],
        ];

        $recentMessages = ContactMessage::latest()->take(5)->get();
        $recentFeedback = Feedback::latest()->take(5)->get();
        $recentUsers = User::latest()->take(5)->get();
        $recentPosts = BlogPost::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats', 'recentMessages', 'recentFeedback', 'recentUsers', 'recentPosts'
        ));
    }
}
