<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request)
    {
        $search = trim((string) $request->get('q'));

        $products = Product::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products', 'search'));
    }

    public function create()
    {
        return view('admin.products.form', ['product' => new Product()]);
    }

    public function store(ProductRequest $request)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');
        $data['image'] = $this->storeImage($request, 'image', 'products');

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        return view('admin.crud.show', [
            'title' => $product->name,
            'resource' => 'products',
            'model' => $product,
            'image' => $product->image_url,
            'fields' => [
                'Slug' => $product->slug,
                'Price' => number_format((float) $product->price, 2),
                'Status' => $product->status ? 'Active' : 'Inactive',
                'Short description' => $product->short_description,
                'Full description' => $product->full_description,
                'Features' => implode(', ', $product->features_list),
                'Created' => optional($product->created_at)->format('M j, Y H:i'),
                'Updated' => optional($product->updated_at)->format('M j, Y H:i'),
            ],
        ]);
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');
        $data['image'] = $this->storeImage($request, 'image', 'products', $product->image);

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $this->deleteImage($product->image);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }
}
