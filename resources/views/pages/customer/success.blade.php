@extends('layouts.fullscreen-layout')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center p-4">
    <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden">
        <div class="bg-brand-500 p-8 text-center">
            <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h2 class="text-2xl font-bold text-white">Order Received!</h2>
            <p class="text-white/80 text-sm mt-1">Invoice: {{ $order->invoice_number }}</p>
        </div>

        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <p class="text-gray-500 text-xs uppercase tracking-wider font-semibold">Table</p>
                    <p class="text-gray-800 dark:text-white font-bold text-lg">{{ $order->table->name }}</p>
                </div>
                <div class="text-right">
                    <p class="text-gray-500 text-xs uppercase tracking-wider font-semibold">Status</p>
                    <div class="flex flex-col items-end gap-1">
                        <span class="inline-block rounded-full bg-yellow-50 px-3 py-1 text-[10px] font-bold text-yellow-700 dark:bg-yellow-500/15 dark:text-yellow-400">
                            Order: {{ ucfirst($order->order_status) }}
                        </span>
                        <span class="inline-block rounded-full px-3 py-1 text-[10px] font-bold {{ $order->payment_status === 'paid' ? 'bg-green-50 text-green-700 dark:bg-green-500/15 dark:text-green-400' : 'bg-blue-50 text-blue-700 dark:bg-blue-500/15 dark:text-blue-400' }}">
                            Payment: {{ ucfirst($order->payment_status) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="border-t border-dashed border-gray-200 dark:border-gray-700 my-4"></div>

            <div class="space-y-4">
                @foreach($order->items as $item)
                    <div class="flex justify-between text-sm">
                        <div class="flex gap-3">
                            <span class="font-bold text-brand-500">{{ $item->qty }}x</span>
                            <span class="text-gray-700 dark:text-gray-300">{{ $item->product->name }}</span>
                        </div>
                        <span class="font-semibold text-gray-800 dark:text-white">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-dashed border-gray-200 dark:border-gray-700 my-4"></div>

            <div class="flex justify-between items-center">
                <span class="text-gray-500 font-medium">Total Amount</span>
                <span class="text-xl font-bold text-brand-500">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
            </div>

            <div class="mt-8 space-y-3">
                <p class="text-center text-gray-500 text-xs">Please wait at your table. Our kitchen is preparing your delicious meal!</p>
                <a href="/pos?table_id={{ $order->table_id }}" class="block w-full py-3 text-center bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl font-bold transition hover:bg-gray-200 dark:hover:bg-gray-600">
                    Order More
                </a>
            </div>
        </div>
    </div>
    
    <p class="mt-6 text-gray-400 text-xs">Warmindo Bang Gaga System</p>
</div>
@endsection
