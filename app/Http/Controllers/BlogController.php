<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::published()->with('category')->latest('published_at');

        if ($search = trim((string) $request->get('q'))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($category = $request->get('category')) {
            $query->whereHas('category', function ($builder) use ($category) {
                $builder->where('slug', $category);
            });
        }

        $posts = $query->paginate(6)->withQueryString();
        $categories = BlogCategory::active()->withCount(['posts' => function ($query) {
            $query->published();
        }])->orderBy('name')->get();

        return view('blog.index', compact('posts', 'categories', 'search', 'category'));
    }

    public function show(BlogPost $post)
    {
        abort_unless($post->status && $post->published_at && $post->published_at->isPast(), 404);

        $post->load('category');

        $related = BlogPost::published()
            ->with('category')
            ->where('id', '!=', $post->id)
            ->when($post->blog_category_id, fn ($query) => $query->where('blog_category_id', $post->blog_category_id))
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('blog.show', compact('post', 'related'));
    }
}
