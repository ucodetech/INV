<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('user')->latest('sale_date')->paginate(20);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        // For POS, we might want to load products via AJAX or pass all if small number
        $products = Product::active()->orderBy('name')->get(); 
        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        Log::info('Sale Store Request:', $request->all());

        $validated = $request->validate([
            'sale_type' => 'required|in:retail,wholesale',
            'customer_name' => 'nullable|string',
            'customer_phone' => 'nullable|string',
            'payment_method' => 'required|in:cash,pos',
            'status' => 'required|in:completed,pending,credit',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.1',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();
            // ... (rest of logic same until catch)
            
            $subtotal = 0;
            $saleItemsData = [];

            // Generate Sale Number (simple logic, maybe redundant check needed)
            $saleNumber = 'SALE-' . date('Ymd') . '-' . strtoupper(uniqid());

            $sale = Sale::create([
                'sale_number' => $saleNumber,
                'user_id' => auth()->id(),
                'sale_type' => $validated['sale_type'],
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'subtotal' => 0, // temporary
                'discount' => $validated['discount'] ?? 0,
                'tax' => 0,
                'total' => 0, // temporary
                'payment_method' => $validated['payment_method'],
                'status' => $validated['status'],
                'notes' => $validated['notes'],
                'sale_date' => now(),
            ]);

            foreach ($validated['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                $quantity = $itemData['quantity'];
                
                // Validate Stock
                if ($product->track_stock && $product->current_stock < $quantity) {
                    throw new \Exception("Insufficient stock for product: {$product->name}. Avail: {$product->current_stock}");
                }

                $unitPrice = $product->getPriceForQuantity($quantity);
                
                $lineSubtotal = $unitPrice * $quantity;
                $subtotal += $lineSubtotal;

                $saleItem = SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $lineSubtotal,
                    'total' => $lineSubtotal, // Item level discount? Let's keep 0 for now
                ]);

                // Reduce Stock
                if ($product->track_stock) {
                    $product->current_stock -= $quantity;
                    $product->save();

                    // Record Movement
                    $product->stockMovements()->create([
                        'user_id' => auth()->id(),
                        'type' => 'out',
                        'quantity' => $quantity,
                        'total_cost' => $product->cost_price * $quantity, // Cost of Goods Sold
                        'reference_type' => Sale::class,
                        'reference_id' => $sale->id,
                        'notes' => "Sale #{$saleNumber}",
                        'movement_date' => now(),
                    ]);
                }
            }

            $sale->subtotal = $subtotal;
            $sale->total = $subtotal - $sale->discount; // Simple total
            $sale->save();

            DB::commit();

            return redirect()->route('sales.show', $sale)
                ->with('success', 'Sale completed successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Sale Store Error: ' . $e->getMessage());
            return back()->with('error', 'Error processing sale: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Sale $sale)
    {
        $sale->load('items', 'user');
        return view('sales.show', compact('sale'));
    }

    // Receipt view
    public function receipt(Sale $sale)
    {
        $sale->load('items', 'user');
        return view('sales.receipt', compact('sale'));
    }
}
