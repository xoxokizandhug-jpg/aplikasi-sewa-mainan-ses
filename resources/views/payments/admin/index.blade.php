@extends('layouts.app')

@section('title', 'Pembayaran')
@section('header_title', 'Pembayaran')
@section('header_subtitle', 'Verifikasi pembayaran')

@section('content')
<div class="space-y-6">
    @if(session('success'))
    <div class="rounded-md bg-green-900/30 p-4 border border-green-800">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-check-circle text-green-400"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-green-300">{{ session('success') }}</p>
            </div>
        </div>
    </div>
    @endif

    <div class="bg-gray-800 shadow-sm ring-1 ring-gray-700 sm:rounded-xl">
        <div class="px-4 py-5 sm:p-6">
            <div class="flow-root">
                <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                        <table class="min-w-full divide-y divide-gray-700">
                            <thead>
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-0">#</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Order</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">User</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Metode</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Jumlah</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Status</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Bukti</th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                                        <span class="sr-only">Aksi</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @foreach($payments as $p)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-300 sm:pl-0">{{ $p->id }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">#{{ $p->order_id }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $p->user->nama ?? $p->user->email }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ ucfirst(str_replace('_',' ', $p->method)) }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        <span class="inline-flex items-center rounded-md bg-blue-400/10 px-2 py-1 text-xs font-medium text-blue-400 ring-1 ring-inset ring-blue-400/20">{{ $p->status }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">
                                        @if($p->proof_path)
                                            <a href="{{ asset('storage/'.$p->proof_path) }}" target="_blank" class="text-indigo-400 hover:text-indigo-300">Lihat</a>
                                        @else
                                            <span class="text-gray-500">-</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-0">
                                        <div class="flex justify-end gap-2">
                                            <form action="{{ route('admin.payments.verify', $p->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button class="rounded-md bg-green-500/10 px-2.5 py-1.5 text-xs font-semibold text-green-400 shadow-sm hover:bg-green-500/20 ring-1 ring-inset ring-green-500/20">Verifikasi</button>
                                            </form>
                                            <form action="{{ route('admin.payments.reject', $p->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button class="rounded-md bg-red-500/10 px-2.5 py-1.5 text-xs font-semibold text-red-400 shadow-sm hover:bg-red-500/20 ring-1 ring-inset ring-red-500/20">Tolak</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
