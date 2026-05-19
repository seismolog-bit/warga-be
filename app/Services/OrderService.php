<?php

namespace App\Services;

use App\Repositories\OrderRepository;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class OrderService
{
    protected $repository;

    public function __construct(OrderRepository $repository)
    {
        $this->repository = $repository;
    }

    public function createOrder(array $data)
    {
        $data['invoice_number'] = $this->generateInvoiceNumber();
        $data['order_type'] = $data['order_type'] ?? 'dine-in';
        $data['payment_method'] = $data['payment_method'] ?? 'midtrans';
        $data['payment_status'] = $data['payment_status'] ?? 'pending';
        $data['order_status'] = $data['order_status'] ?? 'pending';
        
        $items = $data['items'];
        unset($data['items']);

        return DB::transaction(function () use ($data, $items) {
            // Calculate totals
            $subtotal = 0;
            foreach ($items as &$item) {
                // Kurangi stok
                $product = \App\Models\Product::findOrFail($item['product_id']);
                if ($product->stock < $item['qty']) {
                    throw new \Exception("Stok {$product->name} tidak cukup.");
                }
                $product->decrement('stock', $item['qty']);
                
                $item['subtotal'] = $item['price'] * $item['qty'];
                $subtotal += $item['subtotal'];
            }

            $data['subtotal'] = $subtotal;
            $data['grand_total'] = $subtotal + ($data['tax'] ?? 0) - ($data['discount'] ?? 0);

            $order = $this->repository->create($data, $items);

            // Update status meja jika dine-in
            if ($order->order_type === 'dine-in' && $order->table_id) {
                \App\Models\Table::where('id', $order->table_id)->update(['status' => 'occupied']);
            }

            event(new \App\Events\OrderPlaced($order));

            return $order;
        });
    }

    protected function generateInvoiceNumber()
    {
        $prefix = 'INV-' . Carbon::now()->format('Ymd');
        $random = strtoupper(Str::random(4));
        return $prefix . '-' . $random;
    }

    public function getOrderDetails($id)
    {
        return $this->repository->find($id);
    }

    public function updateOrderStatus($id, $status)
    {
        return $this->repository->updateStatus($id, $status);
    }
}
