@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Pengaturan Sistem" />

    <div class="max-w-4xl">
        <x-common.component-card title="Konfigurasi Outlet & Keuangan">
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Outlet Info -->
                    <div class="space-y-4">
                        <h3 class="font-bold text-gray-800 dark:text-white border-b pb-2">Informasi Outlet</h3>
                        
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Nama Restoran / Warmindo</label>
                            <input type="text" name="restaurant_name" value="{{ $settings['restaurant_name'] ?? '' }}"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-4 py-2.5 text-sm" />
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Alamat Lengkap</label>
                            <textarea name="restaurant_address" rows="3"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-4 py-2.5 text-sm">{{ $settings['restaurant_address'] ?? '' }}</textarea>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Nomor Telepon / WhatsApp</label>
                            <input type="text" name="restaurant_phone" value="{{ $settings['restaurant_phone'] ?? '' }}"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-4 py-2.5 text-sm" />
                        </div>
                    </div>

                    <!-- Finance & System -->
                    <div class="space-y-4">
                        <h3 class="font-bold text-gray-800 dark:text-white border-b pb-2">Keuangan & Sistem</h3>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Simbol Mata Uang</label>
                            <input type="text" name="currency_symbol" value="{{ $settings['currency_symbol'] ?? 'Rp' }}"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-4 py-2.5 text-sm" />
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Pajak (Tax %)</label>
                            <input type="number" name="tax_percentage" value="{{ $settings['tax_percentage'] ?? '0' }}"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-4 py-2.5 text-sm" />
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Biaya Layanan (Service Fee)</label>
                            <input type="number" name="service_fee" value="{{ $settings['service_fee'] ?? '0' }}"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-4 py-2.5 text-sm" />
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <button type="submit" class="bg-brand-500 hover:bg-brand-600 text-white px-10 py-3 rounded-xl font-bold shadow-lg shadow-brand-500/20 transition-all">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection
