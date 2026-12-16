<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function catalog(Request $request)
    {
        $categories = Category::all();
        $query = Product::with('category')->latest();

        if ($request->filled('gender') && in_array($request->gender, ['pria', 'wanita'])) {
            $query->whereIn('gender', [$request->gender, 'unisex']);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->get();
        return view('products.catalog', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load('category');
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function index(Request $request)
    {
        $categories = Category::all();
        $products = Product::with('category')
            ->when($request->search, fn($q) => $q->where('name', 'like', '%' . $request->search . '%'))
            ->latest()
            ->get();

        return view('products.index', compact('products', 'categories'));
    }

    private function buildSizeStocks(Request $request): array
    {
        if ($request->input('size_type') === 'rata') {
            $qty = max(0, (int) $request->input('stock_rata', 0));
            return [
                'S'  => $qty,
                'M'  => $qty,
                'L'  => $qty,
                'XL' => $qty,
            ];
        }

        return [
            'S'  => max(0, (int) $request->input('stock_s', 0)),
            'M'  => max(0, (int) $request->input('stock_m', 0)),
            'L'  => max(0, (int) $request->input('stock_l', 0)),
            'XL' => max(0, (int) $request->input('stock_xl', 0)),
        ];
    }

    private function deleteProductImages(Product $product): void
    {
        $files = $product->images ?? [];
        if ($product->image) {
            $files[] = $product->image;
        }

        foreach (array_unique($files) as $file) {
            Storage::disk('public')->delete($file);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'gender'      => 'required|in:pria,wanita,unisex',
            'name'        => 'required|string|max:255',
            'price'       => 'required|integer|min:0',
            'size_type'   => 'required|in:rata,custom',
            'images'      => 'nullable|array|max:5',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp,avif|max:5120',
            'description' => 'nullable|string',
        ]);

        $sizeStocks = $this->buildSizeStocks($request);
        $validated['size_stocks'] = $sizeStocks;
        $validated['stock'] = array_sum($sizeStocks);

        if ($request->hasFile('images')) {
            $paths = [];
            foreach ($request->file('images') as $file) {
                $paths[] = $file->store('products', 'public');
            }
            $validated['images'] = $paths;
            $validated['image'] = $paths[0];
        }

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'gender'      => 'required|in:pria,wanita,unisex',
            'name'        => 'required|string|max:255',
            'price'       => 'required|integer|min:0',
            'size_type'   => 'required|in:rata,custom',
            'images'      => 'nullable|array|max:5',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp,avif|max:5120',
            'description' => 'nullable|string',
        ]);

        $sizeStocks = $this->buildSizeStocks($request);
        $validated['size_stocks'] = $sizeStocks;
        $validated['stock'] = array_sum($sizeStocks);

        if ($request->hasFile('images')) {
            $this->deleteProductImages($product);

            $paths = [];
            foreach ($request->file('images') as $file) {
                $paths[] = $file->store('products', 'public');
            }
            $validated['images'] = $paths;
            $validated['image'] = $paths[0];
        }

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $this->deleteProductImages($product);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }
}