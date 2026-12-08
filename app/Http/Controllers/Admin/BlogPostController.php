<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogPostRequest;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogPostController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request)
    {
        $search = trim((string) $request->get('q'));

        $posts = BlogPost::with('category')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($builder) use ($search) {
                    $builder->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.blog-posts.index', compact('posts', 'search'));
    }

    public function create()
    {
        return view('admin.blog-posts.form', [
            'post' => new BlogPost(),
            'categories' => BlogCategory::orderBy('name')->get(),
        ]);
    }

    public function store(BlogPostRequest $request)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');
        $data['featured_image'] = $this->storeImage($request, 'featured_image', 'blog');
        $data['published_at'] = ($data['published_at'] ?? null) ?: now();

        BlogPost::create($data);

        return redirect()->route('admin.blog-posts.index')->with('success', 'Blog post created successfully.');
    }

    public function show(BlogPost $blogPost)
    {
        return view('admin.crud.show', [
            'title' => $blogPost->title,
            'resource' => 'blog-posts',
            'model' => $blogPost,
            'image' => $blogPost->featured_image_url,
            'fields' => [
                'Slug' => $blogPost->slug,
                'Category' => optional($blogPost->category)->name,
                'Author' => $blogPost->author,
                'Status' => $blogPost->status ? 'Published' : 'Draft',
                'Published at' => optional($blogPost->published_at)->format('M j, Y H:i'),
                'Excerpt' => $blogPost->excerpt,
                'Content' => $blogPost->content,
                'Created' => optional($blogPost->created_at)->format('M j, Y H:i'),
                'Updated' => optional($blogPost->updated_at)->format('M j, Y H:i'),
            ],
        ]);
    }

    public function edit(BlogPost $blogPost)
    {
        return view('admin.blog-posts.form', [
            'post' => $blogPost,
            'categories' => BlogCategory::orderBy('name')->get(),
        ]);
    }

    public function update(BlogPostRequest $request, BlogPost $blogPost)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');
        $data['featured_image'] = $this->storeImage($request, 'featured_image', 'blog', $blogPost->featured_image);
        $data['published_at'] = ($data['published_at'] ?? null) ?: $blogPost->published_at;

        $blogPost->update($data);

        return redirect()->route('admin.blog-posts.index')->with('success', 'Blog post updated successfully.');
    }

    public function destroy(BlogPost $blogPost)
    {
        $this->deleteImage($blogPost->featured_image);
        $blogPost->delete();

        return redirect()->route('admin.blog-posts.index')->with('success', 'Blog post deleted.');
    }
}
