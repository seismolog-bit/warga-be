@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Riwayat Transaksi" />

    <div class="space-y-6">
        <!-- Date Filter -->
        <form method="GET" class="flex items-end gap-4 bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm">
            <div class="w-64">
                <label class="block text-[10px] uppercase font-bold text-gray-400 mb-2">Pilih Tanggal</label>
                <input type="date" name="date" value="{{ $date }}" class="w-full h-11 rounded-xl border-gray-200 dark:bg-gray-900 dark:border-gray-700 px-4">
            </div>
            <button type="submit" class="bg-brand-500 hover:bg-brand-600 text-white px-8 h-11 rounded-xl font-bold transition-all shadow-lg shadow-brand-500/20">Cek Transaksi</button>
        </form>

        <x-common.component-card title="Daftar Transaksi">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left border-b border-gray-100 dark:border-gray-800">
                            <th class="px-4 py-4 text-[10px] font-bold uppercase text-gray-400">Invoice</th>
                            <th class="px-4 py-4 text-[10px] font-bold uppercase text-gray-400">Meja / Customer</th>
                            <th class="px-4 py-4 text-[10px] font-bold uppercase text-gray-400">Total</th>
                            <th class="px-4 py-4 text-[10px] font-bold uppercase text-gray-400">Tipe</th>
                            <th class="px-4 py-4 text-[10px] font-bold uppercase text-gray-400">Metode</th>
                            <th class="px-4 py-4 text-[10px] font-bold uppercase text-gray-400">Pembayaran</th>
                            <th class="px-4 py-4 text-[10px] font-bold uppercase text-gray-400">Status Order</th>
                            <th class="px-4 py-4 text-[10px] font-bold uppercase text-gray-400 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                        @forelse ($orders as $order)
                            <tr>
                                <td class="px-4 py-4">
                                    <p class="font-bold text-gray-800 dark:text-white text-sm">{{ $order->invoice_number }}</p>
                                    <p class="text-[10px] text-gray-400">{{ $order->created_at->format('H:i') }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-bold text-gray-800 dark:text-white text-sm">{{ $order->table->name ?? 'Takeaway' }}</p>
                                    <p class="text-[10px] text-gray-400">{{ $order->customer_name }}</p>
                                </td>
                                <td class="px-4 py-4 font-black text-brand-500 text-sm">
                                    Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4">
                                    <span class="px-2 py-1 rounded-lg text-[10px] font-black uppercase {{ $order->order_type === 'dine-in' ? 'bg-blue-50 text-blue-600' : 'bg-orange-50 text-orange-600' }}">
                                        {{ $order->order_type }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-xs font-bold text-gray-500 uppercase italic">
                                    {{ $order->payment_method ?? '-' }}
                                </td>
                                <td class="px-4 py-4">
                                    <span class="px-2 py-1 rounded-lg text-[10px] font-black uppercase {{ $order->payment_status === 'paid' ? 'bg-success-50 text-success-600' : 'bg-error-50 text-error-600' }}">
                                        {{ $order->payment_status }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="px-2 py-1 rounded-lg text-[10px] font-black uppercase 
                                        @if($order->order_status === 'pending') bg-gray-100 text-gray-600
                                        @elseif($order->order_status === 'cooking') bg-brand-50 text-brand-600
                                        @elseif($order->order_status === 'ready') bg-yellow-50 text-yellow-600
                                        @elseif($order->order_status === 'served') bg-blue-50 text-blue-600
                                        @elseif($order->order_status === 'completed') bg-success-50 text-success-600
                                        @elseif($order->order_status === 'cancelled') bg-error-50 text-error-600
                                        @endif">
                                        {{ $order->order_status }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-right">
                                    <a href="{{ route('admin.transactions.show', $order->id) }}" class="text-brand-500 hover:text-brand-600 font-bold text-xs underline">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-gray-400 italic">Tidak ada transaksi pada tanggal ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        </x-common.component-card>
    </div>
@endsection
