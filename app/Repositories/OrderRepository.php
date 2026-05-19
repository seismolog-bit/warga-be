<?php

namespace App\Repositories;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderRepository
{
    public function all()
    {
        return Order::with(['table', 'items.product'])->get();
    }

    public function find($id)
    {
        return Order::with(['table', 'items.product'])->findOrFail($id);
    }

    public function findByInvoice($invoiceNumber)
    {
        return Order::with(['table', 'items.product'])->where('invoice_number', $invoiceNumber)->firstOrFail();
    }

    public function create(array $data, array $items)
    {
        return DB::transaction(function () use ($data, $items) {
            $order = Order::create($data);

            foreach ($items as $item) {
                $order->items()->create($item);
            }

            return $order;
        });
    }

    public function updateStatus($id, $status)
    {
        $order = Order::findOrFail($id);
        $order->update(['order_status' => $status]);
        return $order;
    }

    public function updatePaymentStatus($id, $status)
    {
        $order = Order::findOrFail($id);
        $order->update(['payment_status' => $status]);
        return $order;
    }
}
