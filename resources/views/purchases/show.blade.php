<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Purchase Details: ') . $purchase->purchase_number }}
            </h2>
            <a href="{{ route('purchases.index') }}" class="px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
                Back
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Purchase Items -->
                <div class="col-span-2 space-y-6">
                     <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="font-bold text-lg mb-4">Items Summary</h3>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Qty</th>
                                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Unit Cost</th>
                                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($purchase->items as $item)
                                        <tr>
                                            <td class="px-4 py-2 text-sm text-gray-900">{{ $item->product_name }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-900 text-right">{{ $item->quantity + 0 }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-900 text-right">₦{{ number_format($item->unit_cost, 2) }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-900 text-right">₦{{ number_format($item->total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="bg-gray-50">
                                        <td colspan="3" class="px-4 py-2 text-right font-bold text-gray-900">Total</td>
                                        <td class="px-4 py-2 text-right font-bold text-indigo-600">₦{{ number_format($purchase->total, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                     </div>
                </div>

                <!-- Meta Info -->
                <div class="space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="font-bold text-gray-900 mb-4 border-b pb-2">Purchase Info</h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Date:</span>
                                <span class="text-gray-900 font-medium">{{ $purchase->purchase_date->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Supplier:</span>
                                <span class="text-gray-900 font-medium">{{ $purchase->supplier->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Recorded By:</span>
                                <span class="text-gray-900 font-medium">{{ $purchase->user->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Payment Status:</span>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $purchase->payment_status === 'paid' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $purchase->payment_status === 'partial' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $purchase->payment_status === 'unpaid' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ ucfirst($purchase->payment_status) }}
                                </span>
                            </div>
                            @if($purchase->payment_status !== 'unpaid')
                            <div class="flex justify-between">
                                <span class="text-gray-500">Amount Paid:</span>
                                <span class="text-gray-900 font-medium">₦{{ number_format($purchase->amount_paid, 2) }}</span>
                            </div>
                            @endif
                        </div>
                        
                        @if($purchase->notes)
                            <div class="mt-6">
                                <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Notes</h4>
                                <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded">{{ $purchase->notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
