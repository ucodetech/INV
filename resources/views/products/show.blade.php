<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $product->name }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('products.edit', $product) }}" class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    Edit Product
                </a>
                <a href="{{ route('products.index') }}" class="px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
                    Back to List
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Main Info -->
                <div class="col-span-2 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="font-bold text-lg mb-4">Product Details</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <span class="block text-sm font-medium text-gray-500">Category</span>
                                    <span class="block text-gray-900 mt-1">{{ $product->category->name }}</span>
                                </div>
                                <div>
                                    <span class="block text-sm font-medium text-gray-500">SKU</span>
                                    <span class="block text-gray-900 mt-1">{{ $product->sku }}</span>
                                </div>
                                <div>
                                    <span class="block text-sm font-medium text-gray-500">Unit</span>
                                    <span class="block text-gray-900 mt-1">{{ ucfirst($product->unit) }}</span>
                                </div>
                                <div>
                                    <span class="block text-sm font-medium text-gray-500">Status</span>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full mt-1 {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </div>
                            @if($product->description)
                                <div class="mt-6">
                                    <span class="block text-sm font-medium text-gray-500">Description</span>
                                    <p class="mt-1 text-gray-900">{{ $product->description }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Wholesale Tiers -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="font-bold text-lg mb-4">Wholesale Pricing Analysis</h3>
                            @if($product->wholesale_tiers && count($product->wholesale_tiers) > 0)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Min Qty</th>
                                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Bulk Price</th>
                                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Discount</th>
                                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Margin</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200">
                                            @foreach($product->wholesale_tiers as $tier)
                                                @php
                                                    $tierPrice = $tier['price'];
                                                    $minQty = $tier['min_qty'];
                                                    $discount = $product->retail_price > 0 ? round((($product->retail_price - $tierPrice) / $product->retail_price) * 100, 1) : 0;
                                                    $margin = $tierPrice > 0 ? round((($tierPrice - $product->cost_price) / $tierPrice) * 100, 1) : 0;
                                                @endphp
                                                <tr>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $minQty }} {{ Str::plural($product->unit, $minQty) }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">₦{{ number_format($tierPrice, 2) }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">₦{{ number_format($tierPrice * $minQty, 2) }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600 text-right font-medium">{{ $discount }}% Off</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right {{ $margin < 10 ? 'text-red-600' : 'text-indigo-600' }}">
                                                        {{ $margin }}%
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-sm text-gray-500 italic">No wholesale tiers configured for this product.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Side Stats -->
                <div class="space-y-6">
                    <!-- Pricing Card -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="font-bold text-gray-900 mb-4 border-b pb-2">Pricing Snapshot</h3>
                        <div class="space-y-4">
                            <div>
                                <span class="text-xs text-gray-500 uppercase">Retail Price</span>
                                <div class="text-2xl font-bold text-indigo-700">₦{{ number_format($product->retail_price, 2) }}</div>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 uppercase">Cost Price</span>
                                <div class="text-lg font-medium text-gray-700">₦{{ number_format($product->cost_price, 2) }}</div>
                            </div>
                            <div class="pt-2 border-t mt-2">
                                <span class="text-xs text-gray-500 uppercase">Retail Margin</span>
                                @php
                                    $retailMargin = $product->retail_price > 0 ? round((($product->retail_price - $product->cost_price) / $product->retail_price) * 100, 1) : 0;
                                @endphp
                                <div class="text-lg font-bold {{ $retailMargin > 15 ? 'text-green-600' : 'text-yellow-600' }}">
                                    {{ $retailMargin }}%
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Stock Card -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="font-bold text-gray-900 mb-4 border-b pb-2">Stock Level</h3>
                        <div class="text-center py-4">
                            <div class="text-4xl font-extrabold {{ $product->current_stock <= $product->reorder_level ? 'text-red-600' : 'text-gray-800' }}">
                                {{ $product->current_stock + 0 }}
                            </div>
                            <div class="text-sm text-gray-500 uppercase mt-1">{{ Str::plural($product->unit, $product->current_stock) }} Available</div>
                        </div>
                        
                        <div class="mt-4 text-sm">
                            <div class="flex justify-between py-2 border-b border-dashed">
                                <span class="text-gray-500">Reorder Level:</span>
                                <span class="font-medium">{{ $product->reorder_level }}</span>
                            </div>
                            <div class="flex justify-between py-2">
                                <span class="text-gray-500">Tracking:</span>
                                <span class="font-medium {{ $product->track_stock ? 'text-green-600' : 'text-gray-400' }}">{{ $product->track_stock ? 'Enabled' : 'Disabled' }}</span>
                            </div>
                        </div>

                        <div class="mt-6">
                            <a href="{{ route('purchases.create') }}" class="block w-full py-2 bg-gray-800 text-white text-center rounded text-sm hover:bg-gray-700">Restock Product</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
