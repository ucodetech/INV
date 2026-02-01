<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Daily Stats
        $todaySales = Sale::completed()->whereDate('sale_date', today())->sum('total');
        $todayTransactions = Sale::completed()->whereDate('sale_date', today())->count();
        
        // Low Stock
        $lowStockCount = Product::lowStock()->count();
        
        // Recent Sales
        $recentSales = Sale::with('user')->latest('sale_date')->take(5)->get();
        
        // Top Products (This Month)
        $topProducts = SaleItem::select('product_name', DB::raw('SUM(quantity) as total_qty'))
            ->whereHas('sale', function($q) {
                $q->completed()->whereMonth('sale_date', now()->month);
            })
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'todaySales', 'todayTransactions', 'lowStockCount', 'recentSales', 'topProducts'
        ));
    }
}
