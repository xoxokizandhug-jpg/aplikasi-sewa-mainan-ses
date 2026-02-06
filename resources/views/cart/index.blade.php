@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<div class="space-y-6">
    <div class="border-b border-gray-800 pb-5">
        <h3 class="text-base font-semibold leading-6 text-white">Keranjang Sewa</h3>
        <p class="mt-2 text-sm text-gray-400">Review pesanan Anda sebelum checkout.</p>
    </div>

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
    
    @if(session('error'))
        <div class="rounded-md bg-red-900/30 p-4 border border-red-800">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-300">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-gray-800 shadow sm:rounded-lg overflow-hidden">
        <div class="px-4 py-5 sm:p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead>
                        <tr>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-0">Item</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Jenis</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Qty</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-white">Harga</th>
                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                                <span class="sr-only">Aksi</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @php $subtotal = 0; @endphp
                        @forelse($items as $item)
                            @php
                                $name = $item->toy ? $item->toy->nama : ($item->rentalPackage->name ?? '');
                                $jenis = $item->toy ? 'Mainan' : 'Paket';
                                $hargaSatuan = $item->toy ? $item->toy->harga_sewa : ($item->rentalPackage->price ?? 0);
                                $subtotal += $hargaSatuan * $item->quantity;
                            @endphp
                            <tr>
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-white sm:pl-0">{{ $name }}</td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $jenis }}</td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ $item->quantity }}</td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</td>
                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-0">
                                    <form action="{{ route('user.cart.item.remove', $item->id) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-400 hover:text-red-300 bg-red-900/20 px-3 py-1.5 rounded-md transition-colors">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-3 py-8 text-center text-sm text-gray-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fas fa-shopping-cart text-gray-600 text-3xl mb-2"></i>
                                        <p>Keranjang kosong.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-8 flex flex-col sm:flex-row justify-between items-center border-t border-gray-700 pt-6">
                <h5 class="text-xl font-bold text-white mb-4 sm:mb-0">Subtotal: <span class="text-indigo-400">Rp {{ number_format($subtotal, 0, ',', '.') }}</span></h5>
                <div class="flex gap-3">
                    @if($items->count() > 0)
                        <form action="{{ route('user.cart.clear') }}" method="POST" onsubmit="return confirm('Kosongkan keranjang?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-md bg-gray-700 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-gray-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-600">Kosongkan</button>
                        </form>
                        <form action="{{ route('user.cart.checkout') }}" method="POST" onsubmit="return confirm('Lanjutkan checkout?')">
                            @csrf
                            <button class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Checkout</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
