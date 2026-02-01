<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->latest();
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
        }
        
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->paginate(20)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:50',
            'retail_price' => 'required|numeric|min:0',
            'cost_price' => 'required|numeric|min:0',
            'wholesale_tiers' => 'nullable|array',
            'wholesale_tiers.*.min_qty' => 'required_with:wholesale_tiers|integer|min:1',
            'wholesale_tiers.*.price' => 'required_with:wholesale_tiers|numeric|min:0',
            'reorder_level' => 'nullable|numeric|min:0',
            'track_stock' => 'boolean',
            'initial_stock' => 'nullable|numeric|min:0',
        ]);

        // Clean up wholesale tiers to remove empty entries if front-end sends them
        if (isset($validated['wholesale_tiers'])) {
            $validated['wholesale_tiers'] = array_values(array_filter($validated['wholesale_tiers'], function($tier) {
                return !empty($tier['min_qty']) && !empty($tier['price']);
            }));
        }

        $product = Product::create($validated);

        // If initial stock provided, create an adjustment
        if ($request->filled('initial_stock') && $request->initial_stock > 0) {
            $product->current_stock = $request->initial_stock;
            $product->save();
            
            // Record movement
            $product->stockMovements()->create([
                'user_id' => auth()->id(),
                'type' => 'adjustment',
                'quantity' => $request->initial_stock,
                'notes' => 'Initial stock',
                'movement_date' => now(),
            ]);
        }

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:50',
            'retail_price' => 'required|numeric|min:0',
            'cost_price' => 'required|numeric|min:0',
            'wholesale_tiers' => 'nullable|array',
            'wholesale_tiers.*.min_qty' => 'required_with:wholesale_tiers|integer|min:1',
            'wholesale_tiers.*.price' => 'required_with:wholesale_tiers|numeric|min:0',
            'reorder_level' => 'nullable|numeric|min:0',
            'track_stock' => 'boolean',
            'is_active' => 'boolean',
        ]);
        
        if (isset($validated['wholesale_tiers'])) {
             $validated['wholesale_tiers'] = array_values(array_filter($validated['wholesale_tiers'], function($tier) {
                return !empty($tier['min_qty']) && !empty($tier['price']);
            }));
        }

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }

    public function generateSku(Request $request)
    {
        $name = $request->name ?? 'PROD';
        $sku = strtoupper(Str::slug($name)) . '-' . mt_rand(1000, 9999);
        return response()->json(['sku' => $sku]);
    }
}
