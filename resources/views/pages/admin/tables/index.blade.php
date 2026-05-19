@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Manage Tables" />

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Add Table Form -->
        <div class="lg:col-span-1">
            <x-common.component-card title="Add New Table">
                <form action="{{ route('admin.tables.store') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Table Name/Number <span class="text-error-500">*</span>
                            </label>
                            <input type="text" name="name" placeholder="e.g. Meja 01" required
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                            @error('name')
                                <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Capacity <span class="text-error-500">*</span>
                            </label>
                            <input type="number" name="capacity" placeholder="e.g. 4" required min="1"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                            @error('capacity')
                                <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Status <span class="text-error-500">*</span>
                            </label>
                            <select name="status" required
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                <option value="available">Available</option>
                                <option value="occupied">Occupied</option>
                                <option value="reserved">Reserved</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                            class="flex w-full justify-center rounded-lg bg-brand-500 px-4 py-3 text-sm font-medium text-white transition hover:bg-brand-600">
                            Save Table
                        </button>
                    </div>
                </form>
            </x-common.component-card>
        </div>

        <!-- Tables List -->
        <div class="lg:col-span-2">
            <x-common.component-card title="Table List">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse ($tables as $table)
                        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <h3 class="font-semibold text-gray-800 text-lg dark:text-white/90">{{ $table->name }}</h3>
                                    <p class="text-gray-500 text-theme-sm dark:text-gray-400">Capacity: {{ $table->capacity }} Persons</p>
                                </div>
                                <span class="inline-block rounded-full px-2 py-0.5 text-theme-xs font-medium 
                                    @if($table->status === 'available') bg-green-50 text-green-700 dark:bg-green-500/15 dark:text-green-500
                                    @elseif($table->status === 'occupied') bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-500
                                    @else bg-yellow-50 text-yellow-700 dark:bg-yellow-500/15 dark:text-yellow-400 @endif">
                                    {{ ucfirst($table->status) }}
                                </span>
                            </div>
                            
                            <div class="flex items-center justify-center bg-gray-50 dark:bg-gray-900 rounded-lg p-4 mb-4 h-40 overflow-hidden">
                                @if($table->qr_code)
                                    <img src="{{ Storage::url($table->qr_code) }}" alt="QR Code" class="h-full">
                                @else
                                    <span class="text-gray-400 text-sm italic">No QR Code generated</span>
                                @endif
                            </div>

                            <div class="flex justify-between items-center">
                                <a href="{{ Storage::url($table->qr_code) }}" target="_blank" class="text-brand-500 hover:text-brand-600 text-sm font-medium">Download QR</a>
                                <form action="{{ route('admin.tables.destroy', $table->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-error-500 hover:text-error-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 py-10 text-center text-gray-500">No tables found.</div>
                    @endforelse
                </div>
            </x-common.component-card>
        </div>
    </div>
@endsection
