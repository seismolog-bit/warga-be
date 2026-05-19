@extends('layouts.fullscreen-layout')

@section('content')
<div x-data="orderSystem()" class="flex flex-col h-screen bg-gray-50 dark:bg-gray-900 overflow-hidden">
    <!-- Header -->
    <header class="bg-white dark:bg-gray-800 shadow-sm px-4 py-3 flex items-center justify-between z-10">
        <div>
            <h1 class="font-bold text-lg text-gray-800 dark:text-white">Warmindo Bang Gaga</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $table->name }} - Capacity: {{ $table->capacity }}</p>
        </div>
        <div class="relative">
            <button @click="showCart = true" class="p-2 bg-brand-500 text-white rounded-full relative">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <template x-if="cartCount > 0">
                    <span class="absolute -top-1 -right-1 bg-error-500 text-white text-[10px] w-5 h-5 flex items-center justify-center rounded-full border-2 border-white dark:border-gray-800" x-text="cartCount"></span>
                </template>
            </button>
        </div>
    </header>

    <!-- Categories -->
    <div class="bg-white dark:bg-gray-800 px-4 py-2 border-t border-gray-100 dark:border-gray-700 flex gap-2 overflow-x-auto custom-scrollbar no-scrollbar whitespace-nowrap">
        <button 
            @click="activeCategory = 'all'"
            :class="activeCategory === 'all' ? 'bg-brand-500 text-white' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'"
            class="px-4 py-1.5 rounded-full text-sm font-medium transition-colors"
        >All</button>
        @foreach($categories as $category)
            <button 
                @click="activeCategory = '{{ $category->slug }}'"
                :class="activeCategory === '{{ $category->slug }}' ? 'bg-brand-500 text-white' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'"
                class="px-4 py-1.5 rounded-full text-sm font-medium transition-colors"
            >{{ $category->name }}</button>
        @endforeach
    </div>

    <!-- Menu Grid -->
    <main class="flex-1 overflow-y-auto p-4 pb-24">
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($products as $product)
                <div 
                    x-show="activeCategory === 'all' || activeCategory === '{{ $product->category->slug }}'"
                    class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden flex flex-col"
                >
                    <div class="h-32 bg-gray-100 dark:bg-gray-900 relative overflow-hidden">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 italic text-xs">No image</div>
                        @endif
                        @if(!$product->is_available || $product->stock <= 0)
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                                <span class="bg-red-500 text-white text-[10px] px-2 py-1 rounded">Out of Stock</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-3 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-semibold text-gray-800 dark:text-white text-sm line-clamp-2">{{ $product->name }}</h3>
                            <p class="text-brand-500 font-bold text-xs mt-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                        
                        <button 
                            @click="addToCart({{ json_encode($product) }})"
                            :disabled="{{ (!$product->is_available || $product->stock <= 0) ? 'true' : 'false' }}"
                            class="mt-2 w-full py-1.5 rounded-lg bg-brand-50 text-brand-500 hover:bg-brand-500 hover:text-white dark:bg-brand-500/10 dark:text-brand-400 transition-all text-xs font-bold disabled:opacity-50 disabled:bg-gray-100 disabled:text-gray-400"
                        >
                            + Add
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <!-- Floating Cart Summary -->
    <div x-show="cartCount > 0" class="fixed bottom-6 left-1/2 -translate-x-1/2 w-full max-w-xs px-4">
        <button @click="showCart = true" class="w-full bg-brand-500 text-white rounded-full py-3 px-6 shadow-xl flex items-center justify-between animate-bounce">
            <span class="font-bold" x-text="cartCount + ' Items'"></span>
            <span class="font-bold" x-text="'Rp ' + formatPrice(cartTotal)"></span>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </button>
    </div>

    <!-- Cart Sidebar/Modal -->
    <div x-show="showCart" class="fixed inset-0 z-50 overflow-hidden" x-cloak>
        <div class="absolute inset-0 bg-black/50 transition-opacity" @click="showCart = false"></div>
        <div class="absolute inset-y-0 right-0 max-w-full flex">
            <div class="w-screen max-w-md bg-white dark:bg-gray-800 shadow-xl flex flex-col">
                <div class="px-4 py-6 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Your Cart</h2>
                    <button @click="showCart = false" class="text-gray-400 hover:text-gray-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto px-4 py-6">
                    <template x-if="cart.length === 0">
                        <div class="text-center py-10">
                            <svg class="w-16 h-16 mx-auto text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            <p class="mt-4 text-gray-500">Your cart is empty.</p>
                        </div>
                    </template>

                    <div class="space-y-6">
                        <template x-for="item in cart" :key="item.id">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 flex-shrink-0 bg-gray-100 dark:bg-gray-900 rounded-lg overflow-hidden">
                                    <img x-if="item.image" :src="'/storage/' + item.image" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-800 dark:text-white text-sm" x-text="item.name"></h4>
                                    <p class="text-brand-500 font-bold text-xs" x-text="'Rp ' + formatPrice(item.price)"></p>
                                    <div class="mt-2 flex items-center gap-3">
                                        <button @click="updateQty(item.id, -1)" class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center text-gray-500 hover:border-brand-500 hover:text-brand-500">-</button>
                                        <span class="font-bold text-sm" x-text="item.qty"></span>
                                        <button @click="updateQty(item.id, 1)" class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center text-gray-500 hover:border-brand-500 hover:text-brand-500">+</button>
                                    </div>
                                </div>
                                <button @click="removeFromCart(item.id)" class="text-gray-400 hover:text-error-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="px-4 py-6 bg-gray-50 dark:bg-gray-900 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Subtotal</span>
                        <span class="font-bold text-gray-900 dark:text-white" x-text="'Rp ' + formatPrice(cartTotal)"></span>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Your Name (optional)</label>
                        <input type="text" x-model="customerName" placeholder="e.g. Bang Gaga" class="w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-500">
                    </div>

                    <button 
                        @click="checkout()"
                        :disabled="cart.length === 0 || processing"
                        class="w-full bg-brand-500 text-white rounded-xl py-3 font-bold shadow-lg shadow-brand-500/20 disabled:opacity-50"
                    >
                        <span x-show="!processing">Order Now</span>
                        <span x-show="processing">Processing...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function orderSystem() {
    return {
        activeCategory: 'all',
        showCart: false,
        processing: false,
        customerName: '',
        tableId: {{ $table->id }},
        cart: [],
        
        get cartCount() {
            return this.cart.reduce((sum, item) => sum + item.qty, 0);
        },

        get cartTotal() {
            return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        },

        addToCart(product) {
            const existing = this.cart.find(item => item.id === product.id);
            if (existing) {
                existing.qty++;
            } else {
                this.cart.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    image: product.image,
                    qty: 1
                });
            }
        },

        updateQty(id, delta) {
            const item = this.cart.find(i => i.id === id);
            if (item) {
                item.qty += delta;
                if (item.qty <= 0) {
                    this.removeFromCart(id);
                }
            }
        },

        removeFromCart(id) {
            this.cart = this.cart.filter(item => item.id !== id);
        },

        formatPrice(price) {
            return new Intl.NumberFormat('id-ID').format(price);
        },

        async checkout() {
            if (this.cart.length === 0) return;
            
            this.processing = true;
            try {
                const response = await fetch('{{ route('customer.checkout') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        table_id: this.tableId,
                        customer_name: this.customerName,
                        items: this.cart.map(item => ({
                            product_id: item.id,
                            qty: item.qty,
                            price: item.price
                        }))
                    })
                });

                const result = await response.json();
                if (result.success) {
                    window.location.href = '/order-success/' + result.order_id;
                } else {
                    alert('Order failed: ' + result.message);
                }
            } catch (error) {
                console.error(error);
                alert('Something went wrong. Please try again.');
            } finally {
                this.processing = false;
            }
        }
    }
}
</script>

<style>
.no-scrollbar::-webkit-scrollbar { display: none; }
.no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
[x-cloak] { display: none !important; }
</style>
@endsection
