@extends('layouts.app')

@section('title', 'Notifikasi Sistem')
@section('header_title', 'Notifikasi')
@section('header_subtitle', 'Notifikasi untuk Admin/Super Admin')

@section('content')
<div class="flex flex-col">
    <div class="-m-1.5 overflow-x-auto">
        <div class="p-1.5 min-w-full inline-block align-middle">
            <div class="bg-gray-800 shadow-sm ring-1 ring-gray-700 sm:rounded-xl overflow-hidden">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-700">
                    <h3 class="text-base font-semibold leading-6 text-white">Notifikasi</h3>
                </div>
                <div class="border-t border-gray-700">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead>
                            <tr>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-400 uppercase">Waktu</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-400 uppercase">Jenis</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-400 uppercase">Pesan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @forelse($notifications as $n)
                            @php $data = $n->data ? (is_array($n->data) ? $n->data : json_decode($n->data, true)) : []; @endphp
                            <tr class="hover:bg-gray-700/50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ \Carbon\Carbon::parse($n->created_at)->format('d M Y H:i') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span class="inline-flex items-center rounded-md bg-blue-400/10 px-2 py-1 text-xs font-medium text-blue-400 ring-1 ring-inset ring-blue-400/20">{{ $data['type'] ?? class_basename($n->type) }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-300">{{ $data['message'] ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 whitespace-nowrap text-sm text-gray-400 text-center">Belum ada notifikasi.</td>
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
