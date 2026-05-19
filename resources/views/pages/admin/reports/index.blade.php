@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Laporan Penjualan & Kinerja" />

    <div class="space-y-6">
        <!-- Date Filter -->
        <form method="GET" class="flex flex-wrap gap-4 items-end bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-bold uppercase text-gray-400 mb-2">Mulai Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full h-11 rounded-xl border-gray-200 dark:bg-gray-900 dark:border-gray-700 px-4">
            </div>
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-bold uppercase text-gray-400 mb-2">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full h-11 rounded-xl border-gray-200 dark:bg-gray-900 dark:border-gray-700 px-4">
            </div>
            <button type="submit" class="bg-brand-500 hover:bg-brand-600 text-white px-8 h-11 rounded-xl font-bold transition-all shadow-lg shadow-brand-500/20">Filter Laporan</button>
        </form>

        <!-- detailed Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white dark:bg-gray-800 p-5 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Omzet</p>
                <h3 class="text-lg font-black text-brand-500 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            </div>
            <div class="bg-white dark:bg-gray-800 p-5 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Transaksi</p>
                <h3 class="text-lg font-black text-gray-800 dark:text-white mt-1">{{ $totalTransactions }}</h3>
            </div>
            <div class="bg-white dark:bg-gray-800 p-5 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm">
                <p class="text-[10px] font-bold text-success-500 uppercase tracking-wider">Tunai (Cash)</p>
                <h3 class="text-lg font-black text-gray-800 dark:text-white mt-1">Rp {{ number_format($cashRevenue, 0, ',', '.') }}</h3>
            </div>
            <div class="bg-white dark:bg-gray-800 p-5 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm">
                <p class="text-[10px] font-bold text-brand-500 uppercase tracking-wider">QRIS</p>
                <h3 class="text-lg font-black text-gray-800 dark:text-white mt-1">Rp {{ number_format($qrisRevenue, 0, ',', '.') }}</h3>
            </div>
            <div class="bg-white dark:bg-gray-800 p-5 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Dine-In</p>
                <h3 class="text-lg font-black text-gray-800 dark:text-white mt-1">{{ $dineInCount }}</h3>
            </div>
            <div class="bg-white dark:bg-gray-800 p-5 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Takeaway</p>
                <h3 class="text-lg font-black text-gray-800 dark:text-white mt-1">{{ $takeawayCount }}</h3>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Fixed Chart -->
            <div class="lg:col-span-8">
                <x-common.component-card title="Grafik Pendapatan Harian">
                    <div id="mainRevenueChart" class="w-full min-h-[350px]"></div>
                </x-common.component-card>
            </div>

            <!-- Best Sellers -->
            <div class="lg:col-span-4">
                <x-common.component-card title="Produk Terlaris">
                    <div class="space-y-4">
                        @foreach($bestSellers as $index => $item)
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-900 rounded-xl">
                                <div class="flex items-center gap-3">
                                    <span class="w-6 h-6 flex items-center justify-center bg-brand-500 text-white text-[10px] font-black rounded-full">{{ $index + 1 }}</span>
                                    <span class="text-sm font-bold text-gray-700 dark:text-gray-300">{{ $item->name }}</span>
                                </div>
                                <span class="text-xs font-black text-brand-500">{{ $item->total_qty }} pcs</span>
                            </div>
                        @endforeach
                    </div>
                </x-common.component-card>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var options = {
                    series: [{
                        name: 'Pendapatan',
                        data: @json($chartData)
                    }],
                    chart: {
                        type: 'area',
                        height: 350,
                        fontFamily: 'inherit',
                        toolbar: { show: false }
                    },
                    colors: ['#465fff'],
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.45,
                            opacityTo: 0.05,
                            stops: [20, 100, 100, 100]
                        }
                    },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 3 },
                    xaxis: {
                        categories: @json($chartLabels),
                        axisBorder: { show: false },
                        axisTicks: { show: false }
                    },
                    yaxis: {
                        labels: {
                            formatter: function (val) {
                                return "Rp " + val.toLocaleString('id-ID');
                            }
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return "Rp " + val.toLocaleString('id-ID');
                            }
                        }
                    },
                    grid: {
                        borderColor: '#f1f1f1',
                        strokeDashArray: 4
                    }
                };

                var chart = new ApexCharts(document.querySelector("#mainRevenueChart"), options);
                chart.render();
            });
        </script>
    @endpush
@endsection
