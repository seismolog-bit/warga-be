<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-4 md:gap-6">
    <!-- Card Pendapatan Hari Ini -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
        <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-xl dark:bg-gray-800">
            <svg class="fill-gray-800 dark:fill-white/90" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z" fill="currentColor"/>
            </svg>
        </div>
        <div class="flex items-end justify-between mt-5">
            <div>
                <span class="text-sm text-gray-500 dark:text-gray-400">Pendapatan Hari Ini</span>
                <h4 class="mt-2 font-bold text-gray-800 text-title-sm dark:text-white/90">Rp {{ number_format($todayRevenue ?? 0, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>

    <!-- Card Pesanan Hari Ini -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
        <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-xl dark:bg-gray-800">
            <svg class="fill-gray-800 dark:fill-white/90" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M17 18H7V6h10c1.1 0 2 .9 2 2v8c0 1.1-.9 2-2 2zm-1-9V7H8v2h8zm-8 4h8v-2H8v2z" fill="currentColor"/>
            </svg>
        </div>
        <div class="flex items-end justify-between mt-5">
            <div>
                <span class="text-sm text-gray-500 dark:text-gray-400">Pesanan Hari Ini</span>
                <h4 class="mt-2 font-bold text-gray-800 text-title-sm dark:text-white/90">{{ $todayOrders ?? 0 }}</h4>
            </div>
        </div>
    </div>

    <!-- Card Meja Terpakai -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
        <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-xl dark:bg-gray-800">
            <svg class="fill-gray-800 dark:fill-white/90" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M22 6h-8a1 1 0 00-1 1v2h-2V7a1 1 0 00-1-1H2a1 1 0 00-1 1v10a1 1 0 001 1h8a1 1 0 001-1v-2h2v2a1 1 0 001 1h8a1 1 0 001-1V7a1 1 0 00-1-1zM9 16H3V8h6v8zm12 0h-6V8h6v8z" fill="currentColor"/>
            </svg>
        </div>
        <div class="flex items-end justify-between mt-5">
            <div>
                <span class="text-sm text-gray-500 dark:text-gray-400">Meja Terpakai</span>
                <h4 class="mt-2 font-bold text-gray-800 text-title-sm dark:text-white/90">{{ $occupiedTables ?? 0 }}</h4>
            </div>
        </div>
    </div>

    <!-- Card Produk Stok Menipis -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
        <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-xl dark:bg-gray-800">
            <svg class="fill-gray-800 dark:fill-white/90" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L1 21h22L12 2zm0 15a1 1 0 110-2 1 1 0 010 2zm0-4a1 1 0 01-1-1V9a1 1 0 112 0v3a1 1 0 01-1 1z" fill="currentColor"/>
            </svg>
        </div>
        <div class="flex items-end justify-between mt-5">
            <div>
                <span class="text-sm text-gray-500 dark:text-gray-400">Produk Stok Menipis</span>
                <h4 class="mt-2 font-bold text-error-500 text-title-sm dark:text-error-400">{{ $lowStockProductsCount ?? 0 }}</h4>
            </div>
        </div>
    </div>
</div>
