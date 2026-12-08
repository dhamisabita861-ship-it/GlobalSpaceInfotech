<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogCategoryRequest;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogCategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('q'));

        $categories = BlogCategory::withCount('posts')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.blog-categories.index', compact('categories', 'search'));
    }

    public function create()
    {
        return view('admin.blog-categories.form', ['category' => new BlogCategory()]);
    }

    public function store(BlogCategoryRequest $request)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');

        BlogCategory::create($data);

        return redirect()->route('admin.blog-categories.index')->with('success', 'Category created successfully.');
    }

    public function show(BlogCategory $blogCategory)
    {
        return view('admin.crud.show', [
            'title' => $blogCategory->name,
            'resource' => 'blog-categories',
            'model' => $blogCategory,
            'image' => null,
            'fields' => [
                'Slug' => $blogCategory->slug,
                'Posts' => $blogCategory->posts()->count(),
                'Status' => $blogCategory->status ? 'Active' : 'Inactive',
                'Description' => $blogCategory->description,
                'Created' => optional($blogCategory->created_at)->format('M j, Y H:i'),
                'Updated' => optional($blogCategory->updated_at)->format('M j, Y H:i'),
            ],
        ]);
    }

    public function edit(BlogCategory $blogCategory)
    {
        return view('admin.blog-categories.form', ['category' => $blogCategory]);
    }

    public function update(BlogCategoryRequest $request, BlogCategory $blogCategory)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');

        $blogCategory->update($data);

        return redirect()->route('admin.blog-categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(BlogCategory $blogCategory)
    {
        $blogCategory->delete();

        return redirect()->route('admin.blog-categories.index')->with('success', 'Category deleted.');
    }
}
