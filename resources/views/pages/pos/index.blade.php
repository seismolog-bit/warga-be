@extends('layouts.app')

@section('content')
    <div x-data="posSystem()" class="relative overflow-hidden h-[calc(100vh-140px)]">
        
        <div class="grid grid-cols-12 gap-6 h-full">
            <!-- Products Section (Left) -->
            <div class="col-span-12 lg:col-span-8 flex flex-col gap-6 overflow-hidden">
                <x-common.component-card title="Menu Warmindo">
                    <!-- Category Filter -->
                    <div class="flex gap-2 overflow-x-auto pb-4 no-scrollbar">
                        <button @click="activeCategory = 'all'" 
                            :class="activeCategory === 'all' ? 'bg-brand-500 text-white shadow-md' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400'" 
                            class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all whitespace-nowrap">
                            All Menu
                        </button>
                        @foreach($categories as $category)
                            <button @click="activeCategory = '{{ $category->slug }}'" 
                                :class="activeCategory === '{{ $category->slug }}' ? 'bg-brand-500 text-white shadow-md' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400'" 
                                class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all whitespace-nowrap">
                                {{ $category->name }}
                            </button>
                        @endforeach
                    </div>
                    
                    <!-- Product Grid -->
                    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 overflow-y-auto max-h-[60vh] pr-2 custom-scrollbar">
                        @foreach($products as $product)
                            <div x-show="activeCategory === 'all' || activeCategory === '{{ $product->category->slug }}'" 
                                 @click="addToCart({{ json_encode($product) }})"
                                 class="group p-3 border border-gray-100 dark:border-gray-800 rounded-2xl hover:border-brand-500 hover:shadow-lg bg-white dark:bg-white/[0.03] cursor-pointer transition-all flex flex-col">
                                <div class="h-24 bg-gray-50 dark:bg-gray-900 rounded-xl mb-3 overflow-hidden relative">
                                    @if($product->image)
                                        <img src="{{ Storage::url($product->image) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="flex h-full items-center justify-center text-gray-300 text-xs italic">No Image</div>
                                    @endif
                                    <div class="absolute bottom-1 right-1 bg-white/90 dark:bg-gray-800/90 px-2 py-0.5 rounded text-[10px] font-bold text-brand-500 shadow-sm">
                                        Stok: {{ $product->stock }}
                                    </div>
                                </div>
                                <h3 class="font-bold text-gray-800 dark:text-white text-sm line-clamp-1 group-hover:text-brand-500">{{ $product->name }}</h3>
                                <p class="text-brand-500 font-extrabold text-sm mt-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            </div>
                        @endforeach
                    </div>
                </x-common.component-card>
            </div>

            <!-- Cart Section (Right) -->
            <div class="col-span-12 lg:col-span-4 flex flex-col gap-6 overflow-hidden">
                <x-common.component-card title="Order Details" class="flex-1 flex flex-col overflow-hidden">
                    <div class="grid grid-cols-2 gap-2 mb-4 bg-gray-50 dark:bg-gray-900 p-1 rounded-xl">
                        <button @click="orderType = 'dine-in'" 
                            :class="orderType === 'dine-in' ? 'bg-white dark:bg-gray-800 shadow-sm text-brand-500' : 'text-gray-500'"
                            class="py-2 rounded-lg text-xs font-bold transition-all uppercase">Dine In</button>
                        <button @click="orderType = 'takeaway'" 
                            :class="orderType === 'takeaway' ? 'bg-white dark:bg-gray-800 shadow-sm text-brand-500' : 'text-gray-500'"
                            class="py-2 rounded-lg text-xs font-bold transition-all uppercase">Takeaway</button>
                    </div>

                    <div class="space-y-3 mb-6">
                        <div>
                            <label class="text-[10px] uppercase font-bold text-gray-400 mb-1 block">Customer Name</label>
                            <input type="text" x-model="customerName" placeholder="Guest" class="w-full bg-gray-50 dark:bg-gray-900 border-none rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500/20">
                        </div>
                        <div x-show="orderType === 'dine-in'" x-transition>
                            <label class="text-[10px] uppercase font-bold text-gray-400 mb-1 block">Table Number</label>
                            <select x-model="tableId" class="w-full bg-gray-50 dark:bg-gray-900 border-none rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500/20">
                                <option value="">Select Table</option>
                                @foreach($tables as $table)
                                    <option value="{{ $table->id }}">{{ $table->name }} ({{ $table->status }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto pr-2 custom-scrollbar space-y-4">
                        <template x-for="item in cart" :key="item.id">
                            <div class="flex justify-between items-center group">
                                <div class="flex-1 min-w-0 pr-4">
                                    <h4 class="font-bold text-gray-800 dark:text-white text-sm truncate" x-text="item.name"></h4>
                                    <span class="text-[10px] text-gray-400" x-text="'Rp ' + formatPrice(item.price)"></span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center bg-gray-100 dark:bg-gray-800 rounded-lg p-1">
                                        <button @click="updateQty(item.id, -1)" class="w-6 h-6 flex items-center justify-center text-gray-500 hover:text-brand-500">-</button>
                                        <span class="w-8 text-center text-xs font-bold" x-text="item.qty"></span>
                                        <button @click="updateQty(item.id, 1)" class="w-6 h-6 flex items-center justify-center text-gray-500 hover:text-brand-500">+</button>
                                    </div>
                                    <span class="w-20 text-right font-bold text-sm text-gray-800 dark:text-white" x-text="formatPrice(item.price * item.qty)"></span>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="border-t border-dashed border-gray-100 dark:border-gray-800 pt-4 mt-4 space-y-3">
                        <div class="flex justify-between font-extrabold text-xl text-brand-500">
                            <span>Total</span>
                            <span x-text="'Rp ' + formatPrice(cartTotal)"></span>
                        </div>
                        
                        <button @click="openPaymentModal()" 
                            :disabled="cart.length === 0 || (orderType === 'dine-in' && !tableId)"
                            :class="cart.length === 0 || (orderType === 'dine-in' && !tableId) ? 'cursor-not-allowed opacity-50' : 'cursor-pointer hover:bg-brand-600'"
                            class="w-full mt-4 bg-brand-500 text-white py-4 rounded-2xl font-bold shadow-lg shadow-brand-500/20 transition-all flex items-center justify-center gap-2">
                            <span>Checkout / Bayar</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </button>
                    </div>
                </x-common.component-card>
            </div>
        </div>

        <!-- Global Payment Modal Component -->
        <x-pos.payment-modal />
    </div>
@endsection

@push('scripts')
    <script>
        function posSystem() {
            return {
                activeCategory: 'all',
                orderType: 'dine-in',
                tableId: '',
                customerName: '',
                cart: [],
                showPaymentModal: false,
                paymentMethod: 'cash',
                amountReceived: 0,
                change: 0,
                processing: false,
                paymentAmount: 0,
                isSplitBill: false,
                allowPayLater: true,

                get cartTotal() {
                    return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
                },

                addToCart(product) {
                    const existing = this.cart.find(i => i.id === product.id);
                    if (existing) {
                        existing.qty++;
                    } else {
                        this.cart.push({ id: product.id, name: product.name, price: product.price, qty: 1 });
                    }
                },

                updateQty(id, delta) {
                    const item = this.cart.find(i => i.id === id);
                    if (item) {
                        item.qty += delta;
                        if (item.qty <= 0) this.cart = this.cart.filter(i => i.id !== id);
                    }
                },

                formatPrice(price) {
                    return new Intl.NumberFormat('id-ID').format(price);
                },

                openPaymentModal() {
                    this.paymentAmount = this.cartTotal;
                    this.amountReceived = this.cartTotal;
                    this.calculateChange();
                    this.showPaymentModal = true;
                },

                calculateChange() {
                    if (this.isSplitBill) {
                        this.change = 0;
                    } else {
                        this.change = this.amountReceived - this.paymentAmount;
                    }
                },

                async processTransaction() {
                    if (this.processing) return;
                    this.processing = true;
                    try {
                        // 1. Simpan Order
                        const orderRes = await fetch('{{ route('pos.store') }}', {
                            method: 'POST',
                            headers: { 
                                'Content-Type': 'application/json', 
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                order_type: this.orderType,
                                table_id: this.orderType === 'dine-in' ? this.tableId : null,
                                customer_name: this.customerName || 'Guest',
                                items: this.cart.map(i => ({ product_id: i.id, qty: i.qty, price: i.price }))
                            })
                        });
                        const orderData = await orderRes.json();

                        if (orderData.success) {
                            // 2. Proses Pembayaran (Jika bukan Bayar Nanti)
                            if (this.paymentMethod !== 'later') {
                                await fetch('{{ route('pos.payment') }}', {
                                    method: 'POST',
                                    headers: { 
                                        'Content-Type': 'application/json', 
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        order_id: orderData.order_id,
                                        method: this.paymentMethod,
                                        amount: this.isSplitBill ? this.amountReceived : this.paymentAmount
                                    })
                                });

                                // 3. Cetak Struk via Bridge
                                if (window.NativeBridge) {
                                    window.NativeBridge.printReceipt({
                                        order_id: orderData.order_id,
                                        customer: this.customerName || 'Guest',
                                        total: this.cartTotal,
                                        items: this.cart
                                    });
                                }
                                alert('Transaksi Berhasil!');
                            } else {
                                alert('Pesanan Tersimpan! (Bayar Nanti)');
                            }
                            location.reload();
                        } else {
                            alert('Gagal: ' + (orderData.message || 'Terjadi kesalahan'));
                        }
                    } catch (e) {
                        console.error(e);
                        alert('Error: ' + e.message);
                    } finally {
                        this.processing = false;
                    }
                }
            }
        }
    </script>
@endpush

<style>
    [x-cloak] { display: none !important; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
