<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Product: ') . $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900" x-data="productForm()">
                    <form action="{{ route('products.update', $product) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Basic Info -->
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900 border-b pb-2 mb-4">Basic Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="category_id" :value="__('Category')" />
                                    <select id="category_id" name="category_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    <p class="mt-1 text-xs text-gray-500">Group this product (e.g., Drinks, Snacks) for easier filtering.</p>
                                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                                </div>
                                
                                <div>
                                    <x-input-label for="name" :value="__('Product Name')" />
                                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" x-model="name" required />
                                    <p class="mt-1 text-xs text-gray-500">The main name as it will appear on receipts.</p>
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="sku" :value="__('SKU (Barcode)')" />
                                    <div class="flex">
                                        <x-text-input id="sku" class="block mt-1 w-full" type="text" name="sku" x-model="sku" required />
                                        <button type="button" @click="generateSku()" class="ml-2 mt-1 px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 hover:bg-gray-300">Generate</button>
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500">Unique barcode/code. Click 'Generate' if you don't use a scanner.</p>
                                    <x-input-error :messages="$errors->get('sku')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="unit" :value="__('Unit (e.g. piece, kg)')" />
                                    <x-text-input id="unit" class="block mt-1 w-full" type="text" name="unit" :value="old('unit', $product->unit)" required />
                                    <p class="mt-1 text-xs text-gray-500">How is it sold? (e.g., 'piece', 'bottle', 'kg').</p>
                                    <x-input-error :messages="$errors->get('unit')" class="mt-2" />
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <x-input-label for="description" :value="__('Description')" />
                                <textarea id="description" name="description" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="2">{{ old('description', $product->description) }}</textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Pricing & Stock -->
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900 border-b pb-2 mb-4">Pricing & Stock</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="cost_price" :value="__('Cost Price (₦)')" />
                                    <x-text-input id="cost_price" class="block mt-1 w-full" type="number" step="0.01" name="cost_price" x-model.number="costPrice" required />
                                    <p class="mt-1 text-xs text-gray-500">How much you bought it for. Used to calculate your profit.</p>
                                    <x-input-error :messages="$errors->get('cost_price')" class="mt-2" />
                                </div>
                                
                                <div>
                                    <x-input-label for="retail_price" :value="__('Retail Price (₦)')" />
                                    <x-text-input id="retail_price" class="block mt-1 w-full" type="number" step="0.01" name="retail_price" x-model.number="retailPrice" required />
                                    <p class="mt-1 text-xs text-gray-500">The standard selling price to customers.</p>
                                    <x-input-error :messages="$errors->get('retail_price')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="reorder_level" :value="__('Low Stock Warning Level')" />
                                    <x-text-input id="reorder_level" class="block mt-1 w-full" type="number" step="0.01" name="reorder_level" :value="old('reorder_level', $product->reorder_level)" />
                                    <p class="mt-1 text-xs text-gray-500">Alert me when stock falls below this number.</p>
                                    <x-input-error :messages="$errors->get('reorder_level')" class="mt-2" />
                                </div>
                                
                                <div class="flex items-center">
                                    <div class="bg-gray-50 p-3 rounded w-full">
                                        <div class="text-sm text-gray-500">Current Stock Level</div>
                                        <div class="font-bold text-lg">{{ $product->current_stock }} {{ $product->unit }}</div>
                                        <div class="text-xs text-gray-400">To adjust stock, use 'Purchases' or 'Stock Movements'</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <label for="track_stock" class="inline-flex items-center">
                                    <input id="track_stock" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="track_stock" value="1" {{ old('track_stock', $product->track_stock) ? 'checked' : '' }}>
                                    <span class="ml-2 text-sm text-gray-600">{{ __('Track Stock for this product') }}</span>
                                </label>
                            </div>
                            
                             <div class="mt-4">
                                <label for="is_active" class="inline-flex items-center">
                                    <input id="is_active" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                                    <span class="ml-2 text-sm text-gray-600">{{ __('Active (Product available for sale)') }}</span>
                                </label>
                            </div>
                        </div>

                        <!-- Wholesale Tiers -->
                        <div class="mb-6">
                            <div class="flex justify-between items-center border-b pb-2 mb-4">
                                <h3 class="text-lg font-medium text-gray-900">Wholesale Pricing Tiers</h3>
                                <button type="button" @click="tiers.push({min_qty: 10, price: 0})" class="text-sm text-indigo-600 hover:text-indigo-900 font-medium">+ Add Tier</button>
                            </div>
                            
                            <div class="space-y-3">
                                <template x-if="tiers.length === 0">
                                    <div class="text-sm text-gray-500 italic">No wholesale tiers defined. Click 'Add Tier' to set volume pricing.</div>
                                </template>
                                
                                <template x-for="(tier, index) in tiers" :key="index">
                                    <div class="bg-gray-50 p-3 rounded border border-gray-200">
                                        <div class="flex items-start gap-4 mb-2">
                                            <div class="w-1/4">
                                                <x-input-label :value="__('Min Qty')" />
                                                <x-text-input type="number" step="1" x-model="tier.min_qty" x-bind:name="'wholesale_tiers[' + index + '][min_qty]'" class="block mt-1 w-full" required />
                                            </div>
                                            <!-- Discount Calculator -->
                                            <div class="w-1/4">
                                                <x-input-label :value="__('Discount %')" />
                                                <div class="flex items-center mt-1">
                                                    <input type="number" 
                                                        x-model="tier.discount_percent" 
                                                        @input="tier.price = (retailPrice * (1 - (tier.discount_percent / 100))).toFixed(2)"
                                                        placeholder="0" 
                                                        class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" 
                                                    />
                                                </div>
                                                <p class="text-[10px] text-gray-500 mt-1">Auto-sets price</p>
                                            </div>
                                            <div class="w-1/4">
                                                <x-input-label :value="__('Price (₦)')" />
                                                <x-text-input type="number" step="0.01" x-model="tier.price" x-bind:name="'wholesale_tiers[' + index + '][price]'" class="block mt-1 w-full" required />
                                            </div>
                                            <div class="pt-6">
                                                <button type="button" @click="tiers.splice(index, 1)" class="text-red-500 hover:text-red-700 font-medium text-sm">Remove</button>
                                            </div>
                                        </div>
                                        <!-- Real-time Margin Check -->
                                        <div class="flex justify-between items-center bg-white p-2 rounded text-xs">
                                            <span class="text-gray-500">
                                                Profit per unit: <span :class="(tier.price - costPrice) >= 0 ? 'text-green-600 font-bold' : 'text-red-600 font-bold'">₦<span x-text="formatNumber(tier.price - costPrice)"></span></span>
                                            </span>
                                            <span class="text-gray-500">
                                                Margin: <span :class="calculateMargin(tier.price, costPrice) > 10 ? 'text-green-600 font-bold' : (calculateMargin(tier.price, costPrice) > 0 ? 'text-yellow-600 font-bold' : 'text-red-600 font-bold')"><span x-text="calculateMargin(tier.price, costPrice)"></span>%</span>
                                            </span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- PRICING CALCULATOR -->
                        <div class="mb-6 bg-indigo-50 p-4 rounded-lg border border-indigo-100">
                            <h3 class="text-lg font-medium text-indigo-900 border-b border-indigo-200 pb-2 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                Pricing Calculator
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <!-- Margin Check -->
                                <div class="bg-white p-3 rounded shadow-sm">
                                    <h4 class="text-xs font-bold uppercase text-indigo-800 mb-2 border-b pb-1">Retail Analysis</h4>
                                    <div class="flex justify-between text-sm text-gray-600 mb-1">
                                        <span>Profit:</span> 
                                        <span class="font-bold text-green-600">₦<span x-text="formatNumber(retailPrice - costPrice)"></span></span>
                                    </div>
                                    <div class="flex justify-between text-sm text-gray-600">
                                        <span>Margin:</span>
                                        <span class="font-bold text-indigo-600"><span x-text="calculateMargin(retailPrice, costPrice)"></span>%</span>
                                    </div>
                                </div>
                                <!-- Discount Calc -->
                                <div class="bg-white p-3 rounded shadow-sm">
                                    <h4 class="text-xs font-bold uppercase text-indigo-800 mb-2 border-b pb-1">Quick Discount</h4>
                                    <div class="flex items-center space-x-2 mb-2">
                                        <input type="number" x-model="calcDiscount" placeholder="%" class="w-16 h-8 text-sm rounded border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                                        <span class="text-sm text-gray-600">% off =</span>
                                        <span class="font-bold text-lg text-indigo-700">₦<span x-text="formatNumber(retailPrice * (1 - (calcDiscount / 100)))"></span></span>
                                    </div>
                                    <p class="text-[10px] text-gray-400">Use this to set tier prices.</p>
                                </div>
                                <!-- Test Price -->
                                <div class="bg-white p-3 rounded shadow-sm">
                                    <h4 class="text-xs font-bold uppercase text-indigo-800 mb-2 border-b pb-1">Profit Checker</h4>
                                    <div class="flex items-center space-x-2 mb-2">
                                        <span class="text-sm text-gray-600">Price:</span>
                                        <input type="number" x-model="calcTestPrice" class="w-20 h-8 text-sm rounded border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <div class="text-xs text-gray-600 flex justify-between">
                                        <span>Profit: <span class="font-semibold text-green-600">₦<span x-text="formatNumber(calcTestPrice - costPrice)"></span></span></span>
                                        <span>Margin: <span class="font-semibold text-indigo-600"><span x-text="calculateMargin(calcTestPrice, costPrice)"></span>%</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">Cancel</a>
                            <x-primary-button>
                                {{ __('Update Product') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function productForm() {
            return {
                name: '{{ old('name', $product->name) }}',
                sku: '{{ old('sku', $product->sku) }}',
                tiers: @json($product->wholesale_tiers ?? []).map(tier => ({...tier, discount_percent: 0})),
                costPrice: Number('{{ old('cost_price', $product->cost_price ?? 0) }}'),
                retailPrice: Number('{{ old('retail_price', $product->retail_price ?? 0) }}'),
                calcDiscount: 10,
                calcTestPrice: 0,
                
                generateSku() {
                    if(!this.name) {
                        alert('Please enter a product name first.');
                        return;
                    }
                    
                    fetch(`{{ route('products.generate-sku') }}?name=${encodeURIComponent(this.name)}`)
                        .then(response => response.json())
                        .then(data => {
                            this.sku = data.sku;
                        });
                },

                formatNumber(num) {
                    return parseFloat(num ? num : 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                },
                
                calculateMargin(price, cost) {
                    price = parseFloat(price);
                    cost = parseFloat(cost);
                    if (!price || price == 0) return '0.0';
                    return ((price - cost) / price * 100).toFixed(1);
                }
            }
        }
    </script>
</x-app-layout>
