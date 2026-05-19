<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class KitchenController extends Controller
{
    public function index()
    {
        $orders = Order::with(['table', 'items.product'])
            ->whereIn('order_status', ['pending', 'cooking'])
            ->orderBy('payment_status', 'desc') // Utamakan yang sudah bayar (paid > pending)
            ->latest()
            ->get();

        return view('pages.kitchen.index', [
            'title' => 'Kitchen Display System',
            'orders' => $orders
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,cooking,ready,served,completed,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->update(['order_status' => $request->status]);
        
        return response()->json(['success' => true]);
    }
}
