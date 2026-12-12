<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * READ: Storefront Catalog with Search, Category Filter, Price Sorting & Pagination.
     */
    public function index(Request $request): View
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $term = trim($request->string('search')->toString());
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")
                    ->orWhereHas('category', fn ($cat) => $cat->where('name', 'like', "%{$term}%"));
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        if ($request->string('stock_status')->toString() === 'in_stock') {
            $query->where('stock', '>', 0);
        } elseif ($request->string('stock_status')->toString() === 'out_of_stock') {
            $query->where('stock', '<=', 0);
        }

        match ($request->string('sort')->toString()) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            default => $query->latest(),
        };

        $products = $query->paginate(16)->withQueryString();
        $categories = Category::withCount('products')->orderBy('name')->get();

        $stats = [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'in_stock' => Product::where('stock', '>', 0)->count(),
            'out_of_stock' => Product::where('stock', '<=', 0)->count(),
        ];

        return view('products.index', compact('products', 'categories', 'stats'));
    }

    /**
     * READ (Admin Table View): Dashboard Summary & Quick Inventory Management.
     */
    public function manage(Request $request): View
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $term = trim($request->string('search')->toString());
            $query->where('name', 'like', "%{$term}%");
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        $products = $query->latest()->paginate(20)->withQueryString();
        $categories = Category::withCount('products')->orderBy('name')->get();

        $stats = [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_stock' => (int) Product::sum('stock'),
            'out_of_stock' => Product::where('stock', '<=', 0)->count(),
        ];

        return view('products.manage', compact('products', 'categories', 'stats'));
    }

    /**
     * CREATE (Form): Show the Add New Product form with image upload.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    /**
     * CREATE (Store): Validate, store uploaded product image in public disk, and save to DB.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string', 'max:3000'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $imagePath = $request->file('image')->store('products', 'public');
        $validated['image'] = $imagePath;

        $product = Product::create($validated);

        return redirect()
            ->route('products.show', $product)
            ->with('success', "Product \"{$product->name}\" uploaded successfully!");
    }

    /**
     * READ (Detail): Display a single product's full page and related items.
     */
    public function show(Product $product): View
    {
        $product->load('category');

        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    /**
     * UPDATE (Form): Show pre-filled Edit Product page with current image preview.
     */
    public function edit(Product $product): View
    {
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * UPDATE (Save): Update product details and optionally replace the stored image.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string', 'max:3000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($validated['image']);
        }

        $product->update($validated);

        return redirect()
            ->route('products.show', $product)
            ->with('success', "Product \"{$product->name}\" updated successfully!");
    }

    /**
     * DELETE: Remove product record from DB and delete its image file from public storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        $redirectTo = str_contains((string) url()->previous(), '/manage')
            ? route('products.manage')
            : route('products.index');

        return redirect($redirectTo)
            ->with('success', "Product \"{$name}\" deleted successfully.");
    }
}
