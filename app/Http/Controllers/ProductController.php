<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = trim((string) $request->query('q'));

        $products = Product::query()
            ->when($query !== '', fn ($q) => $q->where('name', 'like', "%{$query}%"))
            ->latest()
            ->get();

        return view('dashboard', [
            'products' => $products,
            'query' => $query,
        ]);
    }

    public function tas(Request $request)
    {
        $query = trim((string) $request->query('q'));

        $products = Product::query()
            ->where('category', 'Tas')
            ->when($query !== '', fn ($q) => $q->where('name', 'like', "%{$query}%"))
            ->latest()
            ->get();

        return view('tas', [
            'products' => $products,
            'query' => $query,
        ]);
    }

    public function adminIndex()
    {
        $products = Product::latest()->get();

        return view('Admin.adminpg', [
            'products' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'string'],
            'stock' => ['required', 'integer', 'min:0'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        // Harga boleh diketik dengan titik ribuan, bersihkan dulu
        $validated['price'] = (int) str_replace('.', '', $validated['price']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = uniqid('produk_') . '.' . $file->getClientOriginalExtension();

            $destination = public_path('uploads/products');
            if (! is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $file->move($destination, $filename);

            $validated['image'] = 'uploads/products/' . $filename;
        }

        Product::create($validated);

        return redirect('/admin')->with('status', 'Barang berhasil ditambahkan.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            $path = public_path($product->image);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $product->delete();

        return redirect('/admin')->with('status', 'Barang berhasil dihapus.');
    }
}
