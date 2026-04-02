<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->withCount('files');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:products',
            'short_description' => 'required|string|max:500',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'download_limit' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'cover_image' => 'nullable|image|max:2048',
            'preview_image' => 'nullable|image|max:5120',
            'included_files' => 'nullable|string',
        ]);

        $validated['download_limit'] = $validated['download_limit'] ?? 999;
        $validated['is_active'] = $request->has('is_active');
        $validated['is_featured'] = $request->has('is_featured');

        if (!empty($validated['included_files'])) {
            $validated['included_files'] = array_filter(array_map('trim', explode("\n", str_replace(',', "\n", $validated['included_files']))));
        }
        else {
            $validated['included_files'] = [];
        }

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('products/covers', 'public');
        }
        if ($request->hasFile('preview_image')) {
            $validated['preview_image'] = $request->file('preview_image')->store('products/previews', 'public');
        }

        $product = Product::create($validated);

        // Handle file uploads (template files)
        if ($request->hasFile('product_files')) {
            foreach ($request->file('product_files') as $file) {
                $path = $file->store('products/files', 'local'); // store in private disk
                $product->files()->create([
                    'name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getClientOriginalExtension(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->get();
        $product->load('files');
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => ['required', 'string', 'max:255', Rule::unique('products')->ignore($product->id)],
            'short_description' => 'required|string|max:500',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'download_limit' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'cover_image' => 'nullable|image|max:2048',
            'preview_image' => 'nullable|image|max:5120',
            'included_files' => 'nullable|string',
        ]);

        $validated['download_limit'] = $validated['download_limit'] ?? 999;
        $validated['is_active'] = $request->has('is_active');
        $validated['is_featured'] = $request->has('is_featured');

        if (!empty($validated['included_files'])) {
            $validated['included_files'] = array_filter(array_map('trim', explode("\n", str_replace(',', "\n", $validated['included_files']))));
        }
        else {
            $validated['included_files'] = [];
        }

        if ($request->hasFile('cover_image')) {
            if ($product->cover_image)
                Storage::disk('public')->delete($product->cover_image);
            $validated['cover_image'] = $request->file('cover_image')->store('products/covers', 'public');
        }
        if ($request->hasFile('preview_image')) {
            if ($product->preview_image)
                Storage::disk('public')->delete($product->preview_image);
            $validated['preview_image'] = $request->file('preview_image')->store('products/previews', 'public');
        }

        $product->update($validated);

        if ($request->hasFile('product_files')) {
            foreach ($request->file('product_files') as $file) {
                $path = $file->store('products/files', 'local');
                $product->files()->create([
                    'name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getClientOriginalExtension(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete(); // Soft delete
        return redirect()->route('admin.products.index')->with('success', 'Produk dihapus (Soft Delete).');
    }

    public function destroyFile(Product $product, $fileId)
    {
        $file = $product->files()->findOrFail($fileId);
        Storage::disk('local')->delete($file->file_path);
        $file->delete();
        return back()->with('success', 'File template berhasil dihapus.');
    }
}
