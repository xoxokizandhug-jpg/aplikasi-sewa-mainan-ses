@extends('layouts.app')

@section('title', 'Order Saya')

@section('content')
<div class="space-y-6">
    <div class="border-b border-gray-800 pb-5">
        <h3 class="text-base font-semibold leading-6 text-white">Order Saya</h3>
        <p class="mt-2 text-sm text-gray-400">Riwayat dan status pemesanan sewa mainan Anda.</p>
    </div>

    <div class="bg-gray-800 shadow-sm ring-1 ring-white/5 sm:rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-900">
                    <tr>
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6">#</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Tanggal Mulai</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Tanggal Selesai</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Total</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Status</th>
                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                            <span class="sr-only">Aksi</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700 bg-gray-800">
                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-700/50 transition-colors">
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-white sm:pl-6">#{{ $order->id }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ \Carbon\Carbon::parse($order->start_date)->format('d M Y') }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ \Carbon\Carbon::parse($order->end_date)->format('d M Y') }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                            @if($order->status == 'Pending')
                                <span class="inline-flex items-center rounded-md bg-yellow-400/10 px-2 py-1 text-xs font-medium text-yellow-500 ring-1 ring-inset ring-yellow-400/20">Menunggu Pembayaran</span>
                            @elseif($order->status == 'Menunggu Verifikasi')
                                <span class="inline-flex items-center rounded-md bg-blue-400/10 px-2 py-1 text-xs font-medium text-blue-400 ring-1 ring-inset ring-blue-400/20">Menunggu Verifikasi</span>
                            @elseif($order->status == 'Dibayar')
                                <span class="inline-flex items-center rounded-md bg-green-400/10 px-2 py-1 text-xs font-medium text-green-400 ring-1 ring-inset ring-green-400/20">Lunas</span>
                            @elseif($order->status == 'Diproses')
                                <span class="inline-flex items-center rounded-md bg-indigo-400/10 px-2 py-1 text-xs font-medium text-indigo-400 ring-1 ring-inset ring-indigo-400/20">Diproses</span>
                            @elseif($order->status == 'Dibatalkan')
                                <span class="inline-flex items-center rounded-md bg-red-400/10 px-2 py-1 text-xs font-medium text-red-400 ring-1 ring-inset ring-red-400/20">Dibatalkan</span>
                            @else
                                <span class="inline-flex items-center rounded-md bg-gray-400/10 px-2 py-1 text-xs font-medium text-gray-400 ring-1 ring-inset ring-gray-400/20">{{ $order->status }}</span>
                            @endif
                        </td>
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('user.orders.invoice', $order->id) }}" class="text-gray-300 hover:text-white bg-gray-700 hover:bg-gray-600 px-3 py-1.5 rounded-md transition-colors text-xs">Unduh Invoice</a>
                                @if($order->status === 'Pending')
                                    <a href="{{ route('user.orders.pay', $order->id) }}" class="text-white bg-indigo-600 hover:bg-indigo-500 px-3 py-1.5 rounded-md transition-colors text-xs">Bayar</a>
                                @endif
                                @if(in_array($order->status, ['Dibayar','Diproses']))
                                    <a href="{{ route('user.orders.shipping', $order->id) }}" class="text-white bg-yellow-600 hover:bg-yellow-500 px-3 py-1.5 rounded-md transition-colors text-xs">Atur Pengiriman</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-3 py-8 text-center text-sm text-gray-400">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-receipt text-gray-600 text-3xl mb-2"></i>
                                <p>Belum ada order.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
