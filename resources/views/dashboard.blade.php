<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Today's Sales -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm font-medium">Today's Sales</div>
                    <div class="text-3xl font-bold text-indigo-600 mt-2">₦{{ number_format($todaySales, 2) }}</div>
                    <div class="text-sm text-gray-400 mt-1">{{ $todayTransactions }} transactions</div>
                </div>

                <!-- Low Stock Alert -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm font-medium">Low Stock Items</div>
                    <div class="text-3xl font-bold {{ $lowStockCount > 0 ? 'text-red-600' : 'text-green-600' }} mt-2">
                        {{ $lowStockCount }}
                    </div>
                    @if($lowStockCount > 0)
                        <a href="{{ route('reports.low-stock') }}" class="text-sm text-indigo-500 hover:underline mt-1 block">View Items</a>
                    @else
                        <div class="text-sm text-gray-400 mt-1">Inventory looks good</div>
                    @endif
                </div>

                 <!-- Quick Actions -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col justify-center space-y-3">
                    <a href="{{ route('sales.create') }}" class="w-full text-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                        New Sale (POS)
                    </a>
                    <a href="{{ route('products.create') }}" class="w-full text-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        Add Product
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Sales -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 font-semibold text-lg flex justify-between items-center">
                        Recent Sales
                        <a href="{{ route('sales.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">View All</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="bg-gray-50 text-gray-500 uppercase tracking-wider">
                                <tr>
                                    <th class="px-6 py-3">Sale ID</th>
                                    <th class="px-6 py-3">Amount</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3">Time</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($recentSales as $sale)
                                    <tr>
                                        <td class="px-6 py-4 font-medium text-gray-900">
                                            <a href="{{ route('sales.show', $sale) }}" class="hover:underline">{{ $sale->sale_number }}</a>
                                        </td>
                                        <td class="px-6 py-4">₦{{ number_format($sale->total, 2) }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                {{ $sale->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $sale->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $sale->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                                {{ $sale->status === 'credit' ? 'bg-orange-100 text-orange-800' : '' }}">
                                                {{ ucfirst($sale->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-gray-500">{{ $sale->sale_date->format('H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">No recent sales.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Top Products -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                     <div class="p-6 border-b border-gray-200 font-semibold text-lg">Top Products (This Month)</div>
                     <div class="p-6">
                        @if($topProducts->count() > 0)
                            <ul class="space-y-4">
                                @foreach($topProducts as $product)
                                    <li class="flex items-center justify-between">
                                        <span class="text-gray-700 font-medium">{{ $product->product_name }}</span>
                                        <span class="bg-indigo-100 text-indigo-800 text-xs font-semibold px-2.5 py-0.5 rounded">{{ $product->total_qty }} sold</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="text-center text-gray-500">Not enough data.</div>
                        @endif
                     </div>
                     <div class="p-6 bg-gray-50 border-t border-gray-200">
                        <a href="{{ route('reports.sales') }}" class="text-indigo-600 hover:text-indigo-900 font-medium text-sm">View Sales Report &rarr;</a>
                     </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
