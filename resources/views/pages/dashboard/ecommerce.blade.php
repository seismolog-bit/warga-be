@extends('layouts.app')

@section('content')
    <div class="grid grid-cols-12 gap-4 md:gap-6">
        <div class="col-span-12 space-y-6 xl:col-span-7">
            <!-- Metrics -->
            <x-ecommerce.ecommerce-metrics 
                :todayOrders="$todayOrders" 
                :todayRevenue="$todayRevenue" 
                :occupiedTables="$occupiedTables" 
                :lowStockProductsCount="$lowStockProductsCount" 
            />

            <!-- Revenue Chart -->
            <x-common.component-card title="Pendapatan 7 Hari Terakhir">
                <div id="revenueChart" style="height: 250px;"></div>
            </x-common.component-card>
        </div>

        <div class="col-span-12 space-y-6 xl:col-span-5">
            <!-- Recent Orders -->
            <x-common.component-card title="Pesanan Terakhir">
                <ul class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($recentOrders as $order)
                        <li class="py-3 flex justify-between items-center">
                            <div>
                                <p class="font-medium text-gray-800 dark:text-white">{{ $order->invoice_number }}</p>
                                <p class="text-sm text-gray-500">{{ $order->order_type === 'takeaway' ? 'Takeaway' : ($order->table->name ?? 'Meja ?') }} - {{ $order->customer_name ?? 'Customer' }}</p>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full 
                                @if($order->order_status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($order->order_status === 'cooking') bg-brand-100 text-brand-800
                                @elseif($order->order_status === 'ready') bg-green-100 text-green-800
                                @endif">
                                {{ ucfirst($order->order_status) }}
                            </span>
                        </li>
                    @empty
                        <li class="py-3 text-center text-gray-500">Tidak ada pesanan terbaru.</li>
                    @endforelse
                </ul>
            </x-common.component-card>

            <!-- Top Selling Products -->
            <x-common.component-card title="Produk Terlaris 7 Hari Terakhir">
                <ul class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($topSellingProducts as $product)
                        <li class="py-3 flex justify-between items-center">
                            <p class="font-medium text-gray-800 dark:text-white">{{ $product->name }}</p>
                            <span class="text-sm text-gray-500">{{ $product->total_qty }} terjual</span>
                        </li>
                    @empty
                        <li class="py-3 text-center text-gray-500">Tidak ada produk terlaris.</li>
                    @endforelse
                </ul>
            </x-common.component-card>
        </div>
    </div>

    @push('scripts')
        <!-- ApexCharts -->
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var options = {
                    series: [{
                        name: 'Pendapatan',
                        data: @json($revenueChartData)
                    }],
                    chart: {
                        type: 'area',
                        height: 250,
                        toolbar: {
                            show: false
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        curve: 'smooth'
                    },
                    xaxis: {
                        categories: @json($revenueChartLabels),
                        labels: {
                            style: {
                                colors: '#6B7280' // gray-500
                            }
                        }
                    },
                    yaxis: {
                        labels: {
                            formatter: function (val) {
                                return "Rp " + val.toLocaleString('id-ID');
                            },
                            style: {
                                colors: '#6B7280' // gray-500
                            }
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return "Rp " + val.toLocaleString('id-ID')
                            }
                        }
                    },
                    grid: {
                        borderColor: '#E5E7EB' // gray-200
                    }
                };

                var chart = new ApexCharts(document.querySelector("#revenueChart"), options);
                chart.render();
            });
        </script>
    @endpush
@endsection
