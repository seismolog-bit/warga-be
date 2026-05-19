<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\Product;

class OrderObserver
{
    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        // Jika status order berubah menjadi 'completed' atau 'cancelled'
        // kita bisa mengembalikan stok atau melakukan logic lain.
        // Untuk tahap ini, kita fokus pada pengurangan stok saat order dibuat (di OrderService)
        // dan penanganan jika order dicancel.
        
        if ($order->isDirty('order_status') && $order->order_status === 'cancelled') {
            foreach ($order->items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->increment('stock', $item->qty);
                }
            }

            // Reset meja jadi available jika dine-in
            if ($order->order_type === 'dine-in' && $order->table_id) {
                \App\Models\Table::where('id', $order->table_id)->update(['status' => 'available']);
            }
        }
    }
}
