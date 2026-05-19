<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use App\Services\TableService;
use App\Services\CategoryService;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class POSController extends Controller
{
    protected $productService;
    protected $tableService;
    protected $categoryService;

    public function __construct(
        ProductService $productService,
        TableService $tableService,
        CategoryService $categoryService
    ) {
        $this->productService = $productService;
        $this->tableService = $tableService;
        $this->categoryService = $categoryService;
    }

    public function index()
    {
        $products = $this->productService->getAllProducts();
        $categories = $this->categoryService->getAllCategories();
        $tables = $this->tableService->getAllTables();

        return view('pages.pos.index', [
            'title' => 'POS Kasir',
            'products' => $products,
            'categories' => $categories,
            'tables' => $tables
        ]);
    }

    public function store(Request $request, OrderService $orderService)
    {
        $data = $request->validate([
            'order_type' => 'required|in:dine-in,takeaway',
            'table_id' => 'required_if:order_type,dine-in|nullable|exists:tables,id',
            'customer_name' => 'nullable|string|max:255',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric',
        ]);
        
        $data['created_by'] = auth()->id();
        $order = $orderService->createOrder($data);
        
        return response()->json(['success' => true, 'order_id' => $order->id]);
    }

    public function processPayment(Request $request, PaymentService $paymentService)
    {
        $data = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'method' => 'required|string',
            'amount' => 'required|numeric',
            'reference_number' => 'nullable|string',
        ]);

        $paymentService->processPayment($data);
        
        return response()->json(['success' => true]);
    }
}
