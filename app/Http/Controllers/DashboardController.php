<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Table;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $last7Days = Carbon::today()->subDays(6);

        $todayOrders = Order::whereDate('created_at', $today)->count();
        $todayRevenue = Order::whereDate('created_at', $today)->sum('grand_total');
        $occupiedTables = Table::where('status', 'occupied')->count();
        $lowStockProductsCount = Product::where('stock', '<', 10)->count(); // Threshold bisa disesuaikan

        // Revenue for the last 7 days
        $revenueLast7Days = Order::whereBetween('created_at', [$last7Days->startOfDay(), $today->endOfDay()])
            ->where('order_status', 'completed')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(grand_total) as total')
            )
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Prepare data for chart (fill missing days with 0)
        $dates = collect();
        for ($i = 6; $i >= 0; $i--) {
            $dates->push(Carbon::today()->subDays($i)->format('Y-m-d'));
        }

        $chartLabels = $dates->map(fn($date) => Carbon::parse($date)->format('D, d M'))->toArray();
        $chartData = $dates->map(function ($date) use ($revenueLast7Days) {
            $record = $revenueLast7Days->where('date', $date)->first();
            return $record ? $record->total : 0;
        })->toArray();


        // Recent Orders
        $recentOrders = Order::with(['table', 'items.product'])
            ->whereIn('order_status', ['pending', 'cooking', 'ready'])
            ->latest()
            ->limit(5)
            ->get();

        // Top Selling Products for the last 7 days
        $topSellingProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$last7Days->startOfDay(), $today->endOfDay()])
            ->where('orders.order_status', 'completed')
            ->select('products.name', DB::raw('SUM(order_items.qty) as total_qty'))
            ->groupBy('products.name')
            ->orderBy('total_qty', 'desc')
            ->limit(5)
            ->get();


        return view('pages.dashboard.ecommerce', [
            'title' => 'Dashboard',
            'todayOrders' => $todayOrders,
            'todayRevenue' => $todayRevenue,
            'occupiedTables' => $occupiedTables,
            'lowStockProductsCount' => $lowStockProductsCount,
            'revenueChartLabels' => $chartLabels,
            'revenueChartData' => $chartData,
            'recentOrders' => $recentOrders,
            'topSellingProducts' => $topSellingProducts,
        ]);
    }
}
