<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Sale Details: ') . $sale->sale_number }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('sales.receipt', $sale) }}" target="_blank" class="px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Print Receipt
                </a>
                <a href="{{ route('sales.index') }}" class="px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
                    Back
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Sale Info -->
                <div class="col-span-2 space-y-6">
                     <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="font-bold text-lg mb-4">Items Ordered</h3>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Qty</th>
                                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($sale->items as $item)
                                        <tr>
                                            <td class="px-4 py-2 text-sm text-gray-900">{{ $item->product_name }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-900 text-right">{{ $item->quantity + 0 }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-900 text-right">₦{{ number_format($item->unit_price, 2) }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-900 text-right">₦{{ number_format($item->total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="px-4 py-2 text-right font-medium text-gray-500">Subtotal</td>
                                        <td class="px-4 py-2 text-right text-sm text-gray-900">₦{{ number_format($sale->subtotal, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="px-4 py-2 text-right font-medium text-gray-500">Discount</td>
                                        <td class="px-4 py-2 text-right text-sm text-gray-900">-₦{{ number_format($sale->discount, 2) }}</td>
                                    </tr>
                                    <tr class="bg-gray-50">
                                        <td colspan="3" class="px-4 py-2 text-right font-bold text-gray-900">Grand Total</td>
                                        <td class="px-4 py-2 text-right font-bold text-indigo-600">₦{{ number_format($sale->total, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                     </div>
                </div>

                <!-- Meta Info -->
                <div class="space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="font-bold text-gray-900 mb-4 border-b pb-2">Sale Info</h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Date:</span>
                                <span class="text-gray-900 font-medium">{{ $sale->sale_date->format('M d, Y H:i') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Type:</span>
                                <span class="text-gray-900 font-medium capitalize">{{ $sale->sale_type }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Payment:</span>
                                <span class="text-gray-900 font-medium capitalize">{{ $sale->payment_method }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Status:</span>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $sale->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $sale->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $sale->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                    {{ $sale->status === 'credit' ? 'bg-orange-100 text-orange-800' : '' }}">
                                    {{ ucfirst($sale->status) }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Cashier:</span>
                                <span class="text-gray-900 font-medium">{{ $sale->user->name }}</span>
                            </div>
                        </div>

                        @if($sale->customer_name)
                            <h3 class="font-bold text-gray-900 mt-6 mb-4 border-b pb-2">Customer</h3>
                             <div class="space-y-1 text-sm">
                                <div class="font-medium">{{ $sale->customer_name }}</div>
                                <div class="text-gray-500">{{ $sale->customer_phone }}</div>
                             </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
