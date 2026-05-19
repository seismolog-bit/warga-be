@extends('layouts.app')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($orders as $order)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 p-5">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="font-bold text-gray-800 dark:text-white text-lg">
                            {{ $order->order_type === 'takeaway' ? 'TAKEAWAY' : ($order->table->name ?? 'Meja ?') }}
                        </h3>
                        <p class="text-xs text-gray-500">{{ $order->invoice_number }}</p>
                    </div>
                    <div class="flex flex-col items-end gap-1">
                        <span class="px-2 py-1 bg-brand-50 text-brand-600 rounded text-[10px] font-bold uppercase">{{ $order->order_status }}</span>
                        @if($order->payment_status === 'paid')
                            <span class="px-2 py-0.5 bg-success-500 text-white rounded text-[8px] font-black uppercase tracking-widest">PAID</span>
                        @else
                            <span class="px-2 py-0.5 bg-gray-100 text-gray-400 rounded text-[8px] font-black uppercase tracking-widest">UNPAID</span>
                        @endif
                    </div>
                </div>
                
                <ul class="space-y-2 mb-4">
                    @foreach($order->items as $item)
                        <li class="flex justify-between text-sm text-gray-600 dark:text-gray-300">
                            <span>{{ $item->qty }}x {{ $item->product->name }}</span>
                            @if($item->notes) <span class="text-[10px] italic text-red-500">({{ $item->notes }})</span> @endif
                        </li>
                    @endforeach
                </ul>

                <div class="flex gap-2">
                    @if($order->order_status == 'pending')
                        <button onclick="updateStatus('{{ $order->id }}', 'cooking')" class="flex-1 bg-brand-500 text-white py-2 rounded-lg text-sm font-bold">Start</button>
                    @elseif($order->order_status == 'cooking')
                        <button onclick="updateStatus('{{ $order->id }}', 'ready')" class="flex-1 bg-green-500 text-white py-2 rounded-lg text-sm font-bold">Ready</button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <script>
        function updateStatus(id, status) {
            if (!confirm(`Ubah status pesanan menjadi ${status}?`)) return;

            fetch(`/admin/kitchen/${id}/status`, {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json', 
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Gagal memperbarui status: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan koneksi atau server.');
            });
        }
    </script>
@endsection
