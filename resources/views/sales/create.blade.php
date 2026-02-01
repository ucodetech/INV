<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Point of Sale (POS)') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="posSystem()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-6">
                
                <!-- Left: Product List -->
                <div class="w-full lg:w-2/3">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col h-full">
                        <div class="p-4 border-b border-gray-200">
                            <input type="text" x-model="search" placeholder="Search products..." class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>
                        <div class="p-4 grid grid-cols-2 md:grid-cols-3 gap-4 overflow-y-auto max-h-[600px]">
                            <template x-for="product in filteredProducts" :key="product.id">
                                <div @click="addToCart(product)" class="border rounded-lg p-4 cursor-pointer hover:bg-indigo-50 transition shadow-sm">
                                    <div class="font-bold text-gray-800" x-text="product.name"></div>
                                    <div class="text-xs text-gray-500 mb-2">Stock: <span x-text="product.current_stock"></span></div>
                                    <div class="text-indigo-600 font-bold">₦<span x-text="product.retail_price"></span></div>
                                </div>
                            </template>
                            <div x-show="filteredProducts.length === 0" class="col-span-full text-center text-gray-500 py-8">
                                No products found.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Cart -->
                <div class="w-full lg:w-1/3">
                    <form action="{{ route('sales.store') }}" method="POST" class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col h-full">
                        @csrf
                        <div class="p-4 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                            <h3 class="font-bold text-lg">Current Sale</h3>
                            <button type="button" @click="cart = []" class="text-xs text-red-500 hover:text-red-700">Clear Cart</button>
                        </div>
                        
                        <!-- Settings -->
                        <div class="p-4 bg-gray-50 border-b border-gray-200 space-y-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-700">Type</label>
                                <select name="sale_type" x-model="saleType" class="mt-1 block w-full text-sm border-gray-300 rounded-md">
                                    <option value="retail">Retail</option>
                                    <option value="wholesale">Wholesale</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700">Customer (Optional)</label>
                                <input type="text" name="customer_name" class="mt-1 block w-full text-sm border-gray-300 rounded-md" placeholder="Name">
                            </div>
                        </div>

                        <!-- Cart Items -->
                        <div class="flex-1 overflow-y-auto p-4 space-y-4 max-h-[400px]">
                            <template x-for="(item, index) in cart" :key="index">
                                <div class="flex justify-between items-center border-b pb-2">
                                    <div class="flex-1">
                                        <div class="text-sm font-medium" x-text="item.product.name"></div>
                                        <div class="text-xs text-gray-500">
                                            <input type="number" x-model.number="item.quantity" min="0.1" step="0.1" class="w-16 h-8 text-xs border-gray-300 rounded p-1"> 
                                            x <span x-text="formatMoney(getItemPrice(item))"></span>
                                        </div>
                                        <!-- Hidden Inputs -->
                                        <input type="hidden" :name="'items['+index+'][product_id]'" :value="item.product.id">
                                        <input type="hidden" :name="'items['+index+'][quantity]'" :value="item.quantity">
                                    </div>
                                    <div class="text-right">
                                        <div class="font-bold text-gray-800" x-text="formatMoney(getItemTotal(item))"></div>
                                        <button type="button" @click="removeFromCart(index)" class="text-xs text-red-500 hover:underline">Remove</button>
                                    </div>
                                </div>
                            </template>
                            <div x-show="cart.length === 0" class="text-center text-gray-400 py-8 italic">
                                Cart is empty. Select products to add.
                            </div>
                        </div>

                        <!-- Totals & Submit -->
                        <div class="p-4 bg-gray-50 border-t border-gray-200 space-y-2">
                            <div class="flex justify-between text-sm">
                                <span>Subtotal:</span>
                                <span class="font-bold" x-text="formatMoney(cartTotal)"></span>
                            </div>
                             <div class="flex justify-between text-sm items-center">
                                <span>Discount:</span>
                                <input type="number" name="discount" x-model.number="discount" class="w-20 h-8 text-sm border-gray-300 rounded text-right">
                            </div>
                            <div class="flex justify-between text-lg font-bold border-t pt-2 border-gray-300">
                                <span>Total:</span>
                                <span class="text-indigo-600" x-text="formatMoney(finalTotal)"></span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 mt-4">
                                <select name="payment_method" class="block w-full text-sm border-gray-300 rounded-md">
                                    <option value="cash">Cash</option>
                                    <option value="pos">POS</option>
                                </select>
                                <select name="status" class="block w-full text-sm border-gray-300 rounded-md">
                                    <option value="completed">Completed</option>
                                    <option value="pending">Pending</option>
                                    <option value="credit">Credit Sale</option>
                                </select>
                            </div>

                            <button type="submit" :disabled="cart.length === 0" class="w-full mt-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-md shadow-md disabled:opacity-50 disabled:cursor-not-allowed">
                                Complete Sale
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function posSystem() {
            return {
                products: @json($products),
                search: '',
                cart: [],
                saleType: 'retail',
                discount: 0,
                
                get filteredProducts() {
                    if (this.search === '') return this.products;
                    return this.products.filter(p => 
                        p.name.toLowerCase().includes(this.search.toLowerCase()) || 
                        p.sku.toLowerCase().includes(this.search.toLowerCase())
                    );
                },

                addToCart(product) {
                    if (product.track_stock && product.current_stock <= 0) {
                        alert('Product is out of stock!');
                        return;
                    }
                    
                    let existingItem = this.cart.find(item => item.product.id === product.id);
                    if (existingItem) {
                        existingItem.quantity++;
                    } else {
                        this.cart.push({
                            product: product,
                            quantity: 1
                        });
                    }
                },

                removeFromCart(index) {
                    this.cart.splice(index, 1);
                },

                getItemPrice(item) {
                    let price = parseFloat(item.product.retail_price);
                    let quantity = parseFloat(item.quantity);

                    // Check wholesale logic
                    // Tiers structure: [{"min_qty": 10, "price": 50}, ...]
                    if (item.product.wholesale_tiers && Array.isArray(item.product.wholesale_tiers)) {
                        let tiers = item.product.wholesale_tiers.sort((a, b) => b.min_qty - a.min_qty);
                        for (let tier of tiers) {
                            if (quantity >= parseFloat(tier.min_qty)) {
                                price = parseFloat(tier.price);
                                break;
                            }
                        }
                    }
                    return price;
                },

                getItemTotal(item) {
                    return this.getItemPrice(item) * item.quantity;
                },

                get cartTotal() {
                    return this.cart.reduce((total, item) => total + this.getItemTotal(item), 0);
                },

                get finalTotal() {
                    return Math.max(0, this.cartTotal - this.discount);
                },

                formatMoney(amount) {
                    return '₦' + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                }
            }
        }
    </script>
</x-app-layout>
