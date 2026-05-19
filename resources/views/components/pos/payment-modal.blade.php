<!-- resources/views/components/pos/payment-modal.blade.php -->
<div x-show="showPaymentModal" 
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-99999 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" x-cloak>
    
    <div class="bg-white dark:bg-gray-800 rounded-3xl w-full max-w-lg shadow-2xl overflow-hidden" @click.away="showPaymentModal = false">
        <div class="p-6 border-b dark:border-gray-700 flex justify-between items-center">
            <h2 class="text-xl font-extrabold text-gray-800 dark:text-white">Pembayaran</h2>
            <button @click="showPaymentModal = false" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <div class="p-8">
            <div class="text-center mb-8">
                <span class="text-gray-500 text-sm">Jumlah yang harus dibayar</span>
                <h1 class="text-4xl font-black text-brand-500 mt-1" x-text="'Rp ' + formatPrice(paymentAmount)"></h1>
                <template x-if="isSplitBill">
                    <p class="text-[10px] text-orange-500 font-bold uppercase mt-2">Mode: Split Bill / Cicil</p>
                </template>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-8">
                <button @click="paymentMethod = 'cash'" 
                    :class="paymentMethod === 'cash' ? 'border-brand-500 bg-brand-50 dark:bg-brand-500/10 text-brand-500' : 'border-gray-100 dark:border-gray-700'"
                    class="p-4 border-2 rounded-2xl flex flex-col items-center gap-2 transition-all font-bold uppercase text-xs tracking-widest">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Cash
                </button>
                <button @click="paymentMethod = 'qris'" 
                    :class="paymentMethod === 'qris' ? 'border-brand-500 bg-brand-50 dark:bg-brand-500/10 text-brand-500' : 'border-gray-100 dark:border-gray-700'"
                    class="p-4 border-2 rounded-2xl flex flex-col items-center gap-2 transition-all font-bold uppercase text-xs tracking-widest">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h1M12 4h4m1 0h4v4m0 1v4m-1 1h.01M2 8h2M2 12h2M2 16h2M5 21h6M5 3h6m0 5h.01m4 4h.01M4 8h.01M4 12h.01M4 16h.01M15 15h.01m-5-5h.01m-4 4h.01"></path></svg>
                    QRIS
                </button>
                
                <!-- Opsi Bayar Nanti hanya muncul jika dipicu dari POS Baru -->
                <template x-if="allowPayLater">
                    <button @click="paymentMethod = 'later'" 
                        :class="paymentMethod === 'later' ? 'border-orange-500 bg-orange-50 dark:bg-orange-500/10 text-orange-500' : 'border-gray-100 dark:border-gray-700'"
                        class="col-span-2 p-4 border-2 rounded-2xl flex items-center justify-center gap-3 transition-all font-bold uppercase text-xs tracking-widest">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-12 0 9 9 0 0112 0z"></path></svg>
                        Bayar Nanti (Simpan Order)
                    </button>
                </template>
            </div>

            <div x-show="paymentMethod !== 'later'" class="mb-8" x-transition>
                <div class="flex justify-between items-center mb-2">
                    <label class="text-[10px] uppercase font-bold text-gray-400 block">Jumlah Bayar</label>
                    <button @click="isSplitBill = !isSplitBill" class="text-[10px] font-bold text-brand-500 underline uppercase" x-text="isSplitBill ? 'Bayar Penuh' : 'Split Bill / Cicil'"></button>
                </div>
                
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-gray-400">Rp</span>
                    <input type="number" x-model.number="amountReceived" @input="calculateChange()" 
                        :readonly="!isSplitBill && paymentMethod === 'qris'"
                        class="w-full bg-gray-50 dark:bg-gray-900 border-none rounded-2xl pl-12 pr-4 py-4 text-xl font-bold focus:ring-brand-500 text-gray-800 dark:text-white">
                </div>

                <div x-show="paymentMethod === 'cash' && !isSplitBill" class="mt-4 flex justify-between items-center p-4 bg-gray-50 dark:bg-gray-900 rounded-2xl" x-transition>
                    <span class="text-sm font-medium text-gray-500">Kembalian</span>
                    <span class="text-lg font-black" :class="change < 0 ? 'text-error-500' : 'text-gray-800 dark:text-white'" x-text="'Rp ' + formatPrice(change)"></span>
                </div>
            </div>

            <button @click="processTransaction()" 
                :disabled="processing || (paymentMethod === 'cash' && !isSplitBill && change < 0) || (isSplitBill && amountReceived <= 0)"
                class="w-full bg-success-500 hover:bg-success-600 disabled:opacity-50 text-white py-5 rounded-2xl font-black text-lg shadow-xl shadow-success-500/20 transition-all uppercase">
                <span x-show="!processing" x-text="paymentMethod === 'later' ? 'Simpan Order' : (isSplitBill ? 'Bayar Sebagian' : 'Bayar Lunas')"></span>
                <span x-show="processing">Memproses...</span>
            </button>
        </div>
    </div>
</div>
