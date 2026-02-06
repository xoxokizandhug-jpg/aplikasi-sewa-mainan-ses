@extends('layouts.app')

@section('title', 'Log Aktivitas Saya')
@section('header_title', 'Log Aktivitas')
@section('header_subtitle', 'Aktivitas akun Anda')

@section('content')
<div class="flex flex-col">
    <div class="-m-1.5 overflow-x-auto">
        <div class="p-1.5 min-w-full inline-block align-middle">
            <div class="bg-gray-800 shadow-sm ring-1 ring-gray-700 sm:rounded-xl overflow-hidden">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-700">
                    <h3 class="text-base font-semibold leading-6 text-white">Log User</h3>
                </div>
                <div class="border-t border-gray-700">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead>
                            <tr>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-400 uppercase">Waktu</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-400 uppercase">Aksi</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-400 uppercase">Deskripsi</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-400 uppercase">IP</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-400 uppercase">UA</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @forelse($logs as $log)
                            <tr class="hover:bg-gray-700/50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ \Carbon\Carbon::parse($log->created_at)->format('d M Y H:i') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span class="inline-flex items-center rounded-md bg-blue-400/10 px-2 py-1 text-xs font-medium text-blue-400 ring-1 ring-inset ring-blue-400/20">{{ $log->action }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-300">{{ $log->description ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $log->ip_address ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-300 truncate max-w-xs" title="{{ $log->user_agent ?? '-' }}">{{ $log->user_agent ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-400 text-center">Belum ada log aktivitas.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
