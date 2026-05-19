<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use App\Services\CategoryService;
use App\Services\TableService;
use App\Services\OrderService;
use App\Services\MidtransService;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    protected $productService;
    protected $categoryService;
    protected $tableService;
    protected $orderService;
    protected $midtransService;
    protected $paymentService;

    public function __construct(
        ProductService $productService,
        CategoryService $categoryService,
        TableService $tableService,
        OrderService $orderService,
        MidtransService $midtransService,
        PaymentService $paymentService
    ) {
        $this->productService = $productService;
        $this->categoryService = $categoryService;
        $this->tableService = $tableService;
        $this->orderService = $orderService;
        $this->midtransService = $midtransService;
        $this->paymentService = $paymentService;
    }

    public function index(Request $request)
    {
        $tableId = $request->query('table_id');
        
        if (!$tableId) {
            return redirect()->route('error-404');
        }

        $table = $this->tableService->getAllTables()->where('id', $tableId)->first();
        if (!$table) {
            return redirect()->route('error-404');
        }

        $categories = $this->categoryService->getAllCategories();
        $products = $this->productService->getAllProducts();

        return view('pages.customer.index', [
            'title' => 'Order for ' . $table->name,
            'table' => $table,
            'categories' => $categories,
            'products' => $products
        ]);
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'table_id' => 'required|exists:tables,id',
            'customer_name' => 'nullable|string|max:255',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric',
            'items.*.notes' => 'nullable|string',
        ]);

        $order = $this->orderService->createOrder($data);
        $order->load('items.product');
        
        // Get Snap Token from Midtrans
        $snapToken = $this->midtransService->getSnapToken($order);

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully.',
            'order_id' => $order->id,
            'invoice_number' => $order->invoice_number,
            'snap_token' => $snapToken
        ]);
    }

    public function callback(Request $request)
    {
        $notification = $this->midtransService->handleNotification($request->all());
        
        $order = \App\Models\Order::where('invoice_number', $notification->order_id)->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $transactionStatus = $notification->transaction_status;
        $type = $notification->payment_type;
        $fraudStatus = $notification->fraud_status;

        if ($transactionStatus == 'capture') {
            if ($type == 'credit_card') {
                if ($fraudStatus == 'challenge') {
                    $order->update(['payment_status' => 'pending']);
                } else {
                    $this->paymentService->processPayment([
                        'order_id' => $order->id,
                        'method' => 'midtrans',
                        'amount' => $order->grand_total,
                        'reference_number' => $notification->transaction_id
                    ]);
                }
            }
        } elseif ($transactionStatus == 'settlement') {
            $this->paymentService->processPayment([
                'order_id' => $order->id,
                'method' => 'midtrans',
                'amount' => $order->grand_total,
                'reference_number' => $notification->transaction_id
            ]);
        } elseif ($transactionStatus == 'pending') {
            $order->update(['payment_status' => 'pending']);
        } elseif ($transactionStatus == 'deny') {
            $order->update(['payment_status' => 'failed']);
        } elseif ($transactionStatus == 'expire') {
            $order->update(['payment_status' => 'expired']);
        } elseif ($transactionStatus == 'cancel') {
            $order->update(['payment_status' => 'cancelled']);
        }

        return response()->json(['message' => 'Callback handled']);
    }
    
    public function success($id)
    {
        $order = $this->orderService->getOrderDetails($id);
        return view('pages.customer.success', [
            'title' => 'Order Success',
            'order' => $order
        ]);
    }
}
