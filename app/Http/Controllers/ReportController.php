<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->toDateString();
        $endDate = $request->end_date ?? now()->endOfMonth()->toDateString();

        $sales = Sale::completed()
            ->whereBetween('sale_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->latest('sale_date')
            ->get();

        $totalSales = $sales->sum('total');
        $totalDiscount = $sales->sum('discount');

        return view('reports.sales', compact('sales', 'totalSales', 'totalDiscount', 'startDate', 'endDate'));
    }

    public function inventory()
    {
        $products = Product::with('category')->orderBy('name')->get();
        
        $totalStockValue = $products->sum(function($product) {
            return $product->current_stock * $product->cost_price;
        });

        return view('reports.inventory', compact('products', 'totalStockValue'));
    }

    public function lowStock()
    {
        $products = Product::lowStock()->with('category')->get();
        return view('reports.low-stock', compact('products'));
    }
    
    public function creditSales()
    {
        $sales = Sale::credit()->with('user')->latest('sale_date')->get();
        return view('reports.credit-sales', compact('sales'));
    }
}
