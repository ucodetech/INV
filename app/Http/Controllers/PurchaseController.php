<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['supplier', 'user'])->latest('purchase_date')->paginate(20);
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::active()->orderBy('name')->get();
        $products = Product::active()->orderBy('name')->get();
        return view('purchases.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'payment_status' => 'required|in:paid,partial,unpaid',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.1',
            'items.*.unit_cost' => 'required|numeric|min:0',
            'amount_paid' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $subtotal = 0;
            $purchaseNumber = 'PUR-' . date('Ymd') . '-' . strtoupper(uniqid());

            $purchase = Purchase::create([
                'purchase_number' => $purchaseNumber,
                'supplier_id' => $validated['supplier_id'],
                'user_id' => auth()->id(),
                'subtotal' => 0,
                'tax' => 0,
                'total' => 0,
                'payment_status' => $validated['payment_status'],
                'amount_paid' => $validated['amount_paid'] ?? 0,
                'notes' => $validated['notes'],
                'purchase_date' => now(),
            ]);

            foreach ($validated['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                $quantity = $itemData['quantity'];
                $unitCost = $itemData['unit_cost'];
                $lineTotal = $quantity * $unitCost;
                
                $subtotal += $lineTotal;

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $quantity,
                    'unit_cost' => $unitCost,
                    'total' => $lineTotal,
                ]);

                // Update Stock
                if ($product->track_stock) {
                    $product->current_stock += $quantity;
                    // Update cost price? Optional. Let's keep existing cost or update moving average.
                    // Implementation plan didn't specify. Let's strictly update cost to latest purchase price for now or do nothing.
                    // Simple approach: update product cost price to latest.
                    $product->cost_price = $unitCost; 
                    $product->save();

                    // Record Movement
                    $product->stockMovements()->create([
                        'user_id' => auth()->id(),
                        'supplier_id' => $purchase->supplier_id,
                        'type' => 'in',
                        'quantity' => $quantity,
                        'unit_cost' => $unitCost,
                        'total_cost' => $lineTotal,
                        'reference_type' => Purchase::class,
                        'reference_id' => $purchase->id,
                        'notes' => "Purchase #{$purchaseNumber}",
                        'movement_date' => now(),
                    ]);
                }
            }

            $purchase->subtotal = $subtotal;
            $purchase->total = $subtotal; // Add tax logic if needed
            $purchase->save();

            DB::commit();

            return redirect()->route('purchases.index')
                ->with('success', 'Purchase recorded successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error recording purchase: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['items', 'supplier', 'user']);
        return view('purchases.show', compact('purchase'));
    }
}
