<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', Carbon::today()->format('Y-m-d'));

        $orders = Order::with(['table', 'creator'])
            ->whereDate('created_at', $date)
            ->latest()
            ->paginate(20);

        return view('pages.admin.transactions.index', [
            'title' => 'Riwayat Transaksi',
            'orders' => $orders,
            'date' => $date
        ]);
    }

    public function show($id)
    {
        $order = Order::with(['table', 'items.product', 'creator', 'items'])->findOrFail($id);
        $payments = \App\Models\Payment::where('order_id', $order->id)->latest()->get();
        
        $amountPaid = $payments->sum('amount');
        $remainingBalance = $order->grand_total - $amountPaid;

        return view('pages.admin.transactions.show', [
            'title' => 'Detail Transaksi #' . $order->invoice_number,
            'order' => $order,
            'payments' => $payments,
            'amountPaid' => $amountPaid,
            'remainingBalance' => $remainingBalance
        ]);
    }

    public function complete($id)
    {
        $order = Order::findOrFail($id);
        $order->update(['order_status' => 'completed']);
        
        \App\Helpers\ActivityLogHelper::log('Complete Order', "Order #{$order->invoice_number} marked as completed");
        
        return redirect()->back()->with('success', 'Pesanan telah diselesaikan.');
    }

    public function cancel($id)
    {
        $order = Order::findOrFail($id);
        $order->update(['order_status' => 'cancelled']);
        
        \App\Helpers\ActivityLogHelper::log('Cancel Order', "Order #{$order->invoice_number} cancelled");
        
        return redirect()->back()->with('success', 'Pesanan telah dibatalkan.');
    }

    public function deletePayment($id)
    {
        $payment = \App\Models\Payment::findOrFail($id);
        $order = $payment->order;

        \App\Helpers\ActivityLogHelper::log('Delete Payment', "Deleted payment of Rp {$payment->amount} for #{$order->invoice_number}");
        
        $payment->delete();

        // Recalculate order payment status
        $totalPaid = \App\Models\Payment::where('order_id', $order->id)->sum('amount');
        if ($totalPaid < $order->grand_total) {
            $order->update(['payment_status' => 'pending']);
        }

        return redirect()->back()->with('success', 'Riwayat pembayaran berhasil dihapus.');
    }
}
