<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Query dasar untuk pesanan selesai
        $baseQuery = Order::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('payment_status', 'paid');

        // Summary Metrics
        $totalTransactions = (clone $baseQuery)->count();
        $totalRevenue = (clone $baseQuery)->sum('grand_total');
        
        $qrisRevenue = (clone $baseQuery)->where('payment_method', 'qris')->sum('grand_total');
        $cashRevenue = (clone $baseQuery)->where('payment_method', 'cash')->sum('grand_total');
        
        $dineInCount = (clone $baseQuery)->where('order_type', 'dine-in')->count();
        $takeawayCount = (clone $baseQuery)->where('order_type', 'takeaway')->count();

        // Daily Sales for Chart
        $dailySales = (clone $baseQuery)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(grand_total) as total'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Data untuk Chart
        $dates = collect();
        $tempDate = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        while ($tempDate <= $end) {
            $dates->push($tempDate->format('Y-m-d'));
            $tempDate->addDay();
        }

        $chartLabels = $dates->map(fn($d) => Carbon::parse($d)->format('d M'))->toArray();
        $chartData = $dates->map(function ($date) use ($dailySales) {
            $record = $dailySales->where('date', $date)->first();
            return $record ? (float)$record->total : 0;
        })->toArray();

        // Top Selling Products
        $bestSellers = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('orders.payment_status', 'paid')
            ->select('products.name', DB::raw('SUM(order_items.qty) as total_qty'), DB::raw('SUM(order_items.subtotal) as revenue'))
            ->groupBy('products.name')
            ->orderBy('total_qty', 'desc')
            ->limit(10)
            ->get();

        return view('pages.admin.reports.index', [
            'title' => 'Laporan Penjualan',
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalTransactions' => $totalTransactions,
            'totalRevenue' => $totalRevenue,
            'qrisRevenue' => $qrisRevenue,
            'cashRevenue' => $cashRevenue,
            'dineInCount' => $dineInCount,
            'takeawayCount' => $takeawayCount,
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
            'bestSellers' => $bestSellers
        ]);
    }
}
