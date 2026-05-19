@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Activity Logs" />

    <x-common.component-card title="Audit Trail">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-left border-b border-gray-100 dark:border-gray-800">
                        <th class="px-4 py-4 text-[10px] font-bold uppercase text-gray-400">Waktu</th>
                        <th class="px-4 py-4 text-[10px] font-bold uppercase text-gray-400">User</th>
                        <th class="px-4 py-4 text-[10px] font-bold uppercase text-gray-400">Aksi</th>
                        <th class="px-4 py-4 text-[10px] font-bold uppercase text-gray-400">Keterangan</th>
                        <th class="px-4 py-4 text-[10px] font-bold uppercase text-gray-400">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                    @foreach ($logs as $log)
                        <tr>
                            <td class="px-4 py-4 text-xs text-gray-500">{{ $log->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-4 py-4">
                                <p class="text-sm font-bold text-gray-800 dark:text-white">{{ $log->user->name ?? 'System' }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <span class="px-2 py-1 rounded-lg text-[10px] font-black uppercase bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-xs text-gray-600 dark:text-gray-400">{{ $log->description }}</td>
                            <td class="px-4 py-4 text-xs font-mono text-gray-400">{{ $log->ip_address }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    </x-common.component-card>
@endsection
