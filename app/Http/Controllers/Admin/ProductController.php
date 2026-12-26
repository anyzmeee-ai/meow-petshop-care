<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Product::with('category');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($stockStatus = $request->input('stock_status')) {
            if ($stockStatus === 'low') {
                $query->where('stock', '>', 0)->where('stock', '<', 5);
            } elseif ($stockStatus === 'out') {
                $query->where('stock', '<=', 0);
            } elseif ($stockStatus === 'available') {
                $query->where('stock', '>=', 5);
            }
        }

        if (in_array($petType = (string) $request->input('pet_type', ''), ['cat', 'dog', 'all'], true)) {
            $query->where('pet_type', $petType);
        }

        $activeStatus = (string) $request->input('is_active', '');
        if ($activeStatus === '1') {
            $query->where('is_active', true);
        } elseif ($activeStatus === '0') {
            $query->where('is_active', false);
        }

        $sort = (string) $request->input('sort', 'latest');
        match ($sort) {
            'stock_asc' => $query->orderBy('stock')->orderBy('name'),
            'price_asc' => $query->orderBy('price')->orderBy('name'),
            'price_desc' => $query->orderByDesc('price')->orderBy('name'),
            'name_asc' => $query->orderBy('name'),
            default => $query->latest()->orderByDesc('id'),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('products')->get();

        $totalProducts = Product::count();
        $lowStockCount = Product::where('stock', '>', 0)->where('stock', '<', 5)->count();
        $outOfStockCount = Product::where('stock', '<=', 0)->count();
        $activeCount = Product::where('is_active', true)->count();
        $featuredCount = Product::where('is_featured', true)->count();

        return view('pages.admin.products.index', compact(
            'products',
            'categories',
            'totalProducts',
            'lowStockCount',
            'outOfStockCount',
            'activeCount',
            'featuredCount'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'pet_type' => 'nullable|in:all,cat,dog',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'is_featured' => 'nullable|boolean',
            'is_vet_recommended' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $imagePath = ($validated['image'] ?? null) ?: 'images/rc-babycat.jpg';
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('products', 'public');
            $imagePath = 'storage/'.$path;
        }

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug ?: 'produk-'.time();
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $product = Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? 'Produk original berkualitas di MEOW Pet Shop.',
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'pet_type' => $validated['pet_type'] ?? 'all',
            'image' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
            'is_vet_recommended' => $request->boolean('is_vet_recommended'),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        return redirect()->route('admin.products.index')
            ->with('status', "Produk \"{$product->name}\" berhasil ditambahkan ke database!");
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'pet_type' => 'nullable|in:all,cat,dog',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'is_featured' => 'nullable|boolean',
            'is_vet_recommended' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image_file')) {
            if ($product->image && str_starts_with($product->image, 'storage/products/')) {
                $oldStorage = str_replace('storage/', '', $product->image);
                Storage::disk('public')->delete($oldStorage);
            }
            $path = $request->file('image_file')->store('products', 'public');
            $imagePath = 'storage/'.$path;
        } elseif ($request->filled('image')) {
            $imagePath = $validated['image'];
        }

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? $product->description,
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'pet_type' => $validated['pet_type'] ?? $product->pet_type ?? 'all',
            'image' => $imagePath,
            'is_featured' => $request->has('is_featured') ? $request->boolean('is_featured') : $product->is_featured,
            'is_vet_recommended' => $request->has('is_vet_recommended') ? $request->boolean('is_vet_recommended') : $product->is_vet_recommended,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.products.index')
            ->with('status', "Data produk \"{$product->name}\" berhasil diperbarui!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $productName = $product->name;

        if ($product->image && str_starts_with($product->image, 'storage/products/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $product->image));
        }

        if ($product->orderItems()->exists()) {
            $product->update(['is_active' => false]);

            return redirect()->route('admin.products.index')
                ->with('status', "Produk \"{$productName}\" memiliki riwayat transaksi, sehingga statusnya dinonaktifkan (diarsipkan).");
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('status', "Produk \"{$productName}\" berhasil dihapus dari database!");
    }
}
