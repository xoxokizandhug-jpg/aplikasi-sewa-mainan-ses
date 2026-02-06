@extends('layouts.app')

@section('title', 'Log Aktivitas Sistem')
@section('header_title', 'Log Aktivitas')
@section('header_subtitle', 'Seluruh aktivitas sistem')

@section('content')
<div class="space-y-6">
    <div class="bg-gray-800 shadow-sm ring-1 ring-gray-700 sm:rounded-xl">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-base font-semibold leading-6 text-white mb-6">Log All</h3>
            
            <div class="flow-root">
                <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                        <table class="min-w-full divide-y divide-gray-700">
                            <thead>
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-0">Waktu</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">User</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Aksi</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Deskripsi</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">IP</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">UA</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @forelse($logs as $log)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-300 sm:pl-0">{{ \Carbon\Carbon::parse($log->created_at)->format('d M Y H:i') }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $log->user->name ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        <span class="inline-flex items-center rounded-md bg-blue-400/10 px-2 py-1 text-xs font-medium text-blue-400 ring-1 ring-inset ring-blue-400/20">{{ $log->action }}</span>
                                    </td>
                                    <td class="px-3 py-4 text-sm text-gray-300">{{ $log->description ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $log->ip_address ?? '-' }}</td>
                                    <td class="px-3 py-4 text-sm text-gray-300 max-w-[260px] truncate" title="{{ $log->user_agent }}">{{ $log->user_agent ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-center text-sm text-gray-500">Belum ada log aktivitas.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
