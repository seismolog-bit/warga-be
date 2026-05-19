@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Manage Products" />

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-4">
        <!-- Add Product Form -->
        <div class="lg:col-span-1">
            <x-common.component-card title="Add New Product">
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Category <span class="text-error-500">*</span>
                            </label>
                            <select name="category_id" required
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Product Name <span class="text-error-500">*</span>
                            </label>
                            <input type="text" name="name" placeholder="e.g. Indomie Goreng" required
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                            @error('name')
                                <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Price <span class="text-error-500">*</span>
                            </label>
                            <input type="number" name="price" placeholder="10000" required
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                            @error('price')
                                <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Stock <span class="text-error-500">*</span>
                            </label>
                            <input type="number" name="stock" placeholder="100" required
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                            @error('stock')
                                <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Image
                            </label>
                            <input type="file" name="image"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100" />
                        </div>

                        <button type="submit"
                            class="flex w-full justify-center rounded-lg bg-brand-500 px-4 py-3 text-sm font-medium text-white transition hover:bg-brand-600">
                            Save Product
                        </button>
                    </div>
                </form>
            </x-common.component-card>
        </div>

        <!-- Products Table -->
        <div class="lg:col-span-3">
            <x-common.component-card title="Product List">
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="max-w-full overflow-x-auto custom-scrollbar">
                        <table class="w-full min-w-[800px]">
                            <thead>
                                <tr class="border-b border-gray-100 dark:border-gray-800 text-left">
                                    <th class="px-5 py-3 font-medium text-gray-500 text-theme-xs dark:text-gray-400">Product</th>
                                    <th class="px-5 py-3 font-medium text-gray-500 text-theme-xs dark:text-gray-400">Category</th>
                                    <th class="px-5 py-3 font-medium text-gray-500 text-theme-xs dark:text-gray-400">Price</th>
                                    <th class="px-5 py-3 font-medium text-gray-500 text-theme-xs dark:text-gray-400">Stock</th>
                                    <th class="px-5 py-3 font-medium text-gray-500 text-theme-xs dark:text-gray-400">Status</th>
                                    <th class="px-5 py-3 font-medium text-gray-500 text-theme-xs dark:text-gray-400 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                @forelse ($products as $product)
                                    <tr>
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="h-10 w-10 overflow-hidden rounded-lg bg-gray-100">
                                                    @if($product->image)
                                                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                                    @else
                                                        <div class="flex h-full w-full items-center justify-center text-gray-400 text-xs">No Img</div>
                                                    @endif
                                                </div>
                                                <span class="font-medium text-gray-800 text-theme-sm dark:text-white/90">{{ $product->name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 text-gray-500 text-theme-sm dark:text-gray-400">{{ $product->category->name }}</td>
                                        <td class="px-5 py-4 text-gray-800 text-theme-sm dark:text-white/90">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                        <td class="px-5 py-4 text-gray-500 text-theme-sm dark:text-gray-400">{{ $product->stock }}</td>
                                        <td class="px-5 py-4">
                                            @if($product->is_available)
                                                <span class="inline-block rounded-full bg-green-50 px-2 py-0.5 text-theme-xs font-medium text-green-700 dark:bg-green-500/15 dark:text-green-500">Available</span>
                                            @else
                                                <span class="inline-block rounded-full bg-red-50 px-2 py-0.5 text-theme-xs font-medium text-red-700 dark:bg-red-500/15 dark:text-red-500">Out of Stock</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-4 text-right">
                                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-error-500 hover:text-error-600">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-5 py-4 text-center text-gray-500">No products found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </x-common.component-card>
        </div>
    </div>
@endsection
