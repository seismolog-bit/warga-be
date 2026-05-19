@extends('layouts.app')

@section('content')
    <div x-data="paymentSystem()" class="max-w-4xl mx-auto space-y-6">
        <x-common.page-breadcrumb pageTitle="Detail Transaksi" />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left: Order Details -->
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white dark:bg-gray-800 rounded-3xl border border-gray-100 dark:border-gray-700 shadow-xl overflow-hidden relative">
                    <!-- Header Struk Style -->
                    <div class="p-8 bg-brand-500 text-white text-center relative">
                        @if($order->order_status === 'cancelled')
                            <div class="absolute inset-0 bg-red-600/90 flex items-center justify-center z-10">
                                <h1 class="text-4xl font-black rotate-[-10deg] border-4 border-white px-4 py-2">CANCELLED</h1>
                            </div>
                        @endif
                        <h2 class="text-2xl font-black">{{ $order->invoice_number }}</h2>
                        <p class="text-white/70 text-sm mt-1 uppercase tracking-widest font-bold">{{ $order->order_type }} | {{ $order->payment_status }}</p>
                    </div>

                    <div class="p-8">
                        <!-- Status Stepper Sederhana -->
                        <div class="flex justify-between mb-8">
                            <div class="text-center flex-1">
                                <div class="w-8 h-8 rounded-full mx-auto flex items-center justify-center {{ in_array($order->order_status, ['pending','cooking','ready','served','completed']) ? 'bg-brand-500 text-white' : 'bg-gray-100 text-gray-400' }} mb-1">1</div>
                                <p class="text-[10px] font-bold text-gray-500 uppercase">Dapur</p>
                            </div>
                            <div class="h-0.5 flex-1 bg-gray-100 mt-4 mx-2"></div>
                            <div class="text-center flex-1">
                                <div class="w-8 h-8 rounded-full mx-auto flex items-center justify-center {{ $order->payment_status === 'paid' ? 'bg-success-500 text-white' : 'bg-gray-100 text-gray-400' }} mb-1">2</div>
                                <p class="text-[10px] font-bold text-gray-500 uppercase">Bayar</p>
                            </div>
                            <div class="h-0.5 flex-1 bg-gray-100 mt-4 mx-2"></div>
                            <div class="text-center flex-1">
                                <div class="w-8 h-8 rounded-full mx-auto flex items-center justify-center {{ $order->order_status === 'completed' ? 'bg-brand-500 text-white' : 'bg-gray-100 text-gray-400' }} mb-1">3</div>
                                <p class="text-[10px] font-bold text-gray-500 uppercase">Selesai</p>
                            </div>
                        </div>

                        <!-- Items -->
                        <div class="space-y-4 mb-8">
                            @foreach($order->items as $item)
                                <div class="flex justify-between items-start text-sm">
                                    <div class="flex-1">
                                        <p class="font-bold text-gray-800 dark:text-white">{{ $item->product->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                    </div>
                                    <p class="font-bold text-gray-800 dark:text-white">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-t border-dashed border-gray-200 dark:border-gray-700 my-6"></div>

                        <div class="space-y-2">
                            <div class="flex justify-between text-gray-500 text-sm">
                                <span>Total Tagihan</span>
                                <span class="font-bold">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-xl font-black text-brand-500 pt-2">
                                <span>GRAND TOTAL</span>
                                <span>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Main Actions -->
                        <div class="mt-10 pt-6 border-t dark:border-gray-700 space-y-3">
                            @if($order->order_status !== 'cancelled' && $order->order_status !== 'completed')
                                <div class="grid grid-cols-2 gap-3">
                                    <form action="{{ route('admin.transactions.complete', $order->id) }}" method="POST" class="col-span-1">
                                        @csrf
                                        <button type="submit" class="w-full py-3 bg-brand-500 hover:bg-brand-600 text-white rounded-xl font-bold text-sm shadow-lg shadow-brand-500/20 transition-all">Selesaikan Pesanan</button>
                                    </form>
                                    <form action="{{ route('admin.transactions.cancel', $order->id) }}" method="POST" class="col-span-1" onsubmit="return confirm('Batalkan pesanan ini? Stok akan dikembalikan.')">
                                        @csrf
                                        <button type="submit" class="w-full py-3 bg-white border border-red-200 text-red-500 hover:bg-red-50 rounded-xl font-bold text-sm transition-all">Batalkan Pesanan</button>
                                    </form>
                                </div>
                            @endif
                            
                            <div class="flex gap-4">
                                <a href="{{ route('admin.transactions.index', ['date' => $order->created_at->format('Y-m-d')]) }}" class="flex-1 py-3 text-center bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-white rounded-xl font-bold text-sm">Kembali</a>
                                <button onclick="window.print()" class="flex-1 py-3 bg-gray-800 text-white rounded-xl font-bold text-sm shadow-lg">Cetak Struk</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Payment Management -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Payment Summary Card -->
                <x-common.component-card title="Manajemen Pembayaran">
                    <div class="space-y-4">
                        <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-2xl">
                            <div class="flex justify-between text-success-600 text-sm mb-1">
                                <span>Telah Dibayar</span>
                                <span class="font-bold">Rp {{ number_format($amountPaid, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between pt-2 border-t border-gray-200 dark:border-gray-700 mt-2">
                                <span class="text-sm font-bold {{ $remainingBalance > 0 ? 'text-error-500' : 'text-gray-500' }}">
                                    {{ $remainingBalance > 0 ? 'Kekurangan' : 'LUNAS' }}
                                </span>
                                <span class="text-lg font-black {{ $remainingBalance > 0 ? 'text-error-500' : 'text-success-500' }}">
                                    Rp {{ number_format($remainingBalance, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        @if($order->order_status !== 'cancelled' && $remainingBalance > 0)
                            <button @click="openPaymentModal()" class="w-full py-4 bg-success-500 hover:bg-success-600 text-white rounded-2xl font-black flex items-center justify-center gap-2 shadow-lg shadow-success-500/20 transition-all uppercase tracking-wider">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                Bayar / Cicil
                            </button>
                        @endif

                        <!-- Payment History -->
                        <div class="pt-4">
                            <h4 class="text-[10px] font-bold text-gray-400 uppercase mb-3 tracking-widest">Riwayat Pembayaran</h4>
                            <div class="space-y-3">
                                @forelse($payments as $payment)
                                    <div class="flex justify-between items-center p-3 border border-gray-100 dark:border-gray-700 rounded-xl bg-white dark:bg-white/[0.02] group">
                                        <div>
                                            <p class="text-xs font-black text-gray-800 dark:text-white uppercase">{{ $payment->method }}</p>
                                            <p class="text-[10px] text-gray-500">{{ $payment->paid_at->format('H:i') }}</p>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="text-sm font-bold text-success-600">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                                            
                                            <!-- Void/Delete Payment (Untuk Admin/Owner jika salah input) -->
                                            @if($order->order_status !== 'completed')
                                                <form action="{{ route('admin.payments.destroy', $payment->id) }}" method="POST" onsubmit="return confirm('Hapus data pembayaran ini? Sisa tagihan akan kembali bertambah.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-gray-300 hover:text-red-500 transition-colors">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-center text-xs text-gray-400 italic py-4">Belum ada pembayaran.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </x-common.component-card>
                
                <!-- Extra Info -->
                <div class="p-6 bg-brand-50 dark:bg-brand-500/10 rounded-3xl border border-brand-100 dark:border-brand-500/20">
                    <h4 class="font-bold text-brand-600 text-sm mb-2">Informasi Tambahan</h4>
                    <ul class="text-xs text-brand-700/80 dark:text-brand-400 space-y-2">
                        <li class="flex gap-2"><span>•</span> Meja akan otomatis tersedia jika status pesanan dibatalkan atau lunas.</li>
                        <li class="flex gap-2"><span>•</span> Pembayaran "Split Bill" didukung dengan membayar sebagian dari total kekurangan.</li>
                        <li class="flex gap-2"><span>•</span> Penghapusan riwayat pembayaran hanya diperbolehkan jika pesanan belum "Completed".</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Global Payment Modal Component -->
        <x-pos.payment-modal />
    </div>
@endsection

@push('scripts')
    <script>
        function paymentSystem() {
            return {
                showPaymentModal: false,
                paymentMethod: 'cash',
                amountReceived: 0,
                change: 0,
                processing: false,
                paymentAmount: {{ $remainingBalance }},
                remainingBalance: {{ $remainingBalance }},
                isSplitBill: false,
                allowPayLater: false,

                formatPrice(price) {
                    return new Intl.NumberFormat('id-ID').format(price);
                },

                openPaymentModal() {
                    this.amountReceived = this.remainingBalance;
                    this.calculateChange();
                    this.showPaymentModal = true;
                },

                calculateChange() {
                    if (this.isSplitBill) {
                        this.change = 0;
                    } else {
                        this.change = this.amountReceived - this.remainingBalance;
                    }
                },

                async processTransaction() {
                    if (this.processing) return;
                    this.processing = true;
                    try {
                        const response = await fetch('{{ route('pos.payment') }}', {
                            method: 'POST',
                            headers: { 
                                'Content-Type': 'application/json', 
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                order_id: '{{ $order->id }}',
                                method: this.paymentMethod,
                                amount: this.isSplitBill ? this.amountReceived : this.remainingBalance
                            })
                        });

                        const result = await response.json();
                        if (result.success) {
                            if (window.NativeBridge) {
                                window.NativeBridge.printReceipt({
                                    order_id: '{{ $order->id }}',
                                    customer: '{{ $order->customer_name ?? 'Guest' }}',
                                    total: {{ $order->grand_total }},
                                    items: @json($order->items)
                                });
                            }
                            alert('Pembayaran Berhasil!');
                            location.reload();
                        } else {
                            alert('Gagal: ' + (result.message || 'Terjadi kesalahan'));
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
</style>
