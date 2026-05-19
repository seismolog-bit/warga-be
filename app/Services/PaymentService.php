<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function processPayment(array $data)
    {
        return DB::transaction(function () use ($data) {
            $order = Order::findOrFail($data['order_id']);
            
            $payment = Payment::create([
                'order_id' => $order->id,
                'method' => $data['method'],
                'amount' => $data['amount'],
                'reference_number' => $data['reference_number'] ?? null,
                'paid_at' => now(),
            ]);

            \App\Helpers\ActivityLogHelper::log('Payment', "Processed payment of Rp {$data['amount']} for Invoice: {$order->invoice_number}");

            // Hitung total yang sudah dibayar
            $totalPaid = Payment::where('order_id', $order->id)->sum('amount');

            // Jika sudah lunas atau lebih (kembalian tidak dihitung sebagai payment)
            if ($totalPaid >= $order->grand_total) {
                $order->update([
                    'payment_status' => 'paid',
                    'payment_method' => $data['method'] // Terakhir digunakan
                ]);

                // Update status meja jadi available kembali jika dine-in
                if ($order->order_type === 'dine-in' && $order->table_id) {
                    \App\Models\Table::where('id', $order->table_id)->update(['status' => 'available']);
                }
            } else {
                $order->update(['payment_status' => 'pending']);
            }

            return $payment;
        });
    }
}
