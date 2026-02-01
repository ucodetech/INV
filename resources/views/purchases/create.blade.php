<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New Purchase Order (Restock)') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="purchaseForm()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('purchases.store') }}" method="POST">
                        @csrf
                        
                        <!-- Header Info -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div>
                                <x-input-label for="supplier_id" :value="__('Supplier')" />
                                <select id="supplier_id" name="supplier_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                    <option value="">Select Supplier</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="payment_status" :value="__('Payment Status')" />
                                <select id="payment_status" name="payment_status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="paid">Paid</option>
                                    <option value="partial">Partial</option>
                                    <option value="unpaid">Unpaid</option>
                                </select>
                            </div>
                            <div>
                                <x-input-label for="amount_paid" :value="__('Amount Paid (₦)')" />
                                <x-text-input id="amount_paid" class="block mt-1 w-full" type="number" step="0.01" name="amount_paid" :value="old('amount_paid', 0)" />
                            </div>
                        </div>

                        <!-- Items -->
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900 border-b pb-2 mb-4">Items</h3>
                            
                            <table class="min-w-full divide-y divide-gray-200 mb-4">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left">Product</th>
                                        <th class="px-4 py-2 text-left w-32">Qty</th>
                                        <th class="px-4 py-2 text-left w-40">Unit Cost</th>
                                        <th class="px-4 py-2 text-left w-40">Total</th>
                                        <th class="px-4 py-2 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(item, index) in items" :key="index">
                                        <tr>
                                            <td class="px-4 py-2">
                                                <select :name="'items['+index+'][product_id]'" x-model="item.product_id" class="block w-full border-gray-300 rounded-md shadow-sm text-sm" required>
                                                    <option value="">Select Product</option>
                                                    @foreach($products as $product)
                                                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="px-4 py-2">
                                                <input type="number" step="0.1" :name="'items['+index+'][quantity]'" x-model="item.quantity" class="block w-full border-gray-300 rounded-md shadow-sm text-sm" required>
                                            </td>
                                            <td class="px-4 py-2">
                                                <input type="number" step="0.01" :name="'items['+index+'][unit_cost]'" x-model="item.unit_cost" class="block w-full border-gray-300 rounded-md shadow-sm text-sm" required>
                                            </td>
                                            <td class="px-4 py-2 font-medium">
                                                ₦<span x-text="(item.quantity * item.unit_cost).toFixed(2)"></span>
                                            </td>
                                            <td class="px-4 py-2 text-right">
                                                <button type="button" @click="items.splice(index, 1)" class="text-red-600 hover:text-red-900">Remove</button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="5" class="px-4 py-2">
                                            <button type="button" @click="addItem()" class="text-indigo-600 font-semibold text-sm">+ Add Item</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-right font-bold pr-4">Grand Total:</td>
                                        <td class="font-bold text-lg">₦<span x-text="grandTotal.toFixed(2)"></span></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Save Purchase') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function purchaseForm() {
            return {
                items: [
                    { product_id: '', quantity: 1, unit_cost: 0 }
                ],
                addItem() {
                    this.items.push({ product_id: '', quantity: 1, unit_cost: 0 });
                },
                get grandTotal() {
                    return this.items.reduce((total, item) => total + (item.quantity * item.unit_cost), 0);
                }
            }
        }
    </script>
</x-app-layout>
