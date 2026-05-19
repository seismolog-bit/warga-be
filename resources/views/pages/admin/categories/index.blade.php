@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Manage Categories" />

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Add Category Form -->
        <div class="lg:col-span-1">
            <x-common.component-card title="Add New Category">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Category Name <span class="text-error-500">*</span>
                            </label>
                            <input type="text" name="name" placeholder="e.g. Makanan, Minuman" required
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                            @error('name')
                                <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Icon (optional)
                            </label>
                            <input type="text" name="icon" placeholder="e.g. fa-utensils"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                        </div>

                        <button type="submit"
                            class="flex w-full justify-center rounded-lg bg-brand-500 px-4 py-3 text-sm font-medium text-white transition hover:bg-brand-600">
                            Save Category
                        </button>
                    </div>
                </form>
            </x-common.component-card>
        </div>

        <!-- Categories Table -->
        <div class="lg:col-span-2">
            <x-common.component-card title="Category List">
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="max-w-full overflow-x-auto custom-scrollbar">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-100 dark:border-gray-800 text-left">
                                    <th class="px-5 py-3 font-medium text-gray-500 text-theme-xs dark:text-gray-400">Name</th>
                                    <th class="px-5 py-3 font-medium text-gray-500 text-theme-xs dark:text-gray-400">Slug</th>
                                    <th class="px-5 py-3 font-medium text-gray-500 text-theme-xs dark:text-gray-400 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                @forelse ($categories as $category)
                                    <tr>
                                        <td class="px-5 py-4 text-gray-800 text-theme-sm dark:text-white/90">
                                            <div class="flex items-center gap-2">
                                                @if($category->icon)
                                                    <span class="text-gray-500"><i class="{{ $category->icon }}"></i></span>
                                                @endif
                                                {{ $category->name }}
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 text-gray-500 text-theme-sm dark:text-gray-400">{{ $category->slug }}</td>
                                        <td class="px-5 py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <!-- Simple Edit/Delete links for now -->
                                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-error-500 hover:text-error-600">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-5 py-4 text-center text-gray-500">No categories found.</td>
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
