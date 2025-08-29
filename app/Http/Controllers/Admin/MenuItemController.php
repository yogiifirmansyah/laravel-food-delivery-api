<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::select('id', 'name', 'unitPrice', 'ingredients', 'soldOut')->get();

        // dd($products);

        return Inertia::render('Products/Index', [
            'products' => $products
        ]);
    }

    public function create()
    {
        return Inertia::render('Products/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'unitPrice' => 'required|integer',
            'ingredients' => 'required|array',
            'ingredients.*' => 'string',
            'soldOut' => 'boolean',
            'imageUrl' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle file upload
        if ($request->hasFile('imageUrl')) {
            $path = $request->file('imageUrl')->store('product-images', 'public');
            $validated['imageUrl'] = $path; // save path in DB
        }

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Product added successfully');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return Inertia::render('Products/Edit', [
            'product' => $product
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'unitPrice' => 'required|numeric',
            'soldOut' => 'boolean',
            'ingredients' => 'required|array',
            'ingredients.*' => 'string',
            'newImage' => 'nullable|image|max:2048',
        ]);

        $product = Product::findOrFail($id);

        if ($request->hasFile('newImage')) {
            $validated['imageUrl'] = $request->file('newImage')->store('product-images', 'public');
            Storage::disk('public')->delete($product->imageUrl);
        }

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Product updated successfully');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product->imageUrl && Storage::disk('public')->exists($product->imageUrl)) {
            Storage::disk('public')->delete($product->imageUrl);
        }
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully');
    }
}
